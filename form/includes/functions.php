<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Authentication functions
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: /admin/login');
        exit();
    }
}

function login($username, $password) {
    global $db;
    
    if (!$db) {
        return false;
    }
    
    try {
        $stmt = $db->prepare("SELECT id, username, password_hash FROM admin_users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            
            // Update last login
            $updateStmt = $db->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
            $updateStmt->execute([$user['id']]);
            
            return true;
        }
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
    }
    
    return false;
}

function logout() {
    session_destroy();
    header('Location: /admin/login');
    exit();
}

// CSRF Protection
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Input sanitization
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function sanitizeArray($array) {
    $sanitized = [];
    foreach ($array as $key => $value) {
        if (is_array($value)) {
            $sanitized[$key] = sanitizeArray($value);
        } else {
            $sanitized[$key] = sanitizeInput($value);
        }
    }
    return $sanitized;
}

// Form functions
function createForm($name, $description, $isActive = true) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("INSERT INTO forms (name, description, is_active) VALUES (?, ?, ?)");
        $stmt->execute([$name, $description, $isActive]);
        return $db->lastInsertId();
    } catch (PDOException $e) {
        error_log("Create form error: " . $e->getMessage());
        return false;
    }
}

function getForm($id) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("SELECT * FROM forms WHERE id = ?");
        $stmt->execute([$id]);
        $form = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($form) {
            $form['fields'] = getFormFields($id);
        }
        
        return $form;
    } catch (PDOException $e) {
        error_log("Get form error: " . $e->getMessage());
        return false;
    }
}

function getAllForms() {
    global $db;
    
    if (!$db) return [];
    
    try {
        $stmt = $db->query("SELECT f.*, COUNT(fl.id) as field_count FROM forms f 
                           LEFT JOIN form_fields fl ON f.id = fl.form_id 
                           GROUP BY f.id ORDER BY f.updated_at DESC");
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Get all forms error: " . $e->getMessage());
        return [];
    }
}

function updateForm($id, $name, $description, $isActive) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("UPDATE forms SET name = ?, description = ?, is_active = ?, updated_at = NOW() WHERE id = ?");
        return $stmt->execute([$name, $description, $isActive, $id]);
    } catch (PDOException $e) {
        error_log("Update form error: " . $e->getMessage());
        return false;
    }
}

function deleteForm($id) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("DELETE FROM forms WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Delete form error: " . $e->getMessage());
        return false;
    }
}

// Form field functions
function addFormField($formId, $fieldData) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("INSERT INTO form_fields (form_id, name, label, type, placeholder, default_value, is_required, validation_rules, options, field_order) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        return $stmt->execute([
            $formId,
            $fieldData['name'],
            $fieldData['label'],
            $fieldData['type'],
            $fieldData['placeholder'] ?? null,
            $fieldData['default_value'] ?? null,
            $fieldData['required'] ?? false,
            json_encode($fieldData['validation'] ?? []),
            json_encode($fieldData['options'] ?? []),
            $fieldData['order'] ?? 0
        ]);
    } catch (PDOException $e) {
        error_log("Add form field error: " . $e->getMessage());
        return false;
    }
}

function getFormFields($formId) {
    global $db;
    
    if (!$db) return [];
    
    try {
        $stmt = $db->prepare("SELECT * FROM form_fields WHERE form_id = ? ORDER BY field_order ASC");
        $stmt->execute([$formId]);
        $fields = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Decode JSON fields
        foreach ($fields as &$field) {
            $field['validation_rules'] = json_decode($field['validation_rules'], true) ?? [];
            $field['options'] = json_decode($field['options'], true) ?? [];
        }
        
        return $fields;
    } catch (PDOException $e) {
        error_log("Get form fields error: " . $e->getMessage());
        return [];
    }
}

function deleteFormField($fieldId) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("DELETE FROM form_fields WHERE id = ?");
        return $stmt->execute([$fieldId]);
    } catch (PDOException $e) {
        error_log("Delete form field error: " . $e->getMessage());
        return false;
    }
}

// Customer functions
function createCustomer($name, $email, $orderId = null) {
    global $db;
    
    if (!$db) return false;
    
    try {
        // Check if customer already exists
        $stmt = $db->prepare("SELECT id FROM customers WHERE email = ?");
        $stmt->execute([$email]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existing) {
            // Update existing customer
            $stmt = $db->prepare("UPDATE customers SET name = ?, order_id = ?, updated_at = NOW() WHERE email = ?");
            $stmt->execute([$name, $orderId, $email]);
            return $existing['id'];
        } else {
            // Create new customer
            $stmt = $db->prepare("INSERT INTO customers (name, email, order_id) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $orderId]);
            return $db->lastInsertId();
        }
    } catch (PDOException $e) {
        error_log("Create customer error: " . $e->getMessage());
        return false;
    }
}

function getAllCustomers() {
    global $db;
    
    if (!$db) return [];
    
    try {
        $stmt = $db->query("SELECT * FROM customers ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Get all customers error: " . $e->getMessage());
        return [];
    }
}

function updateCustomerStatus($customerId, $status) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("UPDATE customers SET status = ?, updated_at = NOW() WHERE id = ?");
        return $stmt->execute([$status, $customerId]);
    } catch (PDOException $e) {
        error_log("Update customer status error: " . $e->getMessage());
        return false;
    }
}

