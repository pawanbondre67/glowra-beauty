<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
if (isLoggedIn()) {
    header('Location: /glowra-beauty/index.php');
    exit;
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="container">
    <div class="auth-wrap">
        <h1>Login</h1>
        <form method="post" action="/glowra-beauty/api/auth.php">
            <input type="hidden" name="action" value="login">
            <?php echo csrfInput(); ?>
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            <button class="btn" type="submit">Login</button>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
