<?php
ob_start();
session_start();
require_once "php/db_connect.php";

$login_error   = "";
$registered_msg = isset($_GET["registered"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($email !== "" && $password !== "") {
        $stmt = $pdo->prepare("SELECT id, username, email, password FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(["email" => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $dbPass = $user["password"];

            // detect if hashed or plain (legacy)
            if (function_exists("str_starts_with")) {
                $isHashed = str_starts_with($dbPass, '$2y$') || str_starts_with($dbPass, '$argon2');
            } else {
                $isHashed = (substr($dbPass, 0, 4) === '$2y$') || (substr($dbPass, 0, 7) === '$argon2');
            }

            $ok = $isHashed ? password_verify($password, $dbPass) : hash_equals($dbPass, $password);

            if ($ok) {
                session_regenerate_id(true);
                $_SESSION["user_id"]    = $user["id"];
                $_SESSION["user_name"]  = $user["username"];
                $_SESSION["user_email"] = $user["email"];
                session_write_close();

                header("Location: dashboard.php");
                exit;
            }
        }

        $login_error = "Incorrect email or password.";
    } else {
        $login_error = "Please enter email and password.";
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

  <title>Login — Smart Home Energy Management System</title>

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
      max-width:420px;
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
      height:32px;
      width:32px;
      border-radius:10px;
      background:radial-gradient(circle at 10% 0,#bfdbfe,#2563eb);
      display:flex;
      align-items:center;
      justify-content:center;
      color:#f9fafb;
      font-weight:800;
      font-size:.9rem;
      flex-shrink:0;
    }
    .brand-text{
      font-size:.8rem;
      line-height:1.1;
    }
    .brand-text span:first-child{
      font-weight:800;
      color:var(--text);
    }
    .brand-text span:last-child{
      color:var(--muted);
    }

    .auth-title{
      margin-bottom:4px;
    }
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
    .small-link:hover{
      text-decoration:underline;
    }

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

    .alert{
      font-size:.8rem;
    }

    .btn-home{
      font-size:.75rem;
      padding:4px 9px;
      border-radius:10px;
    }

    @media (max-width:480px){
      .auth-card{
        padding:16px 14px 14px;
      }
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
      <a href="index.php" class="btn btn-outline-secondary btn-home">
        <i class="fa-solid fa-arrow-left me-1"></i> Home
      </a>
    </div>

    <h1 class="h5 fw-bold auth-title">Login</h1>
    <p class="auth-subtitle">Sign in to view real-time usage and appliance status.</p>

    <?php if ($registered_msg): ?>
      <div class="alert alert-success py-2 mb-2">
        Account created. Please log in.
      </div>
    <?php endif; ?>

    <?php if ($login_error): ?>
      <div class="alert alert-danger py-2 mb-2">
        <?= htmlspecialchars($login_error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <div class="input-group">
          <span class="input-group-text">
            <i class="fa-solid fa-envelope"></i>
          </span>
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
          <span class="input-group-text">
            <i class="fa-solid fa-lock"></i>
          </span>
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

      <button type="submit" class="btn-main mb-2">
        <i class="fa-solid fa-right-to-bracket me-1"></i> Login
      </button>

      <div class="extra-row">
        Don’t have an account?
        <a href="register.php" class="small-link">Create one</a>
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
    const root   = document.documentElement;
    const stored = localStorage.getItem("sp_theme") || "light";
    root.setAttribute("data-theme", stored);
  })();

  // Toggle password visibility
  const toggleBtn = document.getElementById("togglePassword");
  if (toggleBtn) {
    toggleBtn.addEventListener("click", () => {
      const input = document.getElementById("password");
      const icon  = toggleBtn.querySelector("i");
      if (!input || !icon) return;

      const isPass = input.type === "password";
      input.type = isPass ? "text" : "password";

      icon.classList.toggle("fa-eye");
      icon.classList.toggle("fa-eye-slash");
    });
  }

  // Service worker for PWA
  if ("serviceWorker" in navigator) {
    window.addEventListener("load", function () {
      navigator.serviceWorker.register("sw.js").catch(console.error);
    });
  }
</script>
</body>
</html>
