<?php
session_start();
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
    <?php include "php/manual_content.php"; ?>

    <button class="btn btn-primary w-100 fw-bold mt-3"
            onclick="parent.closeOverlay('manualOverlay')">
      DONE
    </button>

    <div class="text-center small text-muted-ui mt-2">
      © 2025 Smart Power Management System
    </div>
  </div>
</body>
</html>
