<?php
$pageTitle = 'Edit Form - Form Builder Pro';
$formId = (int)($_GET['id'] ?? 0);

if (!$formId) {
    header('Location: /admin/forms');
    exit();
}

$form = getForm($formId);
if (!$form) {
    header('Location: /admin/forms');
    exit();
}

// Handle form updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('CSRF token validation failed');
    }
    
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'update_form':
            $name = sanitizeInput($_POST['name'] ?? '');
            $description = sanitizeInput($_POST['description'] ?? '');
            $isActive = isset($_POST['is_active']);
            
            if ($name && updateForm($formId, $name, $description, $isActive)) {
                $success = 'Form updated successfully';
                $form = getForm($formId); // Refresh form data
            } else {
                $error = 'Failed to update form';
            }
            break;
            
        case 'add_field':
            $fieldData = [
                'name' => sanitizeInput($_POST['field_name'] ?? ''),
                'label' => sanitizeInput($_POST['field_label'] ?? ''),
                'type' => sanitizeInput($_POST['field_type'] ?? ''),
                'placeholder' => sanitizeInput($_POST['field_placeholder'] ?? ''),
                'default_value' => sanitizeInput($_POST['field_default'] ?? ''),
                'required' => isset($_POST['field_required']),
                'options' => isset($_POST['field_options']) ? array_filter(array_map('trim', explode("\n", $_POST['field_options']))) : [],
                'order' => count($form['fields']) + 1
            ];
            
            if ($fieldData['name'] && $fieldData['label'] && addFormField($formId, $fieldData)) {
                $success = 'Field added successfully';
                $form = getForm($formId); // Refresh form data
            } else {
                $error = 'Failed to add field';
            }
            break;
            
        case 'delete_field':
            $fieldId = (int)($_POST['field_id'] ?? 0);
            if ($fieldId && deleteFormField($fieldId)) {
                $success = 'Field deleted successfully';
                $form = getForm($formId); // Refresh form data
            } else {
                $error = 'Failed to delete field';
            }
            break;
    }
}

include 'includes/header.php';
include 'admin/includes/sidebar.php';
?>

<div class="pl-64">
    <main class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-4">
                    <a href="/admin/forms" class="p-2 rounded-md hover:bg-gray-100">
                        <i class="fas fa-arrow-left text-gray-600"></i>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Edit Form</h1>
                        <p class="mt-1 text-sm text-gray-500">
                            Modify form settings and manage fields
                        </p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="/admin/forms/preview?id=<?php echo $form['id']; ?>" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-eye mr-2"></i>
                        Preview
                    </a>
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

            <!-- Form Settings -->
            <div class="bg-white shadow-sm rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Form Settings</h3>
                </div>
                <div class="p-6">
                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" name="action" value="update_form">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Form Name
                                </label>
                                <input type="text" id="name" name="name" required
                                       value="<?php echo htmlspecialchars($form['name']); ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="flex items-center pt-7">
                                    <input type="checkbox" name="is_active" <?php echo $form['is_active'] ? 'checked' : ''; ?>
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Form is active</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                Description
                            </label>
                            <textarea id="description" name="description" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($form['description']); ?></textarea>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                                <i class="fas fa-save mr-2"></i>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Form Builder -->
            <div class="bg-white shadow-sm rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Form Fields</h3>
                        <button onclick="toggleAddFieldModal()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>
                            Add Field
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <!-- Existing Fields -->
                    <div class="space-y-4">
                        <?php if (empty($form['fields'])): ?>
                            <div class="text-center py-8">
                                <i class="fas fa-plus-circle text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-500">No fields added yet. Click "Add Field" to get started.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($form['fields'] as $field): ?>
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <i class="fas fa-grip-vertical text-gray-400"></i>
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($field['label']); ?></h4>
                                                <p class="text-xs text-gray-500">
                                                    <?php echo $field['type']; ?> • <?php echo $field['name']; ?> 
                                                    <?php echo $field['is_required'] ? '• Required' : ''; ?>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <form method="POST" class="inline" onsubmit="return confirmDelete('Are you sure you want to delete this field?')">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <input type="hidden" name="action" value="delete_field">
                                                <input type="hidden" name="field_id" value="<?php echo $field['id']; ?>">
                                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 rounded-md hover:bg-red-50">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Field Modal -->
<div id="addFieldModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Field</h3>
            
            <form method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <input type="hidden" name="action" value="add_field">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Field Type</label>
                        <select name="field_type" required onchange="toggleFieldOptions(this.value)"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="text">Text Input</option>
                            <option value="textarea">Text Area</option>
                            <option value="number">Number</option>
                            <option value="email">Email</option>
                            <option value="date">Date</option>
                            <option value="file">File Upload</option>
                            <option value="select">Dropdown</option>
                            <option value="checkbox">Checkbox</option>
                            <option value="radio">Radio Buttons</option>
                            <option value="hidden">Hidden Field</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Field Label *</label>
                        <input type="text" name="field_label" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Enter field label">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Field Name *</label>
                        <input type="text" name="field_name" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="field_name">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Placeholder</label>
                        <input type="text" name="field_placeholder"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Enter placeholder text">
                    </div>
                </div>

                <div id="fieldOptionsContainer" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Options (one per line)</label>
                    <textarea name="field_options" rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Option 1&#10;Option 2&#10;Option 3"></textarea>
                </div>

                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="field_required"
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Required field</span>
                    </label>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="toggleAddFieldModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                        Add Field
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleAddFieldModal() {
    const modal = document.getElementById('addFieldModal');
    modal.classList.toggle('hidden');
}

function toggleFieldOptions(fieldType) {
    const container = document.getElementById('fieldOptionsContainer');
    const needsOptions = ['select', 'checkbox', 'radio'].includes(fieldType);
    
    if (needsOptions) {
        container.classList.remove('hidden');
    } else {
        container.classList.add('hidden');
    }
}
</script>

<?php include 'includes/footer.php'; ?>