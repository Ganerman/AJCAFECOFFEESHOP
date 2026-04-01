<?php
include 'db.php';
$orders = supabase_display_orders();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orders</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    margin: 0;
    padding: 15px;
}

h1 {
    margin-bottom: 15px;
}

.orders-live {
    font-size: 13px;
    color: #666;
    margin: -8px 0 12px 0;
}

/* ===== TABLE (DESKTOP) ===== */
.table-view {
    display: block;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

th {
    background: #6b3e26;
    color: white;
}

button {
    padding: 6px 10px;
    border: none;
    cursor: pointer;
    color: white;
    border-radius: 5px;
    margin: 2px;
    font-size: 12px;
}

.btn-preparing { background: orange; color:black; }
.btn-ready { background: green; }
.btn-claimed { background: gray; }

input {
    width: 55px;
    padding: 4px;
}

/* ===== CARD (MOBILE) ===== */
.card-view {
    display: none;
}

.card {
    background: white;
    border-radius: 10px;
    padding: 12px;
    margin-bottom: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.card h2 {
    margin: 0;
    font-size: 22px;
    color: #6b3e26;
}

.card p {
    margin: 5px 0;
    font-size: 13px;
}

.actions {
    margin-top: 8px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .table-view { display: none; }
    .card-view { display: block; }
}
</style>

</head>
<body>

<h1>Orders</h1>
<p id="orders-live" class="orders-live">Live · updating</p>

<!-- DESKTOP TABLE -->
<div class="table-view">
<table>
<tr>
    <th>Order</th>
    <th>Customer</th>
    <th>Item</th>
    <th>Qty</th>
    <th>Status</th>
    <th>Counter</th>
    <th>Action</th>
</tr>
<tbody id="orders-tbody">
<?php foreach($orders as $row): ?>
<tr>
    <td><?php echo htmlspecialchars((string)$row['order_number']); ?></td>
    <td><?php echo htmlspecialchars((string)$row['customer_name']); ?></td>
    <td><?php echo htmlspecialchars((string)$row['item_name']); ?></td>
    <td><?php echo htmlspecialchars((string)$row['quantity']); ?></td>
    <td id="status-d-<?php echo htmlspecialchars((string)$row['id']); ?>"><?php echo htmlspecialchars((string)$row['status']); ?></td>
    <td>
        <input type="number" id="counter-d-<?php echo htmlspecialchars((string)$row['id']); ?>" value="<?php echo htmlspecialchars((string)$row['counter_number']); ?>">
    </td>
    <td>
        <button type="button" class="btn-preparing" data-act="prep" data-oid="<?php echo htmlspecialchars((string)$row['id']); ?>">Prep</button>
        <button type="button" class="btn-ready" data-act="ready" data-oid="<?php echo htmlspecialchars((string)$row['id']); ?>">Ready</button>
        <button type="button" class="btn-claimed" data-act="done" data-oid="<?php echo htmlspecialchars((string)$row['id']); ?>">Done</button>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<!-- MOBILE CARDS -->
<div class="card-view" id="orders-cards-root">
<?php 
foreach($orders as $row): 
?>
<div class="card">
    <h2>#<?php echo htmlspecialchars((string)$row['order_number']); ?></h2>

    <p><b>Customer:</b> <?php echo htmlspecialchars((string)$row['customer_name']); ?></p>
    <p><b>Item:</b> <?php echo htmlspecialchars((string)$row['item_name']); ?></p>
    <p><b>Qty:</b> <?php echo htmlspecialchars((string)$row['quantity']); ?></p>

    <p><b>Status:</b> 
        <span id="status-m-<?php echo htmlspecialchars((string)$row['id']); ?>">
            <?php echo htmlspecialchars((string)$row['status']); ?>
        </span>
    </p>

    <p>
        <b>Counter:</b>
        <input type="number" id="counter-m-<?php echo htmlspecialchars((string)$row['id']); ?>" value="<?php echo htmlspecialchars((string)$row['counter_number']); ?>">
    </p>

    <div class="actions">
        <button type="button" class="btn-preparing" data-act="prep" data-oid="<?php echo htmlspecialchars((string)$row['id']); ?>">Prep</button>
        <button type="button" class="btn-ready" data-act="ready" data-oid="<?php echo htmlspecialchars((string)$row['id']); ?>">Ready</button>
        <button type="button" class="btn-claimed" data-act="done" data-oid="<?php echo htmlspecialchars((string)$row['id']); ?>">Done</button>
    </div>
</div>
<?php endforeach; ?>
</div>

<script>
(function () {
    var POLL_MS = 1500;
    var tbody = document.getElementById('orders-tbody');
    var cardsRoot = document.getElementById('orders-cards-root');
    var liveEl = document.getElementById('orders-live');
    var lastJson = '';

    function esc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function rowHtml(o) {
        var id = esc(o.id);
        return (
            '<tr>' +
            '<td>' + esc(o.order_number) + '</td>' +
            '<td>' + esc(o.customer_name) + '</td>' +
            '<td>' + esc(o.item_name) + '</td>' +
            '<td>' + esc(String(o.quantity)) + '</td>' +
            '<td id="status-d-' + id + '">' + esc(o.status) + '</td>' +
            '<td><input type="number" id="counter-d-' + id + '" value="' + esc(String(o.counter_number)) + '"></td>' +
            '<td>' +
            '<button type="button" class="btn-preparing" data-act="prep" data-oid="' + id + '">Prep</button> ' +
            '<button type="button" class="btn-ready" data-act="ready" data-oid="' + id + '">Ready</button> ' +
            '<button type="button" class="btn-claimed" data-act="done" data-oid="' + id + '">Done</button>' +
            '</td></tr>'
        );
    }

    function cardHtml(o) {
        var id = esc(o.id);
        return (
            '<div class="card">' +
            '<h2>#' + esc(o.order_number) + '</h2>' +
            '<p><b>Customer:</b> ' + esc(o.customer_name) + '</p>' +
            '<p><b>Item:</b> ' + esc(o.item_name) + '</p>' +
            '<p><b>Qty:</b> ' + esc(String(o.quantity)) + '</p>' +
            '<p><b>Status:</b> <span id="status-m-' + id + '">' + esc(o.status) + '</span></p>' +
            '<p><b>Counter:</b> <input type="number" id="counter-m-' + id + '" value="' + esc(String(o.counter_number)) + '"></p>' +
            '<div class="actions">' +
            '<button type="button" class="btn-preparing" data-act="prep" data-oid="' + id + '">Prep</button> ' +
            '<button type="button" class="btn-ready" data-act="ready" data-oid="' + id + '">Ready</button> ' +
            '<button type="button" class="btn-claimed" data-act="done" data-oid="' + id + '">Done</button>' +
            '</div></div>'
        );
    }

    function renderAll(orders) {
        if (!tbody || !cardsRoot) return;
        var rows = (orders || []).map(rowHtml).join('');
        tbody.innerHTML = rows;
        cardsRoot.innerHTML = (orders || []).map(cardHtml).join('');
        bindActions();
    }

    function getCounter(id) {
        var a = document.getElementById('counter-d-' + id);
        var b = document.getElementById('counter-m-' + id);
        var el = a || b;
        return el ? el.value : '1';
    }

    function setStatus(id, status) {
        var d = document.getElementById('status-d-' + id);
        var m = document.getElementById('status-m-' + id);
        if (d) d.textContent = status;
        if (m) m.textContent = status;
    }

    window.updateOrder = function (id, status) {
        var counter = getCounter(id);
        fetch('update_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id) + '&status=' + encodeURIComponent(status) + '&counter_number=' + encodeURIComponent(counter)
        })
            .then(function (res) { return res.text(); })
            .then(function (data) {
                if (String(data).trim() === 'success') {
                    setStatus(id, status);
                    lastJson = '';
                }
            });
    };

    function bindActions() {
        document.querySelectorAll('[data-act][data-oid]').forEach(function (btn) {
            btn.onclick = function () {
                var id = btn.getAttribute('data-oid');
                var act = btn.getAttribute('data-act');
                var map = { prep: 'preparing', ready: 'ready', done: 'claimed' };
                if (id && map[act]) window.updateOrder(id, map[act]);
            };
        });
    }

    bindActions();

    function tick() {
        fetch('orders_api.php', { cache: 'no-store', credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                var snapshot = JSON.stringify(data.orders || []);
                if (snapshot === lastJson) {
                    if (liveEl) liveEl.textContent = 'Live · ' + new Date().toLocaleTimeString();
                    return;
                }
                lastJson = snapshot;
                renderAll(data.orders || []);
                if (liveEl) liveEl.textContent = 'Live · updated ' + new Date().toLocaleTimeString();
            })
            .catch(function () {
                if (liveEl) liveEl.textContent = 'Live · reconnecting…';
            });
    }

    tick();
    setInterval(tick, POLL_MS);
})();
</script>

</body>
</html>
