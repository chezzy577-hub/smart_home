<?php
session_start();
require_once "php/db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = (int)$_SESSION["user_id"];

// Fetch user info
$stmt = $pdo->prepare("SELECT username, email FROM users WHERE id=:id LIMIT 1");
$stmt->execute(["id" => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$username = $user["username"] ?? ($_SESSION["user_name"] ?? "User");
$email    = $user["email"]    ?? ($_SESSION["user_email"] ?? "user@example.com");

// Fetch threshold
$threshold = 0;
try {
    $st = $pdo->prepare("SELECT monthly_threshold FROM user_settings WHERE user_id=:id LIMIT 1");
    $st->execute(["id"=>$userId]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    if ($row && is_numeric($row["monthly_threshold"])) {
        $threshold = (float)$row["monthly_threshold"];
    }
} catch(Exception $e){
    $threshold = 0;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Smart Energy Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root{
  --bg:#f4f6fb;
  --card:#ffffff;
  --accent:#0d6efd;
  --accent2:#38bdf8;
  --text:#020617;
  --muted:#6b7280;
  --border:rgba(148,163,184,0.4);
}
[data-theme="dark"]{
  --bg:#020617;
  --card:#020617;
  --accent:#60a5fa;
  --accent2:#38bdf8;
  --text:#e5e7eb;
  --muted:#9ca3af;
  --border:rgba(75,85,99,0.9);
}

body{
  margin:0;
  font-family:"Inter","Segoe UI",system-ui,-apple-system,Roboto,Arial,sans-serif;
  min-height:100vh;
  display:flex;
  flex-direction:column;
  background:radial-gradient(circle at top,#dbeafe 0,var(--bg) 55%);
  color:var(--text);
  transition:background-color 0.3s ease, color 0.3s ease;
}

.page-wrap{
  flex:1;
  max-width:1120px;
  margin:0 auto;
  padding:12px 16px 70px;
  display:flex;
  flex-direction:column;
  gap:10px;
}

/* Top bar */
.topbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
  gap:10px;
}
.brand{display:flex;align-items:center;gap:8px;}
.brand-logo{
  height:34px;width:34px;border-radius:10px;
  background:radial-gradient(circle at 10% 0,#bfdbfe,#2563eb);
  display:flex;align-items:center;justify-content:center;
  color:#f9fafb;font-weight:900;font-size:.9rem;
  box-shadow:0 12px 28px rgba(37,99,235,0.6);
}
.brand-text{font-size:.8rem;line-height:1.1;}
.brand-text span:first-child{font-weight:900;}
.brand-text span:last-child{
  font-size:.7rem;color:var(--muted);
  text-transform:uppercase;letter-spacing:.14em;
}

.user-block{
  display:flex;align-items:center;gap:8px;
  padding:6px 10px;border-radius:999px;
  border:1px solid var(--border);
  background-color:rgba(255,255,255,0.9);
  transition:background-color 0.3s ease, border-color 0.3s ease;
}
[data-theme="dark"] .user-block{
  background-color:rgba(15,23,42,0.96);
}
.avatar{
  height:26px;width:26px;border-radius:999px;
  background:linear-gradient(135deg,#38bdf8,#6366f1);
  display:flex;align-items:center;justify-content:center;
  color:#e5e7eb;font-weight:800;font-size:.8rem;
}
.user-name{font-size:.8rem;font-weight:700;}
.user-email{font-size:.7rem;color:var(--muted);}
.clock{font-size:.75rem;color:var(--muted);}

#alertBox{display:none;font-size:.8rem;}

/* Pages */
.page-section{display:block;}
.page-section.d-none{display:none;}

.card-ui{
  background:var(--card);
  border-radius:16px;border:1px solid var(--border);
  padding:12px 12px 10px;
  box-shadow:0 18px 40px rgba(15,23,42,0.22);
  margin-bottom:10px;
  transition:background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
}

.section-header{
  display:flex;justify-content:space-between;align-items:center;
  margin-bottom:6px;
}
.section-header h2{font-size:1rem;font-weight:800;margin:0;}
.section-header small{font-size:.75rem;color:var(--muted);}

/* Donut month usage */
.month-usage-wrap{
  display:flex;gap:16px;align-items:center;flex-wrap:wrap;
  justify-content:center;
  margin-top:8px;
}
.donut{
  --size:200px;
  --thickness:20px;
  --progress:0;
  width:var(--size);height:var(--size);
  border-radius:50%;
  background:
    conic-gradient(
      var(--accent2) calc(var(--progress) * 1%),
      rgba(148,163,184,0.25) 0
    );
  display:grid;place-items:center;
  position:relative;
  box-shadow: inset 0 0 0 1px var(--border);
  transition:--progress 0.5s ease;
}
[data-theme="dark"] .donut{
  background:
    conic-gradient(
      var(--accent2) calc(var(--progress) * 1%),
      rgba(148,163,184,0.12) 0
    );
}
.donut::before{
  content:"";position:absolute;inset:var(--thickness);
  background:var(--card);border-radius:50%;
  box-shadow:0 8px 18px rgba(15,23,42,0.12);
  transition:background-color 0.3s ease;
}
.donut-center{position:relative;z-index:2;text-align:center;line-height:1.2;}
.donut-value{font-size:2.4rem;font-weight:900;}
.donut-unit{font-size:1rem;color:var(--muted);font-weight:700;}
.donut-threshold{font-size:0.85rem;color:var(--muted);margin-top:4px;}

.month-usage-info{
  flex:1;min-width:200px;
  display:flex;flex-direction:column;gap:8px;
  text-align:center;
}

.month-warning{
  margin-top:10px;display:none;
  align-items:center;justify-content:center;gap:8px;
  padding:8px 10px;border-radius:10px;
  font-size:.85rem;font-weight:800;
  background:rgba(250,204,21,0.18);
  border:1px solid rgba(250,204,21,0.5);
  color:#92400e;
}
[data-theme="dark"] .month-warning{
  color:#fbbf24;background:rgba(250,204,21,0.10);
}

/* Home metrics + appliances */
.metric-row{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:10px;}
.metric-card{
  flex:1;min-width:190px;border-radius:14px;border:1px solid var(--border);
  padding:8px 10px;background:rgba(255,255,255,0.95);
  min-height:78px;
  transition:background-color 0.3s ease, border-color 0.3s ease;
}
[data-theme="dark"] .metric-card{background:rgba(15,23,42,0.96);}
.metric-label{font-size:.7rem;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);}
.metric-value{font-size:1.3rem;font-weight:900;}
.metric-sub{font-size:.75rem;color:var(--muted);}

.appliance-list{
  border-radius:14px;border:1px solid var(--border);
  padding:8px 10px;max-height:260px;overflow:auto;
  background:rgba(255,255,255,0.95);font-size:.8rem;
  transition:background-color 0.3s ease, border-color 0.3s ease;
}
[data-theme="dark"] .appliance-list{background:rgba(15,23,42,0.96);}
.appliance-item{
  display:flex;align-items:center;justify-content:space-between;
  padding:6px 0;border-bottom:1px dashed rgba(148,163,184,0.5);
}
.appliance-item:last-child{border-bottom:none;}

/* Reports page */
.reports-grid{
  display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,0.9fr);
  gap:10px;
}
@media (max-width:960px){.reports-grid{grid-template-columns:1fr;}}

.demo-notice{
  background:rgba(59,130,246,0.1);
  border:1px solid rgba(59,130,246,0.3);
  border-radius:12px;
  padding:12px 16px;
  margin-bottom:16px;
  display:flex;
  align-items:center;
  gap:10px;
  font-size:.85rem;
}
[data-theme="dark"] .demo-notice{
  background:rgba(59,130,246,0.15);
  border-color:rgba(59,130,246,0.4);
}

.gauge-card{
  border-radius:14px;border:1px solid var(--border);
  padding:8px 10px;background:rgba(255,255,255,0.95);font-size:.8rem;
  transition:background-color 0.3s ease, border-color 0.3s ease;
}
[data-theme="dark"] .gauge-card{background:rgba(15,23,42,0.96);}
#gaugeRing{height:130px;}
#gaugeValue{font-size:1.6rem;font-weight:900;}
#historyChart{
  display:block;
  width:100% !important;
  height:260px !important;
  max-height:260px;
}

/* Add page */
.add-section{
  background:var(--card);
  border-radius:16px;
  border:1px solid var(--border);
  padding:20px;
  box-shadow:0 8px 25px rgba(15,23,42,0.15);
  margin-bottom:16px;
  position:relative;
  overflow:hidden;
  transition:background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
}
.add-section::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:4px;
  background:linear-gradient(90deg,var(--accent),var(--accent2));
}

.add-section h3{
  font-size:1.1rem;
  font-weight:800;
  margin-bottom:4px;
  display:flex;
  align-items:center;
  gap:8px;
}
.add-section .subtitle{
  font-size:.8rem;
  color:var(--muted);
  margin-bottom:16px;
}

.form-group{
  margin-bottom:16px;
}
.form-group label{
  font-size:.85rem;
  font-weight:600;
  margin-bottom:6px;
  display:block;
  color:var(--text);
}
.form-group input{
  width:100%;
  padding:10px 12px;
  border:1px solid var(--border);
  border-radius:10px;
  font-size:.9rem;
  background:var(--bg);
  color:var(--text);
  transition:all 0.2s ease;
}
.form-group input:focus{
  outline:none;
  border-color:var(--accent);
  box-shadow:0 0 0 3px rgba(13,110,253,0.1);
}

.btn-custom{
  padding:10px 20px;
  border-radius:10px;
  border:none;
  font-size:.9rem;
  font-weight:600;
  cursor:pointer;
  transition:all 0.2s ease;
  display:inline-flex;
  align-items:center;
  gap:8px;
}
.btn-primary-custom{
  background:var(--accent);
  color:white;
}
.btn-primary-custom:hover{
  background:var(--accent2);
  transform:translateY(-1px);
}
.btn-outline-custom{
  background:transparent;
  color:var(--accent);
  border:1px solid var(--accent);
}
.btn-outline-custom:hover{
  background:var(--accent);
  color:white;
  transform:translateY(-1px);
}

/* Settings page */
.settings-list{display:flex;flex-direction:column;gap:8px;margin-top:6px;}
.settings-item{
  display:flex;align-items:center;justify-content:space-between;
  padding:14px 16px;border-radius:14px;border:1px solid var(--border);
  background:rgba(255,255,255,0.95);font-size:.85rem;
  cursor:pointer;
  transition:all 0.2s ease;
  position:relative;
  overflow:hidden;
}
[data-theme="dark"] .settings-item{background:rgba(15,23,42,0.96);}

.settings-item:hover{
  background:rgba(59,130,246,0.08);
  border-color:var(--accent);
  transform:translateY(-1px);
}
[data-theme="dark"] .settings-item:hover{
  background:rgba(59,130,246,0.12);
}

.settings-item-left{
  display:flex;
  align-items:center;
  gap:12px;
  flex:1;
}
.settings-icon{
  width:36px;
  height:36px;
  border-radius:10px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:1rem;
  background:rgba(59,130,246,0.1);
  color:var(--accent);
}
[data-theme="dark"] .settings-icon{
  background:rgba(59,130,246,0.15);
}

.settings-content h4{
  font-size:.9rem;
  font-weight:700;
  margin:0 0 2px 0;
}
.settings-content p{
  font-size:.75rem;
  color:var(--muted);
  margin:0;
}

.settings-arrow{
  color:var(--muted);
  font-size:1rem;
  transition:transform 0.2s ease;
}
.settings-item:hover .settings-arrow{
  transform:translateX(3px);
}

/* Special styling for theme toggle */
.settings-item.theme-item{
  cursor:default;
}
.settings-item.theme-item:hover{
  transform:none;
}

/* Special styling for logout */
.settings-item.logout-item{
  border-color:rgba(239,68,68,0.3);
  background:rgba(239,68,68,0.05);
}
.settings-item.logout-item:hover{
  background:rgba(239,68,68,0.1);
  border-color:rgba(239,68,68,0.5);
}
.settings-item.logout-item .settings-icon{
  background:rgba(239,68,68,0.1);
  color:#dc2626;
}
.settings-item.logout-item h4{
  color:#dc2626;
}

.form-label{font-size:.8rem;font-weight:600;}
.form-control{
  font-size:.9rem;border-radius:10px;border:1px solid var(--border);
  background-color:var(--bg);color:var(--text);
  transition:background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
}

.profile-card{
  border-radius:14px;border:1px solid var(--border);padding:10px;
  background:rgba(255,255,255,0.95);font-size:.85rem;
  transition:background-color 0.3s ease, border-color 0.3s ease;
}
[data-theme="dark"] .profile-card{background:rgba(15,23,42,0.96);}
.profile-row{display:flex;justify-content:space-between;margin-bottom:4px;font-size:.8rem;}
.profile-label{font-weight:600;color:var(--muted);}

/* Overlays */
.overlay{
  position:fixed;inset:0;background:rgba(15,23,42,0.78);
  display:none;align-items:center;justify-content:center;z-index:60;
}
.overlay.show{display:flex;}
.overlay-inner{
  width:100%;max-width:520px;max-height:80vh;background:var(--card);
  border-radius:15px;border:1px solid var(--border);
  padding:10px;overflow:auto;
  transition:background-color 0.3s ease, border-color 0.3s ease;
}
.overlay-header{
  display:flex;justify-content:space-between;align-items:center;
  margin-bottom:6px;font-size:.85rem;font-weight:700;
}

/* Bottom nav */
.bottom-nav{
  position:fixed;left:0;right:0;bottom:0;padding:6px 10px 8px;
  background:rgba(15,23,42,0.97);backdrop-filter:blur(20px);
  border-top:1px solid rgba(148,163,184,0.5);z-index:80;
}
.bottom-inner{
  max-width:520px;margin:0 auto;display:flex;justify-content:space-between;gap:4px;
}
.bottom-item{
  flex:1;border:none;background:transparent;color:#d1d5db;font-size:.7rem;
  border-radius:999px;padding:4px 4px 3px;display:flex;flex-direction:column;
  align-items:center;gap:1px;cursor:pointer;transition:all 0.2s ease;
}
.bottom-item:hover{
  background:rgba(59,130,246,0.2);
}
.bottom-item i{font-size:1rem;}
.bottom-item.active{background:rgba(59,130,246,0.3);color:#e5edff;}

/* Anti-twitch patch - FIXED */
.metric-value,
.donut-value,
#monthUsageValue,
#currentPower,
#todayUsage,
#gaugeValue {
  font-variant-numeric: tabular-nums;
  display:inline-block;
  min-width:fit-content;
  white-space:nowrap;
}
</style>
</head>
<body>

<div class="page-wrap">

  <!-- Topbar -->
  <header class="topbar">
    <div class="brand">
      <div class="brand-logo">SE</div>
      <div class="brand-text">
        <span>Smart Home Energy Dashboard</span><br>
        <span>Power Analyzer &amp; Management System</span>
      </div>
    </div>
    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-2">
      <div class="clock"><i class="fa-regular fa-clock me-1"></i><span id="liveDateTime">--</span></div>
      <div class="user-block">
        <div class="avatar"><?= strtoupper(substr($username,0,1)) ?></div>
        <div>
          <div class="user-name"><?= htmlspecialchars($username) ?></div>
          <div class="user-email"><?= htmlspecialchars($email) ?></div>
        </div>
      </div>
    </div>
  </header>

  <div id="alertBox" class="alert alert-warning mt-1"></div>

  <!-- HOME -->
  <section id="page-home" class="page-section">

    <!-- Current Month Usage DONUT -->
    <div class="card-ui">
      <div class="section-header">
        <h2>Current Month Usage</h2>
      </div>

      <div class="month-usage-wrap">
        <div class="donut" id="monthDonut" style="--progress:0">
          <div class="donut-center">
            <div class="donut-value" id="monthUsageValue">0</div>
            <div class="donut-unit">kWh</div>
            <div class="donut-threshold">of <?= number_format($threshold,0) ?> kWh</div>
          </div>
        </div>

        <div class="month-usage-info">
          <div class="text-muted small">
            <i class="fa-solid fa-microchip me-1"></i>
            Real-time ESP32 readings. Heavy loads may be limited when near your monthly threshold.
          </div>
        </div>
      </div>

      <div id="monthWarning" class="month-warning">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <span>Approaching threshold! Review and optimize.</span>
      </div>
    </div>

    <!-- Home Metrics -->
    <div class="card-ui">
      <div class="section-header">
        <h2>Home</h2>
      </div>

      <div class="metric-row">
        <div class="metric-card">
          <div class="metric-label">Current power</div>
          <div class="metric-value" id="currentPower">0.00 kW</div>
          <div class="metric-sub">Live ESP32 power reading</div>
        </div>

        <div class="metric-card">
          <div class="metric-label">Today's usage</div>
          <div class="metric-value" id="todayUsage">0.00 kWh</div>
          <div class="metric-sub">Energy used today</div>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-3 align-items-center mb-2">
        <div class="form-check form-switch m-0">
          <label class="form-check-label" for="heavyToggle" style="font-size:.8rem;">
            <input class="form-check-input" type="checkbox" id="heavyToggle">
            Heavy loads
          </label>
        </div>
        <div class="form-check form-switch m-0">
          <label class="form-check-label" for="lightToggle" style="font-size:.8rem;">
            <input class="form-check-input" type="checkbox" id="lightToggle">
            Light loads
          </label>
        </div>
        <span class="text-muted small">
          Heavy loads may auto-disable near the threshold.
        </span>
      </div>

      <div class="appliance-list" id="homeAppliancesList">
        <div class="text-muted small">Loading appliances…</div>
      </div>
    </div>

  </section>

  <!-- REPORTS -->
  <section id="page-reports" class="page-section d-none">
    <div class="card-ui">
      <div class="section-header"><h2>Reports</h2></div>
      
      <div class="demo-notice">
        <i class="fa-solid fa-info-circle" style="color:var(--accent);"></i>
        <div>
          <strong>Demo Mode:</strong> ESP32 device not connected. Showing sample data for demonstration purposes.
        </div>
      </div>

      <div class="reports-grid">
        <div>
          <h6 class="mb-1 small text-muted">Energy History (Sample Data)</h6>
          <div style="height:260px;"><canvas id="historyChart"></canvas></div>
        </div>
        <div class="gauge-card">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="fw-semibold small">Current usage</span>
            <span class="badge bg-secondary-subtle text-secondary-emphasis small">Demo</span>
          </div>
          <div id="gaugeRing" class="mb-2"></div>
          <div class="small">
            Current: <span id="gaugeValue">0.00 kW</span><br>
            <span class="text-muted">Sample data - connect ESP32 for live readings</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ADD APPLIANCE / THRESHOLD -->
  <section id="page-add" class="page-section d-none">
    
    <!-- Add Appliance Section -->
    <div class="add-section">
      <h3><i class="fa-solid fa-plug-circle-bolt"></i> Add New Appliance</h3>
      <div class="subtitle">Register new electrical appliances in your smart home system</div>
      
      <form id="addApplianceForm">
        <div class="form-group">
          <label for="applianceName">Appliance Name</label>
          <input type="text" id="applianceName" name="name" placeholder="e.g. Air Conditioner, Refrigerator, TV" required>
        </div>
        
        <div class="form-group">
          <label for="applianceCategory">Category (Optional)</label>
          <input type="text" id="applianceCategory" name="category" placeholder="e.g. Kitchen, Living Room, Bedroom">
        </div>
        
        <button type="submit" class="btn-custom btn-primary-custom">
          <i class="fa-solid fa-plus"></i> Add Appliance
        </button>
      </form>
    </div>

    <!-- Set Threshold Section -->
    <div class="add-section">
      <h3><i class="fa-solid fa-gauge-high"></i> Monthly Energy Threshold</h3>
      <div class="subtitle">Set your monthly energy consumption limit to optimize usage</div>
      
      <form id="thresholdForm">
        <div class="form-group">
          <label for="monthlyThreshold">Monthly Threshold (kWh)</label>
          <input type="number" id="monthlyThreshold" name="monthly_threshold" min="0" step="0.01" 
                 value="<?= htmlspecialchars($threshold) ?>" placeholder="e.g. 500.00" required>
        </div>
        
        <div style="font-size:.8rem;color:var(--muted);margin-bottom:16px;">
          <i class="fa-solid fa-lightbulb me-1"></i>
          Current threshold: <strong><?= number_format($threshold,2) ?> kWh</strong> • 
          Heavy loads will auto-disable when approaching this limit.
        </div>
        
        <button type="submit" class="btn-custom btn-outline-custom">
          <i class="fa-solid fa-floppy-disk"></i> Update Threshold
        </button>
      </form>
    </div>

  </section>

  <!-- SETTINGS -->
  <section id="page-settings" class="page-section d-none">
    <div class="card-ui">
      <div class="section-header">
        <h2>Settings</h2>
        <small>Manage your dashboard preferences</small>
      </div>
      <div class="settings-list">
        
        <div class="settings-item theme-item">
          <div class="settings-item-left">
            <div class="settings-icon">
              <i class="fa-solid fa-circle-half-stroke"></i>
            </div>
            <div class="settings-content">
              <h4>Theme</h4>
              <p>Switch between light and dark mode</p>
            </div>
          </div>
          <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox" id="themeToggleSwitch">
            <label class="form-check-label small" for="themeToggleSwitch">Dark</label>
          </div>
        </div>

        <div class="settings-item" onclick="openOverlay('manualOverlay')">
          <div class="settings-item-left">
            <div class="settings-icon">
              <i class="fa-solid fa-book"></i>
            </div>
            <div class="settings-content">
              <h4>User Manual</h4>
              <p>Learn how to use the energy dashboard system</p>
            </div>
          </div>
          <div class="settings-arrow">
            <i class="fa-solid fa-chevron-right"></i>
          </div>
        </div>

        <div class="settings-item" onclick="openOverlay('updateOverlay')">
          <div class="settings-item-left">
            <div class="settings-icon">
              <i class="fa-solid fa-download"></i>
            </div>
            <div class="settings-content">
              <h4>Software Update</h4>
              <p>Check for system and firmware updates</p>
            </div>
          </div>
          <div class="settings-arrow">
            <i class="fa-solid fa-chevron-right"></i>
          </div>
        </div>

        <div class="settings-item" onclick="openOverlay('profileOverlay')">
          <div class="settings-item-left">
            <div class="settings-icon">
              <i class="fa-solid fa-user-gear"></i>
            </div>
            <div class="settings-content">
              <h4>Edit Profile</h4>
              <p>Update your account information and details</p>
            </div>
          </div>
          <div class="settings-arrow">
            <i class="fa-solid fa-chevron-right"></i>
          </div>
        </div>

        <div class="settings-item" onclick="openOverlay('securityOverlay')">
          <div class="settings-item-left">
            <div class="settings-icon">
              <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div class="settings-content">
              <h4>Security</h4>
              <p>Change password and security settings</p>
            </div>
          </div>
          <div class="settings-arrow">
            <i class="fa-solid fa-chevron-right"></i>
          </div>
        </div>

        <a href="php/logout.php" style="text-decoration:none;color:inherit;">
          <div class="settings-item logout-item">
            <div class="settings-item-left">
              <div class="settings-icon">
                <i class="fa-solid fa-right-from-bracket"></i>
              </div>
              <div class="settings-content">
                <h4>Logout</h4>
                <p>Sign out of your account</p>
              </div>
            </div>
            <div class="settings-arrow">
              <i class="fa-solid fa-chevron-right"></i>
            </div>
          </div>
        </a>

      </div>
    </div>
  </section>

  <!-- PROFILE -->
  <section id="page-profile" class="page-section d-none">
    <div class="card-ui">
      <div class="section-header"><h2>Profile</h2></div>
      <div class="profile-card">
        <div class="profile-row"><span class="profile-label">Name</span><span><?= htmlspecialchars($username) ?></span></div>
        <div class="profile-row"><span class="profile-label">Email</span><span><?= htmlspecialchars($email) ?></span></div>
        <div class="profile-row"><span class="profile-label">Status</span><span class="text-success fw-semibold">Active</span></div>
      </div>
    </div>
  </section>

</div>

<!-- Overlays -->
<div id="profileOverlay" class="overlay">
  <div class="overlay-inner">
    <iframe src="profile.php" style="border:0;width:100%;height:45vh;"></iframe>
  </div>
</div>

<div id="securityOverlay" class="overlay">
  <div class="overlay-inner">
    <iframe src="security.php" style="border:0;width:100%;height:47.5vh;"></iframe>
  </div>
</div>

<div id="manualOverlay" class="overlay">
  <div class="overlay-inner">
    <iframe src="manual.php" style="border:0;width:100%;height:60vh;"></iframe>
  </div>
</div>

<div id="updateOverlay" class="overlay">
  <div class="overlay-inner">
    <iframe src="software_update.php" style="border:0;width:100%;height:25vh;"></iframe>
  </div>
</div>

<!-- Bottom nav -->
<nav class="bottom-nav">
  <div class="bottom-inner">
    <button class="bottom-item active" data-page="home"><i class="fa-solid fa-house"></i><span>Home</span></button>
    <button class="bottom-item" data-page="reports"><i class="fa-solid fa-chart-line"></i><span>Reports</span></button>
    <button class="bottom-item" data-page="add"><i class="fa-solid fa-plug-circle-bolt"></i><span>Add</span></button>
    <button class="bottom-item" data-page="settings"><i class="fa-solid fa-sliders"></i><span>Settings</span></button>
    <button class="bottom-item" data-page="profile"><i class="fa-solid fa-user"></i><span>Profile</span></button>
  </div>
</nav>

<script>
const THRESHOLD_SERVER = <?= json_encode($threshold) ?>;
let chartInstance = null;

function openOverlay(id){ 
  document.getElementById(id).classList.add('show'); 
}

function closeOverlay(id){ 
  document.getElementById(id).classList.remove('show'); 
}

function goToSettingsFromOverlay(){
  closeOverlay('profileOverlay');
  document.querySelectorAll('.page-section').forEach(sec=>sec.classList.add('d-none'));
  document.getElementById('page-settings').classList.remove('d-none');
  document.querySelectorAll('.bottom-item').forEach(btn=>btn.classList.remove('active'));
  document.querySelector('.bottom-item[data-page="settings"]').classList.add('active');
}

// Bottom navigation functionality
document.querySelectorAll('.bottom-item').forEach(btn=>{
  btn.addEventListener('click',()=>{
    const page = btn.dataset.page;
    document.querySelectorAll('.page-section').forEach(sec=>sec.classList.add('d-none'));
    document.getElementById(`page-${page}`).classList.remove('d-none');
    document.querySelectorAll('.bottom-item').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    
    // Initialize chart when reports page is opened
    if (page === 'reports') {
      setTimeout(initializeDemoChart, 100);
    }
  });
});

// Close overlays when clicking outside
document.querySelectorAll('.overlay').forEach(overlay => {
  overlay.addEventListener('click', function(e) {
    if (e.target === this) {
      this.classList.remove('show');
    }
  });
});

// Initialize theme
const currentTheme = localStorage.getItem('theme') || 'light';
document.documentElement.setAttribute('data-theme', currentTheme);
const themeToggle = document.getElementById('themeToggleSwitch');
if (themeToggle) {
  themeToggle.checked = currentTheme === 'dark';
}

// Theme toggle functionality
if (themeToggle) {
  themeToggle.addEventListener('change', function() {
    const theme = this.checked ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('theme', theme);
    
    // Update chart colors if it exists
    if (chartInstance) {
      updateChartTheme(chartInstance, theme);
    }
  });
}

// Update chart theme
function updateChartTheme(chart, theme) {
  const gridColor = theme === 'dark' ? 'rgba(148, 163, 184, 0.2)' : 'rgba(148, 163, 184, 0.2)';
  const textColor = theme === 'dark' ? '#e5e7eb' : '#020617';
  
  chart.options.scales.y.grid.color = gridColor;
  chart.options.scales.x.grid.color = gridColor;
  chart.options.scales.y.ticks.color = textColor;
  chart.options.scales.x.ticks.color = textColor;
  chart.update('none');
}

// Form submissions
const addApplianceForm = document.getElementById('addApplianceForm');
if (addApplianceForm) {
  addApplianceForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    console.log('Adding appliance:', formData.get('name'), formData.get('category'));
    
    this.reset();
    alert('Appliance added successfully!');
  });
}

