<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please login first.']);
    exit;
}

try {
    $db = getDB();
    $userId = (int) $_SESSION['user_id'];
    $payload = json_decode((string) file_get_contents('php://input'), true) ?? $_POST;
    if (!verifyCsrfToken((string) ($payload['csrf_token'] ?? ''))) {
        throw new RuntimeException('Invalid request token.');
    }
    $action = (string) ($payload['action'] ?? 'toggle');
    $productId = (int) ($payload['product_id'] ?? 0);

    if ($productId <= 0) {
        throw new RuntimeException('Invalid product.');
    }

    if ($action === 'remove') {
        $delStmt = $db->prepare('DELETE FROM wishlist WHERE user_id = :user_id AND product_id = :product_id');
        $delStmt->execute(['user_id' => $userId, 'product_id' => $productId]);
        echo json_encode(['success' => true, 'message' => 'Removed from wishlist.', 'wishlist_count' => getWishlistCount($userId), 'state' => 'removed']);
        exit;
    }

    $stmt = $db->prepare('SELECT id FROM wishlist WHERE user_id = :user_id AND product_id = :product_id LIMIT 1');
    $stmt->execute(['user_id' => $userId, 'product_id' => $productId]);
    $exists = $stmt->fetch();

    if ($exists) {
        $delStmt = $db->prepare('DELETE FROM wishlist WHERE id = :id');
        $delStmt->execute(['id' => (int) $exists['id']]);
        echo json_encode(['success' => true, 'message' => 'Removed from wishlist.', 'wishlist_count' => getWishlistCount($userId), 'state' => 'removed']);
        exit;
    }

    $insertStmt = $db->prepare('INSERT INTO wishlist (user_id, product_id) VALUES (:user_id, :product_id)');
    $insertStmt->execute(['user_id' => $userId, 'product_id' => $productId]);
    echo json_encode(['success' => true, 'message' => 'Added to wishlist.', 'wishlist_count' => getWishlistCount($userId), 'state' => 'added']);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
