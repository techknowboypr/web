<?php
$pageTitle = 'Customers - Form Builder Pro';

// Handle customer actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('CSRF token validation failed');
    }
    
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'update_status':
            $customerId = (int)($_POST['customer_id'] ?? 0);
            $status = sanitizeInput($_POST['status'] ?? '');
            if ($customerId && updateCustomerStatus($customerId, $status)) {
                $success = 'Customer status updated successfully';
            } else {
                $error = 'Failed to update customer status';
            }
            break;
    }
}

$customers = getAllCustomers();
$searchTerm = sanitizeInput($_GET['search'] ?? '');
$statusFilter = sanitizeInput($_GET['status'] ?? 'all');

// Filter customers
if ($searchTerm || $statusFilter !== 'all') {
    $customers = array_filter($customers, function($customer) use ($searchTerm, $statusFilter) {
        $matchesSearch = empty($searchTerm) || 
                        stripos($customer['name'], $searchTerm) !== false ||
                        stripos($customer['email'], $searchTerm) !== false ||
                        stripos($customer['order_id'], $searchTerm) !== false;
        
        $matchesStatus = $statusFilter === 'all' || $customer['status'] === $statusFilter;
        
        return $matchesSearch && $matchesStatus;
    });
}

include 'includes/header.php';
include 'admin/includes/sidebar.php';
?>

<div class="pl-64">
    <main class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Customers</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Manage customer information and order status
                    </p>
                </div>
            </div>

            <!-- Messages -->
            <?php if (isset($success)): ?>
                <div class="mb-4 bg-green-50 border border-green-200 rounded-md p-4">
                    <div class="flex">
                        <i class="fas fa-check-circle text-green-400 mr-2"></i>
                        <span class="text-sm text-green-700"><?php echo htmlspecialchars($success); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="mb-4 bg-red-50 border border-red-200 rounded-md p-4">
                    <div class="flex">
                        <i class="fas fa-exclamation-circle text-red-400 mr-2"></i>
                        <span class="text-sm text-red-700"><?php echo htmlspecialchars($error); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Search and Filters -->
            <div class="flex flex-col sm:flex-row gap-4 mb-6">
                <form method="GET" class="flex flex-1 gap-4">
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($searchTerm); ?>"
                               placeholder="Search by name, email, or order ID..."
                               class="pl-10 pr-4 py-2 w-full border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <select name="status" onchange="this.form.submit()"
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All Status</option>
                        <option value="received" <?php echo $statusFilter === 'received' ? 'selected' : ''; ?>>Received</option>
                        <option value="processing" <?php echo $statusFilter === 'processing' ? 'selected' : ''; ?>>Processing</option>
                        <option value="payment_pending" <?php echo $statusFilter === 'payment_pending' ? 'selected' : ''; ?>>Payment Pending</option>
                        <option value="completed" <?php echo $statusFilter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="shipped" <?php echo $statusFilter === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                        <option value="cancelled" <?php echo $statusFilter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                        Search
                    </button>
                </form>
            </div>

            <!-- Customers Table -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($customers)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <i class="fas fa-users text-gray-400 text-3xl mb-2"></i>
                                        <h3 class="text-sm font-medium text-gray-900">No customers found</h3>
                                        <p class="text-sm text-gray-500">
                                            <?php echo $searchTerm || $statusFilter !== 'all' 
                                                ? 'Try adjusting your search or filter criteria.' 
                                                : 'Customers will appear here when they access forms.'; ?>
                                        </p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($customers as $customer): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                        <i class="fas fa-user text-gray-500"></i>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($customer['name']); ?></div>
                                                    <div class="text-sm text-gray-500"><?php echo htmlspecialchars($customer['email']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php echo htmlspecialchars($customer['order_id'] ?: 'N/A'); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <form method="POST" class="inline">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="customer_id" value="<?php echo $customer['id']; ?>">
                                                <select name="status" onchange="this.form.submit()" 
                                                        class="text-xs rounded-full px-2 py-1 font-medium border-0 focus:ring-2 focus:ring-blue-500 
                                                               <?php 
                                                               switch($customer['status']) {
                                                                   case 'received': echo 'bg-blue-100 text-blue-800'; break;
                                                                   case 'processing': echo 'bg-yellow-100 text-yellow-800'; break;
                                                                   case 'payment_pending': echo 'bg-orange-100 text-orange-800'; break;
                                                                   case 'completed': echo 'bg-green-100 text-green-800'; break;
                                                                   case 'shipped': echo 'bg-purple-100 text-purple-800'; break;
                                                                   case 'cancelled': echo 'bg-red-100 text-red-800'; break;
                                                                   default: echo 'bg-gray-100 text-gray-800';
                                                               }
                                                               ?>">
                                                    <option value="received" <?php echo $customer['status'] === 'received' ? 'selected' : ''; ?>>Received</option>
                                                    <option value="processing" <?php echo $customer['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                    <option value="payment_pending" <?php echo $customer['status'] === 'payment_pending' ? 'selected' : ''; ?>>Payment Pending</option>
                                                    <option value="completed" <?php echo $customer['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                    <option value="shipped" <?php echo $customer['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                                    <option value="cancelled" <?php echo $customer['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo date('M j, Y', strtotime($customer['created_at'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>