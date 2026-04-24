<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$items = [];
try {
    $db = getDB();
    $stmt = $db->prepare(
        'SELECT p.id, p.name, p.slug, p.price, p.image
         FROM wishlist w
         INNER JOIN products p ON p.id = w.product_id
         WHERE w.user_id = :user_id
         ORDER BY w.id DESC'
    );
    $stmt->execute(['user_id' => (int) $_SESSION['user_id']]);
    $items = $stmt->fetchAll();
} catch (Throwable $e) {
    setFlash('error', 'Could not load wishlist.');
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h1>Wishlist</h1>
    <?php if (empty($items)): ?>
        <div class="card"><p>Your wishlist is empty.</p></div>
    <?php else: ?>
        <div class="grid product-grid">
            <?php foreach ($items as $item): ?>
                <article class="card product-card">
                    <div class="product-thumb">
                        <?php if (!empty($item['image'])): ?>
                            <img src="/glowra-beauty/uploads/products/<?php echo htmlspecialchars((string) $item['image']); ?>" alt="<?php echo htmlspecialchars((string) $item['name']); ?>">
                        <?php else: ?>
                            <span>Glowra</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-meta">
                        <h3>
                            <a href="/glowra-beauty/product.php?slug=<?php echo urlencode((string) $item['slug']); ?>">
                                <?php echo htmlspecialchars((string) $item['name']); ?>
                            </a>
                        </h3>
                        <p class="price"><?php echo htmlspecialchars(formatPrice((float) $item['price'])); ?></p>
                        <div class="product-actions">
                            <button class="btn btn-sm js-add-cart" type="button" data-product-id="<?php echo (int) $item['id']; ?>">Move to Cart</button>
                            <button class="btn btn-outline btn-sm js-wishlist-remove" type="button" data-product-id="<?php echo (int) $item['id']; ?>">Remove</button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
