<?php
include 'db.php';

// LEFT: preparing only | RIGHT: ready only (Supabase order status)
$preparing = array_reverse(supabase_display_orders(['preparing'], 8));
$ready = array_reverse(supabase_display_orders(['ready'], 8));

function badgeClass($status) {
    switch ($status) {
        case 'pending':
            return 'bg-yellow-100 text-yellow-800 border-yellow-200';
        case 'preparing':
            return 'bg-blue-100 text-blue-800 border-blue-200';
        case 'serving':
            return 'bg-purple-100 text-purple-800 border-purple-200';
        case 'ready':
            return 'bg-green-100 text-green-800 border-green-200';
        case 'claimed':
            return 'bg-red-100 text-red-800 border-red-200';
        default:
            return 'bg-orange-100 text-orange-800 border-orange-200';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AJ Cafe Queue Board</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#7b6a6c'
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">

    <div class="min-h-screen flex flex-col">
        
        <!-- Header -->
        <header class="bg-brand text-white shadow-lg shrink-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-5 md:py-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                    <div class="min-w-0">
                        <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold tracking-wide leading-tight">AJ CAFE ORDER QUEUE</h1>
                        <p class="text-stone-200 mt-2 text-sm md:text-base">
                            Please wait for your order number to appear on screen
                        </p>
                    </div>
                    <div class="bg-white/10 rounded-2xl px-4 py-3 sm:text-right sm:shrink-0 w-full sm:w-auto">
                        <p class="text-xs uppercase tracking-widest text-stone-200">Live Queue Display</p>
                        <p id="kiosk-live-label" class="text-lg md:text-xl font-semibold mt-0.5">Live · updating</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main -->
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 md:px-6 py-5 md:py-6 flex flex-col min-h-0">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 md:gap-6 flex-1 items-stretch auto-rows-fr">

                <!-- LEFT: PREPARING -->
                <section class="bg-white rounded-3xl shadow-md border border-stone-200 overflow-hidden flex flex-col min-h-0">
                    <div class="bg-brand px-4 sm:px-6 py-4 border-b border-stone-200 shrink-0">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <h2 class="text-white text-xl sm:text-2xl md:text-3xl font-bold leading-tight">PREPARING</h2>
                            <span class="bg-white/15 text-white text-xs sm:text-sm px-3 py-1 rounded-full whitespace-nowrap self-start sm:self-auto">
                                Status: preparing
                            </span>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5 flex-1 flex flex-col min-h-0">
                        <div id="kiosk-preparing-root">
                        <?php if (!empty($preparing)): ?>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <?php foreach($preparing as $row): ?>
                                    <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4 sm:p-5 shadow-sm flex flex-col min-h-0">
                                        <div class="flex items-start justify-between gap-3 min-w-0">
                                            <div class="min-w-0 flex-1">
                                                <p class="text-xs sm:text-sm text-stone-500 uppercase tracking-wide">Order Number</p>
                                                <h3 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-brand leading-none mt-2 break-words">
                                                    <?php echo htmlspecialchars($row['order_number']); ?>
                                                </h3>
                                            </div>
                                            <span class="inline-flex shrink-0 items-center px-3 py-1 rounded-full text-xs font-semibold border <?php echo badgeClass($row['status']); ?>">
                                                <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                                            </span>
                                        </div>

                                        <div class="mt-5 space-y-2 text-stone-600">
                                            <p><span class="font-semibold text-stone-700">Client:</span> <?php echo htmlspecialchars((string)$row['customer_name']); ?></p>
                                            <p><span class="font-semibold text-stone-700">Item:</span> <?php echo htmlspecialchars((string)$row['item_name']); ?></p>
                                            <p><span class="font-semibold text-stone-700">Qty:</span> <?php echo (int)$row['quantity']; ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center">
                                <p class="text-2xl font-semibold text-brand">No orders preparing</p>
                                <p class="text-stone-500 mt-2">New incoming orders will appear here.</p>
                            </div>
                        <?php endif; ?>
                        </div>
                    </div>
                </section>

                <!-- RIGHT: READY TO SERVE -->
                <section class="bg-white rounded-3xl shadow-md border border-stone-200 overflow-hidden flex flex-col min-h-0">
                    <div class="bg-green-600 px-4 sm:px-6 py-4 border-b border-green-700 shrink-0">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <h2 class="text-white text-xl sm:text-2xl md:text-3xl font-bold leading-tight">READY TO SERVE</h2>
                            <span class="bg-green-500 text-white text-xs sm:text-sm px-3 py-1 rounded-full whitespace-nowrap self-start sm:self-auto">
                                Status: ready
                            </span>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5 flex-1 flex flex-col min-h-0">
                        <div id="kiosk-ready-root">
                        <?php if (!empty($ready)): ?>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <?php foreach($ready as $row): ?>
                                    <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4 sm:p-5 shadow-sm flex flex-col min-h-0">
                                        <div class="flex items-start justify-between gap-3 min-w-0">
                                            <div class="min-w-0 flex-1">
                                                <p class="text-xs sm:text-sm text-stone-500 uppercase tracking-wide">Order Number</p>
                                                <h3 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-brand leading-none mt-2 break-words">
                                                    <?php echo htmlspecialchars($row['order_number']); ?>
                                                </h3>
                                            </div>
                                            <span class="inline-flex shrink-0 items-center px-3 py-1 rounded-full text-xs font-semibold border <?php echo badgeClass($row['status']); ?>">
                                                <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                                            </span>
                                        </div>

                                        <div class="mt-5 space-y-2 text-stone-600">
                                            <p><span class="font-semibold text-stone-700">Client:</span> <?php echo htmlspecialchars((string)$row['customer_name']); ?></p>
                                            <p><span class="font-semibold text-stone-700">Item:</span> <?php echo htmlspecialchars((string)$row['item_name']); ?></p>
                                            <p><span class="font-semibold text-stone-700">Qty:</span> <?php echo (int)$row['quantity']; ?></p>
                                            <p class="text-lg">
                                                <span class="font-semibold text-stone-700">Claim at:</span>
                                                <span class="font-bold text-green-700">Counter <?php echo htmlspecialchars((string)$row['counter_number']); ?></span>
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center">
                                <p class="text-2xl font-semibold text-green-700">No orders ready</p>
                                <p class="text-stone-500 mt-2">Completed orders will appear here.</p>
                            </div>
                        <?php endif; ?>
                        </div>
                    </div>
                </section>

            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-brand text-stone-100 shrink-0 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 md:py-4 text-center text-sm md:text-base">
                Please proceed to the counter once your order appears under
                <span class="font-bold">Ready to Serve</span>.
            </div>
        </footer>
    </div>

    <script>
(function () {
    var POLL_MS = 1000;
    var preparingEl = document.getElementById('kiosk-preparing-root');
    var readyEl = document.getElementById('kiosk-ready-root');
    var liveLabel = document.getElementById('kiosk-live-label');
    if (!preparingEl || !readyEl) return;

    function esc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function badgeClass(status) {
        switch (status) {
            case 'pending': return 'bg-yellow-100 text-yellow-800 border-yellow-200';
            case 'preparing': return 'bg-blue-100 text-blue-800 border-blue-200';
            case 'serving': return 'bg-purple-100 text-purple-800 border-purple-200';
            case 'ready': return 'bg-green-100 text-green-800 border-green-200';
            case 'claimed': return 'bg-red-100 text-red-800 border-red-200';
            default: return 'bg-orange-100 text-orange-800 border-orange-200';
        }
    }

    function cap(s) {
        if (!s) return '';
        return s.charAt(0).toUpperCase() + s.slice(1);
    }

    function cardHtml(row, readySection) {
        var badge = '<span class="inline-flex shrink-0 items-center px-3 py-1 rounded-full text-xs font-semibold border ' + badgeClass(row.status) + '">' + esc(cap(row.status)) + '</span>';
        var claim = '';
        if (readySection) {
            claim = '<p class="text-lg"><span class="font-semibold text-stone-700">Claim at:</span> <span class="font-bold text-green-700">Counter ' + esc(row.counter_number) + '</span></p>';
        }
        return (
            '<div class="rounded-2xl border border-stone-200 bg-stone-50 p-4 sm:p-5 shadow-sm flex flex-col min-h-0">' +
            '<div class="flex items-start justify-between gap-3 min-w-0">' +
            '<div class="min-w-0 flex-1">' +
            '<p class="text-xs sm:text-sm text-stone-500 uppercase tracking-wide">Order Number</p>' +
            '<h3 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-brand leading-none mt-2 break-words">' + esc(row.order_number) + '</h3>' +
            '</div>' + badge + '</div>' +
            '<div class="mt-5 space-y-2 text-stone-600">' +
            '<p><span class="font-semibold text-stone-700">Client:</span> ' + esc(row.customer_name) + '</p>' +
            '<p><span class="font-semibold text-stone-700">Item:</span> ' + esc(row.item_name) + '</p>' +
            '<p><span class="font-semibold text-stone-700">Qty:</span> ' + esc(String((function (q) { q = parseInt(q, 10); return q > 0 ? q : 1; })(row.quantity))) + '</p>' +
            claim +
            '</div></div>'
        );
    }

    function renderSection(el, rows, emptyTitle, emptySub, readySection) {
        if (!rows || !rows.length) {
            var titleClass = readySection ? 'text-green-700' : 'text-brand';
            el.innerHTML =
                '<div class="rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center">' +
                '<p class="text-2xl font-semibold ' + titleClass + '">' + esc(emptyTitle) + '</p>' +
                '<p class="text-stone-500 mt-2">' + esc(emptySub) + '</p></div>';
            return;
        }
        var parts = [];
        for (var i = 0; i < rows.length; i++) {
            parts.push(cardHtml(rows[i], readySection));
        }
        el.innerHTML = '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">' + parts.join('') + '</div>';
    }

    var lastJson = '';

    function tick() {
        fetch('queue_api.php', { cache: 'no-store', credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                var snapshot = JSON.stringify(data);
                if (snapshot === lastJson) {
                    if (liveLabel) liveLabel.textContent = 'Live · ' + new Date().toLocaleTimeString();
                    return;
                }
                lastJson = snapshot;
                renderSection(preparingEl, data.preparing, 'No orders preparing', 'New incoming orders will appear here.', false);
                renderSection(readyEl, data.ready, 'No orders ready', 'Completed orders will appear here.', true);
                if (liveLabel) liveLabel.textContent = 'Live · updated ' + new Date().toLocaleTimeString();
            })
            .catch(function () {
                if (liveLabel) liveLabel.textContent = 'Live · reconnecting…';
            });
    }

    tick();
    setInterval(tick, POLL_MS);
})();
    </script>
</body>
</html>