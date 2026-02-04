<?php
session_start();
require_once "php/db_connect.php";
if (!isset($_SESSION["user_id"])) { exit; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/iframe-theme.css">
</head>
<body>
  <div class="card-iframe">
    <h5 class="fw-bold mb-3">Security</h5>

    <?php if(isset($_GET["ok"])): ?>
      <div class="alert alert-success">Password updated!</div>
    <?php endif; ?>
    <?php if(isset($_GET["err"])): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($_GET["err"]) ?></div>
    <?php endif; ?>

    <h6 class="fw-bold">Change Password</h6>
    <form action="php/change_password.php" method="POST">
      <input class="form-control mb-2" type="password"
             name="current_password" placeholder="Current password" required>
      <input class="form-control mb-2" type="password"
             name="new_password" placeholder="New password" required>
      <input class="form-control mb-3" type="password"
             name="confirm_password" placeholder="Confirm new password" required>
      <button class="btn btn-primary w-100 fw-bold">Update Password</button>
    </form>

    <hr class="my-3">

    <h6 class="fw-bold">Phone Security (future app)</h6>
    <p class="text-muted-ui small">
      These are placeholders for your future mobile build.
    </p>

    <div class="form-check form-switch mb-2">
      <input class="form-check-input" type="checkbox" disabled>
      <label class="form-check-label fw-bold">Enable Fingerprint / Biometrics</label>
    </div>

    <div class="form-check form-switch">
      <input class="form-check-input" type="checkbox" disabled>
      <label class="form-check-label fw-bold">Enable PIN Lock</label>
    </div>

    <!-- ✅ CLOSE OVERLAY -->
    <button class="btn btn-primary w-100 fw-bold mt-3"
            onclick="window.parent.closeOverlay('securityOverlay')">
      Back to Settings
    </button>
  </div>
</body>
</html>
