<?php
include 'db.php';

$productsResp = supabase_products_get([
    'select' => 'id,name,price',
    'is_available' => 'eq.true',
    'order' => 'sort_order.asc'
]);
$products = [];
if (($productsResp['status'] >= 200 && $productsResp['status'] < 300) && !empty($productsResp['data'])) {
    $products = $productsResp['data'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Coffee Menu</title>
</head>
<body>
    <h1>Coffee Shop Menu</h1>

    <?php if (empty($products)): ?>
        <p>No menu items available. Check Supabase products and environment variables (NEXT_PUBLIC_SUPABASE_URL, NEXT_PUBLIC_SUPABASE_PUBLISHABLE_DEFAULT_KEY).</p>
    <?php else: ?>
    <form action="place_order.php" method="POST">
        <label>Customer Name:</label><br>
        <input type="text" name="customer_name" required><br><br>

        <label>Select Coffee:</label><br>
        <select name="product_id" required>
            <?php foreach ($products as $p): ?>
                <?php
                $pid = htmlspecialchars((string)($p['id'] ?? ''), ENT_QUOTES, 'UTF-8');
                $pname = htmlspecialchars((string)($p['name'] ?? 'Item'), ENT_QUOTES, 'UTF-8');
                $pprice = htmlspecialchars((string)($p['price'] ?? '0'), ENT_QUOTES, 'UTF-8');
                ?>
                <option value="<?php echo $pid; ?>"><?php echo $pname; ?> — ₱<?php echo $pprice; ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Quantity:</label><br>
        <input type="number" name="quantity" min="1" value="1" required><br><br>

        <button type="submit">Place Order</button>
    </form>
    <?php endif; ?>
</body>
</html>
