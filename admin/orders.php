<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

try {
    $db = getDB();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        requireCsrfOrFail();
        $id = (int) ($_POST['id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'pending');
        $allowed = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            throw new RuntimeException('Invalid status.');
        }
        $stmt = $db->prepare('UPDATE orders SET status = :status WHERE id = :id');
        $stmt->execute(['status' => $status, 'id' => $id]);
        setFlash('success', 'Order status updated.');
        redirect('/glowra-beauty/admin/orders.php');
    }
    $orders = $db->query(
        'SELECT o.id, o.total, o.status, o.created_at, u.name AS user_name
         FROM orders o
         INNER JOIN users u ON u.id = o.user_id
         ORDER BY o.created_at DESC'
    )->fetchAll();
} catch (Throwable $e) {
    setFlash('error', $e->getMessage());
    $orders = [];
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="section container">
    <h1>Manage Orders</h1>
    <div class="table-wrap card">
        <table class="table">
            <thead><tr><th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Date</th><th>Update</th></tr></thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo (int) $order['id']; ?></td>
                        <td><?php echo htmlspecialchars((string) $order['user_name']); ?></td>
                        <td><?php echo htmlspecialchars(formatPrice((float) $order['total'])); ?></td>
                        <td><span class="status-pill status-<?php echo htmlspecialchars((string) $order['status']); ?>"><?php echo htmlspecialchars((string) $order['status']); ?></span></td>
                        <td><?php echo htmlspecialchars((string) $order['created_at']); ?></td>
                        <td>
                            <form method="post">
                                <?php echo csrfInput(); ?>
                                <input type="hidden" name="id" value="<?php echo (int) $order['id']; ?>">
                                <select name="status">
                                    <?php foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status): ?>
                                        <option value="<?php echo $status; ?>" <?php echo $status === $order['status'] ? 'selected' : ''; ?>><?php echo ucfirst($status); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-sm" type="submit">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
