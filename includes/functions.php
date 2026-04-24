<?php
declare(strict_types=1);
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/db.php';

function sanitize(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header("Location: {$url}");
    exit;
}

function formatPrice(float $price): string
{
    return 'Rs. ' . number_format($price, 2);
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['csrf_token'];
}

function csrfInput(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
}

function verifyCsrfToken(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

function requireCsrfOrFail(): void
{
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        throw new RuntimeException('Invalid CSRF token. Please refresh and try again.');
    }
}

function getCartCount(int $userId): int
{
    $db = getDB();
    $stmt = $db->prepare('SELECT COALESCE(SUM(quantity), 0) AS item_count FROM cart WHERE user_id = :user_id');
    $stmt->execute(['user_id' => $userId]);
    return (int) ($stmt->fetch()['item_count'] ?? 0);
}

function getWishlistCount(int $userId): int
{
    $db = getDB();
    $stmt = $db->prepare('SELECT COUNT(*) AS item_count FROM wishlist WHERE user_id = :user_id');
    $stmt->execute(['user_id' => $userId]);
    return (int) ($stmt->fetch()['item_count'] ?? 0);
}
