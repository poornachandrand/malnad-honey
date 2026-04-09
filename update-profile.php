<?php
require_once 'config/config.php';

// Require login
requireLogin();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Get current user
    $currentUser = getCurrentUser();
    
    // Validation
    if (empty($name)) {
        $errors[] = 'Name is required';
    } elseif (strlen($name) < 2) {
        $errors[] = 'Name must be at least 2 characters';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!validateEmail($email)) {
        $errors[] = 'Invalid email format';
    } elseif ($email !== $currentUser['email'] && getUserByEmail($email)) {
        $errors[] = 'Email already exists';
    }
    
    // Password validation (only if current password is provided)
    if (!empty($currentPassword)) {
        if (!verifyPassword($currentPassword, $currentUser['password'])) {
            $errors[] = 'Current password is incorrect';
        }
        
        if (empty($newPassword)) {
            $errors[] = 'New password is required';
        } elseif (strlen($newPassword) < 6) {
            $errors[] = 'New password must be at least 6 characters';
        }
        
        if ($newPassword !== $confirmPassword) {
            $errors[] = 'New passwords do not match';
        }
    }
    
    if (empty($errors)) {
        // Update profile
        $updateData = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone
        ];
        
        // Update password if provided
        if (!empty($newPassword)) {
            $updateData['password'] = hashPassword($newPassword);
        }
        
        if (updateUser($currentUser['id'], $updateData)) {
            // Update session if email changed
            if ($email !== $currentUser['email']) {
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $name;
            }
            
            logActivity('profile_update', 'User updated profile: ' . $email);
            flashMessage('success', 'Profile updated successfully!');
            redirect('dashboard.php#profile');
        } else {
            $errors[] = 'Failed to update profile. Please try again.';
        }
    }
    
    // If there are errors, flash them and redirect back
    if (!empty($errors)) {
        foreach ($errors as $error) {
            flashMessage('danger', $error);
        }
        redirect('dashboard.php#profile');
    }
} else {
    // Not a POST request
    redirect('dashboard.php');
}
?>
