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
        throw new RuntimeException('Invalid session token, refresh and try again.');
    }

    $name = sanitize((string) ($payload['name'] ?? ''));
    $address = sanitize((string) ($payload['address'] ?? ''));
    $city = sanitize((string) ($payload['city'] ?? ''));
    $pin = sanitize((string) ($payload['pin'] ?? ''));
    $phone = sanitize((string) ($payload['phone'] ?? ''));

    if ($name === '' || $address === '' || $city === '' || $pin === '' || $phone === '') {
        throw new RuntimeException('All checkout fields are required.');
    }

    $cartStmt = $db->prepare(
        'SELECT c.product_id, c.quantity, p.price, p.stock
         FROM cart c
         INNER JOIN products p ON p.id = c.product_id
         WHERE c.user_id = :user_id'
    );
    $cartStmt->execute(['user_id' => $userId]);
    $cartItems = $cartStmt->fetchAll();

    if (!$cartItems) {
        throw new RuntimeException('Your cart is empty.');
    }

    $total = 0.0;
    foreach ($cartItems as $item) {
        if ((int) $item['stock'] < (int) $item['quantity']) {
            throw new RuntimeException('One or more products are out of stock.');
        }
        $total += (float) $item['price'] * (int) $item['quantity'];
    }

    $db->beginTransaction();

    $orderStmt = $db->prepare(
        'INSERT INTO orders (user_id, total, status, name, address, phone)
         VALUES (:user_id, :total, :status, :name, :address, :phone)'
    );
    $orderStmt->execute([
        'user_id' => $userId,
        'total' => $total,
        'status' => 'pending',
        'name' => $name,
        'address' => $address . ', ' . $city . ' - ' . $pin,
        'phone' => $phone,
    ]);

    $orderId = (int) $db->lastInsertId();
    $itemStmt = $db->prepare(
        'INSERT INTO order_items (order_id, product_id, quantity, unit_price)
         VALUES (:order_id, :product_id, :quantity, :unit_price)'
    );
    $stockStmt = $db->prepare('UPDATE products SET stock = stock - :quantity WHERE id = :product_id');

    foreach ($cartItems as $item) {
        $itemStmt->execute([
            'order_id' => $orderId,
            'product_id' => (int) $item['product_id'],
            'quantity' => (int) $item['quantity'],
            'unit_price' => (float) $item['price'],
        ]);
        $stockStmt->execute([
            'quantity' => (int) $item['quantity'],
            'product_id' => (int) $item['product_id'],
        ]);
    }

    $clearStmt = $db->prepare('DELETE FROM cart WHERE user_id = :user_id');
    $clearStmt->execute(['user_id' => $userId]);
    $db->commit();

    echo json_encode(['success' => true, 'order_id' => $orderId]);
} catch (Throwable $e) {
    if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
        $db->rollBack();
    }
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
