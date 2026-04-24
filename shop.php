<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$dbError = '';
$categories = [];
$products = [];
$totalPages = 1;

$search = trim((string) ($_GET['search'] ?? ''));
$categorySlug = trim((string) ($_GET['category'] ?? ''));
$sort = (string) ($_GET['sort'] ?? 'latest');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$sortMap = [
    'latest' => 'p.created_at DESC',
    'price_asc' => 'p.price ASC',
    'price_desc' => 'p.price DESC',
];
$sortSql = $sortMap[$sort] ?? $sortMap['latest'];

try {
    $db = getDB();

    $categoriesStmt = $db->query('SELECT id, name, slug FROM categories ORDER BY name ASC');
    $categories = $categoriesStmt->fetchAll();

    $where = [];
    $params = [];

    if ($categorySlug !== '') {
        $where[] = 'c.slug = :category_slug';
        $params['category_slug'] = $categorySlug;
    }
    if ($search !== '') {
        $where[] = 'p.name LIKE :search';
        $params['search'] = '%' . $search . '%';
    }

    $whereSql = $where ? (' WHERE ' . implode(' AND ', $where)) : '';

    $countSql = 'SELECT COUNT(*) AS total
                 FROM products p
                 LEFT JOIN categories c ON c.id = p.category_id' . $whereSql;
    $countStmt = $db->prepare($countSql);
    $countStmt->execute($params);
    $totalProducts = (int) ($countStmt->fetch()['total'] ?? 0);
    $totalPages = max(1, (int) ceil($totalProducts / $perPage));
    if ($page > $totalPages) {
        $page = $totalPages;
        $offset = ($page - 1) * $perPage;
    }

    $productsSql = 'SELECT p.id, p.name, p.slug, p.price, p.image, p.stock, c.name AS category_name, c.slug AS category_slug
                    FROM products p
                    LEFT JOIN categories c ON c.id = p.category_id' . $whereSql . "
                    ORDER BY {$sortSql}
                    LIMIT :limit OFFSET :offset";
    $productsStmt = $db->prepare($productsSql);
    foreach ($params as $key => $value) {
        $productsStmt->bindValue(':' . $key, $value);
    }
    $productsStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $productsStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $productsStmt->execute();
    $products = $productsStmt->fetchAll();
} catch (Throwable $e) {
    $dbError = 'Unable to fetch products right now. Please import database.sql and check DB connection.';
}

function buildShopUrl(array $overrides = []): string
{
    $query = array_merge($_GET, $overrides);
    foreach ($query as $key => $value) {
        if ($value === '' || $value === null) {
            unset($query[$key]);
        }
    }
    $queryString = http_build_query($query);
    return '/glowra-beauty/shop.php' . ($queryString ? ('?' . $queryString) : '');
}
?>
<section class="section container">
    <h1>Shop</h1>

    <form class="shop-toolbar" method="get" action="/glowra-beauty/shop.php">
        <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
        <select name="sort">
            <option value="latest" <?php echo $sort === 'latest' ? 'selected' : ''; ?>>Newest</option>
            <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
            <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
        </select>
        <?php if ($categorySlug !== ''): ?>
            <input type="hidden" name="category" value="<?php echo htmlspecialchars($categorySlug); ?>">
        <?php endif; ?>
        <button class="btn" type="submit">Apply</button>
    </form>

    <div class="shop-layout">
        <aside class="filters-panel card">
            <h3>Categories</h3>
            <a class="filter-link <?php echo $categorySlug === '' ? 'active' : ''; ?>" href="<?php echo htmlspecialchars(buildShopUrl(['category' => '', 'page' => 1])); ?>">All</a>
            <?php foreach ($categories as $category): ?>
                <a
                    class="filter-link <?php echo $categorySlug === (string) $category['slug'] ? 'active' : ''; ?>"
                    href="<?php echo htmlspecialchars(buildShopUrl(['category' => (string) $category['slug'], 'page' => 1])); ?>"
                >
                    <?php echo htmlspecialchars((string) $category['name']); ?>
                </a>
            <?php endforeach; ?>
        </aside>

        <div>
            <?php if ($dbError !== ''): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($dbError); ?></div>
            <?php elseif (empty($products)): ?>
                <div class="card">
                    <p>No products found for selected filters.</p>
                </div>
            <?php else: ?>
                <div class="grid product-grid">
                    <?php foreach ($products as $product): ?>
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
                                <p class="stock <?php echo ((int) $product['stock']) > 0 ? 'in-stock' : 'out-stock'; ?>">
                                    <?php echo ((int) $product['stock']) > 0 ? 'In Stock' : 'Out of Stock'; ?>
                                </p>
                                <div class="product-actions">
                                    <button class="btn btn-sm js-add-cart" type="button" data-product-id="<?php echo (int) $product['id']; ?>">Add to Cart</button>
                                    <button class="btn btn-outline btn-sm js-add-wishlist" type="button" data-product-id="<?php echo (int) $product['id']; ?>">Wishlist</button>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a class="<?php echo $i === $page ? 'active' : ''; ?>" href="<?php echo htmlspecialchars(buildShopUrl(['page' => $i])); ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
