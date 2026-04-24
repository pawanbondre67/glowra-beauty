<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$stats = ['products' => 0, 'orders' => 0, 'users' => 0, 'revenue' => 0.0];
try {
    $db = getDB();
    $stats['products'] = (int) ($db->query('SELECT COUNT(*) AS c FROM products')->fetch()['c'] ?? 0);
    $stats['orders'] = (int) ($db->query('SELECT COUNT(*) AS c FROM orders')->fetch()['c'] ?? 0);
    $stats['users'] = (int) ($db->query('SELECT COUNT(*) AS c FROM users')->fetch()['c'] ?? 0);
    $stats['revenue'] = (float) ($db->query("SELECT COALESCE(SUM(total),0) AS c FROM orders WHERE status IN ('processing','shipped','delivered')")->fetch()['c'] ?? 0);
} catch (Throwable $e) {
    setFlash('error', 'Could not load admin stats.');
}
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section container">
    <h1>Admin Dashboard</h1>
    <div class="grid admin-stats">
        <div class="card"><h3>Total Products</h3><p><?php echo $stats['products']; ?></p></div>
        <div class="card"><h3>Total Orders</h3><p><?php echo $stats['orders']; ?></p></div>
        <div class="card"><h3>Total Users</h3><p><?php echo $stats['users']; ?></p></div>
        <div class="card"><h3>Revenue</h3><p><?php echo htmlspecialchars(formatPrice((float) $stats['revenue'])); ?></p></div>
    </div>
    <div class="admin-links">
        <a class="btn" href="/glowra-beauty/admin/products.php">Manage Products</a>
        <a class="btn" href="/glowra-beauty/admin/categories.php">Manage Categories</a>
        <a class="btn" href="/glowra-beauty/admin/orders.php">Manage Orders</a>
        <a class="btn" href="/glowra-beauty/admin/users.php">View Users</a>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
