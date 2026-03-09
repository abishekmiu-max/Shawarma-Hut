<?php
require_once 'functions.php';

// Ensure user is authorized
if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['field']) && isset($_POST['value'])) {
    global $conn;
    
    $id = (int)$_POST['id'];
    $field = $_POST['field']; // 'name', 'category', 'price'
    $value = trim($_POST['value']);
    
    // Whitelist allowed fields to prevent SQL injection
    $allowed_fields = ['name', 'category', 'price'];
    if (!in_array($field, $allowed_fields)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid field']);
        exit;
    }
    
    // Typecast price if necessary
    if ($field === 'price') {
        $value = (float)$value;
        $stmt = $conn->prepare("UPDATE menu SET price = ? WHERE id = ?");
        $stmt->bind_param("di", $value, $id);
    } else {
        $stmt = $conn->prepare("UPDATE menu SET $field = ? WHERE id = ?");
        $stmt->bind_param("si", $value, $id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database update failed']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request data']);
}
?>
