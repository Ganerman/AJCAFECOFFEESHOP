<?php
$envLocal = __DIR__ . DIRECTORY_SEPARATOR . '.env.local';
if (is_readable($envLocal)) {
    foreach (file($envLocal, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) {
            continue;
        }
        if (strpos($line, '=') === false) {
            continue;
        }
        list($k, $v) = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v, " \t\"'\r\n");
        if ($k !== '') {
            putenv($k . '=' . $v);
            $_ENV[$k] = $v;
        }
    }
}
$url = getenv('NEXT_PUBLIC_SUPABASE_URL');
$key = getenv('NEXT_PUBLIC_SUPABASE_PUBLISHABLE_DEFAULT_KEY');
if ($url === false) {
    $url = $_ENV['NEXT_PUBLIC_SUPABASE_URL'] ?? '';
}
if ($key === false) {
    $key = $_ENV['NEXT_PUBLIC_SUPABASE_PUBLISHABLE_DEFAULT_KEY'] ?? '';
}
if ($url === '') {
    $url = 'https://dxdvhdlpbruiodsfrlkd.supabase.co';
}
if ($key === '') {
    $key = 'sb_publishable_zxeHHdZzdiBUS7hqs-my4g_zLpwa7ku';
}
define('SUPABASE_URL', (string)$url);
define('SUPABASE_KEY', (string)$key);

function supabase_http_request($method, $path, $body = null, $prefer = null) {
    if (SUPABASE_URL === '' || SUPABASE_KEY === '') {
        return ['status' => 0, 'data' => [], 'raw' => ''];
    }
    $url = rtrim(SUPABASE_URL, '/') . '/rest/v1/' . ltrim($path, '/');

    $headers = [
        'apikey: ' . SUPABASE_KEY,
        'Authorization: Bearer ' . SUPABASE_KEY,
        'Content-Type: application/json'
    ];

    if ($prefer !== null) {
        $headers[] = 'Prefer: ' . $prefer;
    }

    $options = [
        'http' => [
            'method' => strtoupper($method),
            'header' => implode("\r\n", $headers),
            'ignore_errors' => true
        ]
    ];

    if ($body !== null) {
        $options['http']['content'] = json_encode($body);
    }

    $context = stream_context_create($options);
    $raw = @file_get_contents($url, false, $context);
    $status = 0;

    if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $status = (int)$m[1];
    }

    $json = json_decode($raw ?: '', true);
    return [
        'status' => $status,
        'data' => is_array($json) ? $json : [],
        'raw' => $raw
    ];
}

function supabase_orders_table() {
    static $resolved = null;
    if ($resolved !== null) {
        return $resolved;
    }

    $candidates = ['Orders', 'orders'];
    foreach ($candidates as $table) {
        $check = supabase_http_request('GET', $table . '?select=id&limit=1');
        if ($check['status'] !== 404) {
            $resolved = $table;
            return $resolved;
        }
    }

    $resolved = 'Orders';
    return $resolved;
}

function supabase_order_items_table() {
    static $resolved = null;
    if ($resolved !== null) {
        return $resolved;
    }

    $candidates = ['order_items', 'OrderItems'];
    foreach ($candidates as $table) {
        $check = supabase_http_request('GET', $table . '?select=id&limit=1');
        if ($check['status'] !== 404) {
            $resolved = $table;
            return $resolved;
        }
    }

    $resolved = 'order_items';
    return $resolved;
}

function supabase_profiles_table() {
    static $resolved = null;
    if ($resolved !== null) {
        return $resolved;
    }

    $candidates = ['profiles', 'Profiles'];
    foreach ($candidates as $table) {
        $check = supabase_http_request('GET', $table . '?select=id&limit=1');
        if ($check['status'] !== 404) {
            $resolved = $table;
            return $resolved;
        }
    }

    $resolved = 'profiles';
    return $resolved;
}

function supabase_products_table() {
    static $resolved = null;
    if ($resolved !== null) {
        return $resolved;
    }
    $candidates = ['products', 'Products'];
    foreach ($candidates as $table) {
        $check = supabase_http_request('GET', $table . '?select=id&limit=1');
        if ($check['status'] !== 404) {
            $resolved = $table;
            return $resolved;
        }
    }
    $resolved = 'products';
    return $resolved;
}

function supabase_products_get($params = []) {
    $table = supabase_products_table();
    $query = http_build_query($params);
    $path = $table . ($query ? '?' . $query : '');
    return supabase_http_request('GET', $path);
}

