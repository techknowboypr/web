<?php
$pageTitle = 'Dashboard - Form Builder Pro';
$stats = getDashboardStats();

include 'includes/header.php';
include 'admin/includes/sidebar.php';
?>

<div class="pl-64">
    <main class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Welcome back! Here's what's happening with your forms.
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-blue-500 p-3 rounded-md">
                                    <i class="fas fa-file-alt text-white text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Forms</dt>
                                    <dd class="text-2xl font-semibold text-gray-900"><?php echo $stats['total_forms']; ?></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-green-500 p-3 rounded-md">
                                    <i class="fas fa-link text-white text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Active Links</dt>
                                    <dd class="text-2xl font-semibold text-gray-900"><?php echo $stats['active_links']; ?></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-purple-500 p-3 rounded-md">
                                    <i class="fas fa-comments text-white text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Responses</dt>
                                    <dd class="text-2xl font-semibold text-gray-900"><?php echo $stats['total_responses']; ?></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-orange-500 p-3 rounded-md">
                                    <i class="fas fa-users text-white text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Customers</dt>
                                    <dd class="text-2xl font-semibold text-gray-900"><?php echo $stats['total_customers']; ?></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white shadow-sm rounded-lg mb-8">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <a href="/admin/forms/create" class="flex items-center justify-center px-4 py-3 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-file-alt text-blue-500 mr-2"></i>
                            Create New Form
                        </a>
                        <a href="/admin/links" class="flex items-center justify-center px-4 py-3 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-link text-green-500 mr-2"></i>
                            Generate Link
                        </a>
                        <a href="/admin/responses" class="flex items-center justify-center px-4 py-3 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-comments text-purple-500 mr-2"></i>
                            View Responses
                        </a>
                        <a href="/admin/customers" class="flex items-center justify-center px-4 py-3 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-users text-orange-500 mr-2"></i>
                            Manage Customers
                        </a>
                    </div>
                </div>
            </div>

            <!-- Link Status Overview -->
            <div class="bg-white shadow-sm rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Link Status Overview</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <?php
                        $statusLabels = [
                            'not_accessed' => ['label' => 'Not Accessed', 'color' => 'bg-gray-400'],
                            'accessed' => ['label' => 'Accessed', 'color' => 'bg-yellow-400'],
                            'submitted' => ['label' => 'Submitted', 'color' => 'bg-green-400']
                        ];
                        
                        foreach ($statusLabels as $status => $config):
                            $count = $stats['link_status'][$status] ?? 0;
                        ?>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-3 h-3 rounded-full <?php echo $config['color']; ?>"></div>
                                    <span class="text-sm font-medium text-gray-700"><?php echo $config['label']; ?></span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900"><?php echo $count; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>