const thresholdForm = document.getElementById('thresholdForm');
if (thresholdForm) {
  thresholdForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    console.log('Updating threshold:', formData.get('monthly_threshold'));
    
    alert('Threshold updated successfully!');
  });
}

// Update live clock
function updateClock() {
  const now = new Date();
  const timeString = now.toLocaleTimeString('en-US', { 
    hour12: false,
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit'
  });
  const dateString = now.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
  
  const clockElement = document.getElementById('liveDateTime');
  if (clockElement) {
    clockElement.textContent = `${dateString} ${timeString}`;
  }
}

// Update clock every second
setInterval(updateClock, 1000);
updateClock();

// Initialize demo data for reports
function initializeDemoChart() {
  const ctx = document.getElementById('historyChart');
  if (!ctx) return;
  
  // Destroy existing chart instance
  if (chartInstance) {
    chartInstance.destroy();
    chartInstance = null;
  }
  
  const theme = localStorage.getItem('theme') || 'light';
  const gridColor = theme === 'dark' ? 'rgba(148, 163, 184, 0.2)' : 'rgba(148, 163, 184, 0.2)';
  const textColor = theme === 'dark' ? '#e5e7eb' : '#020617';
  
  chartInstance = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [{
        label: 'Energy Usage (kWh)',
        data: [320, 289, 410, 378, 456, 390],
        borderColor: '#38bdf8',
        backgroundColor: 'rgba(56, 189, 248, 0.1)',
        tension: 0.4,
        fill: true,
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: gridColor
          },
          ticks: {
            color: textColor
          }
        },
        x: {
          grid: {
            color: gridColor
          },
          ticks: {
            color: textColor
          }
        }
      },
      animation: {
        duration: 750,
        easing: 'easeInOutQuart'
      }
    }
  });
}

// Update donut progress smoothly
function updateDonutProgress(value, max) {
  const donut = document.getElementById('monthDonut');
  const valueElement = document.getElementById('monthUsageValue');
  
  if (!donut || !valueElement) return;
  
  const percentage = max > 0 ? Math.min((value / max) * 100, 100) : 0;
  
  // Use CSS custom property for smooth transition
  donut.style.setProperty('--progress', percentage);
  valueElement.textContent = Math.round(value);
  
  // Show warning if approaching threshold
  const warning = document.getElementById('monthWarning');
  if (warning) {
    if (percentage >= 80) {
      warning.style.display = 'flex';
    } else {
      warning.style.display = 'none';
    }
  }
}

// Prevent layout shift by ensuring consistent spacing
document.addEventListener('DOMContentLoaded', function() {
  // Set initial donut progress
  updateDonutProgress(0, THRESHOLD_SERVER);
});

</script>

<script src="assets/js/dashboard.js"></script>
</body>
</html>
