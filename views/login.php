<?php
// The $login_error variable is passed from index.php if login fails
$title = 'Login'; // Set the title for the header

// Since this is the login page, we don't include the main header which shows navigation for logged-in users.
// We will create a simpler header for public-facing pages.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<main class="container">
    <div class="login-container">
        <form action="/" method="post">
            <h2>Login</h2>

            <?php if (isset($login_error) && !empty($login_error)): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($login_error); ?>
                </div>
            <?php endif; ?>

            <div class="input-group">
                <label for="username">User ID</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
            <a href="?page=signup">New Customer? Sign Up</a>
        </form>
    </div>
<?php include 'partials/footer.php'; ?>
