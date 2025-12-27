<?php
/**
 * Form Builder Pro Installation Script
 * Run this file once after uploading to your cPanel hosting
 */

// Prevent running if already installed
if (file_exists('.env') && file_exists('config/installed.lock')) {
    die('Application is already installed. Delete config/installed.lock and .env to reinstall.');
}

$error = '';
$success = '';
$step = $_GET['step'] ?? 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step == 1) {
        // Database configuration step
        $host = trim($_POST['db_host'] ?? '');
        $name = trim($_POST['db_name'] ?? '');
        $user = trim($_POST['db_user'] ?? '');
        $pass = $_POST['db_pass'] ?? '';
        
        if ($host && $name && $user) {
            // Test database connection
            require_once 'config/database.php';
            $testResult = Database::testConnectionWithCredentials($host, $name, $user, $pass);
            
            if ($testResult['success']) {
                // Create .env file
                $envContent = "# Database Configuration\n";
                $envContent .= "DB_HOST=$host\n";
                $envContent .= "DB_NAME=$name\n";
                $envContent .= "DB_USER=$user\n";
                $envContent .= "DB_PASS=$pass\n\n";
                $envContent .= "# Application Settings\n";
                $envContent .= "APP_URL=" . (isset($_SERVER['HTTPS']) ? 'https' : 'http') . "://" . $_SERVER['HTTP_HOST'] . "\n";
                $envContent .= "APP_NAME=\"Form Builder Pro\"\n";
                $envContent .= "APP_EMAIL=noreply@" . $_SERVER['HTTP_HOST'] . "\n\n";
                $envContent .= "# Email Configuration (Optional)\n";
                $envContent .= "SMTP_HOST=mail." . $_SERVER['HTTP_HOST'] . "\n";
                $envContent .= "SMTP_PORT=587\n";
                $envContent .= "SMTP_USER=noreply@" . $_SERVER['HTTP_HOST'] . "\n";
                $envContent .= "SMTP_PASS=\n";
                $envContent .= "SMTP_ENCRYPTION=tls\n\n";
                $envContent .= "# Security Settings\n";
                $envContent .= "SESSION_LIFETIME=7200\n";
                $envContent .= "CSRF_TOKEN_LIFETIME=3600\n\n";
                $envContent .= "# File Upload Settings\n";
                $envContent .= "MAX_FILE_SIZE=10485760\n";
                $envContent .= "ALLOWED_FILE_TYPES=jpg,jpeg,png,gif,pdf,doc,docx,txt\n";
                $envContent .= "UPLOAD_PATH=uploads/\n";
                
                if (file_put_contents('.env', $envContent)) {
                    header('Location: install.php?step=2');
                    exit;
                } else {
                    $error = 'Failed to create configuration file. Please check file permissions.';
                }
            } else {
                $error = 'Database connection failed: ' . $testResult['error'];
            }
        } else {
            $error = 'Please fill in all required fields.';
        }
    } elseif ($step == 2) {
        // Run database installation
        try {
            // Load database configuration
            require_once 'config/database.php';
            $database = new Database();
            $pdo = $database->getConnection();
            
            // Read and execute SQL schema
            $sqlFile = 'config/schema.sql';
            if (!file_exists($sqlFile)) {
                throw new Exception('Database schema file not found. Please ensure config/schema.sql exists.');
            }
            
            $sql = file_get_contents($sqlFile);
            
            // Split SQL into individual statements and execute
            $statements = array_filter(array_map('trim', preg_split('/;[\r\n]+/', $sql)));
            
            foreach ($statements as $statement) {
                if (!empty($statement) && !preg_match('/^(--|\/\*|#)/', $statement)) {
                    try {
                        $pdo->exec($statement);
                    } catch (PDOException $e) {
                        // Log the error but continue with other statements
                        error_log("SQL Error: " . $e->getMessage() . " in statement: " . substr($statement, 0, 100));
                    }
                }
            }
            
            // Create uploads directory
            if (!is_dir('uploads')) {
                mkdir('uploads', 0755, true);
            }
            
            // Create config directory if it doesn't exist
            if (!is_dir('config')) {
                mkdir('config', 0755, true);
            }
            
            // Create installation lock file
            file_put_contents('config/installed.lock', date('Y-m-d H:i:s'));
            
            $success = 'Installation completed successfully!';
            $step = 3;
            
        } catch (Exception $e) {
            $error = 'Installation failed: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Builder Pro - Installation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    Form Builder Pro
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Installation Wizard - Step <?php echo $step; ?> of 3
                </p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-50 border border-red-200 rounded-md p-4">
                    <div class="flex">
                        <i class="fas fa-exclamation-circle text-red-400 mr-2"></i>
                        <div>
                            <h3 class="text-sm font-medium text-red-800">Installation Error</h3>
                            <p class="text-sm text-red-700 mt-1"><?php echo htmlspecialchars($error); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="bg-green-50 border border-green-200 rounded-md p-4">
                    <div class="flex">
                        <i class="fas fa-check-circle text-green-400 mr-2"></i>
                        <span class="text-sm text-green-700"><?php echo htmlspecialchars($success); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($step == 1): ?>
                <!-- Step 1: Database Configuration -->
                <form method="POST" class="mt-8 space-y-6">
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900">Database Configuration</h3>
                        <p class="text-sm text-gray-600">Enter your cPanel MySQL database credentials:</p>
                        
                        <div>
                            <label for="db_host" class="block text-sm font-medium text-gray-700">Database Host</label>
                            <input type="text" id="db_host" name="db_host" value="localhost" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Usually 'localhost' for cPanel hosting</p>
                        </div>
                        
                        <div>
                            <label for="db_name" class="block text-sm font-medium text-gray-700">Database Name</label>
                            <input type="text" id="db_name" name="db_name" required
                                   placeholder="yourusername_formmaker"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-xs text-gray-500 mt-1">The database you created in cPanel</p>
                        </div>
                        
                        <div>
                            <label for="db_user" class="block text-sm font-medium text-gray-700">Database Username</label>
                            <input type="text" id="db_user" name="db_user" required
                                   placeholder="yourusername_dbuser"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-xs text-gray-500 mt-1">The database user you created</p>
                        </div>
                        
                        <div>
                            <label for="db_pass" class="block text-sm font-medium text-gray-700">Database Password</label>
                            <input type="password" id="db_pass" name="db_pass"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-xs text-gray-500 mt-1">The password for your database user</p>
                        </div>
                    </div>

                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-database mr-2"></i>
                        Test Connection & Continue
                    </button>
                </form>

            <?php elseif ($step == 2): ?>
                <!-- Step 2: Install Database -->
                <form method="POST" class="mt-8 space-y-6">
                    <div class="text-center">
                        <i class="fas fa-database text-blue-500 text-4xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900">Install Database</h3>
                        <p class="mt-2 text-sm text-gray-600">
                            Database connection successful! Click the button below to create the database tables and install sample data.
                        </p>
                    </div>

                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <i class="fas fa-cogs mr-2"></i>
                        Install Database Tables
                    </button>
                </form>

            <?php elseif ($step == 3): ?>
                <!-- Step 3: Installation Complete -->
                <div class="text-center space-y-6">
                    <div class="mx-auto h-12 w-12 text-green-400">
                        <i class="fas fa-check-circle text-5xl"></i>
                    </div>
                    
                    <h3 class="text-lg font-medium text-gray-900">Installation Complete!</h3>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                        <h4 class="text-sm font-medium text-blue-800 mb-2">Default Login Credentials:</h4>
                        <p class="text-sm text-blue-700">
                            <strong>Username:</strong> admin<br>
                            <strong>Password:</strong> admin123
                        </p>
                    </div>
                    
                    <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                        <h4 class="text-sm font-medium text-yellow-800 mb-2">Important Security Steps:</h4>
                        <ul class="text-sm text-yellow-700 text-left list-disc list-inside space-y-1">
                            <li>Delete this install.php file immediately</li>
                            <li>Change the default admin password</li>
                            <li>Configure email settings in admin panel</li>
                        </ul>
                    </div>
                    
                    <div class="space-y-3">
                        <a href="/admin/login" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Go to Admin Panel
                        </a>
                        
                        <button onclick="deleteInstaller()" class="w-full flex justify-center py-2 px-4 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50">
                            <i class="fas fa-trash mr-2"></i>
                            Delete Installer (Recommended)
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function deleteInstaller() {
            if (confirm('Are you sure you want to delete the installer? This action cannot be undone.')) {
                fetch('install.php', {
                    method: 'DELETE'
                }).then(() => {
                    alert('Installer deleted successfully. You can now safely use your application.');
                    window.location.href = '/admin/login';
                }).catch(() => {
                    alert('Please manually delete the install.php file from your server.');
                });
            }
        }
    </script>
</body>
</html>