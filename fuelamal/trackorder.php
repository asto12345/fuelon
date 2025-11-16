<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// IF CANCEL BUTTON CLICKED
if (isset($_GET['cancel'])) {
    $cancel_id = intval($_GET['cancel']);

    // check order belongs to user & status is Pending
    $check = $conn->prepare("SELECT status FROM orders WHERE id=? AND user_id=?");
    $check->bind_param("ii", $cancel_id, $user_id);
    $check->execute();
    $res = $check->get_result()->fetch_assoc();

    if ($res && trim($res['status']) == "Pending") {
        $update = $conn->prepare("UPDATE orders SET status='Cancelled' WHERE id=?");
        $update->bind_param("i", $cancel_id);
        $update->execute();
        echo "<script>alert('Order Cancelled Successfully');</script>";
    } else {
        echo "<script>alert('This order cannot be cancelled');</script>";
    }
}

// FETCH ALL ORDERS
$sql = "SELECT o.*, d.name AS driver_name, d.phone AS driver_phone 
        FROM orders o 
        LEFT JOIN drivers d ON o.driver_id = d.id
        WHERE o.user_id = ?
        ORDER BY o.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Track Orders | Fuel On</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Fonts & icons -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* ---------- Base ---------- */
:root{
  --bg: #f3f6f7;
  --card: #ffffff;
  --muted: #7b7f86;
  --accent: #1B8D50; /* FuelOn green */
  --accent-dark: #14723A;
  --danger: #d9534f;
  --surface: #eef3f4;
  --glass: rgba(255,255,255,0.6);
}

