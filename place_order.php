<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $product_id = trim($_POST['product_id'] ?? '');
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));

    if ($customer_name === '' || $product_id === '') {
        echo "<p>Invalid order.</p>";
        echo '<a href="menu.php">Back to Menu</a>';
        exit;
    }

    $lookup = supabase_products_get([
        'select' => 'id,name,price',
        'id' => 'eq.' . $product_id,
        'limit' => 1
    ]);

    $row = null;
    if (($lookup['status'] >= 200 && $lookup['status'] < 300) && !empty($lookup['data'][0])) {
        $row = $lookup['data'][0];
    }

    if ($row === null) {
        echo "<p>Product not found.</p>";
        echo '<a href="menu.php">Back to Menu</a>';
        exit;
    }

    $item_name = trim((string)($row['name'] ?? 'Item'));
    $unitPrice = (float)($row['price'] ?? 0);
    if ($unitPrice < 0) {
        $unitPrice = 0;
    }
    $lineTotal = $unitPrice * $quantity;

    $result = supabase_orders_get([
        'select' => 'order_number',
        'order' => 'created_at.desc',
        'limit' => 1
    ]);
    $nextId = 1;

    if (!empty($result['data'])) {
        $lastOrderNumber = (string)($result['data'][0]['order_number'] ?? '');
        if (preg_match('/(\d+)$/', $lastOrderNumber, $matches)) {
            $nextId = ((int)$matches[1]) + 1;
        }
    }

    $order_number = str_pad((string)$nextId, 4, "0", STR_PAD_LEFT);

    $insert = supabase_orders_insert([
        'order_number' => $order_number,
        'status' => 'pending',
        'order_type' => 'walkin',
        'subtotal' => $lineTotal,
        'total' => $lineTotal,
        'customer_notes' => $customer_name,
        'table_number' => '1'
    ]);

    if ($insert['status'] >= 200 && $insert['status'] < 300) {
        $orderId = $insert['data'][0]['id'] ?? null;
        if ($orderId) {
            $itemRow = [
                'order_id' => $orderId,
                'product_id' => $product_id,
                'product_name' => $item_name,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal
            ];
            supabase_order_items_insert($itemRow);
        }

        echo "<h2>Order placed successfully!</h2>";
        echo "<p>Your Order ID is: <strong>$order_number</strong></p>";
        echo '<a href="menu.php">Back to Menu</a>';
    } else {
        echo "Error placing order. Response: " . htmlspecialchars($insert['raw'] ?: 'unknown');
    }
}
?>
