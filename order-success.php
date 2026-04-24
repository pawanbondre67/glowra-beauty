<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/header.php';
$orderId = $_GET['order_id'] ?? '';
?>
<section class="section container">
    <div class="card">
        <h1>Order Successful</h1>
        <p>Thank you for your order.</p>
        <?php if ($orderId !== ''): ?>
            <p>Your order ID is <strong>#<?php echo htmlspecialchars((string) $orderId); ?></strong>.</p>
        <?php endif; ?>
        <a class="btn" href="/glowra-beauty/profile.php">View My Orders</a>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
