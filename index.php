<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$featuredProducts = [];
$featuredError = '';

try {
    $db = getDB();
    $featuredStmt = $db->query(
        'SELECT p.id, p.name, p.slug, p.price, p.image, c.name AS category_name
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         ORDER BY p.created_at DESC
         LIMIT 8'
    );
    $featuredProducts = $featuredStmt->fetchAll();
} catch (Throwable $e) {
    $featuredError = 'Database connection not ready. Import database.sql in phpMyAdmin first.';
}
?>

<section class="hero">
    <div class="container">
        <h1>Glow Up Your Beauty Routine</h1>
        <p>Discover premium skincare, makeup, and haircare products curated for modern beauty lovers.</p>
        <a class="btn" href="/glowra-beauty/shop.php">Shop Now</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Featured Categories</h2>
        <div class="grid category-grid">
            <div class="card"><h3>Skincare</h3><p>Healthy, radiant skin essentials.</p></div>
            <div class="card"><h3>Makeup</h3><p>Everyday glam to party-ready looks.</p></div>
            <div class="card"><h3>Haircare</h3><p>Nourish, style, and protect your hair.</p></div>
            <div class="card"><h3>Personal Care</h3><p>Daily care for a fresh routine.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Featured Products</h2>
        <?php if ($featuredError !== ''): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($featuredError); ?></div>
        <?php elseif (empty($featuredProducts)): ?>
            <div class="card">
                <p>No products found yet. Add products from admin panel.</p>
            </div>
        <?php else: ?>
            <div class="grid product-grid">
                <?php foreach ($featuredProducts as $product): ?>
                    <article class="card product-card">
                        <div class="product-thumb">
                            <?php if (!empty($product['image'])): ?>
                                <img src="/glowra-beauty/uploads/products/<?php echo htmlspecialchars((string) $product['image']); ?>" alt="<?php echo htmlspecialchars((string) $product['name']); ?>">
                            <?php else: ?>
                                <span>Glowra</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-meta">
                            <p class="product-category"><?php echo htmlspecialchars((string) ($product['category_name'] ?? 'Beauty')); ?></p>
                            <h3>
                                <a href="/glowra-beauty/product.php?slug=<?php echo urlencode((string) $product['slug']); ?>">
                                    <?php echo htmlspecialchars((string) $product['name']); ?>
                                </a>
                            </h3>
                            <p class="price"><?php echo htmlspecialchars(formatPrice((float) $product['price'])); ?></p>
                            <div class="product-actions">
                                <button class="btn btn-sm js-add-cart" type="button" data-product-id="<?php echo (int) $product['id']; ?>">Add to Cart</button>
                                <button class="btn btn-outline btn-sm js-add-wishlist" type="button" data-product-id="<?php echo (int) $product['id']; ?>">Wishlist</button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
