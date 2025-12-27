<?php
$pageTitle = 'Preview Form - Form Builder Pro';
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

include 'includes/header.php';
include 'admin/includes/sidebar.php';
?>

<div class="pl-64">
    <main class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex items-center justify-between bg-white shadow-sm rounded-lg p-4 mb-6">
                <div class="flex items-center space-x-4">
                    <a href="/admin/forms" class="p-2 rounded-md hover:bg-gray-100">
                        <i class="fas fa-arrow-left text-gray-600"></i>
                    </a>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-eye text-blue-600"></i>
                        <div>
                            <h1 class="text-lg font-medium text-gray-900">Form Preview</h1>
                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars($form['name']); ?></p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        Preview Mode
                    </span>
                    <a href="/admin/forms/edit?id=<?php echo $form['id']; ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Form
                    </a>
                </div>
            </div>

            <!-- Preview Notice -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Preview Mode</h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <p>This is how your form will appear to customers. Form submissions in preview mode will not be saved.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Preview -->
            <div class="border-2 border-dashed border-gray-300 rounded-lg">
                <div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl mx-auto">
                        <div class="bg-white shadow-xl rounded-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-8">
                                <h1 class="text-2xl font-bold text-white"><?php echo htmlspecialchars($form['name']); ?></h1>
                                <?php if ($form['description']): ?>
                                    <p class="mt-2 text-blue-100"><?php echo htmlspecialchars($form['description']); ?></p>
                                <?php endif; ?>
                                <p class="mt-2 text-blue-100">Welcome, Preview Customer</p>
                            </div>

                            <form class="px-6 py-8 space-y-6" onsubmit="return handlePreviewSubmit(event)">
                                <?php
                                // Sort fields by order
                                usort($form['fields'], function($a, $b) {
                                    return $a['field_order'] - $b['field_order'];
                                });
                                
                                foreach ($form['fields'] as $field):
                                    if ($field['type'] === 'hidden') continue;
                                ?>
                                    <div>
                                        <label for="<?php echo $field['name']; ?>" class="block text-sm font-medium text-gray-700 mb-2">
                                            <?php echo htmlspecialchars($field['label']); ?>
                                            <?php if ($field['is_required']): ?>
                                                <span class="text-red-500 ml-1">*</span>
                                            <?php endif; ?>
                                        </label>
                                        
                                        <?php
                                        $baseClasses = "w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500";
                                        
                                        switch ($field['type']):
                                            case 'text':
                                            case 'email':
                                            case 'number':
                                            case 'date':
                                        ?>
                                                <input type="<?php echo $field['type']; ?>" 
                                                       id="<?php echo $field['name']; ?>" 
                                                       name="<?php echo $field['name']; ?>"
                                                       placeholder="<?php echo htmlspecialchars($field['placeholder']); ?>"
                                                       <?php echo $field['is_required'] ? 'required' : ''; ?>
                                                       class="<?php echo $baseClasses; ?>">
                                        <?php
                                                break;
                                                
                                            case 'textarea':
                                        ?>
                                                <textarea id="<?php echo $field['name']; ?>" 
                                                          name="<?php echo $field['name']; ?>"
                                                          placeholder="<?php echo htmlspecialchars($field['placeholder']); ?>"
                                                          <?php echo $field['is_required'] ? 'required' : ''; ?>
                                                          rows="4"
                                                          class="<?php echo $baseClasses; ?>"></textarea>
                                        <?php
                                                break;
                                                
                                            case 'file':
                                        ?>
                                                <div class="relative">
                                                    <input type="file" 
                                                           id="<?php echo $field['name']; ?>" 
                                                           name="<?php echo $field['name']; ?>"
                                                           <?php echo $field['is_required'] ? 'required' : ''; ?>
                                                           class="hidden">
                                                    <label for="<?php echo $field['name']; ?>" 
                                                           class="flex items-center justify-center w-full px-3 py-2 border-2 border-dashed border-gray-300 rounded-md cursor-pointer hover:bg-gray-50">
                                                        <i class="fas fa-upload text-gray-400 mr-2"></i>
                                                        <span class="text-sm text-gray-600">
                                                            <?php echo $field['placeholder'] ?: 'Choose file'; ?>
                                                        </span>
                                                    </label>
                                                </div>
                                        <?php
                                                break;
                                                
                                            case 'select':
                                                $options = json_decode($field['options'], true) ?? [];
                                        ?>
                                                <select id="<?php echo $field['name']; ?>" 
                                                        name="<?php echo $field['name']; ?>"
                                                        <?php echo $field['is_required'] ? 'required' : ''; ?>
                                                        class="<?php echo $baseClasses; ?>">
                                                    <option value="">Select an option</option>
                                                    <?php foreach ($options as $option): ?>
                                                        <option value="<?php echo htmlspecialchars($option); ?>">
                                                            <?php echo htmlspecialchars($option); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                        <?php
                                                break;
                                                
                                            case 'checkbox':
                                                $options = json_decode($field['options'], true) ?? [];
                                        ?>
                                                <div class="space-y-2">
                                                    <?php foreach ($options as $option): ?>
                                                        <label class="flex items-center">
                                                            <input type="checkbox" 
                                                                   name="<?php echo $field['name']; ?>[]" 
                                                                   value="<?php echo htmlspecialchars($option); ?>"
                                                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                                            <span class="ml-2 text-sm text-gray-700"><?php echo htmlspecialchars($option); ?></span>
                                                        </label>
                                                    <?php endforeach; ?>
                                                </div>
                                        <?php
                                                break;
                                                
                                            case 'radio':
                                                $options = json_decode($field['options'], true) ?? [];
                                        ?>
                                                <div class="space-y-2">
                                                    <?php foreach ($options as $option): ?>
                                                        <label class="flex items-center">
                                                            <input type="radio" 
                                                                   name="<?php echo $field['name']; ?>" 
                                                                   value="<?php echo htmlspecialchars($option); ?>"
                                                                   class="border-gray-300 text-blue-600 focus:ring-blue-500">
                                                            <span class="ml-2 text-sm text-gray-700"><?php echo htmlspecialchars($option); ?></span>
                                                        </label>
                                                    <?php endforeach; ?>
                                                </div>
                                        <?php
                                                break;
                                        endswitch;
                                        ?>
                                    </div>
                                <?php endforeach; ?>

                                <!-- Hidden fields -->
                                <?php foreach ($form['fields'] as $field): ?>
                                    <?php if ($field['type'] === 'hidden'): ?>
                                        <input type="hidden" name="<?php echo $field['name']; ?>" value="<?php echo htmlspecialchars($field['default_value']); ?>">
                                    <?php endif; ?>
                                <?php endforeach; ?>

                                <div class="pt-6 border-t border-gray-200">
                                    <button type="submit" 
                                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                        Submit Form (Preview)
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
function handlePreviewSubmit(event) {
    event.preventDefault();
    alert('This is a preview - form data would be submitted in production.');
    return false;
}
</script>

<?php include 'includes/footer.php'; ?>