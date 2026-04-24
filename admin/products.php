<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

function handleProductImageUpload(): string
{
    if (empty($_FILES['image']['name'])) {
        return '';
    }
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed.');
    }
    if ((int) $_FILES['image']['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Image must be less than 2MB.');
    }
    $ext = strtolower(pathinfo((string) $_FILES['image']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        throw new RuntimeException('Only JPG, PNG, WEBP allowed.');
    }
    $fileName = uniqid('prd_', true) . '.' . $ext;
    $targetDir = __DIR__ . '/../uploads/products/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $targetPath = $targetDir . $fileName;
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
        throw new RuntimeException('Could not save uploaded image.');
    }
    return $fileName;
}

try {
    $db = getDB();
    $editProduct = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        requireCsrfOrFail();
        $action = (string) ($_POST['action'] ?? '');
        if ($action === 'add') {
            $name = sanitize((string) ($_POST['name'] ?? ''));
            $description = sanitize((string) ($_POST['description'] ?? ''));
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $price = (float) ($_POST['price'] ?? 0);
            $stock = (int) ($_POST['stock'] ?? 0);
            if ($name === '' || $categoryId <= 0 || $price <= 0) {
                throw new RuntimeException('Name, category and valid price are required.');
            }
            $slug = slugify($name);
            $imageName = handleProductImageUpload();
            $stmt = $db->prepare(
                'INSERT INTO products (category_id, name, slug, description, price, stock, image)
                 VALUES (:category_id, :name, :slug, :description, :price, :stock, :image)'
            );
            $stmt->execute([
                'category_id' => $categoryId,
                'name' => $name,
                'slug' => $slug . '-' . random_int(100, 999),
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
                'image' => $imageName,
            ]);
            setFlash('success', 'Product added.');
        } elseif ($action === 'edit') {
            $id = (int) ($_POST['id'] ?? 0);
            $name = sanitize((string) ($_POST['name'] ?? ''));
            $description = sanitize((string) ($_POST['description'] ?? ''));
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $price = (float) ($_POST['price'] ?? 0);
            $stock = (int) ($_POST['stock'] ?? 0);
            if ($id <= 0 || $name === '' || $categoryId <= 0 || $price <= 0) {
                throw new RuntimeException('Invalid product data.');
            }
            $stmt = $db->prepare(
                'UPDATE products
                 SET category_id = :category_id, name = :name, description = :description, price = :price, stock = :stock
                 WHERE id = :id'
            );
            $stmt->execute([
                'category_id' => $categoryId,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
                'id' => $id,
            ]);
            setFlash('success', 'Product updated.');
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $stmt = $db->prepare('DELETE FROM products WHERE id = :id');
            $stmt->execute(['id' => $id]);
            setFlash('success', 'Product deleted.');
        }
        redirect('/glowra-beauty/admin/products.php');
    }

    if (!empty($_GET['edit'])) {
        $editId = (int) $_GET['edit'];
        $editStmt = $db->prepare('SELECT id, category_id, name, description, price, stock FROM products WHERE id = :id LIMIT 1');
        $editStmt->execute(['id' => $editId]);
        $editProduct = $editStmt->fetch() ?: null;
    }

    $categories = $db->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
    $products = $db->query(
        'SELECT p.id, p.name, p.price, p.stock, p.slug, c.name AS category_name
         FROM products p LEFT JOIN categories c ON c.id = p.category_id
         ORDER BY p.created_at DESC'
    )->fetchAll();
} catch (Throwable $e) {
    setFlash('error', $e->getMessage());
    $editProduct = null;
    $categories = [];
    $products = [];
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="section container">
    <h1>Manage Products</h1>
    <form method="post" enctype="multipart/form-data" class="card admin-form">
        <?php echo csrfInput(); ?>
        <input type="hidden" name="action" value="<?php echo $editProduct ? 'edit' : 'add'; ?>">
        <?php if ($editProduct): ?>
            <input type="hidden" name="id" value="<?php echo (int) $editProduct['id']; ?>">
        <?php endif; ?>
        <div class="form-group"><label>Name</label><input type="text" name="name" value="<?php echo htmlspecialchars((string) ($editProduct['name'] ?? '')); ?>" required></div>
        <div class="form-group"><label>Category</label>
            <select name="category_id" required>
                <option value="">Select category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo (int) $cat['id']; ?>" <?php echo ((int) ($editProduct['category_id'] ?? 0) === (int) $cat['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars((string) $cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description" rows="3"><?php echo htmlspecialchars((string) ($editProduct['description'] ?? '')); ?></textarea></div>
        <div class="form-group"><label>Price</label><input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars((string) ($editProduct['price'] ?? '')); ?>" required></div>
        <div class="form-group"><label>Stock</label><input type="number" name="stock" value="<?php echo htmlspecialchars((string) ($editProduct['stock'] ?? '0')); ?>"></div>
        <?php if (!$editProduct): ?>
            <div class="form-group"><label>Image</label><input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"></div>
        <?php endif; ?>
        <button class="btn" type="submit"><?php echo $editProduct ? 'Update Product' : 'Add Product'; ?></button>
        <?php if ($editProduct): ?>
            <a class="btn btn-outline" href="/glowra-beauty/admin/products.php">Cancel Edit</a>
        <?php endif; ?>
    </form>

    <div class="table-wrap card">
        <table class="table">
            <thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo htmlspecialchars((string) $product['name']); ?></td>
                        <td><?php echo htmlspecialchars((string) ($product['category_name'] ?? '')); ?></td>
                        <td><?php echo htmlspecialchars(formatPrice((float) $product['price'])); ?></td>
                        <td><?php echo (int) $product['stock']; ?></td>
                        <td>
                            <a class="btn btn-sm" href="/glowra-beauty/admin/products.php?edit=<?php echo (int) $product['id']; ?>">Edit</a>
                            <form method="post">
                                <?php echo csrfInput(); ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int) $product['id']; ?>">
                                <button class="btn btn-outline btn-sm" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
