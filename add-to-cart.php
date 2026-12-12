<?php
session_set_cookie_params(0);
session_start();
require 'config/db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// បង្ខំឱ្យ PDO បោះ error ជា exception (បើមិនដូច្នេះ error នឹងស្ងាត់)
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$productId = (int) ($_POST['id'] ?? 0);
$name      = trim($_POST['name'] ?? '');
$price     = (float) ($_POST['price'] ?? 0);
$image     = $_POST['image'] ?? '';
$qty       = max(1, (int) ($_POST['quantity'] ?? 1));
$size      = $_POST['size'] ?? '';
$color     = $_POST['color'] ?? '';

if ($productId <= 0 || $name === '') {
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit;
}

// ===== 1) រក្សាទុកក្នុង session =====
$key = (string) $productId;

if (isset($_SESSION['cart'][$key])) {
    $_SESSION['cart'][$key]['quantity'] += $qty;
} else {
    $_SESSION['cart'][$key] = [
        'id'       => $productId,
        'name'     => $name,
        'price'    => $price,
        'image'    => $image,
        'quantity' => $qty,
        'size'     => $size,
        'color'    => $color,
    ];
}

// ===== 2) រក្សាទុកក្នុង database =====
$dbError = null;
$userId  = $_SESSION['user_id'] ?? null;

if ($userId === null) {
    $dbError = 'NO_USER_ID: session មិនមាន user_id';
} else {
    try {
        $userId = (int) $userId;

        $stmt = $conn->prepare(
            'SELECT id FROM cart
             WHERE user_id = ? AND product_id = ? AND size = ? AND color = ?'
        );
        $stmt->execute([$userId, $productId, $size, $color]);
        $row = $stmt->fetch();

        if ($row) {
            $conn->prepare('UPDATE cart SET quantity = quantity + ? WHERE id = ?')
                 ->execute([$qty, $row['id']]);
        } else {
            $conn->prepare(
                'INSERT INTO cart (user_id, product_id, name, price, image, quantity, size, color)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([$userId, $productId, $name, $price, $image, $qty, $size, $color]);
        }
    } catch (PDOException $e) {
        $dbError = $e->getMessage();
    }
}

// ===== 3) គណនាចំនួនសរុប =====
$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $cartCount += (int) $item['quantity'];
}

echo json_encode([
    'success'   => true,
    'cartCount' => $cartCount,
    'dbError'   => $dbError,
    'userId'    => $userId
]);
exit;

