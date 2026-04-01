<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

include 'db.php';

$preparing = array_reverse(supabase_display_orders(['preparing'], 8));
$ready = array_reverse(supabase_display_orders(['ready'], 8));

echo json_encode([
    'preparing' => $preparing,
    'ready' => $ready,
], JSON_UNESCAPED_UNICODE);
