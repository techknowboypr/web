<?php
$pageTitle = 'Customer Links - Form Builder Pro';

// Handle link generation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('CSRF token validation failed');
    }
    
    $action = $_POST['action'] ?? '';
    
    if ($action === 'generate_link') {
        $formId = (int)($_POST['form_id'] ?? 0);
        $customerName = sanitizeInput($_POST['customer_name'] ?? '');
        $customerEmail = sanitizeInput($_POST['customer_email'] ?? '');
        $orderId = sanitizeInput($_POST['order_id'] ?? '');
        
        if ($formId && $customerName && $customerEmail) {
            $token = generateCustomerLink($formId, $customerName, $customerEmail, $orderId ?: null);
            if ($token) {
                $generatedLink = 'http://' . $_SERVER['HTTP_HOST'] . '/form/' . $token;
                $success = 'Customer link generated successfully!';
            } else {
                $error = 'Failed to generate customer link';
            }
        } else {
            $error = 'Please fill in all required fields';
        }
    }
}

$forms = getAllForms();
$customerLinks = getAllCustomerLinks();
$searchTerm = sanitizeInput($_GET['search'] ?? '');
$statusFilter = sanitizeInput($_GET['status'] ?? 'all');

// Filter links
$filteredLinks = array_filter($customerLinks, function($link) use ($searchTerm, $statusFilter) {
    $matchesSearch = empty($searchTerm) || 
                    stripos($link['customer_name'], $searchTerm) !== false ||
                    stripos($link['customer_email'], $searchTerm) !== false ||
                    stripos($link['order_id'], $searchTerm) !== false;
    
    $matchesStatus = $statusFilter === 'all' || $link['status'] === $statusFilter;
    
    return $matchesSearch && $matchesStatus;
});

include 'includes/header.php';
include 'admin/includes/sidebar.php';
?>

<div class="pl-64">
    <main class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Customer Links</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Generate and manage unique form links for customers
                    </p>
                </div>
                <button onclick="toggleGenerateLinkModal()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i>
                    Generate Link
                </button>
            </div>

            <!-- Messages -->
            <?php if (isset($success)): ?>
                <div class="mb-4 bg-green-50 border border-green-200 rounded-md p-4">
                    <div class="flex">
                        <i class="fas fa-check-circle text-green-400 mr-2"></i>
                        <div class="flex-1">
                            <span class="text-sm text-green-700"><?php echo htmlspecialchars($success); ?></span>
                            <?php if (isset($generatedLink)): ?>
                                <div class="mt-2 flex">
                                    <input type="text" value="<?php echo htmlspecialchars($generatedLink); ?>" readonly
                                           class="flex-1 px-3 py-1 text-xs border border-green-300 rounded-l-md bg-green-50">
                                    <button onclick="copyToClipboard('<?php echo htmlspecialchars($generatedLink); ?>')"
                                            class="px-3 py-1 border border-l-0 border-green-300 rounded-r-md bg-green-100 hover:bg-green-200">
                                        <i class="fas fa-copy text-green-600"></i>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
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
                               placeholder="Search by customer name, email, or order ID..."
                               class="pl-10 pr-4 py-2 w-full border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <select name="status" onchange="this.form.submit()"
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All Status</option>
                        <option value="not_accessed" <?php echo $statusFilter === 'not_accessed' ? 'selected' : ''; ?>>Not Accessed</option>
                        <option value="accessed" <?php echo $statusFilter === 'accessed' ? 'selected' : ''; ?>>Accessed</option>
                        <option value="submitted" <?php echo $statusFilter === 'submitted' ? 'selected' : ''; ?>>Submitted</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                        Search
                    </button>
                </form>
            </div>

            <!-- Links Table -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Form</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($filteredLinks)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <i class="fas fa-link text-gray-400 text-3xl mb-2"></i>
                                        <h3 class="text-sm font-medium text-gray-900">No links found</h3>
                                        <p class="text-sm text-gray-500">
                                            <?php echo $searchTerm || $statusFilter !== 'all' 
                                                ? 'Try adjusting your search or filter criteria.' 
                                                : 'Get started by generating your first customer link.'; ?>
                                        </p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($filteredLinks as $link): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($link['customer_name']); ?></div>
                                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($link['customer_email']); ?></div>
                                                <?php if ($link['order_id']): ?>
                                                    <div class="text-xs text-gray-400">Order: <?php echo htmlspecialchars($link['order_id']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900"><?php echo htmlspecialchars($link['form_name']); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php
                                            $statusConfig = [
                                                'not_accessed' => ['icon' => 'fas fa-clock', 'class' => 'bg-gray-100 text-gray-800', 'label' => 'Not Accessed'],
                                                'accessed' => ['icon' => 'fas fa-exclamation-circle', 'class' => 'bg-yellow-100 text-yellow-800', 'label' => 'Accessed'],
                                                'submitted' => ['icon' => 'fas fa-check-circle', 'class' => 'bg-green-100 text-green-800', 'label' => 'Submitted']
                                            ];
                                            $config = $statusConfig[$link['status']] ?? $statusConfig['not_accessed'];
                                            ?>
                                            <div class="flex items-center space-x-2">
                                                <i class="<?php echo $config['icon']; ?> text-sm"></i>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $config['class']; ?>">
                                                    <?php echo $config['label']; ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo date('M j, Y', strtotime($link['created_at'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center space-x-2">
                                                <button onclick="copyToClipboard('http://<?php echo $_SERVER['HTTP_HOST']; ?>/form/<?php echo $link['unique_token']; ?>')"
                                                        class="text-blue-600 hover:text-blue-900" title="Copy link">
                                                    <i class="fas fa-copy"></i>
                                                </button>
                                                <a href="/form/<?php echo $link['unique_token']; ?>" target="_blank"
                                                   class="text-green-600 hover:text-green-900" title="Open form">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            </div>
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

<!-- Generate Link Modal -->
<div id="generateLinkModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Generate Customer Link</h3>
            
            <form method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <input type="hidden" name="action" value="generate_link">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Form *</label>
                    <select name="form_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Choose a form</option>
                        <?php foreach ($forms as $form): ?>
                            <?php if ($form['is_active']): ?>
                                <option value="<?php echo $form['id']; ?>"><?php echo htmlspecialchars($form['name']); ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Customer Name *</label>
                    <input type="text" name="customer_name" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter customer name">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Customer Email *</label>
                    <input type="email" name="customer_email" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="customer@email.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Order ID (Optional)</label>
                    <input type="text" name="order_id"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter order ID">
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="toggleGenerateLinkModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                        Generate Link
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleGenerateLinkModal() {
    const modal = document.getElementById('generateLinkModal');
    modal.classList.toggle('hidden');
}
</script>

<?php include 'includes/footer.php'; ?>