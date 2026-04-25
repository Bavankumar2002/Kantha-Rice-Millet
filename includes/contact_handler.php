<?php
// includes/contact_handler.php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$name    = trim($_POST['name']    ?? '');
$phone   = trim($_POST['phone']   ?? '');
$product = trim($_POST['product'] ?? '');
$message = trim($_POST['message'] ?? '');

if (!$name || !$message) {
    echo json_encode(['success' => false, 'message' => 'Please fill in required fields.']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO contact_messages (name, phone, product, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param('ssss', $name, $phone, $product, $message);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Your message has been sent! We will contact you soon.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to send. Please try WhatsApp.']);
}
