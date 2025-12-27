<?php
$pageTitle = 'Notifications - Form Builder Pro';

// Handle notification actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('CSRF token validation failed');
    }
    
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'create_template':
            $name = sanitizeInput($_POST['name'] ?? '');
            $type = sanitizeInput($_POST['type'] ?? '');
            $subject = sanitizeInput($_POST['subject'] ?? '');
            $body = sanitizeInput($_POST['body'] ?? '');
            $variables = isset($_POST['variables']) ? $_POST['variables'] : [];
            
            if ($name && $type && $subject && $body) {
                if (createNotificationTemplate($name, $type, $subject, $body, $variables)) {
                    $success = 'Notification template created successfully';
                } else {
                    $error = 'Failed to create notification template';
                }
            } else {
                $error = 'Please fill in all required fields';
            }
            break;
            
        case 'update_template':
            $templateId = (int)($_POST['template_id'] ?? 0);
            $name = sanitizeInput($_POST['name'] ?? '');
            $type = sanitizeInput($_POST['type'] ?? '');
            $subject = sanitizeInput($_POST['subject'] ?? '');
            $body = sanitizeInput($_POST['body'] ?? '');
            $variables = isset($_POST['variables']) ? $_POST['variables'] : [];
            
            if ($templateId && $name && $type && $subject && $body) {
                if (updateNotificationTemplate($templateId, $name, $type, $subject, $body, $variables)) {
                    $success = 'Notification template updated successfully';
                } else {
                    $error = 'Failed to update notification template';
                }
            } else {
                $error = 'Please fill in all required fields';
            }
            break;
            
        case 'delete_template':
            $templateId = (int)($_POST['template_id'] ?? 0);
            if ($templateId && deleteNotificationTemplate($templateId)) {
                $success = 'Notification template deleted successfully';
            } else {
                $error = 'Failed to delete notification template';
            }
            break;
    }
}

$templates = getAllNotificationTemplates();

include 'includes/header.php';
include 'admin/includes/sidebar.php';
?>

<div class="pl-64">
    <main class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Notification Templates</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Create and manage email templates for automated notifications
                    </p>
                </div>
                <button onclick="toggleCreateTemplateModal()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i>
                    Create Template
                </button>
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

            <!-- Templates Grid -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-8">
                <?php foreach ($templates as $template): ?>
                    <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-envelope text-blue-500 text-2xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-medium text-gray-900"><?php echo htmlspecialchars($template['name']); ?></h3>
                                        <p class="text-sm text-gray-500"><?php echo ucfirst(str_replace('_', ' ', $template['type'])); ?></p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button onclick="editTemplate(<?php echo $template['id']; ?>)" class="p-2 text-gray-400 hover:text-gray-600 rounded-md hover:bg-gray-100">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" class="inline" onsubmit="return confirmDelete('Are you sure you want to delete this template?')">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <input type="hidden" name="action" value="delete_template">
                                        <input type="hidden" name="template_id" value="<?php echo $template['id']; ?>">
                                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 rounded-md hover:bg-red-50">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div>
                                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</label>
                                    <p class="text-sm text-gray-900 mt-1"><?php echo htmlspecialchars($template['subject']); ?></p>
                                </div>
                                
                                <div>
                                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Body Preview</label>
                                    <p class="text-sm text-gray-700 mt-1 line-clamp-3"><?php echo nl2br(htmlspecialchars(substr($template['body'], 0, 150) . (strlen($template['body']) > 150 ? '...' : ''))); ?></p>
                                </div>

                                <?php if (!empty($template['variables'])): ?>
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Variables</label>
                                        <div class="flex flex-wrap gap-1 mt-1">
                                            <?php foreach ($template['variables'] as $variable): ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-blue-100 text-blue-800">
                                                    <?php echo htmlspecialchars($variable); ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($templates)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-bell text-gray-400 text-5xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No templates found</h3>
                    <p class="text-sm text-gray-500 mb-6">
                        Get started by creating your first notification template.
                    </p>
                    <button onclick="toggleCreateTemplateModal()" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        <i class="fas fa-plus mr-2"></i>
                        Create Template
                    </button>
                </div>
            <?php endif; ?>

            <!-- Email Settings -->
            <div class="bg-white shadow-sm rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Email Settings</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-900 mb-3">SMTP Configuration</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm text-gray-700">SMTP Host</label>
                                    <input type="text" placeholder="mail.yourdomain.com" class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-700">From Email</label>
                                    <input type="email" placeholder="noreply@yourdomain.com" class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-900 mb-3">Automation Settings</h4>
                            <div class="space-y-3">
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Send link notification immediately</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Send submission confirmation</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Auto-send status updates</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pt-4 border-t border-gray-200 mt-6">
                        <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            Save Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Create/Edit Template Modal -->
