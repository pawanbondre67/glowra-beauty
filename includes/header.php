<?php
declare(strict_types=1);
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/functions.php';

$cartCount = 0;
$wishlistCount = 0;
if (isLoggedIn()) {
    try {
        $cartCount = getCartCount((int) $_SESSION['user_id']);
        $wishlistCount = getWishlistCount((int) $_SESSION['user_id']);
    } catch (Throwable $e) {
        $cartCount = 0;
        $wishlistCount = 0;
    }
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
    <title>Glowra Beauty</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/glowra-beauty/assets/css/style.css">
    <link rel="stylesheet" href="/glowra-beauty/assets/css/responsive.css">
    <link rel="stylesheet" href="/glowra-beauty/assets/css/admin.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="logo" href="/glowra-beauty/index.php">Glowra Beauty</a>
        <button class="menu-btn" id="menuBtn" type="button">Menu</button>
        <nav id="siteNav">
            <a href="/glowra-beauty/index.php">Home</a>
            <a href="/glowra-beauty/shop.php">Shop</a>
            <a href="/glowra-beauty/about.php">About</a>
            <a href="/glowra-beauty/contact.php">Contact</a>
            <a href="/glowra-beauty/wishlist.php">Wishlist <span class="badge wishlist-badge"><?php echo $wishlistCount; ?></span></a>
            <a href="/glowra-beauty/cart.php">Cart <span class="badge cart-badge"><?php echo $cartCount; ?></span></a>
            <?php if (isLoggedIn()): ?>
                <a href="/glowra-beauty/profile.php">Profile</a>
                <?php if (isAdmin()): ?>
                    <a href="/glowra-beauty/admin/index.php">Admin</a>
                <?php endif; ?>
                <a href="/glowra-beauty/logout.php">Logout</a>
            <?php else: ?>
                <a href="/glowra-beauty/login.php">Login</a>
                <a href="/glowra-beauty/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main-content">
    <?php if ($flash): ?>
        <div class="container">
            <div class="alert alert-<?php echo htmlspecialchars((string) $flash['type']); ?>">
                <?php echo htmlspecialchars((string) $flash['message']); ?>
            </div>
        </div>
    <?php endif; ?>
