<?php
$pageTitle = 'Customer Form';

if (!isset($token)) {
    http_response_code(404);
    include 'includes/404.php';
    exit();
}

$linkData = getCustomerLinkByToken($token);

if (!$linkData) {
    $error = 'Invalid or expired form link';
} else {
    // Mark as accessed if not already
    if ($linkData['status'] === 'not_accessed') {
        updateLinkStatus($token, 'accessed');
    }
    
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            die('CSRF token validation failed');
        }
        
        $responses = sanitizeArray($_POST);
        unset($responses['csrf_token']); // Remove CSRF token from responses
        
        // Validate form data
        $validationErrors = validateFormSubmission($linkData['fields'], $responses);
        
        if (empty($validationErrors)) {
            $responseId = submitFormResponse($token, $responses);
            if ($responseId) {
                $submitted = true;
            } else {
                $error = 'Failed to submit form. Please try again.';
            }
        } else {
            $errors = $validationErrors;
        }
    }
}

include 'includes/header.php';
?>

<?php if (isset($error)): ?>
    <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-white shadow-lg rounded-lg p-8 text-center">
            <i class="fas fa-exclamation-triangle text-red-400 text-5xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Access Denied</h3>
            <p class="text-sm text-gray-500 mb-6"><?php echo htmlspecialchars($error); ?></p>
        </div>
    </div>
<?php elseif (isset($submitted)): ?>
    <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-white shadow-lg rounded-lg p-8 text-center">
            <i class="fas fa-check-circle text-green-400 text-5xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Form Submitted Successfully!</h3>
            <p class="text-sm text-gray-500 mb-6">
                Thank you for your submission. We have received your information and will be in touch soon.
            </p>
            <div class="text-xs text-gray-400">
                Submitted on <?php echo date('F j, Y \a\t g:i A'); ?>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white shadow-xl rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-8">
                    <h1 class="text-2xl font-bold text-white"><?php echo htmlspecialchars($linkData['name']); ?></h1>
                    <?php if ($linkData['description']): ?>
                        <p class="mt-2 text-blue-100"><?php echo htmlspecialchars($linkData['description']); ?></p>
                    <?php endif; ?>
                    <p class="mt-2 text-blue-100">Welcome, <?php echo htmlspecialchars($linkData['customer_name']); ?></p>
                </div>

                <form method="POST" enctype="multipart/form-data" class="px-6 py-8 space-y-6" onsubmit="return validateForm(this)">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <?php if (isset($errors) && !empty($errors)): ?>
                        <div class="bg-red-50 border border-red-200 rounded-md p-4">
                            <div class="flex">
                                <i class="fas fa-exclamation-circle text-red-400 mr-2"></i>
                                <div>
                                    <h3 class="text-sm font-medium text-red-800">Please correct the following errors:</h3>
                                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?php echo htmlspecialchars($error); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    // Sort fields by order
                    usort($linkData['fields'], function($a, $b) {
                        return $a['field_order'] - $b['field_order'];
                    });
                    
                    foreach ($linkData['fields'] as $field):
                        if ($field['type'] === 'hidden') continue;
                        
                        $value = $_POST[$field['name']] ?? $field['default_value'] ?? '';
                        $hasError = isset($errors) && in_array($field['label'] . ' is required', $errors);
                    ?>
                        <div>
                            <label for="<?php echo $field['name']; ?>" class="block text-sm font-medium text-gray-700 mb-2">
                                <?php echo htmlspecialchars($field['label']); ?>
                                <?php if ($field['is_required']): ?>
                                    <span class="text-red-500 ml-1">*</span>
                                <?php endif; ?>
                            </label>
                            
                            <?php
                            $baseClasses = "w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500";
                            $inputClasses = $hasError ? $baseClasses . " border-red-300 focus:ring-red-500" : $baseClasses . " border-gray-300";
                            
                            switch ($field['type']):
                                case 'text':
                                case 'email':
                                case 'number':
                                case 'date':
                            ?>
                                    <input type="<?php echo $field['type']; ?>" 
                                           id="<?php echo $field['name']; ?>" 
                                           name="<?php echo $field['name']; ?>"
                                           value="<?php echo htmlspecialchars($value); ?>"
                                           placeholder="<?php echo htmlspecialchars($field['placeholder']); ?>"
                                           <?php echo $field['is_required'] ? 'required' : ''; ?>
                                           class="<?php echo $inputClasses; ?>">
                            <?php
                                    break;
                                    
                                case 'textarea':
                            ?>
                                    <textarea id="<?php echo $field['name']; ?>" 
                                              name="<?php echo $field['name']; ?>"
                                              placeholder="<?php echo htmlspecialchars($field['placeholder']); ?>"
                                              <?php echo $field['is_required'] ? 'required' : ''; ?>
                                              rows="4"
                                              class="<?php echo $inputClasses; ?>"><?php echo htmlspecialchars($value); ?></textarea>
                            <?php
                                    break;
                                    
                                case 'file':
                            ?>
                                    <div class="relative">
                                        <input type="file" 
                                               id="<?php echo $field['name']; ?>" 
                                               name="<?php echo $field['name']; ?>"
                                               <?php echo $field['is_required'] ? 'required' : ''; ?>
                                               class="hidden"
                                               onchange="handleFilePreview(this)">
                                        <label for="<?php echo $field['name']; ?>" 
                                               class="flex items-center justify-center w-full px-3 py-2 border-2 border-dashed border-gray-300 rounded-md cursor-pointer hover:bg-gray-50">
                                            <i class="fas fa-upload text-gray-400 mr-2"></i>
                                            <span class="text-sm text-gray-600 file-preview">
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
                                            class="<?php echo $inputClasses; ?>">
                                        <option value="">Select an option</option>
                                        <?php foreach ($options as $option): ?>
                                            <option value="<?php echo htmlspecialchars($option); ?>" 
                                                    <?php echo $value === $option ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($option); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                            <?php
                                    break;
                                    
                                case 'checkbox':
                                    $options = json_decode($field['options'], true) ?? [];
                                    $selectedValues = is_array($value) ? $value : [];
                            ?>
                                    <div class="space-y-2">
                                        <?php foreach ($options as $option): ?>
                                            <label class="flex items-center">
                                                <input type="checkbox" 
                                                       name="<?php echo $field['name']; ?>[]" 
                                                       value="<?php echo htmlspecialchars($option); ?>"
                                                       <?php echo in_array($option, $selectedValues) ? 'checked' : ''; ?>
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
                                                       <?php echo $value === $option ? 'checked' : ''; ?>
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
                    <?php foreach ($linkData['fields'] as $field): ?>
                        <?php if ($field['type'] === 'hidden'): ?>
                            <input type="hidden" name="<?php echo $field['name']; ?>" value="<?php echo htmlspecialchars($field['default_value']); ?>">
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <div class="pt-6 border-t border-gray-200">
                        <button type="submit" 
                                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Submit Form
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>