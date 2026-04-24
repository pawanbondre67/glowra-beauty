<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$product = null;
$relatedProducts = [];
$pageError = '';

if ($slug === '') {
    $pageError = 'Product not specified.';
} else {
    try {
        $db = getDB();
        $productStmt = $db->prepare(
            'SELECT p.id, p.category_id, p.name, p.slug, p.description, p.price, p.stock, p.image, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = :slug
             LIMIT 1'
        );
        $productStmt->execute(['slug' => $slug]);
        $product = $productStmt->fetch();

        if (!$product) {
            $pageError = 'Product not found.';
        } else {
            $relatedStmt = $db->prepare(
                'SELECT id, name, slug, price, image
                 FROM products
                 WHERE category_id = :category_id AND id != :product_id
                 ORDER BY created_at DESC
                 LIMIT 4'
            );
            $relatedStmt->execute([
                'category_id' => (int) $product['category_id'],
                'product_id' => (int) $product['id'],
            ]);
            $relatedProducts = $relatedStmt->fetchAll();
        }
    } catch (Throwable $e) {
        $pageError = 'Unable to load product details right now.';
    }
}
?>
<section class="section container">
    <?php if ($pageError !== ''): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($pageError); ?></div>
        <a class="btn" href="/glowra-beauty/shop.php">Back to Shop</a>
    <?php else: ?>
        <article class="card product-detail">
            <div class="product-thumb product-detail-image">
                <?php if (!empty($product['image'])): ?>
                    <img src="/glowra-beauty/uploads/products/<?php echo htmlspecialchars((string) $product['image']); ?>" alt="<?php echo htmlspecialchars((string) $product['name']); ?>">
                <?php else: ?>
                    <span>Glowra</span>
                <?php endif; ?>
            </div>
            <div>
                <p class="product-category"><?php echo htmlspecialchars((string) ($product['category_name'] ?? 'Beauty')); ?></p>
                <h1><?php echo htmlspecialchars((string) $product['name']); ?></h1>
                <p class="price"><?php echo htmlspecialchars(formatPrice((float) $product['price'])); ?></p>
                <p><?php echo nl2br(htmlspecialchars((string) ($product['description'] ?? 'No description available.'))); ?></p>
                <p class="stock <?php echo ((int) $product['stock']) > 0 ? 'in-stock' : 'out-stock'; ?>">
                    <?php echo ((int) $product['stock']) > 0 ? 'In Stock' : 'Out of Stock'; ?>
                </p>
                <div class="qty-row">
                    <label for="qty">Quantity</label>
                    <input id="qty" type="number" value="1" min="1" max="10">
                </div>
                <button class="btn js-product-add-cart" type="button" data-product-id="<?php echo (int) $product['id']; ?>">Add to Cart</button>
                <button class="btn btn-outline js-add-wishlist" type="button" data-product-id="<?php echo (int) $product['id']; ?>">Wishlist</button>
            </div>
        </article>

        <div class="related-section">
            <h2>Related Products</h2>
            <?php if (empty($relatedProducts)): ?>
                <div class="card"><p>No related products found.</p></div>
            <?php else: ?>
                <div class="grid product-grid">
                    <?php foreach ($relatedProducts as $item): ?>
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
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
