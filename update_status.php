<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = isset($_POST['id']) ? trim($_POST['id']) : '';
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';
    $counter_number = isset($_POST['counter_number']) ? (int)$_POST['counter_number'] : 1;

    $allowed_status = ['pending', 'preparing', 'ready', 'serving', 'claimed'];

    if ($id === '' || !in_array($status, $allowed_status, true)) {
        echo "invalid";
        exit;
    }

    $patch = ['status' => $status];
    if ($counter_number > 0) {
        $patch['table_number'] = (string)$counter_number;
    }

    $update = supabase_orders_update($id, $patch);

    if ($update['status'] >= 200 && $update['status'] < 300) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "invalid request";
}
?>