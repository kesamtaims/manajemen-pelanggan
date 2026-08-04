<?php
require_once 'includes/config.php';

// Kalau sudah login, langsung arahkan ke dashboard
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - <?= APP_NAME ?></title>
<style>
  :root {
    --primary: #7c3aed;
    --primary-dark: #5b21b6;
    --primary-light: #ede9fe;
    --danger: #dc2626;
    --bg: #f5f3ff;
    --card: #ffffff;
    --text: #1e1b4b;
    --muted: #6b7280;
    --border: #e5e7eb;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'Segoe UI', sans-serif; background: linear-gradient(160deg, #1e1b4b 0%, #312e81 100%);
    min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;
  }
  .login-card {
    background: var(--card); border-radius: 16px; padding: 36px 32px; width: 100%; max-width: 380px;
    box-shadow: 0 20px 50px rgba(0,0,0,.25);
  }
  .login-logo { text-align: center; margin-bottom: 24px; }
  .login-logo h2 { font-size: 20px; font-weight: 800; color: var(--primary-dark); }
  .login-logo p { font-size: 12px; color: var(--muted); margin-top: 4px; }
  .form-group { margin-bottom: 16px; }
  label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
  input {
    width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px;
    font-size: 14px; outline: none; transition: .2s;
  }
  input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-light); }
  .btn-login {
    width: 100%; padding: 11px; border: none; border-radius: 8px; background: var(--primary);
    color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; transition: .2s; margin-top: 6px;
  }
  .btn-login:hover { background: var(--primary-dark); }
  .btn-login:disabled { opacity: .6; cursor: not-allowed; }
  .alert-error {
    background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 8px;
    font-size: 13px; margin-bottom: 16px; display: none;
  }
  .login-hint {
    margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border);
    font-size: 12px; color: var(--muted); text-align: center; line-height: 1.6;
  }
  .login-copyright {
    margin-top: 14px; text-align: center; font-size: 11px; color: var(--muted);
  }
  @media (max-width: 480px) {
    .login-card { padding: 28px 20px; }
  }
</style>
</head>
<body>

<div class="login-card">
  <div class="login-logo">
    <h2>👥 <?= APP_NAME ?></h2>
    <p>Silakan login untuk melanjutkan</p>
  </div>

  <div class="alert-error" id="alert-error"></div>

  <form id="form-login">
    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" autocomplete="username" required autofocus>
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" autocomplete="current-password" required>
    </div>
    <button type="submit" class="btn-login" id="btn-submit">Login</button>
  </form>

  <div class="login-hint">
    Demo: <strong>admin</strong> / admin123 &nbsp;·&nbsp; <strong>kasir</strong> / kasir123
  </div>

  <div class="login-copyright">© <?= date('Y') ?> Copyright by Hafizh Hilmi</div>
</div>

<script>
const form = document.getElementById('form-login');
const btn = document.getElementById('btn-submit');
const alertBox = document.getElementById('alert-error');

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  alertBox.style.display = 'none';
  btn.disabled = true;
  btn.textContent = 'Memproses...';

  try {
    const res = await fetch('api.php?action=login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        username: document.getElementById('username').value.trim(),
        password: document.getElementById('password').value
      })
    });
    const j = await res.json();

    if (j.success) {
      window.location.href = 'index.php';
    } else {
      alertBox.textContent = j.error || 'Login gagal.';
      alertBox.style.display = 'block';
      btn.disabled = false;
      btn.textContent = 'Login';
    }
  } catch (err) {
    alertBox.textContent = 'Terjadi kesalahan koneksi. Coba lagi.';
    alertBox.style.display = 'block';
    btn.disabled = false;
    btn.textContent = 'Login';
  }
});
</script>

</body>
</html>
