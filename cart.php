<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$items = [];
$total = 0.0;

try {
    $db = getDB();
    $stmt = $db->prepare(
        'SELECT p.id, p.name, p.slug, p.price, p.image, c.quantity
         FROM cart c
         INNER JOIN products p ON p.id = c.product_id
         WHERE c.user_id = :user_id
         ORDER BY c.id DESC'
    );
    $stmt->execute(['user_id' => (int) $_SESSION['user_id']]);
    $items = $stmt->fetchAll();
    foreach ($items as $item) {
        $total += (float) $item['price'] * (int) $item['quantity'];
    }
} catch (Throwable $e) {
    setFlash('error', 'Could not load cart items.');
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h1>Cart</h1>
    <?php if (empty($items)): ?>
        <div class="card"><p>Your cart is empty.</p></div>
    <?php else: ?>
        <div class="table-wrap card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <a href="/glowra-beauty/product.php?slug=<?php echo urlencode((string) $item['slug']); ?>">
                                    <?php echo htmlspecialchars((string) $item['name']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars(formatPrice((float) $item['price'])); ?></td>
                            <td>
                                <input class="js-cart-qty cart-qty" type="number" min="1" max="10" data-product-id="<?php echo (int) $item['id']; ?>" value="<?php echo (int) $item['quantity']; ?>">
                            </td>
                            <td><?php echo htmlspecialchars(formatPrice((float) $item['price'] * (int) $item['quantity'])); ?></td>
                            <td>
                                <button class="btn btn-outline btn-sm js-cart-remove" type="button" data-product-id="<?php echo (int) $item['id']; ?>">Remove</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="cart-summary card">
            <p><strong>Total:</strong> <?php echo htmlspecialchars(formatPrice($total)); ?></p>
            <a class="btn" href="/glowra-beauty/checkout.php">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
