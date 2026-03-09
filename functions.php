<?php
session_start();
require_once 'config.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

function loginUser($username, $password) {
    global $conn;
    $hashed_password = md5($password);
    
    $stmt = $conn->prepare("SELECT id, username, user_type FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $hashed_password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_type'] = $user['user_type'];
        return true;
    }
    return false;
}

function registerUser($username, $email, $password) {
    global $conn;
    $hashed_password = md5($password);
    
    // Check if username exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        return "Username already exists.";
    }
    
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, user_type) VALUES (?, ?, ?, 'user')");
    $stmt->bind_param("sss", $username, $email, $hashed_password);
    
    if ($stmt->execute()) {
        return true;
    }
    return "Registration failed. Please try again.";
}

function getAllMenu() {
    global $conn;
    $result = $conn->query("SELECT * FROM menu ORDER BY id DESC");
    $menu = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $menu[] = $row;
        }
    }
    return $menu;
}

function addMenuItem($name, $description, $price, $image, $category) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO menu (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $name, $description, $price, $image, $category);
    return $stmt->execute();
}

function deleteMenuItem($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM menu WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>
