<?php
ob_start();
session_start();
require_once "php/db_connect.php";

$reg_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $confirm  = trim($_POST["confirm_password"] ?? "");

    if (!$username || !$email || !$password || !$confirm) {
        $reg_error = "Please complete all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $reg_error = "Invalid email format.";
    } elseif ($password !== $confirm) {
        $reg_error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $reg_error = "Password must be at least 6 characters.";
    } else {
        $st = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email=:e");
        $st->execute([":e" => $email]);
        if ($st->fetchColumn() > 0) {
            $reg_error = "Email is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins = $pdo->prepare(
                "INSERT INTO users (username, email, password, created_at)
                 VALUES(:u,:e,:p,NOW())"
            );
            if ($ins->execute([":u"=>$username, ":e"=>$email, ":p"=>$hash])) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $reg_error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />

  <!-- PWA -->
  <link rel="manifest" href="manifest.json" />
  <meta name="theme-color" content="#0981e4" />

  <title>Register — Smart Home Energy Management System</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    :root{
      --bg:#f5f7fb;
      --card:#ffffff;
      --accent:#0d6efd;
      --accent2:#36a1ff;
      --text:#0f172a;
      --muted:#6b7280;
      --border:rgba(148,163,184,0.35);
    }
    [data-theme="dark"]{
      --bg:#020617;
      --card:#020617;
      --accent:#60a5fa;
      --accent2:#38bdf8;
      --text:#e5e7eb;
      --muted:#a1a1aa;
      --border:rgba(75,85,99,0.8);
    }

    *{ box-sizing:border-box; }

    body{
      margin:0;
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:20px;
      font-family:"Inter","Segoe UI",system-ui,-apple-system,Roboto,Arial,sans-serif;
      background:radial-gradient(circle at top,#dbeafe 0,var(--bg) 55%);
      color:var(--text);
    }
    [data-theme="dark"] body{
      background:
        radial-gradient(circle at top,rgba(37,99,235,0.18) 0,var(--bg) 60%),
        linear-gradient(180deg,#020617,#000000);
    }

    .auth-container{
      width:100%;
      max-width:460px;
    }

    .auth-card{
      background:var(--card);
      border-radius:20px;
      border:1px solid var(--border);
      overflow:hidden;
      box-shadow:0 18px 45px rgba(15,23,42,0.35);
      padding:18px 18px 16px;
    }

    .logo-row{
      display:flex;
      align-items:center;
      justify-content:space-between;
      margin-bottom:10px;
      gap:8px;
    }
    .brand-mini{
      display:flex;
      align-items:center;
      gap:8px;
    }
    .brand-circle{
      height:32px;width:32px;border-radius:10px;
      background:radial-gradient(circle at 10% 0,#bfdbfe,#2563eb);
      display:flex;align-items:center;justify-content:center;
      color:#f9fafb;font-weight:800;font-size:.9rem;
      flex-shrink:0;
    }
    .brand-text{font-size:.8rem;line-height:1.1;}
    .brand-text span:first-child{font-weight:800;color:var(--text);}
    .brand-text span:last-child{color:var(--muted);}

    .auth-title{margin-bottom:4px;}
    .auth-subtitle{
      font-size:.85rem;
      color:var(--muted);
      margin-bottom:9px;
    }

    .form-label{
      font-size:.8rem;
      font-weight:600;
    }

    .form-control{
      font-size:.9rem;
      border-radius:12px;
      border:1px solid var(--border);
      background-color:var(--bg);
      color:var(--text);
    }
    .form-control:focus{
      box-shadow:none;
      border-color:var(--accent);
    }

    .input-group-text{
      border-radius:12px 0 0 12px;
      border-color:var(--border);
      background:transparent;
      color:var(--muted);
    }
    .input-group .btn{
      border-radius:0 12px 12px 0;
    }

    .btn-main{
      width:100%;
      border:none;
      padding:9px 14px;
      border-radius:12px;
      font-size:.9rem;
      font-weight:800;
      background:linear-gradient(135deg,var(--accent),var(--accent2));
      color:#f9fafb;
      box-shadow:0 12px 26px rgba(37,99,235,0.6);
    }
    .btn-main:hover{
      filter:brightness(1.05);
      color:#ffffff;
    }

    .small-link{
      color:var(--accent);
      text-decoration:none;
      font-weight:600;
    }
    .small-link:hover{text-decoration:underline;}

    .extra-row{
      margin-top:8px;
      font-size:.8rem;
      color:var(--muted);
      text-align:center;
    }

    .system-footer{
      text-align:center;
      margin-top:10px;
      font-size:.75rem;
      color:var(--muted);
    }

    .alert{font-size:.8rem;}

    .btn-back{
      font-size:.75rem;
      padding:4px 9px;
      border-radius:10px;
    }

    @media (max-width:480px){
      .auth-card{ padding:16px 14px 14px; }
    }
  </style>
</head>
<body>

<div class="auth-container">
  <div class="auth-card">

    <div class="logo-row">
      <div class="brand-mini">
        <div class="brand-circle">SE</div>
        <div class="brand-text">
          <span>SMART ENERGY</span><br>
          <span>ENERGY MANAGEMENT SYSTEM</span>
        </div>
      </div>
      <a href="login.php" class="btn btn-outline-secondary btn-back">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to login
      </a>
    </div>

    <h1 class="h5 fw-bold auth-title">Register</h1>
    <p class="auth-subtitle">Fill in your details to create an account.</p>

    <?php if ($reg_error): ?>
      <div class="alert alert-danger py-2 mb-2">
        <?= htmlspecialchars($reg_error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="mb-3">
        <label class="form-label" for="username">Full Name</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
          <input type="text"
                 id="username"
                 name="username"
                 class="form-control"
                 placeholder="Your name"
                 required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
          <input type="email"
                 id="email"
                 name="email"
                 class="form-control"
                 placeholder="you@example.com"
                 required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
          <input type="password"
                 id="password"
                 name="password"
                 class="form-control"
                 placeholder="••••••••"
                 required>
          <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Show/Hide password">
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="confirm_password">Confirm Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
          <input type="password"
                 id="confirm_password"
                 name="confirm_password"
                 class="form-control"
                 placeholder="Repeat password"
                 required>
          <button class="btn btn-outline-secondary" type="button" id="toggleConfirm" aria-label="Show/Hide confirm password">
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-main mb-2">
        <i class="fa-solid fa-user-plus me-1"></i> Create account
      </button>

      <div class="extra-row">
        Already have an account?
        <a href="login.php" class="small-link">Login</a>
      </div>
    </form>
  </div>

  <div class="system-footer">
    © <?= date("Y") ?> Smart Home Energy Management System
  </div>
</div>

<script>
  // Apply saved theme (same key as other pages)
  (function () {
    const root = document.documentElement;
    const stored = localStorage.getItem("sp_theme") || "light";
    root.setAttribute("data-theme", stored);
  })();

  function setupToggle(btnId, inputId){
    const btn = document.getElementById(btnId);
    const input = document.getElementById(inputId);
    if (!btn || !input) return;

    btn.addEventListener("click", () => {
      const icon = btn.querySelector("i");
      const isPass = input.type === "password";
      input.type = isPass ? "text" : "password";
      icon.classList.toggle("fa-eye");
      icon.classList.toggle("fa-eye-slash");
    });
  }
  setupToggle("togglePassword","password");
  setupToggle("toggleConfirm","confirm_password");

  // Service worker for PWA
  if ("serviceWorker" in navigator) {
    window.addEventListener("load", function () {
      navigator.serviceWorker.register("sw.js").catch(console.error);
    });
  }
</script>
</body>
</html>
