<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require __DIR__ . '/../includes/seo-head.php'; ?>
    <?php require __DIR__ . '/../includes/favicon-links.php'; ?>
    <?php require __DIR__ . '/../includes/gtag.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= h_asset('/css/index.css') ?>">
    <style>
        .admin-login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at top, #18181b, #000000);
            font-family: 'Outfit', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #fff;
        }

        .admin-login-card {
            width: 100%;
            max-width: 420px;
            background: rgba(12, 12, 12, 0.95);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 32px 28px;
            box-shadow: 0 24px 80px rgba(0, 0, 0, 0.7);
            text-align: center;
        }

        .admin-login-logo {
            width: 160px;
            margin-bottom: 20px;
        }

        .admin-login-card h1 {
            font-size: 1.7rem;
            margin-bottom: 4px;
        }

        .admin-login-sub {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 24px;
        }

        .admin-login-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
            text-align: left;
        }

        .admin-login-form label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: rgba(255, 255, 255, 0.6);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .admin-login-form input {
            background: rgba(24, 24, 27, 0.9);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px 14px;
            color: #fff;
            font-size: 0.9rem;
            outline: none;
            width: 100%;
            box-sizing: border-box;
        }

        .admin-login-form input:focus {
            border-color: #e8251a;
            box-shadow: 0 0 0 1px rgba(232, 37, 26, 0.4);
        }

        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.75rem;
            font-weight: 500;
            cursor: pointer;
        }

        .admin-login-error {
            margin-top: 6px;
            padding: 8px 10px;
            border-radius: 10px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fecaca;
            font-size: 0.8rem;
            display: none;
        }

        .admin-login-btn {
            margin-top: 12px;
            width: 100%;
            padding: 12px 14px;
            border-radius: 999px;
            border: none;
            background: linear-gradient(135deg, #e8251a, #f97316);
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: transform 0.1s, box-shadow 0.1s, opacity 0.1s;
        }

        .admin-login-btn:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.7);
        }

        .admin-login-btn:disabled {
            opacity: 0.7;
            cursor: default;
        }
    </style>
</head>

<body>
    <div class="admin-login-page">
        <div class="admin-login-card">
            <img src="/img/logo.png" alt="FIT24" class="admin-login-logo">
            <h1>Admin Login</h1>
            <p class="admin-login-sub">Secure access to FIT24 control panel</p>

            <form id="adminLoginForm" class="admin-login-form">
                <label>
                    Admin Name
                    <input type="text" id="adminName" placeholder="Enter admin name" required>
                </label>
                <label>
                    Password
                    <div class="password-wrapper">
                        <input type="password" id="adminPassword" placeholder="Enter password" required>
                        <button type="button" class="password-toggle" id="togglePassword">View</button>
                    </div>
                </label>

                <div id="loginError" class="admin-login-error" role="alert">Invalid admin name or password</div>

                <button type="submit" class="admin-login-btn" id="loginBtn">Login</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const pwdInput = document.getElementById('adminPassword');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                this.textContent = 'Hide';
            } else {
                pwdInput.type = 'password';
                this.textContent = 'View';
            }
        });

        document.getElementById('adminLoginForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const username = document.getElementById('adminName').value.trim();
            const password = document.getElementById('adminPassword').value;
            const errorDiv = document.getElementById('loginError');
            const loginBtn = document.getElementById('loginBtn');

            errorDiv.style.display = 'none';
            loginBtn.textContent = 'Please wait...';
            loginBtn.disabled = true;

            /* .php path works even when Apache rewrite for /api/admin/login is off */
            fetch('/api/admin/login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'same-origin',
                body: JSON.stringify({ username: username, password: password })
            })
                .then(function (res) {
                    return res.text().then(function (text) {
                        var data = {};
                        try {
                            data = text ? JSON.parse(text) : {};
                        } catch (e) {
                            return {
                                parseError: true,
                                status: res.status,
                                raw: text.slice(0, 120)
                            };
                        }
                        return { ok: res.ok, status: res.status, data: data };
                    });
                })
                .then(function (result) {
                    if (result.parseError) {
                        errorDiv.textContent = 'Login service unreachable (not JSON). Open /api/admin/login.php in the browser or check hosting rewrites. HTTP ' + result.status;
                        errorDiv.style.display = 'block';
                        loginBtn.textContent = 'Login';
                        loginBtn.disabled = false;
                        return;
                    }
                    if (result.ok && result.data && result.data.ok) {
                        window.location.href = '/admin.php';
                        return;
                    }
                    errorDiv.textContent = (result.data && result.data.error) ? result.data.error : 'Invalid admin name or password';
                    errorDiv.style.display = 'block';
                    loginBtn.textContent = 'Login';
                    loginBtn.disabled = false;
                })
                .catch(function () {
                    errorDiv.textContent = 'Network error — check connection and try again.';
                    errorDiv.style.display = 'block';
                    loginBtn.textContent = 'Login';
                    loginBtn.disabled = false;
                });
        });
    </script>
</body>

</html>
