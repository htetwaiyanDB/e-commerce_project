<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order API Test</title>
    <style>
        :root {
            --bg: #f4f8ff;
            --card: #fff;
            --text: #10243e;
            --muted: #57667d;
            --line: #d8e2ef;
            --primary: #0d67c2;
            --primary-dark: #0b5098;
            --ok: #13723a;
            --err: #c03030;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background: linear-gradient(150deg, #f4f8ff 0%, #eef8f4 100%);
        }
        .container { max-width: 1180px; margin: 20px auto; padding: 0 14px; }
        h1 { margin: 0 0 8px; font-size: 30px; }
        p { margin: 0 0 16px; color: var(--muted); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 12px; }
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 14px;
            box-shadow: 0 8px 24px rgba(16, 36, 62, 0.06);
        }
        h2 { margin: 0 0 10px; font-size: 21px; }
        .field { margin-bottom: 10px; }
        label { display: block; margin-bottom: 6px; font-size: 13px; color: var(--muted); }
        input, textarea, select {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 9px 10px;
            font-size: 14px;
            background: #fff;
        }
        textarea { min-height: 100px; resize: vertical; font-family: Consolas, "Courier New", monospace; }
        .row { display: flex; flex-wrap: wrap; gap: 8px; }
        button {
            border: 0;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 600;
            background: var(--primary);
            color: #fff;
            cursor: pointer;
        }
        button:hover { background: var(--primary-dark); }
        button.secondary {
            background: #eef3f9;
            color: #1f3a59;
            border: 1px solid #d4deec;
        }
        .result { grid-column: 1 / -1; }
        .pill {
            display: inline-block;
            margin-bottom: 10px;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .ok { color: var(--ok); background: #e8f7ee; border: 1px solid #bfe9cc; }
        .err { color: var(--err); background: #fff0f0; border: 1px solid #f3c9c9; }
        .small { color: var(--muted); font-size: 12px; margin-top: 8px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Order API Test UI</h1>
    <p>Create and test Orders + Order Details API. Get token from <a href="/auth-test" target="_blank">/auth-test</a>.</p>

    <div class="grid">
        <section class="card">
            <h2>Token</h2>
            <div class="field">
                <label for="token">Bearer Token</label>
                <input id="token" placeholder="Paste token here">
            </div>
            <div class="row">
                <button id="saveTokenBtn" class="secondary">Save Token</button>
                <button id="clearTokenBtn" class="secondary">Clear Token</button>
            </div>
            <p class="small">Uses localStorage key <code>auth_test_token</code>.</p>
        </section>

        <section class="card">
            <h2>Create Order</h2>
            <div class="field"><label for="customerName">Customer Name</label><input id="customerName" value="John Customer"></div>
            <div class="field"><label for="customerEmail">Customer Email</label><input id="customerEmail" value="john@example.com"></div>
            <div class="field"><label for="customerPhone">Customer Phone</label><input id="customerPhone" value="+1-555-0100"></div>
            <div class="field"><label for="shippingLine1">Shipping Address Line 1</label><input id="shippingLine1" value="123 Main Street"></div>
            <div class="field"><label for="shippingCity">Shipping City</label><input id="shippingCity" value="New York"></div>
            <div class="field"><label for="shippingCountry">Shipping Country (2 letters)</label><input id="shippingCountry" value="US"></div>
            <div class="field"><label for="shippingTotal">Shipping Total</label><input id="shippingTotal" type="number" min="0" step="0.01" value="5"></div>
            <div class="field">
                <label for="itemsJson">Order Items JSON</label>
                <textarea id="itemsJson">[
  { "product_id": 1, "quantity": 1 },
  { "product_id": 2, "quantity": 2, "discount_total": 2, "tax_total": 1.5 }
]</textarea>
            </div>
            <button id="createOrderBtn">Create Order</button>
        </section>

        <section class="card">
            <h2>Order Actions</h2>
            <div class="field"><label for="orderId">Order ID</label><input id="orderId" type="number" min="1"></div>
            <div class="field">
                <label for="status">Status (admin update)</label>
                <select id="status">
                    <option value="pending">pending</option>
                    <option value="processing">processing</option>
                    <option value="completed">completed</option>
                    <option value="cancelled">cancelled</option>
                </select>
            </div>
            <div class="field">
                <label for="paymentStatus">Payment Status (admin update)</label>
                <select id="paymentStatus">
                    <option value="unpaid">unpaid</option>
                    <option value="paid">paid</option>
                    <option value="refunded">refunded</option>
                </select>
            </div>
            <div class="field">
                <label for="shippingStatus">Shipping Status (admin update)</label>
                <select id="shippingStatus">
                    <option value="pending">pending</option>
                    <option value="packed">packed</option>
                    <option value="shipped">shipped</option>
                    <option value="delivered">delivered</option>
                </select>
            </div>
            <div class="row">
                <button id="listOrdersBtn" class="secondary">List Orders</button>
                <button id="showOrderBtn" class="secondary">Show Order</button>
                <button id="updateOrderBtn">Update Order (Admin)</button>
                <button id="deleteOrderBtn">Delete Order (Admin)</button>
            </div>
        </section>

        <section class="card result">
            <h2>Response</h2>
            <div id="statusPill" class="pill ok">Ready</div>
            <textarea id="output" style="min-height:260px" readonly></textarea>
        </section>
    </div>
</div>

<script>
    const tokenKey = 'auth_test_token';
    const tokenInput = document.getElementById('token');
    const output = document.getElementById('output');
    const statusPill = document.getElementById('statusPill');

    tokenInput.value = localStorage.getItem(tokenKey) || '';

    function setStatus(ok, text) {
        statusPill.className = `pill ${ok ? 'ok' : 'err'}`;
        statusPill.textContent = text;
    }

    function setOutput(data) {
        output.value = typeof data === 'string' ? data : JSON.stringify(data, null, 2);
    }

    function getToken() {
        return tokenInput.value.trim();
    }

    function getOrderId() {
        const value = document.getElementById('orderId').value.trim();
        return value ? Number(value) : null;
    }

    async function callApi(url, method = 'GET', body = null, useAuth = true) {
        const headers = { Accept: 'application/json' };
        if (body !== null) headers['Content-Type'] = 'application/json';
        if (useAuth && getToken()) headers['Authorization'] = `Bearer ${getToken()}`;

        const res = await fetch(url, {
            method,
            headers,
            body: body !== null ? JSON.stringify(body) : null
        });

        const contentType = res.headers.get('content-type') || '';
        const data = contentType.includes('application/json') ? await res.json() : await res.text();
        setStatus(res.ok, `${method} ${url} -> ${res.status}`);
        setOutput(data);
        if (!res.ok) throw new Error(`Request failed: ${res.status}`);
        return data;
    }

    document.getElementById('saveTokenBtn').addEventListener('click', () => {
        localStorage.setItem(tokenKey, getToken());
        setStatus(true, 'Token saved');
    });

    document.getElementById('clearTokenBtn').addEventListener('click', () => {
        tokenInput.value = '';
        localStorage.removeItem(tokenKey);
        setStatus(true, 'Token cleared');
    });

    document.getElementById('createOrderBtn').addEventListener('click', async () => {
        try {
            const items = JSON.parse(document.getElementById('itemsJson').value);
            const body = {
                customer_name: document.getElementById('customerName').value,
                customer_email: document.getElementById('customerEmail').value,
                customer_phone: document.getElementById('customerPhone').value,
                shipping_address_line1: document.getElementById('shippingLine1').value,
                shipping_city: document.getElementById('shippingCity').value,
                shipping_country: document.getElementById('shippingCountry').value,
                shipping_total: Number(document.getElementById('shippingTotal').value || 0),
                items: items
            };
            await callApi('/api/orders', 'POST', body, true);
        } catch (e) {
            setStatus(false, `Invalid request: ${e.message}`);
        }
    });

    document.getElementById('listOrdersBtn').addEventListener('click', async () => {
        try {
            await callApi('/api/orders', 'GET', null, true);
        } catch (e) {}
    });

    document.getElementById('showOrderBtn').addEventListener('click', async () => {
        const id = getOrderId();
        if (!id) return setStatus(false, 'Order ID is required');
        try {
            await callApi(`/api/orders/${id}`, 'GET', null, true);
        } catch (e) {}
    });

    document.getElementById('updateOrderBtn').addEventListener('click', async () => {
        const id = getOrderId();
        if (!id) return setStatus(false, 'Order ID is required');
        const body = {
            status: document.getElementById('status').value,
            payment_status: document.getElementById('paymentStatus').value,
            shipping_status: document.getElementById('shippingStatus').value
        };
        try {
            await callApi(`/api/orders/${id}`, 'PUT', body, true);
        } catch (e) {}
    });

    document.getElementById('deleteOrderBtn').addEventListener('click', async () => {
        const id = getOrderId();
        if (!id) return setStatus(false, 'Order ID is required');
        try {
            await callApi(`/api/orders/${id}`, 'DELETE', null, true);
        } catch (e) {}
    });
</script>
</body>
</html>
