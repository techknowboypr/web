<?php
$pageTitle = 'Forms - Form Builder Pro';

// Handle form actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('CSRF token validation failed');
    }
    
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'delete':
            $formId = (int)($_POST['form_id'] ?? 0);
            if ($formId && deleteForm($formId)) {
                $success = 'Form deleted successfully';
            } else {
                $error = 'Failed to delete form';
            }
            break;
            
        case 'toggle_status':
            $formId = (int)($_POST['form_id'] ?? 0);
            $isActive = (bool)($_POST['is_active'] ?? false);
            if ($formId && updateForm($formId, '', '', $isActive)) {
                $success = 'Form status updated successfully';
            } else {
                $error = 'Failed to update form status';
            }
            break;
    }
}

$forms = getAllForms();
$searchTerm = sanitizeInput($_GET['search'] ?? '');

// Filter forms based on search
if ($searchTerm) {
    $forms = array_filter($forms, function($form) use ($searchTerm) {
        return stripos($form['name'], $searchTerm) !== false || 
               stripos($form['description'], $searchTerm) !== false;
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
                    <h1 class="text-2xl font-bold text-gray-900">Forms</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Create and manage your custom forms
                    </p>
                </div>
                <a href="/admin/forms/create" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i>
                    Create Form
                </a>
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

            <!-- Search -->
            <div class="mb-6">
                <form method="GET" class="flex gap-4">
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($searchTerm); ?>" 
                               placeholder="Search forms..." 
                               class="pl-10 pr-4 py-2 w-full border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                        Search
                    </button>
                </form>
            </div>

            <!-- Forms Grid -->
            <?php if (empty($forms)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-file-alt text-gray-400 text-5xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No forms found</h3>
                    <p class="text-sm text-gray-500 mb-6">
                        <?php echo $searchTerm ? 'Try adjusting your search terms.' : 'Get started by creating your first form.'; ?>
                    </p>
                    <?php if (!$searchTerm): ?>
                        <a href="/admin/forms/create" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>
                            Create Form
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($forms as $form): ?>
                        <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200 hover:shadow-md transition-shadow">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-3 h-3 rounded-full <?php echo $form['is_active'] ? 'bg-green-400' : 'bg-gray-400'; ?>"></div>
                                        <span class="text-xs font-medium text-gray-500">
                                            <?php echo $form['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </div>
                                </div>

                                <h3 class="text-lg font-medium text-gray-900 mb-2"><?php echo htmlspecialchars($form['name']); ?></h3>
                                <p class="text-sm text-gray-500 mb-4 line-clamp-2"><?php echo htmlspecialchars($form['description']); ?></p>

                                <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                                    <span><?php echo $form['field_count']; ?> fields</span>
                                    <span>Updated <?php echo date('M j, Y', strtotime($form['updated_at'])); ?></span>
                                </div>

                                <div class="flex items-center space-x-2">
                                    <a href="/admin/forms/edit?id=<?php echo $form['id']; ?>" 
                                       class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 shadow-sm text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        <i class="fas fa-edit mr-1"></i>
                                        Edit
                                    </a>
                                    <a href="/admin/forms/preview?id=<?php echo $form['id']; ?>" 
                                       class="inline-flex items-center justify-center px-3 py-2 border border-gray-300 shadow-sm text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form method="POST" class="inline" onsubmit="return confirmDelete('Are you sure you want to delete this form?')">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="form_id" value="<?php echo $form['id']; ?>">
                                        <button type="submit" class="inline-flex items-center justify-center px-3 py-2 border border-gray-300 shadow-sm text-xs font-medium rounded-md text-red-700 bg-white hover:bg-red-50">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>