// Customer link functions
function generateCustomerLink($formId, $customerName, $customerEmail, $orderId = null) {
    global $db;
    
    if (!$db) return false;
    
    try {
        // Create or get customer
        $customerId = createCustomer($customerName, $customerEmail, $orderId);
        if (!$customerId) return false;
        
        // Generate unique token
        $token = bin2hex(random_bytes(32));
        
        // Create customer link
        $stmt = $db->prepare("INSERT INTO customer_links (form_id, customer_id, unique_token) VALUES (?, ?, ?)");
        $stmt->execute([$formId, $customerId, $token]);
        
        return $token;
    } catch (PDOException $e) {
        error_log("Generate customer link error: " . $e->getMessage());
        return false;
    }
}

function getCustomerLinkByToken($token) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("
            SELECT cl.*, f.*, c.name as customer_name, c.email as customer_email, c.order_id
            FROM customer_links cl
            JOIN forms f ON cl.form_id = f.id
            JOIN customers c ON cl.customer_id = c.id
            WHERE cl.unique_token = ? AND f.is_active = 1
        ");
        $stmt->execute([$token]);
        $link = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($link) {
            $link['fields'] = getFormFields($link['form_id']);
        }
        
        return $link;
    } catch (PDOException $e) {
        error_log("Get customer link error: " . $e->getMessage());
        return false;
    }
}

function updateLinkStatus($token, $status) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $updateField = '';
        switch ($status) {
            case 'accessed':
                $updateField = ', accessed_at = NOW()';
                break;
            case 'submitted':
                $updateField = ', submitted_at = NOW()';
                break;
        }
        
        $stmt = $db->prepare("UPDATE customer_links SET status = ? $updateField WHERE unique_token = ?");
        return $stmt->execute([$status, $token]);
    } catch (PDOException $e) {
        error_log("Update link status error: " . $e->getMessage());
        return false;
    }
}

