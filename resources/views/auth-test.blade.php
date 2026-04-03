<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auth API Test</title>
    <style>
        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --text: #10243e;
            --muted: #4f5f76;
            --primary: #0b66c3;
            --primary-dark: #084d93;
            --border: #d9e2ef;
            --ok: #0f7a39;
            --err: #c23030;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(140deg, #f4f8ff 0%, #eef6f2 100%);
            color: var(--text);
        }

        .container {
            max-width: 960px;
            margin: 24px auto;
            padding: 0 16px;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        p {
            margin: 0 0 18px;
            color: var(--muted);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 14px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
            box-shadow: 0 8px 24px rgba(16, 36, 62, 0.06);
        }

        h2 {
            margin: 0 0 12px;
            font-size: 18px;
        }

        .field {
            margin-bottom: 10px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            color: var(--muted);
        }

        input, textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px;
            font-size: 14px;
            background: #fff;
        }

        textarea {
            min-height: 260px;
            resize: vertical;
            font-family: Consolas, "Courier New", monospace;
            font-size: 12px;
        }

        .row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        button {
            border: 0;
            border-radius: 8px;
            padding: 9px 12px;
            background: var(--primary);
            color: #fff;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        button:hover {
            background: var(--primary-dark);
        }

        button.secondary {
            background: #eef3f9;
            color: #1f3a59;
            border: 1px solid #d4deec;
        }

        .pill {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .ok {
            color: var(--ok);
            background: #e8f9ee;
            border: 1px solid #bdeacb;
        }

        .err {
            color: var(--err);
            background: #fff0f0;
            border: 1px solid #f6c9c9;
        }

        .small {
            font-size: 12px;
            color: var(--muted);
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Auth API Local Test UI</h1>
    <p>Use this page to test <code>/api/auth/register</code>, <code>/api/auth/login</code>, <code>/api/auth/me</code>, and <code>/api/auth/logout</code>.</p>

    <div class="grid">
        <section class="card" id="register">
            <h2>Register</h2>
            <div class="field">
                <label for="regName">Name</label>
                <input id="regName" value="John Doe">
            </div>
            <div class="field">
                <label for="regEmail">Email</label>
                <input id="regEmail" value="john@example.com">
            </div>
            <div class="field">
                <label for="regPassword">Password</label>
                <input id="regPassword" type="password" value="password123">
            </div>
            <div class="field">
                <label for="regPasswordConfirm">Confirm Password</label>
                <input id="regPasswordConfirm" type="password" value="password123">
            </div>
            <button id="registerBtn">Register</button>
        </section>

        <section class="card" id="login">
            <h2>Login</h2>
            <div class="field">
                <label for="loginEmail">Email</label>
                <input id="loginEmail" value="john@example.com">
            </div>
            <div class="field">
                <label for="loginPassword">Password</label>
                <input id="loginPassword" type="password" value="password123">
            </div>
            <button id="loginBtn">Login</button>
        </section>

        <section class="card">
            <h2>Token + Protected Routes</h2>
            <div class="field">
                <label for="tokenInput">Bearer Token</label>
                <input id="tokenInput" placeholder="Paste token or login/register to auto-fill">
            </div>
            <div class="row">
                <button id="meBtn">Get Me</button>
                <button id="logoutBtn">Logout</button>
                <button id="saveTokenBtn" class="secondary">Save Token</button>
                <button id="clearTokenBtn" class="secondary">Clear Token</button>
            </div>
            <p class="small">Token is saved in <code>localStorage</code> as <code>auth_test_token</code>.</p>
        </section>

        <section class="card" style="grid-column: 1 / -1;">
            <h2>Response</h2>
            <div id="statusPill" class="pill ok">Ready</div>
            <textarea id="output" readonly></textarea>
        </section>
    </div>
</div>

<script>
    const tokenKey = 'auth_test_token';
    const tokenInput = document.getElementById('tokenInput');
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

    async function apiCall(url, method = 'GET', body = null, useToken = false) {
        const headers = { 'Accept': 'application/json' };
        if (body) {
            headers['Content-Type'] = 'application/json';
        }
        if (useToken && tokenInput.value.trim()) {
            headers['Authorization'] = `Bearer ${tokenInput.value.trim()}`;
        }

        const res = await fetch(url, {
            method,
            headers,
            body: body ? JSON.stringify(body) : null
        });

        let data;
        const contentType = res.headers.get('content-type') || '';
        if (contentType.includes('application/json')) {
            data = await res.json();
        } else {
            data = await res.text();
        }

        setStatus(res.ok, `${method} ${url} -> ${res.status}`);
        setOutput(data);

        if (!res.ok) {
            throw new Error(`Request failed with status ${res.status}`);
        }

        return data;
    }

    document.getElementById('registerBtn').addEventListener('click', async () => {
        try {
            const data = await apiCall('/api/auth/register', 'POST', {
                name: document.getElementById('regName').value,
                email: document.getElementById('regEmail').value,
                password: document.getElementById('regPassword').value,
                password_confirmation: document.getElementById('regPasswordConfirm').value
            });
            if (data.token) {
                tokenInput.value = data.token;
                localStorage.setItem(tokenKey, data.token);
            }
        } catch (e) {
            console.error(e);
        }
    });

    document.getElementById('loginBtn').addEventListener('click', async () => {
        try {
            const data = await apiCall('/api/auth/login', 'POST', {
                email: document.getElementById('loginEmail').value,
                password: document.getElementById('loginPassword').value
            });
            if (data.token) {
                tokenInput.value = data.token;
                localStorage.setItem(tokenKey, data.token);
            }
        } catch (e) {
            console.error(e);
        }
    });

    document.getElementById('meBtn').addEventListener('click', async () => {
        try {
            await apiCall('/api/auth/me', 'GET', null, true);
        } catch (e) {
            console.error(e);
        }
    });

    document.getElementById('logoutBtn').addEventListener('click', async () => {
        try {
            await apiCall('/api/auth/logout', 'POST', {}, true);
        } catch (e) {
            console.error(e);
        }
    });

    document.getElementById('saveTokenBtn').addEventListener('click', () => {
        localStorage.setItem(tokenKey, tokenInput.value.trim());
        setStatus(true, 'Token saved to localStorage');
    });

    document.getElementById('clearTokenBtn').addEventListener('click', () => {
        tokenInput.value = '';
        localStorage.removeItem(tokenKey);
        setStatus(true, 'Token cleared');
        setOutput('');
    });
</script>
</body>
</html>
