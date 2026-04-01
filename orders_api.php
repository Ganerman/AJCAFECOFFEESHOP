<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

include 'db.php';

$orders = supabase_display_orders();

echo json_encode(['orders' => $orders], JSON_UNESCAPED_UNICODE);
