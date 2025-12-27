<div class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg">
    <div class="flex h-16 items-center justify-center border-b border-gray-200">
        <h1 class="text-xl font-bold text-gray-900">Form Builder Pro</h1>
    </div>
    
    <nav class="mt-8 px-4">
        <ul class="space-y-2">
            <li>
                <a href="/admin/dashboard" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false || $_SERVER['REQUEST_URI'] === '/admin') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'; ?>">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="/admin/forms" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/forms') !== false ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'; ?>">
                    <i class="fas fa-file-alt mr-3"></i>
                    Forms
                </a>
            </li>
            <li>
                <a href="/admin/links" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/links') !== false ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'; ?>">
                    <i class="fas fa-link mr-3"></i>
                    Customer Links
                </a>
            </li>
            <li>
                <a href="/admin/responses" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/responses') !== false ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'; ?>">
                    <i class="fas fa-comments mr-3"></i>
                    Responses
                </a>
            </li>
            <li>
                <a href="/admin/customers" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/customers') !== false ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'; ?>">
                    <i class="fas fa-users mr-3"></i>
                    Customers
                </a>
            </li>
            <li>
                <a href="/admin/notifications" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/notifications') !== false ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'; ?>">
                    <i class="fas fa-bell mr-3"></i>
                    Notifications
                </a>
            </li>
        </ul>
    </nav>

    <div class="absolute bottom-4 left-4 right-4">
        <a href="/admin/logout" class="flex w-full items-center px-4 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="fas fa-sign-out-alt mr-3"></i>
            Sign Out
        </a>
    </div>
</div>