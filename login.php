<?php
session_start();
if (isset($_SESSION['admin'])) { header('Location: dashboard.php'); exit; }

require_once '../db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$user]);
    $admin = $stmt->fetch();

    if ($admin && $admin['password'] === $pass) {
        session_regenerate_id(true);
        $_SESSION['admin']    = $admin['username'];
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-ar="تسجيل دخول المشرف" data-en="Admin Login">تسجيل دخول المشرف</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/styles.css">
  <style>
    body {
      font-family: 'Cairo', sans-serif;
      background: linear-gradient(135deg, #01579b, #0288d1, #29b6f6);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      direction: rtl;
    }
    .login-card {
      border-radius: 20px;
      padding: 40px;
      max-width: 420px;
      width: 100%;
      box-shadow: 0 24px 55px rgba(1,87,155,.4);
      border: none;
      background: #fff;
      position: relative;
      overflow: hidden;
    }
    .login-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 5px;
      background: linear-gradient(to right, #01579b, #29b6f6, #f9a825);
    }
    .login-logo {
      width: 70px; height: 70px;
      background: linear-gradient(135deg, #01579b, #0288d1);
      border-radius: 18px;
      display: flex; align-items: center; justify-content: center;
      font-size: 30px;
      margin: 0 auto 16px;
      box-shadow: 0 6px 20px rgba(2,136,209,.4);
    }
    .login-card .form-control {
      border-radius: 10px;
      padding: 11px 14px;
      font-family: 'Cairo', sans-serif;
    }
    .login-card .form-control:focus {
      border-color: #0288d1;
      box-shadow: 0 0 0 3px rgba(41,182,246,.18);
    }
    .btn-login {
      background: linear-gradient(135deg, #01579b, #0288d1);
      border: none; border-radius: 10px;
      padding: 12px; font-weight: 900;
      font-family: 'Cairo', sans-serif;
      font-size: 15px;
      transition: transform 0.25s, box-shadow 0.25s;
    }
    .btn-login:hover {
      background: linear-gradient(135deg, #013a6b, #01579b);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(1,87,155,.4);
    }
    .hint-box {
      background: #e3f2fd;
      border-radius: 10px;
      font-size: 12px;
      color: #0288d1;
      padding: 10px 14px;
      text-align: center;
      margin-top: 14px;
    }
    /* dark mode للصفحة */
    body.dark-mode {
      background: linear-gradient(135deg, #001226, #011f3f, #012a4a) !important;
    }
    body.dark-mode .login-card {
      background: #011f3f !important;
      color: #e1f5fe !important;
    }
    body.dark-mode .login-card h2 { color: #b3e5fc !important; }
    body.dark-mode .login-card .form-control {
      background: #012a4a !important;
      color: #e1f5fe !important;
      border-color: rgba(41,182,246,.3) !important;
    }
    body.dark-mode .hint-box {
      background: #012a4a !important;
      color: #b3e5fc !important;
    }
    body.dark-mode .text-muted { color: #6baed6 !important; }
    body.dark-mode a { color: #29b6f6 !important; }
  </style>
</head>
<body>

<div class="login-card">
  <div class="text-center mb-4">
    <div class="login-logo">🎓</div>
    <h2 style="color:#01579b;font-weight:900;font-size:20px;"
        data-ar="لوحة تحكم المشرف" data-en="Admin Dashboard">لوحة تحكم المشرف</h2>
    <p class="text-muted" style="font-size:13px;"
       data-ar="دليل فعاليات الجامعة الافتراضية" data-en="Virtual University Events Guide">
      دليل فعاليات الجامعة الافتراضية
    </p>
  </div>

  <?php if ($error): ?>
  <div class="alert alert-danger py-2" style="border-radius:10px;font-size:13px;">
    ⚠️ <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <?php if (isset($_GET['logged_out'])): ?>
  <div class="alert alert-success py-2" style="border-radius:10px;font-size:13px;">
    ✅ <span data-ar="تم تسجيل الخروج بنجاح." data-en="Logged out successfully.">تم تسجيل الخروج بنجاح.</span>
  </div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label fw-bold" style="color:#01579b;"
             data-ar="اسم المستخدم" data-en="Username">اسم المستخدم</label>
      <input type="text" name="username" class="form-control"
             placeholder="admin"
             data-ar-placeholder="admin"
             data-en-placeholder="admin"
             value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
             required autofocus>
    </div>
    <div class="mb-4">
      <label class="form-label fw-bold" style="color:#01579b;"
             data-ar="كلمة المرور" data-en="Password">كلمة المرور</label>
      <input type="password" name="password" class="form-control"
             placeholder="••••••"
             data-ar-placeholder="••••••"
             data-en-placeholder="••••••"
             required>
    </div>
    <button type="submit" class="btn btn-login btn-primary w-100">
      🔐 <span data-ar="تسجيل الدخول" data-en="Login">تسجيل الدخول</span>
    </button>
  </form>

  <div class="text-center mt-3">
    <a href="../index.php" style="font-size:13px;color:#0288d1;text-decoration:none;">
      ← <span data-ar="العودة للموقع" data-en="Back to Site">العودة للموقع</span>
    </a>
  </div>

  <div class="hint-box">
    🔑 user: <strong>admin</strong> &nbsp;|&nbsp; pass: <strong>admin</strong>
  </div>
</div>

<!-- أزرار اللغة والوضع الليلي -->
<div style="position:fixed;top:16px;left:16px;display:flex;gap:8px;z-index:9999;">
  <img src="../assets/img/A (2).png" alt="AR" id="lang-ar" class="flag-icon"
       title="العربية" style="width:36px;height:24px;cursor:pointer;border-radius:5px;border:2px solid rgba(255,255,255,.5);">
  <img src="../assets/img/E.png" alt="EN" id="lang-en" class="flag-icon"
       title="English" style="width:36px;height:24px;cursor:pointer;border-radius:5px;border:2px solid rgba(255,255,255,.5);">
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/main.js"></script>
</body>
</html>