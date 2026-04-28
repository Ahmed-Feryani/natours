<?php
require 'config.php';

$action = $_GET['action'] ?? '';

if ($action === 'get_profile') {
    require_login();
    
    $user_id = get_user_id();
    $profileData = $user->getProfileById($user_id);
    
    if (!$profileData) {
        json_response(false, 'User not found');
    }
    
    json_response(true, 'Profile retrieved', $profileData);
}

else if ($action === 'update_profile' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    
    $user_id = get_user_id();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    
    // Check if email is unique
    if ($user->emailExists($email, $user_id)) {
        json_response(false, 'Email already in use');
    }
    
    $data = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'bio' => $bio
    ];
    
    if ($user->updateProfile($user_id, $data)) {
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        json_response(true, 'Profile updated successfully');
    } else {
        json_response(false, 'Error updating profile');
    }
}

else if ($action === 'change_password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    
    $user_id = get_user_id();
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if ($new_password !== $confirm_password) {
        json_response(false, 'Passwords do not match');
    }
    
    if (strlen($new_password) < 6) {
        json_response(false, 'Password must be at least 6 characters');
    }
    
    $currentHashedPassword = $user->getPasswordById($user_id);
    
    if (!password_verify($current_password, $currentHashedPassword)) {
        json_response(false, 'Current password is incorrect');
    }
    
    if ($user->updatePassword($user_id, $new_password)) {
        json_response(true, 'Password changed successfully');
    } else {
        json_response(false, 'Error changing password');
    }
}

else if ($action === 'upload_photo' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    
    if (!isset($_FILES['photo'])) {
        json_response(false, 'No file uploaded');
    }
    
    $file = $_FILES['photo'];
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        json_response(false, 'File type not allowed');
    }
    
    if ($file['size'] > 5 * 1024 * 1024) {
        json_response(false, 'File too large (max 5MB)');
    }
    
    $filename = 'user_' . get_user_id() . '_' . time() . '.' . $ext;
    $upload_path = '../uploads/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        if ($user->updatePhoto(get_user_id(), $filename)) {
            json_response(true, 'Photo uploaded successfully', ['filename' => $filename]);
        } else {
            json_response(false, 'Error saving photo');
        }
    } else {
        json_response(false, 'Error uploading file');
    }
}

else {
    json_response(false, 'Invalid action');
}