*{box-sizing: border-box}
body{
  margin:0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(180deg,#f6f8f9 0%, #eef3f4 100%);
  color:#222;
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
  padding:28px 18px;
}

/* ---------- Container ---------- */
.page {
  max-width: 980px;
  margin: 0 auto;
}

.header {
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:12px;
  margin-bottom:18px;
}
.header .title{
  display:flex;
  align-items:center;
  gap:12px;
}
.logo {
  width:46px;
  height:46px;
  border-radius:10px;
  background:linear-gradient(135deg, var(--accent), var(--accent-dark));
  color:white;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:800;
  box-shadow:0 6px 18px rgba(27,141,80,0.18);
}
.title h1{
  font-size:20px;
  margin:0;
}
.subtitle{ color:var(--muted); font-size:13px;}

/* ---------- Order Card ---------- */
.order-card {
  background: var(--card);
  border-radius:14px;
  padding:18px;
  box-shadow: 0 8px 30px rgba(16,24,40,0.06);
  margin-bottom:20px;
  overflow:hidden;
  border:1px solid rgba(0,0,0,0.03);
  transition: transform .18s ease, box-shadow .18s ease;
}
.order-card:hover{
  transform: translateY(-4px);
  box-shadow: 0 14px 40px rgba(16,24,40,0.09);
}

/* top row */
.top-row{
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  gap:18px;
  margin-bottom:14px;
}
.order-meta{
  display:flex;
  gap:14px;
  align-items:center;
}
.order-id {
  font-weight:700;
  color:var(--accent-dark);
  font-size:16px;
}
.small {
  font-size:13px;
  color:var(--muted);
}

/* summary */
.summary {
  display:flex;
  gap:18px;
  flex-wrap:wrap;
}
.summary .pill {
  background: linear-gradient(180deg,#fbfdff,#f7fbf9);
  padding:10px 12px;
  border-radius:10px;
  border:1px solid rgba(0,0,0,0.03);
  font-size:14px;
  color:#333;
  box-shadow: 0 6px 18px rgba(23,30,33,0.03);
}

/* cancel area */
.action-row {
  margin-top:12px;
}

/* ---------- Step box (BUBBLE) ---------- */
.steps {
  display:grid;
  grid-template-columns: repeat(4, 1fr);
  gap:14px;
  margin-top:18px;
}

/* single step */
.step-box {
  background: linear-gradient(180deg,#fff,#fcfdff);
  border-radius:10px;
  padding:12px;
  text-align:center;
  border:1px solid rgba(0,0,0,0.04);
  transition: transform .25s cubic-bezier(.2,.9,.3,1), box-shadow .25s;
  min-height:84px;
  display:flex;
  flex-direction:column;
  justify-content:center;
  gap:8px;
}

/* icon circle */
.step-icon {
  width:46px;
  height:46px;
  margin:0 auto;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  color:white;
  background:linear-gradient(180deg,#d1d5db,#bfc3c8);
  box-shadow: 0 8px 18px rgba(15,23,42,0.05);
}

/* step title */
.step-title{ font-weight:600; color:#2b2f33; font-size:14px; }
.step-desc { font-size:13px; color:var(--muted); }

/* states */
.step-done { transform: translateY(-6px); box-shadow: 0 16px 30px rgba(27,141,80,0.08); }
.s-placed .step-icon{ background: linear-gradient(135deg,#1E90FF,#66a6ff); }
.s-assigned .step-icon{ background: linear-gradient(135deg,#f7d774,#ffd24d); color:#2b2b2b; }
.s-onway .step-icon{ background: linear-gradient(135deg,#ff7a66,#ff3b1a); }
.s-delivered .step-icon{ background: linear-gradient(135deg,var(--accent),var(--accent-dark)); }

/* when done - color accent */
.s-done .step-box { border-color: rgba(27,141,80,0.12); }
.s-done .step-title, .s-done .step-desc { color: var(--accent-dark); }

/* responsive */
@media (max-width:880px){
  .steps{ grid-template-columns: repeat(2,1fr); }
}
@media (max-width:420px){
  .steps{ grid-template-columns: 1fr; }
  .top-row{ flex-direction:column; align-items:flex-start; gap:10px; }
}

/* driver box */
.driver-box {
  margin-top:16px;
  display:flex;
  align-items:center;
  gap:12px;
  background: linear-gradient(180deg,#f7fff8,#eefaf1);
  border-left:4px solid var(--accent);
  padding:12px;
  border-radius:10px;
}
.driver-box .dr-info { font-size:14px; color:#1b1f23; }
.driver-box .dr-phone { color:var(--muted); font-size:13px; }

/* map button */
.map-btn {
  margin-left:auto;
  background:var(--accent);
  color:white;
  padding:9px 12px;
  border-radius:9px;
  text-decoration:none;
  font-weight:600;
  box-shadow: 0 8px 18px rgba(27,141,80,0.12);
}
.map-btn:hover{ background:var(--accent-dark); transform:translateY(-2px); }

/* cancel button */
.cancel-btn {
  background: var(--danger);
  color: #fff;
  padding:9px 12px;
  border-radius:8px;
  text-decoration:none;
  display:inline-flex;
  align-items:center;
  gap:8px;
  font-weight:700;
  border:0;
}

/* ---- Premium Back Button ---- */
.back-btn {
  display: inline-block;
  padding: 12px 20px;
  font-weight: 600;
  color: #ffffff;
  text-decoration: none;
  background: linear-gradient(135deg, #1B8D50, #14723A);
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(27, 141, 80, 0.25);
  transition: 
      transform 0.3s ease,
      box-shadow 0.3s ease,
      background 0.3s ease;
  position: relative;
  overflow: hidden;
}

/* glowing hover */
.back-btn:hover {
  transform: translateY(-4px) scale(1.03);
  box-shadow: 0 14px 30px rgba(27, 141, 80, 0.35);
  background: linear-gradient(135deg, #20A864, #0F6A32);
}

/* animated shine effect */
.back-btn::after {
  content: "";
  position: absolute;
  top: 0;
  left: -100%;
  width: 60%;
  height: 100%;
  background: rgba(255, 255, 255, 0.35);
  transform: skewX(-20deg);
  transition: left 0.6s ease;
}

.back-btn:hover::after {
  left: 140%;
}


.cancel-btn:hover{ background:#b83131; transform:translateY(-2px); }

/* disabled + cancelled */
.disabled-btn{ background:#9aa0a6; color:#fff; padding:9px 12px; border-radius:8px; font-weight:700; }
.cancelled-label{ background:#6c757d; color:#fff; padding:9px 12px; border-radius:8px; font-weight:700; }

/* tiny meta at bottom */
.meta-row{ display:flex; gap:12px; flex-wrap:wrap; margin-top:10px; color:var(--muted); font-size:13px; }
</style>
</head>
<body>
<div class="page">
  <div class="header">
    <div class="title">
      <div class="logo"><i class="fa-solid fa-gas-pump" style="font-size:20px"></i></div>
      <div>
        <h1>Track Orders</h1>
        <div class="subtitle">Live status & updates for your FuelOn orders</div>
      </div>
    </div>
    <div class="subtitle">Signed in as user ID: <?= htmlspecialchars($user_id) ?></div>
  </div>

  <?php if ($orders->num_rows == 0): ?>
    <p style="text-align:center; color:var(--muted); padding:40px 0;">You have no orders yet.</p>
  <?php endif; ?>

  <?php while($order = $orders->fetch_assoc()): 
        $status = trim($order['status']);
        // determine which steps are active using existing logic (no changes)
        $isAssigned = ($status=='Driver Assigned' || $status=='On the Way' || $status=='Delivered');
        $isOnWay    = ($status=='On the Way' || $status=='Delivered');
        $isDelivered= ($status=='Delivered');
  ?>
  <div class="order-card" aria-live="polite">

    <div class="top-row">
      <div class="order-meta">
        <div>
          <div class="order-id">Order #<?= htmlspecialchars($order['id']) ?></div>
          <div class="small">Fuel: <?= htmlspecialchars(ucfirst($order['fuel_type'])) ?> • <?= htmlspecialchars($order['quantity']) ?> L</div>
        </div>
      </div>

      <div style="text-align:right;">
        <div class="small">Amount</div>
        <div style="font-weight:800; font-size:16px; color:#111;">₹<?= htmlspecialchars($order['total_price']) ?></div>
        <div class="small" style="margin-top:6px;">Payment: <?= htmlspecialchars($order['payment_method']) ?></div>
      </div>
    </div>

    <div class="summary" style="margin-top:6px;">
      <div class="pill">Date: <?= htmlspecialchars($order['delivery_date']) ?></div>
      <div class="pill">Time: <?= htmlspecialchars($order['delivery_time']) ?></div>
      <div class="pill">Status: <strong style="margin-left:6px;"><?= htmlspecialchars($order['status']) ?></strong></div>
    </div>

    <div class="action-row">
      <!-- keep your cancel logic as-is (URL & condition unchanged) -->
      <?php if ($status == "Pending"): ?>
        <a class="cancel-btn" href="trackorder.php?cancel=<?= $order['id'] ?>"><i class="fa-solid fa-xmark"></i> Cancel Order</a>
      <?php elseif ($status == "Cancelled"): ?>
        <span class="cancelled-label">Order Cancelled</span>
      <?php else: ?>
        <span class="disabled-btn">Cannot Cancel</span>
      <?php endif; ?>
    </div>

    <!-- Steps (BUBBLE BOXES) -->
    <div class="steps" role="list" aria-label="Order progress">

      <!-- Order Placed -->
      <div class="step-box s-placed <?= 's-done' ?>">
        <div class="step-icon"><i class="fa-solid fa-bag-shopping"></i></div>
        <div class="step-title">Order Placed</div>
        <div class="step-desc">We received your order.</div>
      </div>

      <!-- Driver Assigned -->
      <div class="step-box s-assigned <?= $isAssigned ? 's-done' : '' ?>">
        <div class="step-icon"><i class="fa-solid fa-user-check"></i></div>
        <div class="step-title">Driver Assigned</div>
        <div class="step-desc"><?= $isAssigned ? 'Driver allocated' : 'Waiting for assignment' ?></div>
      </div>

      <!-- On The Way -->
      <div class="step-box s-onway <?= $isOnWay ? 's-done' : '' ?>">
        <div class="step-icon"><i class="fa-solid fa-truck-fast"></i></div>
        <div class="step-title">On The Way</div>
        <div class="step-desc"><?= $isOnWay ? 'Fuel is on the way' : 'Driver not started' ?></div>
      </div>

      <!-- Delivered -->
      <div class="step-box s-delivered <?= $isDelivered ? 's-done' : '' ?>">
        <div class="step-icon"><i class="fa-solid fa-flag-checkered"></i></div>
        <div class="step-title">Delivered</div>
        <div class="step-desc"><?= $isDelivered ? 'Order successfully delivered' : 'Not delivered yet' ?></div>
      </div>

    </div>

    <!-- driver info (unchanged logic) -->
    <?php if ($order['driver_id'] != NULL): ?>
      <div class="driver-box" style="margin-top:18px;">
        <div>
          <div class="dr-info">Driver: <strong><?= htmlspecialchars($order['driver_name']) ?></strong></div>
          <div class="dr-phone">Phone: <?= htmlspecialchars($order['driver_phone']) ?></div>
        </div>
        <a class="map-btn" href="https://www.google.com/maps/dir/?api=1&destination=<?= htmlspecialchars($order['latitude']) ?>,<?= htmlspecialchars($order['longitude']) ?>" target="_blank">
          <i class="fa-solid fa-location-dot"></i>&nbsp; Track Delivery
        </a>
      </div>
    <?php endif; ?>

    <div class="meta-row" style="margin-top:14px;">
      <div>Order ID: <?= htmlspecialchars($order['id']) ?></div>
      <div>Payment: <?= htmlspecialchars($order['payment_method']) ?></div>
      <div>Qty: <?= htmlspecialchars($order['quantity']) ?> L</div>
    </div>

  </div>
  <?php endwhile; ?>

  <div style="text-align:center; margin-top:18px;">
    <a class="back-btn" href="userhome.php">⬅ Back to user home</a>
  </div>
</div>
</body>
</html>