function supabase_orders_get($params = []) {
    $table = supabase_orders_table();
    $query = http_build_query($params);
    $path = $table . ($query ? '?' . $query : '');
    return supabase_http_request('GET', $path);
}

function supabase_orders_insert($row) {
    $table = supabase_orders_table();
    return supabase_http_request('POST', $table, [$row], 'return=representation');
}

function supabase_orders_update($id, $patch) {
    $table = supabase_orders_table();
    $path = $table . '?id=eq.' . urlencode((string)$id);
    return supabase_http_request('PATCH', $path, $patch, 'return=representation');
}

function supabase_order_items_get($params = []) {
    $table = supabase_order_items_table();
    $query = http_build_query($params);
    $path = $table . ($query ? '?' . $query : '');
    return supabase_http_request('GET', $path);
}

function supabase_order_items_insert($row) {
    $table = supabase_order_items_table();
    return supabase_http_request('POST', $table, [$row], 'return=representation');
}

function supabase_profiles_get($params = []) {
    $table = supabase_profiles_table();
    $query = http_build_query($params);
    $path = $table . ($query ? '?' . $query : '');
    return supabase_http_request('GET', $path);
}

function supabase_display_orders($statuses = null, $limit = null) {
    $params = [
        'select' => '*',
        'order' => 'created_at.desc'
    ];

    if (is_array($statuses) && !empty($statuses)) {
        $params['status'] = 'in.(' . implode(',', $statuses) . ')';
    }
    if ($limit !== null) {
        $params['limit'] = (int)$limit;
    }

    $ordersResponse = supabase_orders_get($params);
    $orders = $ordersResponse['data'];
    if (empty($orders)) {
        return [];
    }

    $orderIds = [];
    $userIds = [];
    foreach ($orders as $order) {
        if (!empty($order['id'])) {
            $orderIds[] = $order['id'];
        }
        if (!empty($order['user_id'])) {
            $userIds[] = $order['user_id'];
        }
    }

    $itemsByOrderId = [];
    if (!empty($orderIds)) {
        $itemFilter = 'in.(' . implode(',', $orderIds) . ')';
        $itemsResponse = supabase_order_items_get([
            'select' => 'order_id,product_name,quantity',
            'order_id' => $itemFilter
        ]);
        foreach ($itemsResponse['data'] as $item) {
            $oid = $item['order_id'] ?? '';
            if ($oid === '') {
                continue;
            }
            if (!isset($itemsByOrderId[$oid])) {
                $itemsByOrderId[$oid] = [];
            }
            $itemsByOrderId[$oid][] = $item;
        }
    }

    $profilesByUserId = [];
    if (!empty($userIds)) {
        $userFilter = 'in.(' . implode(',', array_unique($userIds)) . ')';
        $profilesResponse = supabase_profiles_get([
            'select' => 'id,full_name,email',
            'id' => $userFilter
        ]);
        foreach ($profilesResponse['data'] as $profile) {
            if (!empty($profile['id'])) {
                $profilesByUserId[$profile['id']] = $profile;
            }
        }
    }

    $normalized = [];
    foreach ($orders as $order) {
        $oid = $order['id'] ?? '';
        $orderItems = $itemsByOrderId[$oid] ?? [];
        $names = [];
        $qty = 0;
        foreach ($orderItems as $it) {
            $name = trim((string)($it['product_name'] ?? 'Item'));
            $lineQty = (int)($it['quantity'] ?? 1);
            $qty += $lineQty;
            $names[] = $name . ' x' . $lineQty;
        }

        $profile = null;
        if (!empty($order['user_id']) && isset($profilesByUserId[$order['user_id']])) {
            $profile = $profilesByUserId[$order['user_id']];
        }

        // Client name for display: registered client from profiles, else walk-in name in notes
        $customer = '';
        if ($profile !== null) {
            $customer = trim((string)($profile['full_name'] ?? ''));
        }
        if ($customer === '' && !empty($order['customer_notes'])) {
            $customer = trim((string)$order['customer_notes']);
        }
        if ($customer === '') {
            $customer = 'Guest';
        }

        $normalized[] = [
            'id' => (string)($order['id'] ?? ''),
            'order_number' => (string)($order['order_number'] ?? ''),
            'status' => (string)($order['status'] ?? 'pending'),
            'counter_number' => (string)($order['table_number'] ?? '1'),
            'customer_name' => $customer,
            'item_name' => empty($names) ? '-' : implode(', ', $names),
            'quantity' => $qty > 0 ? $qty : 1
        ];
    }

    return $normalized;
}
?>