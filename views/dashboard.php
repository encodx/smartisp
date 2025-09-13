<?php
// The database link is available from index.php
$title = 'Dashboard'; // Set the title for the header
include 'partials/header.php';

// Get counts for different statuses
$sql_pending = "SELECT COUNT(id) as count FROM signups WHERE status = 'Pending'";
$sql_approved = "SELECT COUNT(id) as count FROM signups WHERE status = 'Approved'";
$sql_rejected = "SELECT COUNT(id) as count FROM signups WHERE status = 'Rejected'";

$pending_count = 0;
$approved_count = 0;
$rejected_count = 0;

if ($result = mysqli_query($link, $sql_pending)) {
    $data = mysqli_fetch_assoc($result);
    $pending_count = $data['count'];
}
if ($result = mysqli_query($link, $sql_approved)) {
    $data = mysqli_fetch_assoc($result);
    $approved_count = $data['count'];
}
if ($result = mysqli_query($link, $sql_rejected)) {
    $data = mysqli_fetch_assoc($result);
    $rejected_count = $data['count'];
}
?>

<h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>

<div class="analytics">
    <div class="card">
        <h3>Pending Signups</h3>
        <p><?php echo $pending_count; ?></p>
    </div>
    <div class="card">
        <h3>Approved Signups</h3>
        <p><?php echo $approved_count; ?></p>
    </div>
    <div class="card">
        <h3>Rejected Signups</h3>
        <p><?php echo $rejected_count; ?></p>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
