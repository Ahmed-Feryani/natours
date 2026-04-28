<?php
require 'config.php';

$action = $_GET['action'] ?? '';

if ($action === 'signup' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    
    $result = $auth->signup($name, $email, $password, $confirmPassword);
    json_response($result['success'], $result['message'], $result['data'] ?? null);
}

else if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $result = $auth->login($email, $password);
    json_response($result['success'], $result['message'], $result['data'] ?? null);
}

else if ($action === 'logout') {
    $result = $auth->logout();
    header('Location: ../index.php');
    exit();
}

else if ($action === 'check') {
    if (is_logged_in()) {
        json_response(true, 'User logged in', [
            'name' => $_SESSION['user_name'],
            'role' => $_SESSION['user_role']
        ]);
    } else {
        json_response(false, 'User not logged in');
    }
}

else {
    json_response(false, 'Invalid action');
}
?>
