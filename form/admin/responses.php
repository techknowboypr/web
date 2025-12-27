<?php
$pageTitle = 'Form Responses - Form Builder Pro';

// Handle response actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('CSRF token validation failed');
    }
    
    $action = $_POST['action'] ?? '';
    
    if ($action === 'delete_response') {
        $responseId = (int)($_POST['response_id'] ?? 0);
        if ($responseId && deleteFormResponse($responseId)) {
            $success = 'Response deleted successfully';
        } else {
            $error = 'Failed to delete response';
        }
    }
}

$responses = getAllFormResponses();
$searchTerm = sanitizeInput($_GET['search'] ?? '');
$formFilter = sanitizeInput($_GET['form'] ?? 'all');

// Filter responses
if ($searchTerm || $formFilter !== 'all') {
    $responses = array_filter($responses, function($response) use ($searchTerm, $formFilter) {
        $matchesSearch = empty($searchTerm) || 
                        stripos($response['customer_name'], $searchTerm) !== false ||
                        stripos($response['customer_email'], $searchTerm) !== false;
        
        $matchesForm = $formFilter === 'all' || $response['form_id'] == $formFilter;
        
        return $matchesSearch && $matchesForm;
    });
}

$forms = getAllForms();

include 'includes/header.php';
include 'admin/includes/sidebar.php';
?>

<div class="pl-64">
    <main class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Form Responses</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        View and manage all form submissions
                    </p>
                </div>
                <button onclick="exportResponses()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700">
                    <i class="fas fa-download mr-2"></i>
                    Export CSV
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

            <!-- Search and Filters -->
            <div class="flex flex-col sm:flex-row gap-4 mb-6">
                <form method="GET" class="flex flex-1 gap-4">
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($searchTerm); ?>"
                               placeholder="Search by customer name or email..."
                               class="pl-10 pr-4 py-2 w-full border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <select name="form" onchange="this.form.submit()"
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all" <?php echo $formFilter === 'all' ? 'selected' : ''; ?>>All Forms</option>
                        <?php foreach ($forms as $form): ?>
                            <option value="<?php echo $form['id']; ?>" <?php echo $formFilter == $form['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($form['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                        Search
                    </button>
                </form>
            </div>

            <!-- Responses Table -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Form</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($responses)): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <i class="fas fa-comments text-gray-400 text-3xl mb-2"></i>
                                        <h3 class="text-sm font-medium text-gray-900">No responses found</h3>
                                        <p class="text-sm text-gray-500">
                                            <?php echo $searchTerm || $formFilter !== 'all' 
                                                ? 'Try adjusting your search or filter criteria.' 
                                                : 'Form responses will appear here once customers submit forms.'; ?>
                                        </p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($responses as $response): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($response['customer_name']); ?></div>
                                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($response['customer_email']); ?></div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900"><?php echo htmlspecialchars($response['form_name']); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo date('M j, Y g:i A', strtotime($response['submitted_at'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center space-x-2">
                                                <button onclick="viewResponse(<?php echo $response['id']; ?>)" 
                                                        class="text-blue-600 hover:text-blue-900">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <form method="POST" class="inline" onsubmit="return confirmDelete('Are you sure you want to delete this response?')">
                                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                    <input type="hidden" name="action" value="delete_response">
                                                    <input type="hidden" name="response_id" value="<?php echo $response['id']; ?>">
                                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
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

<!-- Response Detail Modal -->
<div id="responseModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Response Details</h3>
                <button onclick="closeResponseModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="responseContent">
                <!-- Response details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function viewResponse(responseId) {
    // Load response details via AJAX
    fetch(`/api/responses/${responseId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('responseContent').innerHTML = formatResponseData(data);
            document.getElementById('responseModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error loading response:', error);
        });
}

function closeResponseModal() {
    document.getElementById('responseModal').classList.add('hidden');
}

function formatResponseData(data) {
    let html = '<div class="space-y-4">';
    
    // Customer info
    html += '<div class="bg-gray-50 p-4 rounded-md">';
    html += '<h4 class="text-sm font-medium text-gray-900 mb-2">Customer Information</h4>';
    html += `<p><strong>Name:</strong> ${data.customer_name}</p>`;
    html += `<p><strong>Email:</strong> ${data.customer_email}</p>`;
    html += `<p><strong>Submitted:</strong> ${new Date(data.submitted_at).toLocaleString()}</p>`;
    html += '</div>';
    
    // Form responses
    html += '<div>';
    html += '<h4 class="text-sm font-medium text-gray-900 mb-3">Form Responses</h4>';
    
    const responses = JSON.parse(data.responses);
    for (const [field, value] of Object.entries(responses)) {
        html += '<div class="border-b border-gray-200 pb-2 mb-2">';
        html += `<div class="text-sm font-medium text-gray-700">${field}</div>`;
        html += `<div class="text-sm text-gray-900">${Array.isArray(value) ? value.join(', ') : value}</div>`;
        html += '</div>';
    }
    
    html += '</div>';
    html += '</div>';
    
    return html;
}

function exportResponses() {
    window.location.href = '/api/export/responses?format=csv';
}
</script>

<?php include 'includes/footer.php'; ?>