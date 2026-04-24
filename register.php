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
        <h1>Create Account</h1>
        <form method="post" action="/glowra-beauty/api/auth.php">
            <input type="hidden" name="action" value="register">
            <?php echo csrfInput(); ?>
            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input id="confirm_password" type="password" name="confirm_password" required>
            </div>
            <button class="btn" type="submit">Register</button>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
