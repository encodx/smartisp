<?php
// The database link is available from index.php
$title = 'Sign-Up List';
include 'partials/header.php';

$signup_data = [];
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT * FROM signups";
$params = [];
$types = '';

if (!empty($search_term)) {
    $sql .= " WHERE name LIKE ? OR email LIKE ? OR phone LIKE ?";
    $like_term = "%{$search_term}%";
    $params = [$like_term, $like_term, $like_term];
    $types = "sss";
}

$sql .= " ORDER BY created_at DESC";

if ($stmt = mysqli_prepare($link, $sql)) {
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    if(mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) > 0) {
            $signup_data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        }
    }
    mysqli_stmt_close($stmt);
}
?>

<h2>Sign-Up List</h2>

<form action="/?page=signup_list" method="get" class="search-form">
    <input type="hidden" name="page" value="signup_list">
    <input type="text" name="search" placeholder="Search by name, email, or phone..." value="<?php echo htmlspecialchars($search_term); ?>">
    <button type="submit">Search</button>
    <a href="/?page=signup_list">Clear</a>
</form>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Address</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Package</th>
                <th>Hardware</th>
                <th>Total</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($signup_data)): ?>
                <tr>
                    <td colspan="9" style="text-align: center;">No signups found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($signup_data as $signup): ?>
                <tr>
                    <td><?php echo htmlspecialchars($signup['name']); ?></td>
                    <td><?php echo htmlspecialchars($signup['address']); ?></td>
                    <td><?php echo htmlspecialchars($signup['phone']); ?></td>
                    <td><?php echo htmlspecialchars($signup['email']); ?></td>
                    <td><?php echo htmlspecialchars($signup['package']); ?> BDT</td>
                    <td>
                        <?php
                        if (!empty($signup['onu_model'])) echo "ONU: ".htmlspecialchars($signup['onu_model'])." BDT<br>";
                        if (!empty($signup['router_model'])) echo "Router: ".htmlspecialchars($signup['router_model'])." BDT";
                        ?>
                    </td>
                    <td><?php echo htmlspecialchars($signup['total']); ?> BDT</td>
                    <td><span class="status-<?php echo strtolower($signup['status']); ?>"><?php echo htmlspecialchars($signup['status']); ?></span></td>
                    <td class="actions">
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <a href="?page=signup_list&action=approve&id=<?php echo $signup['id']; ?>">Approve</a>
                            <a href="?page=signup_list&action=reject&id=<?php echo $signup['id']; ?>">Reject</a>
                            <a href="?page=edit_signup&id=<?php echo $signup['id']; ?>">Edit</a>
                            <a href="?page=signup_list&action=delete&id=<?php echo $signup['id']; ?>" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'partials/footer.php'; ?>
