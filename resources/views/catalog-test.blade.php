<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catalog API Test</title>
    <style>
        :root {
            --bg: #f6faf8;
            --card: #fff;
            --text: #11233b;
            --muted: #58657a;
            --primary: #0b69c9;
            --primary-dark: #094f98;
            --line: #d9e3ef;
            --ok: #15703a;
            --err: #b33131;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background: linear-gradient(150deg, #f4f8ff 0%, #eef8f2 100%);
        }
        .container { max-width: 1180px; margin: 20px auto; padding: 0 14px; }
        h1 { margin: 0 0 8px; font-size: 30px; }
        p { margin: 0 0 16px; color: var(--muted); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(330px, 1fr)); gap: 12px; }
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(16, 36, 62, 0.06);
            padding: 14px;
        }
        h2 { margin: 0 0 10px; font-size: 22px; }
        .field { margin-bottom: 10px; }
        label { display: block; font-size: 13px; margin-bottom: 6px; color: var(--muted); }
        input, textarea, select {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 9px 10px;
            font-size: 14px;
            background: #fff;
        }
        textarea { min-height: 90px; resize: vertical; }
        button {
            border: 0;
            border-radius: 8px;
            padding: 8px 12px;
            background: var(--primary);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: var(--primary-dark); }
        button.secondary {
            background: #eef3f9;
            color: #1f3a59;
            border: 1px solid #d4deec;
        }
        .row { display: flex; gap: 8px; flex-wrap: wrap; }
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
        .result { grid-column: 1 / -1; }
        .mono { font-family: Consolas, "Courier New", monospace; }
        .small { font-size: 12px; color: var(--muted); margin-top: 8px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Catalog API Test UI</h1>
    <p>Test Category and Product CRUD APIs quickly. Create token in <a href="/auth-test" target="_blank">/auth-test</a> first.</p>

    <div class="grid">
        <section class="card">
            <h2>Auth Token</h2>
            <div class="field">
                <label for="token">Bearer Token (Admin token for create/update/delete)</label>
                <input id="token" placeholder="Paste token here">
            </div>
            <div class="row">
                <button id="saveTokenBtn" class="secondary">Save Token</button>
                <button id="clearTokenBtn" class="secondary">Clear Token</button>
            </div>
            <p class="small">Saved in localStorage key: <span class="mono">auth_test_token</span></p>
        </section>

        <section class="card">
            <h2>Category CRUD</h2>
            <div class="field"><label for="catId">Category ID (for update/delete/show)</label><input id="catId" type="number" min="1"></div>
            <div class="field"><label for="catName">Name</label><input id="catName" value="Electronics"></div>
            <div class="field"><label for="catSlug">Slug</label><input id="catSlug" value="electronics"></div>
            <div class="field"><label for="catParentId">Parent ID (optional)</label><input id="catParentId" type="number" min="1"></div>
            <div class="field"><label for="catSort">Sort Order</label><input id="catSort" type="number" min="0" value="0"></div>
            <div class="field">
                <label for="catActive">Is Active</label>
                <select id="catActive">
                    <option value="1" selected>true</option>
                    <option value="0">false</option>
                </select>
            </div>
            <div class="row">
                <button id="catCreate">Create</button>
                <button id="catUpdate">Update</button>
                <button id="catDelete">Delete</button>
                <button id="catShow" class="secondary">Show One</button>
                <button id="catList" class="secondary">List</button>
            </div>
        </section>

        <section class="card">
            <h2>Product CRUD</h2>
            <div class="field"><label for="proId">Product ID (for update/delete/show)</label><input id="proId" type="number" min="1"></div>
            <div class="field"><label for="proCategoryId">Category ID</label><input id="proCategoryId" type="number" min="1"></div>
            <div class="field"><label for="proSku">SKU</label><input id="proSku" value="SKU-1001"></div>
            <div class="field"><label for="proName">Name</label><input id="proName" value="Sample Phone"></div>
            <div class="field"><label for="proSlug">Slug</label><input id="proSlug" value="sample-phone"></div>
            <div class="field"><label for="proPrice">Price</label><input id="proPrice" type="number" step="0.01" min="0" value="199.99"></div>
            <div class="field"><label for="proStock">Stock Quantity</label><input id="proStock" type="number" min="0" value="20"></div>
            <div class="field"><label for="proBrand">Brand (product details)</label><input id="proBrand" value="DemoBrand"></div>
            <div class="field"><label for="proDescription">Description (product details)</label><textarea id="proDescription">Demo product description.</textarea></div>
            <div class="row">
                <button id="proCreate">Create</button>
                <button id="proUpdate">Update</button>
                <button id="proDelete">Delete</button>
                <button id="proShow" class="secondary">Show One</button>
                <button id="proList" class="secondary">List</button>
            </div>
        </section>

        <section class="card result">
            <h2>Response</h2>
            <div id="status" class="pill ok">Ready</div>
            <textarea id="output" class="mono" style="min-height: 260px;" readonly></textarea>
        </section>
    </div>
</div>

<script>
    const tokenKey = 'auth_test_token';
    const tokenInput = document.getElementById('token');
    const output = document.getElementById('output');
    const status = document.getElementById('status');

    tokenInput.value = localStorage.getItem(tokenKey) || '';

    function setStatus(ok, text) {
        status.className = `pill ${ok ? 'ok' : 'err'}`;
        status.textContent = text;
    }

    function show(data) {
        output.value = typeof data === 'string' ? data : JSON.stringify(data, null, 2);
    }

    function token() {
        return tokenInput.value.trim();
    }

    function numVal(id) {
        const value = document.getElementById(id).value.trim();
        return value === '' ? null : Number(value);
    }

    async function callApi(path, method = 'GET', body = null, withAuth = false) {
        const headers = { Accept: 'application/json' };
        if (body !== null) headers['Content-Type'] = 'application/json';
        if (withAuth && token()) headers['Authorization'] = `Bearer ${token()}`;

        const res = await fetch(path, {
            method,
            headers,
            body: body !== null ? JSON.stringify(body) : null
        });

        const contentType = res.headers.get('content-type') || '';
        const data = contentType.includes('application/json') ? await res.json() : await res.text();
        setStatus(res.ok, `${method} ${path} -> ${res.status}`);
        show(data);
        if (!res.ok) throw new Error(`Request failed: ${res.status}`);
        return data;
    }

    // Token buttons
    document.getElementById('saveTokenBtn').addEventListener('click', () => {
        localStorage.setItem(tokenKey, token());
        setStatus(true, 'Token saved');
    });
    document.getElementById('clearTokenBtn').addEventListener('click', () => {
        tokenInput.value = '';
        localStorage.removeItem(tokenKey);
        setStatus(true, 'Token cleared');
    });

    // Category actions
    document.getElementById('catCreate').addEventListener('click', async () => {
        const body = {
            name: document.getElementById('catName').value,
            slug: document.getElementById('catSlug').value,
            parent_id: numVal('catParentId'),
            sort_order: Number(document.getElementById('catSort').value || 0),
            is_active: document.getElementById('catActive').value === '1'
        };
        try { await callApi('/api/categories', 'POST', body, true); } catch (e) {}
    });

    document.getElementById('catUpdate').addEventListener('click', async () => {
        const id = numVal('catId');
        if (!id) return setStatus(false, 'Category ID is required for update');
        const body = {
            name: document.getElementById('catName').value,
            slug: document.getElementById('catSlug').value,
            parent_id: numVal('catParentId'),
            sort_order: Number(document.getElementById('catSort').value || 0),
            is_active: document.getElementById('catActive').value === '1'
        };
        try { await callApi(`/api/categories/${id}`, 'PUT', body, true); } catch (e) {}
    });

    document.getElementById('catDelete').addEventListener('click', async () => {
        const id = numVal('catId');
        if (!id) return setStatus(false, 'Category ID is required for delete');
        try { await callApi(`/api/categories/${id}`, 'DELETE', null, true); } catch (e) {}
    });

    document.getElementById('catShow').addEventListener('click', async () => {
        const id = numVal('catId');
        if (!id) return setStatus(false, 'Category ID is required for show');
        try { await callApi(`/api/categories/${id}`); } catch (e) {}
    });

    document.getElementById('catList').addEventListener('click', async () => {
        try { await callApi('/api/categories'); } catch (e) {}
    });

    // Product actions
    function productBody() {
        return {
            category_id: numVal('proCategoryId'),
            sku: document.getElementById('proSku').value,
            name: document.getElementById('proName').value,
            slug: document.getElementById('proSlug').value,
            price: Number(document.getElementById('proPrice').value),
            stock_quantity: Number(document.getElementById('proStock').value || 0),
            is_active: true,
            details: {
                brand: document.getElementById('proBrand').value,
                description: document.getElementById('proDescription').value
            }
        };
    }

    document.getElementById('proCreate').addEventListener('click', async () => {
        try { await callApi('/api/products', 'POST', productBody(), true); } catch (e) {}
    });

    document.getElementById('proUpdate').addEventListener('click', async () => {
        const id = numVal('proId');
        if (!id) return setStatus(false, 'Product ID is required for update');
        try { await callApi(`/api/products/${id}`, 'PUT', productBody(), true); } catch (e) {}
    });

    document.getElementById('proDelete').addEventListener('click', async () => {
        const id = numVal('proId');
        if (!id) return setStatus(false, 'Product ID is required for delete');
        try { await callApi(`/api/products/${id}`, 'DELETE', null, true); } catch (e) {}
    });

    document.getElementById('proShow').addEventListener('click', async () => {
        const id = numVal('proId');
        if (!id) return setStatus(false, 'Product ID is required for show');
        try { await callApi(`/api/products/${id}`); } catch (e) {}
    });

    document.getElementById('proList').addEventListener('click', async () => {
        try { await callApi('/api/products'); } catch (e) {}
    });
</script>
</body>
</html>
