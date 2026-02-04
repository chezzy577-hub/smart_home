<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"])) exit;

$userId = intval($_SESSION["user_id"]);
$stmt = $pdo->prepare("SELECT username, email FROM users WHERE id=:id LIMIT 1");
$stmt->execute(["id"=>$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$username = $user["username"] ?? "User";
$email    = $user["email"] ?? "user@example.com";
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/iframe-theme.css">

  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f8f9fa;
      padding: 1rem;
    }

    .card-iframe {
      background-color: #fff;
      border-radius: 1rem;
      box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1);
      padding: 2rem 1.5rem;
      max-width: 400px;
      margin: 0 auto;
    }

    .card-iframe h5 {
      font-size: 1.25rem;
      margin-bottom: 1.5rem;
      text-align: center;
    }

    .card-iframe .alert {
      font-size: 0.9rem;
    }

    .btn-back {
      margin-top: 1rem;
      background-color: #6c757d;
      color: #fff;
    }

    .btn-back:hover {
      background-color: #5a6268;
      color: #fff;
    }

    input.form-control {
      border-radius: 0.5rem;
    }

    button.btn-primary {
      border-radius: 0.5rem;
    }
  </style>
</head>
<body>

  <div class="card-iframe">

    <h5 class="fw-bold">Edit Profile</h5>

    <?php if(isset($_GET["saved"])): ?>
      <div class="alert alert-success text-center">Profile updated!</div>
    <?php endif; ?>

    <form action="php/update_profile.php" method="POST">
      <label class="form-label fw-bold">Full Name</label>
      <input class="form-control mb-3" name="username"
             value="<?= htmlspecialchars($username) ?>" required>

      <label class="form-label fw-bold">Email Address</label>
      <input class="form-control mb-4" type="email" name="email"
             value="<?= htmlspecialchars($email) ?>" required>

      <button type="submit" class="btn btn-primary w-100 fw-bold">Save Changes</button>
    </form>

    <button type="button" class="btn btn-back w-100 fw-bold"
            onclick="window.parent.goToSettingsFromOverlay()">
      Back to Settings
    </button>

  </div>

</body>
</html>
