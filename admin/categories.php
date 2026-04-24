<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

try {
    $db = getDB();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        requireCsrfOrFail();
        $action = (string) ($_POST['action'] ?? '');
        if ($action === 'add') {
            $name = sanitize((string) ($_POST['name'] ?? ''));
            if ($name === '') {
                throw new RuntimeException('Category name required.');
            }
            $slug = slugify($name);
            $stmt = $db->prepare('INSERT INTO categories (name, slug) VALUES (:name, :slug)');
            $stmt->execute(['name' => $name, 'slug' => $slug]);
            setFlash('success', 'Category added.');
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $stmt = $db->prepare('DELETE FROM categories WHERE id = :id');
            $stmt->execute(['id' => $id]);
            setFlash('success', 'Category deleted.');
        }
        redirect('/glowra-beauty/admin/categories.php');
    }
    $categories = $db->query('SELECT id, name, slug FROM categories ORDER BY name ASC')->fetchAll();
} catch (Throwable $e) {
    setFlash('error', $e->getMessage());
    $categories = [];
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="section container">
    <h1>Manage Categories</h1>
    <form method="post" class="card admin-form">
        <?php echo csrfInput(); ?>
        <input type="hidden" name="action" value="add">
        <div class="form-group"><label>Category Name</label><input type="text" name="name" required></div>
        <button class="btn" type="submit">Add Category</button>
    </form>

    <div class="table-wrap card">
        <table class="table">
            <thead><tr><th>Name</th><th>Slug</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?php echo htmlspecialchars((string) $category['name']); ?></td>
                        <td><?php echo htmlspecialchars((string) $category['slug']); ?></td>
                        <td>
                            <form method="post">
                                <?php echo csrfInput(); ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int) $category['id']; ?>">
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
