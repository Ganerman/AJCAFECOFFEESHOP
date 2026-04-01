<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST['id']);
    $counter_number = intval($_POST['counter_number']);

    $servingOrders = supabase_orders_get([
        'select' => 'id',
        'status' => 'eq.serving'
    ]);

    if (!empty($servingOrders['data'])) {
        foreach ($servingOrders['data'] as $servingOrder) {
            supabase_orders_update((string)$servingOrder['id'], ['status' => 'pending']);
        }
    }

    $update = supabase_orders_update($id, [
        'status' => 'serving',
        'table_number' => (string)$counter_number
    ]);

    if ($update['status'] >= 200 && $update['status'] < 300) {
        header("Location: orders.php");
        exit;
    } else {
        echo "Error updating order.";
    }
}
?>