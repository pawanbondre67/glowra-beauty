<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

try {
    $db = getDB();
    $users = $db->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
} catch (Throwable $e) {
    setFlash('error', 'Could not load users.');
    $users = [];
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="section container">
    <h1>Registered Users</h1>
    <div class="table-wrap card">
        <table class="table">
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo (int) $user['id']; ?></td>
                        <td><?php echo htmlspecialchars((string) $user['name']); ?></td>
                        <td><?php echo htmlspecialchars((string) $user['email']); ?></td>
                        <td><?php echo htmlspecialchars((string) $user['role']); ?></td>
                        <td><?php echo htmlspecialchars((string) $user['created_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
