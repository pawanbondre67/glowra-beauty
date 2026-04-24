<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$orders = [];
try {
    $db = getDB();
    $stmt = $db->prepare(
        'SELECT o.id, o.total, o.status, o.created_at,
                GROUP_CONCAT(CONCAT(p.name, " x", oi.quantity) SEPARATOR ", ") AS items
         FROM orders o
         LEFT JOIN order_items oi ON oi.order_id = o.id
         LEFT JOIN products p ON p.id = oi.product_id
         WHERE o.user_id = :user_id
         GROUP BY o.id
         ORDER BY o.created_at DESC'
    );
    $stmt->execute(['user_id' => (int) $_SESSION['user_id']]);
    $orders = $stmt->fetchAll();
} catch (Throwable $e) {
    setFlash('error', 'Could not load order history.');
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h1>My Profile</h1>
    <p>Welcome, <?php echo htmlspecialchars((string) ($_SESSION['name'] ?? 'Customer')); ?>.</p>
    <p>Email: <?php echo htmlspecialchars((string) ($_SESSION['email'] ?? '')); ?></p>

    <h2>Order History</h2>
    <?php if (empty($orders)): ?>
        <div class="card"><p>No orders yet.</p></div>
    <?php else: ?>
        <div class="table-wrap card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Items</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo (int) $order['id']; ?></td>
                            <td><?php echo htmlspecialchars((string) $order['created_at']); ?></td>
                            <td><?php echo htmlspecialchars(formatPrice((float) $order['total'])); ?></td>
                            <td><span class="status-pill status-<?php echo htmlspecialchars((string) $order['status']); ?>"><?php echo htmlspecialchars((string) $order['status']); ?></span></td>
                            <td><?php echo htmlspecialchars((string) ($order['items'] ?? '')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
