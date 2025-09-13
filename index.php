<?php
session_start();
require_once 'db.php';
require_once 'services/Mailer.php';

$page = $_GET['page'] ?? 'login';
$login_error = null;

// --- Login Logic ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            // Password is correct, start a new session
            session_regenerate_id();
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // Store user role
            header('Location: /');
            exit;
        } else {
            // Invalid credentials
            $login_error = "Invalid username or password.";
        }
    } else {
        $login_error = "Database error. Please try again later.";
    }
}

// --- Logout Logic ---
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /');
    exit;
}

// --- Signup List Actions (Admin Only) ---
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] && isset($_SESSION['role']) && $_SESSION['role'] === 'admin' && isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($page === 'signup_list') {
         // Handle Delete Action
        if ($action === 'delete') {
            $sql = "DELETE FROM signups WHERE id = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
            header('Location: /?page=signup_list');
            exit;
        }

        // Handle Approve/Reject Actions
        if ($action === 'approve' || $action === 'reject') {
            // 1. Get user info for the email
            $user_info = null;
            $sql_select = "SELECT name, email FROM signups WHERE id = ?";
            if ($stmt_select = mysqli_prepare($link, $sql_select)) {
                mysqli_stmt_bind_param($stmt_select, "i", $id);
                mysqli_stmt_execute($stmt_select);
                $result = mysqli_stmt_get_result($stmt_select);
                $user_info = mysqli_fetch_assoc($result);
                mysqli_stmt_close($stmt_select);
            }

            // 2. Update the status
            $new_status = ($action === 'approve') ? 'Approved' : 'Rejected';
            $sql_update = "UPDATE signups SET status = ? WHERE id = ?";
            if ($stmt_update = mysqli_prepare($link, $sql_update)) {
                mysqli_stmt_bind_param($stmt_update, "si", $new_status, $id);

                // 3. Send email on successful update
                if (mysqli_stmt_execute($stmt_update) && $user_info) {
                    try {
                        $mailer = new Mailer();
                        $mailer->sendSignupStatusEmail($user_info['email'], $user_info['name'], $new_status);
                    } catch (Exception $e) {
                        // Even if email fails, don't block the user. Log the error.
                        error_log('Failed to send status email: ' . $e->getMessage());
                    }
                }
                mysqli_stmt_close($stmt_update);
            }

            header('Location: /?page=signup_list');
            exit;
        }
    }
}


// --- Page Routing ---
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']) {
    // Allow access to admin pages
    $allowed_pages = ['dashboard', 'signup_list', 'edit_signup'];
    if (!in_array($page, $allowed_pages)) {
       // a page that is not allowed was requested, default to dashboard
       $page = 'dashboard';
    }
} elseif (strpos($page, 'signup') !== 0 && $page !== 'login') {
    // If not logged in and not on a signup page or login, redirect to login
    header('Location: /');
    exit;
}

// --- Signup Flow Logic ---
if (strpos($page, 'signup') === 0) {
    if ($page === 'signup') {
        // Start of signup, clear any previous data
        unset($_SESSION['signup_data']);
    }

    // Process POST data from signup steps
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Exclude login form submission from this logic
        if ($page !== 'login') {
            if (!isset($_SESSION['signup_data'])) {
                $_SESSION['signup_data'] = [];
            }
            // Merge POST data into session
            $_SESSION['signup_data'] = array_merge($_SESSION['signup_data'], $_POST);

            // Determine the next page from the hidden 'page' input
            $next_page = $_POST['page'] ?? 'signup';
            header("Location: /?page={$next_page}");
            exit;
        }
    }
}


switch ($page) {
    case 'dashboard':
        if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
             header('Location: /'); // Redirect to login if not logged in
             exit;
        }
        include 'views/dashboard.php';
        break;
    case 'signup_list':
         if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
             header('Location: /'); // Redirect to login if not logged in
             exit;
        }
        include 'views/signup_list.php';
        break;
    case 'edit_signup':
         if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
             header('Location: /'); // Redirect to login if not logged in
             exit;
        }
        include 'views/edit_signup.php';
        break;
    case 'signup':
        include 'views/signup.php';
        break;
    case 'signup_step2':
        include 'views/signup_step2.php';
        break;
    case 'signup_step3':
        include 'views/signup_step3.php';
        break;
    case 'signup_step4':
        include 'views/signup_step4.php';
        break;
    case 'signup_final':
        $sql = "INSERT INTO signups (name, address, phone, email, package, onu_model, router_model, total, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssssiiid", $name, $address, $phone, $email, $package, $onu_model, $router_model, $total);

            $signup_data = $_SESSION['signup_data'];
            $name = $signup_data['name'];
            $address = $signup_data['address'];
            $phone = $signup_data['phone'];
            $email = $signup_data['email'];
            $package = $signup_data['package'];
            $onu_model = $signup_data['onu_model'] ?? null;
            $router_model = $signup_data['router_model'] ?? null;
            $total = $signup_data['total'];

            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        session_destroy();
        session_start();
        $_SESSION['signup_complete'] = true;
        include 'views/signup_final.php';
        break;
    default:
        include 'views/login.php';
        break;
}

mysqli_close($link);
