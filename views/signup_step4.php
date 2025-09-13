<?php

if (!isset($_SESSION['signup_data'])) {
    // Redirect to the first step if session data is missing
    header('Location: /?page=signup');
    exit;
}

$total_cost = $_SESSION['signup_data']['package'] ?? 0;

if (isset($_SESSION['signup_data']['onu_model'])) {
    $total_cost += $_SESSION['signup_data']['onu_model'];
}
if (isset($_SESSION['signup_data']['router_model'])) {
    $total_cost += $_SESSION['signup_data']['router_model'];
}

$_SESSION['signup_data']['total'] = $total_cost;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Confirmation</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .summary-container {
            background: #fff;
            padding: 2rem;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 400px;
        }
        .summary-item { margin-bottom: 1rem; }
        .summary-item strong { display: inline-block; width: 150px; }
    </style>
</head>
<body>
    <div class="summary-container">
        <h2>Confirm Your Details</h2>
        <div class="summary-item"><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['signup_data']['name']); ?></div>
        <div class="summary-item"><strong>Address:</strong> <?php echo htmlspecialchars($_SESSION['signup_data']['address']); ?></div>
        <div class="summary-item"><strong>Mobile:</strong> <?php echo htmlspecialchars($_SESSION['signup_data']['phone']); ?></div>
        <div class="summary-item"><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['signup_data']['email']); ?></div>
        <div class="summary-item"><strong>Package:</strong> <?php echo htmlspecialchars($_SESSION['signup_data']['package']); ?> BDT/Month</div>
        <?php if (isset($_SESSION['signup_data']['onu_model'])): ?>
        <div class="summary-item"><strong>ONU Cost:</strong> <?php echo htmlspecialchars($_SESSION['signup_data']['onu_model']); ?> BDT</div>
        <?php endif; ?>
        <?php if (isset($_SESSION['signup_data']['router_model'])): ?>
            <div class="summary-item"><strong>Router Cost:</strong> <?php echo htmlspecialchars($_SESSION['signup_data']['router_model']); ?> BDT</div>
        <?php endif; ?>
        <hr>
        <div class="summary-item"><strong>Total Initial Cost:</strong> <?php echo htmlspecialchars($total_cost); ?> BDT</div>

        <form action="/" method="post">
            <input type="hidden" name="page" value="signup_final">
            <div class="input-group">
                <input type="checkbox" id="agree" name="agree" required>
                <label for="agree">I have read and agree to the terms and conditions.</label>
            </div>
            <button type="submit">Submit Application</button>
        </form>
    </div>
</body>
</html>