<div id="templateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="modalTitle" class="text-lg font-medium text-gray-900 mb-4">Create New Template</h3>
            
            <form id="templateForm" method="POST" class="space-y-6">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <input type="hidden" name="action" value="create_template" id="formAction">
                <input type="hidden" name="template_id" value="" id="templateId">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Template Name *</label>
                        <input type="text" name="name" id="templateName" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter template name">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Template Type *</label>
                        <select name="type" id="templateType" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="form_link_sent">Form Link Sent</option>
                            <option value="form_submitted">Form Submitted</option>
                            <option value="status_update">Status Update</option>
                            <option value="reminder">Reminder</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Subject *</label>
                    <input type="text" name="subject" id="templateSubject" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter email subject">
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Body *</label>
                        <textarea name="body" id="templateBody" required rows="12" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter email body content..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Available Variables</label>
                        <div class="space-y-2 max-h-80 overflow-y-auto">
                            <?php
                            $availableVariables = [
                                '{{customer_name}}',
                                '{{customer_email}}',
                                '{{form_name}}',
                                '{{form_link}}',
                                '{{order_id}}',
                                '{{order_status}}',
                                '{{company_name}}',
                                '{{current_date}}'
                            ];
                            foreach ($availableVariables as $variable):
                            ?>
                                <button type="button" onclick="insertVariable('<?php echo $variable; ?>')" class="w-full text-left px-3 py-2 text-sm bg-gray-50 hover:bg-gray-100 rounded-md border border-gray-200">
                                    <?php echo $variable; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Click any variable to insert it into the email body</p>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <button type="button" onclick="toggleCreateTemplateModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                        <span id="submitButtonText">Create Template</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleCreateTemplateModal() {
    const modal = document.getElementById('templateModal');
    modal.classList.toggle('hidden');
    
    if (!modal.classList.contains('hidden')) {
        // Reset form for create mode
        document.getElementById('modalTitle').textContent = 'Create New Template';
        document.getElementById('formAction').value = 'create_template';
        document.getElementById('submitButtonText').textContent = 'Create Template';
        document.getElementById('templateForm').reset();
        document.getElementById('templateId').value = '';
    }
}

function editTemplate(templateId) {
    // Load template data and populate form
    fetch(`/api/templates/${templateId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Template';
            document.getElementById('formAction').value = 'update_template';
            document.getElementById('submitButtonText').textContent = 'Update Template';
            document.getElementById('templateId').value = templateId;
            document.getElementById('templateName').value = data.name;
            document.getElementById('templateType').value = data.type;
            document.getElementById('templateSubject').value = data.subject;
            document.getElementById('templateBody').value = data.body;
            
            document.getElementById('templateModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error loading template:', error);
        });
}

function insertVariable(variable) {
    const textarea = document.getElementById('templateBody');
    const cursorPos = textarea.selectionStart;
    const textBefore = textarea.value.substring(0, cursorPos);
    const textAfter = textarea.value.substring(cursorPos);
    
    textarea.value = textBefore + variable + textAfter;
    textarea.focus();
    textarea.setSelectionRange(cursorPos + variable.length, cursorPos + variable.length);
}
</script>

<?php include 'includes/footer.php'; ?>