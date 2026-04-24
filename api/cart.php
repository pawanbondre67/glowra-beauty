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
    $action = (string) ($payload['action'] ?? '');
    $productId = (int) ($payload['product_id'] ?? 0);
    $quantity = max(1, (int) ($payload['quantity'] ?? 1));

    if (!in_array($action, ['add', 'update', 'remove', 'count'], true)) {
        throw new RuntimeException('Invalid cart action.');
    }

    if ($action === 'count') {
        echo json_encode(['success' => true, 'cart_count' => getCartCount($userId)]);
        exit;
    }

    if ($productId <= 0) {
        throw new RuntimeException('Invalid product.');
    }

    if ($action === 'add') {
        $stmt = $db->prepare('SELECT id, quantity FROM cart WHERE user_id = :user_id AND product_id = :product_id LIMIT 1');
        $stmt->execute(['user_id' => $userId, 'product_id' => $productId]);
        $row = $stmt->fetch();

        if ($row) {
            $newQty = (int) $row['quantity'] + $quantity;
            $updateStmt = $db->prepare('UPDATE cart SET quantity = :quantity WHERE id = :id');
            $updateStmt->execute(['quantity' => $newQty, 'id' => (int) $row['id']]);
        } else {
            $insertStmt = $db->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (:user_id, :product_id, :quantity)');
            $insertStmt->execute(['user_id' => $userId, 'product_id' => $productId, 'quantity' => $quantity]);
        }
    }

    if ($action === 'update') {
        $stmt = $db->prepare('UPDATE cart SET quantity = :quantity WHERE user_id = :user_id AND product_id = :product_id');
        $stmt->execute(['quantity' => $quantity, 'user_id' => $userId, 'product_id' => $productId]);
    }

    if ($action === 'remove') {
        $stmt = $db->prepare('DELETE FROM cart WHERE user_id = :user_id AND product_id = :product_id');
        $stmt->execute(['user_id' => $userId, 'product_id' => $productId]);
    }

    echo json_encode([
        'success' => true,
        'message' => 'Cart updated.',
        'cart_count' => getCartCount($userId),
    ]);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