function getAllCustomerLinks() {
    global $db;
    
    if (!$db) return [];
    
    try {
        $stmt = $db->query("
            SELECT cl.*, f.name as form_name, c.name as customer_name, c.email as customer_email, c.order_id
            FROM customer_links cl
            JOIN forms f ON cl.form_id = f.id
            JOIN customers c ON cl.customer_id = c.id
            ORDER BY cl.created_at DESC
        ");
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Get all customer links error: " . $e->getMessage());
        return [];
    }
}

// Form response functions
function submitFormResponse($token, $responses) {
    global $db;
    
    if (!$db) return false;
    
    $link = getCustomerLinkByToken($token);
    if (!$link) {
        return false;
    }
    
    try {
        // Start transaction
        $db->beginTransaction();
        
        // Insert form response
        $stmt = $db->prepare("INSERT INTO form_responses (form_id, customer_link_id, customer_id, responses, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $link['form_id'],
            $link['id'],
            $link['customer_id'],
            json_encode($responses),
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
        
        $responseId = $db->lastInsertId();
        
        // Update link status
        updateLinkStatus($token, 'submitted');
        
        // Handle file uploads
        handleFileUploads($responseId, $responses, $link['fields']);
        
        $db->commit();
        return $responseId;
        
    } catch (Exception $e) {
        $db->rollback();
        error_log("Submit form response error: " . $e->getMessage());
        return false;
    }
}

function getAllFormResponses() {
    global $db;
    
    if (!$db) return [];
    
    try {
        $stmt = $db->query("
            SELECT fr.*, f.name as form_name, c.name as customer_name, c.email as customer_email
            FROM form_responses fr
            JOIN forms f ON fr.form_id = f.id
            JOIN customers c ON fr.customer_id = c.id
            ORDER BY fr.submitted_at DESC
        ");
        
        $responses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Decode JSON responses
        foreach ($responses as &$response) {
            $response['responses'] = json_decode($response['responses'], true);
        }
        
        return $responses;
    } catch (PDOException $e) {
        error_log("Get all form responses error: " . $e->getMessage());
        return [];
    }
}

function deleteFormResponse($responseId) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("DELETE FROM form_responses WHERE id = ?");
        return $stmt->execute([$responseId]);
    } catch (PDOException $e) {
        error_log("Delete form response error: " . $e->getMessage());
        return false;
    }
}

// File upload functions
function handleFileUploads($responseId, $responses, $fields) {
    global $db;
    
    if (!$db) return false;
    
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    foreach ($fields as $field) {
        if ($field['type'] === 'file' && isset($_FILES[$field['name']])) {
            $file = $_FILES[$field['name']];
            
            if ($file['error'] === UPLOAD_ERR_OK) {
                $originalName = $file['name'];
                $storedName = uniqid() . '_' . $originalName;
                $filePath = $uploadDir . $storedName;
                
                if (move_uploaded_file($file['tmp_name'], $filePath)) {
                    try {
                        $stmt = $db->prepare("INSERT INTO file_uploads (form_response_id, field_name, original_filename, stored_filename, file_path, file_size, mime_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
                        $stmt->execute([
                            $responseId,
                            $field['name'],
                            $originalName,
                            $storedName,
                            $filePath,
                            $file['size'],
                            $file['type']
                        ]);
                    } catch (PDOException $e) {
                        error_log("File upload database error: " . $e->getMessage());
                    }
                }
            }
        }
    }
}

// Notification functions
function createNotificationTemplate($name, $type, $subject, $body, $variables = []) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("INSERT INTO notification_templates (name, type, subject, body, variables) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$name, $type, $subject, $body, json_encode($variables)]);
    } catch (PDOException $e) {
        error_log("Create notification template error: " . $e->getMessage());
        return false;
    }
}

function getAllNotificationTemplates() {
    global $db;
    
    if (!$db) return [];
    
    try {
        $stmt = $db->query("SELECT * FROM notification_templates ORDER BY created_at DESC");
        $templates = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($templates as &$template) {
            $template['variables'] = json_decode($template['variables'], true) ?? [];
        }
        
        return $templates;
    } catch (PDOException $e) {
        error_log("Get all notification templates error: " . $e->getMessage());
        return [];
    }
}

function updateNotificationTemplate($id, $name, $type, $subject, $body, $variables = []) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("UPDATE notification_templates SET name = ?, type = ?, subject = ?, body = ?, variables = ?, updated_at = NOW() WHERE id = ?");
        return $stmt->execute([$name, $type, $subject, $body, json_encode($variables), $id]);
    } catch (PDOException $e) {
        error_log("Update notification template error: " . $e->getMessage());
        return false;
    }
}

function deleteNotificationTemplate($id) {
    global $db;
    
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("DELETE FROM notification_templates WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Delete notification template error: " . $e->getMessage());
        return false;
    }
}

// Dashboard statistics
function getDashboardStats() {
    global $db;
    
    if (!$db) return [
        'total_forms' => 0,
        'active_links' => 0,
        'total_responses' => 0,
        'total_customers' => 0,
        'link_status' => []
    ];
    
    try {
        $stats = [];
        
        // Total forms
        $stmt = $db->query("SELECT COUNT(*) as count FROM forms");
        $stats['total_forms'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Active links
        $stmt = $db->query("SELECT COUNT(*) as count FROM customer_links WHERE status != 'submitted'");
        $stats['active_links'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Total responses
        $stmt = $db->query("SELECT COUNT(*) as count FROM form_responses");
        $stats['total_responses'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Total customers
        $stmt = $db->query("SELECT COUNT(*) as count FROM customers");
        $stats['total_customers'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Link status breakdown
        $stmt = $db->query("SELECT status, COUNT(*) as count FROM customer_links GROUP BY status");
        $linkStats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stats['link_status'] = [];
        foreach ($linkStats as $stat) {
            $stats['link_status'][$stat['status']] = $stat['count'];
        }
        
        return $stats;
    } catch (PDOException $e) {
        error_log("Get dashboard stats error: " . $e->getMessage());
        return [
            'total_forms' => 0,
            'active_links' => 0,
            'total_responses' => 0,
            'total_customers' => 0,
            'link_status' => []
        ];
    }
}

// Validation functions
function validateFormSubmission($fields, $data) {
    $errors = [];
    
    foreach ($fields as $field) {
        $value = $data[$field['name']] ?? '';
        
        // Required field validation
        if ($field['is_required'] && empty($value)) {
            $errors[] = $field['label'] . ' is required';
        }
        
        if (!empty($value)) {
            // Type-specific validation
            switch ($field['type']) {
                case 'email':
                    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = 'Please enter a valid email address for ' . $field['label'];
                    }
                    break;
                    
                case 'number':
                    if (!is_numeric($value)) {
                        $errors[] = 'Please enter a valid number for ' . $field['label'];
                    }
                    break;
            }
        }
    }
    
    return $errors;
}
?>