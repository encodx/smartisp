<?php
// --- Create Admin User Script ---
// Run this script from your terminal: php create_admin.php

require_once 'db.php';

if (php_sapi_name() !== 'cli') {
    die('This script can only be run from the command line.');
}

echo "Create New User\n";

// Get username
$username = readline("Enter username: ");
if (empty(trim($username))) {
    die("Username cannot be empty.\n");
}

// Get password
$password = readline("Enter password: ");
if (empty($password)) {
    die("Password cannot be empty.\n");
}

// Get user role
$role = readline("Enter role (admin/staff) [admin]: ");
if (empty($role)) {
    $role = 'admin'; // Default to admin
}
if (!in_array($role, ['admin', 'staff'])) {
    die("Invalid role. Please choose 'admin' or 'staff'.\n");
}


// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if user already exists
$sql_check = "SELECT id FROM users WHERE username = ?";
if ($stmt_check = mysqli_prepare($link, $sql_check)) {
    mysqli_stmt_bind_param($stmt_check, "s", $username);
    mysqli_stmt_execute($stmt_check);
    mysqli_stmt_store_result($stmt_check);
    
    if (mysqli_stmt_num_rows($stmt_check) > 0) {
        die("Error: Username already exists.\n");
    }
    mysqli_stmt_close($stmt_check);
}

// Insert the new user
$sql_insert = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
if ($stmt_insert = mysqli_prepare($link, $sql_insert)) {
    mysqli_stmt_bind_param($stmt_insert, "sss", $username, $hashed_password, $role);
    
    if (mysqli_stmt_execute($stmt_insert)) {
        echo "User '" . htmlspecialchars($username) . "' with role '" . htmlspecialchars($role) . "' created successfully!\n";
    } else {
        echo "Error: Could not create user. " . mysqli_error($link) . "\n";
    }
    mysqli_stmt_close($stmt_insert);
}

mysqli_close($link);
