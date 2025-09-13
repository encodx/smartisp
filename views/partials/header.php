<?php
// This partial is included in the main view files
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'ISP Signup'; ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
    <header class="main-header">
        <nav>
            <ul>
                <li><a href="/?page=dashboard">Dashboard</a></li>
                <li><a href="/?page=signup_list">Sign-Up List</a></li>
                <li><a href="/?logout=true">Logout</a></li>
            </ul>
        </nav>
    </header>
    <?php endif; ?>
    <main class="container">
