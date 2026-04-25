<?php
// admin/save-content.php — AJAX/POST handler for all site content sections
require_once 'auth.php';
header('Content-Type: application/json');

$raw = $_POST['fields'] ?? '';
if (is_string($raw)) {
    $fields = json_decode($raw, true);
} else {
    $fields = $raw;
}
if (empty($fields) || !is_array($fields)) {
    echo json_encode(['success' => false, 'msg' => 'No fields provided.']); exit;
}

require_once __DIR__ . '/../config/config.php';

// Handle file uploads dynamically
if (!empty($_FILES)) {
    foreach ($_FILES as $key => $file) {
        if ($file['error'] === UPLOAD_ERR_OK && !empty($file['name'])) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','webp','gif'])) {
                $fname = 'content_' . time() . '_' . rand(100,999) . '.' . $ext;
                $dest = __DIR__ . '/../uploads/' . $fname;
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    // Map file input names to field names (e.g. hero_logo_file -> hero_logo_url)
                    $fieldKey = str_replace('_file', '_url', $key);
                    $fields[$fieldKey] = 'uploads/' . $fname;
                     // We save relative path so it's portable
                }
            }
        }
    }
}

$stmt = $conn->prepare("INSERT INTO site_content (`key`, value) VALUES (?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)");
foreach ($fields as $key => $value) {
    $key   = trim($key);
    $value = trim($value);
    $stmt->bind_param('ss', $key, $value);
    $stmt->execute();
}

echo json_encode(['success' => true, 'msg' => 'Saved!']);
