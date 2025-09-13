<?php
// Role-based access control: Only admins can access this page.
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /?page=dashboard');
    exit;
}

// The database link is available from index.php
if (!isset($_GET['id'])) {
    header('Location: /?page=signup_list');
    exit;
}

$id = (int)$_GET['id'];
$signup = null;

// --- Handle Form Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $package = $_POST['package'];
    $onu_model = !empty($_POST['onu_model']) ? $_POST['onu_model'] : null;
    $router_model = !empty($_POST['router_model']) ? $_POST['router_model'] : null;

    // Recalculate total
    $total = $package;
    if ($onu_model) $total += $onu_model;
    if ($router_model) $total += $router_model;

    $sql = "UPDATE signups SET name = ?, address = ?, phone = ?, email = ?, package = ?, onu_model = ?, router_model = ?, total = ? WHERE id = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "ssssiiidi", $name, $address, $phone, $email, $package, $onu_model, $router_model, $total, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header('Location: /?page=signup_list');
    exit;
} else {
    // Fetch existing data
    $sql = "SELECT * FROM signups WHERE id = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $signup = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }

    if (!$signup) {
        die('Signup not found.');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sign Up</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-container">
        <form action="/?page=edit_signup&id=<?php echo $id; ?>" method="post">
            <h2>Edit Sign Up</h2>
            <div class="input-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($signup['name']); ?>" required>
            </div>
            <div class="input-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($signup['address']); ?>" required>
            </div>
            <div class="input-group">
                <label for="phone">Mobile Number</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($signup['phone']); ?>" required>
            </div>
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($signup['email']); ?>" required>
            </div>
            <div class="input-group">
                <label for="package">Internet Package</label>
                <select id="package" name="package" required>
                    <option value="500" <?php if ($signup['package'] == 500) echo 'selected'; ?>>10 Mbps - 500 BDT</option>
                    <option value="800" <?php if ($signup['package'] == 800) echo 'selected'; ?>>20 Mbps - 800 BDT</option>
                    <option value="1200" <?php if ($signup['package'] == 1200) echo 'selected'; ?>>30 Mbps - 1200 BDT</option>
                </select>
            </div>
             <div class="input-group">
                <label for="onu_model">ONU Model (optional)</label>
                <select id="onu_model" name="onu_model">
                    <option value="">None</option>
                    <option value="1500" <?php if (isset($signup['onu_model']) && $signup['onu_model'] == 1500) echo 'selected'; ?>>Basic ONU - 1500 BDT</option>
                    <option value="2500" <?php if (isset($signup['onu_model']) && $signup['onu_model'] == 2500) echo 'selected'; ?>>Advanced ONU - 2500 BDT</option>
                </select>
            </div>
            <div class="input-group">
                <label for="router_model">Router Model (optional)</label>
                <select id="router_model" name="router_model">
                     <option value="">None</option>
                    <option value="2000" <?php if (isset($signup['router_model']) && $signup['router_model'] == 2000) echo 'selected'; ?>>Basic Router - 2000 BDT</option>
                    <option value="3500" <?php if (isset($signup['router_model']) && $signup['router_model'] == 3500) echo 'selected'; ?>>Advanced Router - 3500 BDT</option>
                </select>
            </div>

            <button type="submit">Update</button>
            <a href="/?page=signup_list">Cancel</a>
        </form>
    </div>
</body>
</html>