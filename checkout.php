<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$cartItems = [];
$total = 0.0;
try {
    $db = getDB();
    $stmt = $db->prepare(
        'SELECT p.name, p.price, c.quantity
         FROM cart c
         INNER JOIN products p ON p.id = c.product_id
         WHERE c.user_id = :user_id'
    );
    $stmt->execute(['user_id' => (int) $_SESSION['user_id']]);
    $cartItems = $stmt->fetchAll();
    foreach ($cartItems as $item) {
        $total += (float) $item['price'] * (int) $item['quantity'];
    }
} catch (Throwable $e) {
    setFlash('error', 'Could not load checkout summary.');
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h1>Checkout</h1>
    <?php if (empty($cartItems)): ?>
        <div class="card"><p>Your cart is empty. Add products before checkout.</p></div>
    <?php else: ?>
        <div class="checkout-layout">
            <form id="checkoutForm" class="card">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrfToken()); ?>">
                <h3>Shipping Details</h3>
                <div class="form-group"><label>Name</label><input type="text" name="name" required></div>
                <div class="form-group"><label>Address</label><textarea name="address" rows="3" required></textarea></div>
                <div class="form-group"><label>City</label><input type="text" name="city" required></div>
                <div class="form-group"><label>PIN</label><input type="text" name="pin" required></div>
                <div class="form-group"><label>Phone</label><input type="text" name="phone" required></div>
                <button class="btn" type="submit">Place Order</button>
            </form>
            <aside class="card">
                <h3>Order Summary</h3>
                <?php foreach ($cartItems as $item): ?>
                    <p><?php echo htmlspecialchars((string) $item['name']); ?> x <?php echo (int) $item['quantity']; ?> - <?php echo htmlspecialchars(formatPrice((float) $item['price'] * (int) $item['quantity'])); ?></p>
                <?php endforeach; ?>
                <hr>
                <p><strong>Total: <?php echo htmlspecialchars(formatPrice($total)); ?></strong></p>
            </aside>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
