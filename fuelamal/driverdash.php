<?php
session_start();
include 'db.php';

if(!isset($_SESSION['driver_id'])){
    header("Location: driverlogin.php");
    exit();
}

$driver_id = $_SESSION['driver_id'];
$driver_name = $_SESSION['driver_name'];

$sql = "SELECT 
            o.*, 
            u.name AS customer_name,
            u.phone AS customer_phone
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        WHERE o.driver_id = ?
        ORDER BY o.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Driver Dashboard | Fuel On</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* =========================================== */
/* GLOBAL */
/* =========================================== */

@keyframes fadeSlide {
    0%   { opacity:0; transform:translateY(-12px); }
    100% { opacity:1; transform:translateY(0); }
}

@keyframes cardPop {
    0%   { transform:scale(0.94); opacity:0; }
    100% { transform:scale(1); opacity:1; }
}

body {
    margin:0;
    padding:0;
    font-family:Poppins, sans-serif;
    background:#f5fdf7;
}

/* =========================================== */
/* HEADER — FIXED LOGOUT DESIGN */
/* =========================================== */

.header {
    display:grid;
    grid-template-columns:60px auto 100px;
    align-items:center;

    background:#1B8D50;
    padding:18px 22px;
    color:white;
    font-size:22px;
    font-weight:600;
    box-shadow:0 6px 15px rgba(0,0,0,0.22);
    animation:fadeSlide .7s ease;
}

/* logo */
.header-logo {
    width:46px;
    height:46px;
    border-radius:12px;
    background:white;
    color:#1B8D50;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:20px;
    margin:auto;
    animation:cardPop .7s ease;
}

/* center title */
.header-center-title {
    text-align:center;
    animation:fadeSlide .9s ease;
}

/* SMALL LOGOUT LINK (fixed) */
.logout {
    justify-self:end;
    color:white;
    font-size:15px;
    text-decoration:none;
    font-weight:500;
    opacity:0.9;
    transition:0.2s;
}

.logout:hover {
    opacity:1;
    text-decoration:underline;
}

/* =========================================== */
/* CONTENT */
/* =========================================== */

.container {
    padding:25px;
    max-width:1100px;
    margin:0 auto;
}

/* order cards */
.order-card {
    background:white;
    padding:22px;
    border-radius:16px;
    margin-bottom:24px;
    border-left:6px solid #1B8D50;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    animation:cardPop .65s ease;
    transition:0.3s;
}

.order-card:hover {
    transform:translateY(-5px);
    box-shadow:0 10px 28px rgba(0,0,0,0.12);
}

.order-title {
    font-size:20px;
    font-weight:700;
    color:#1B8D50;
    margin-bottom:12px;
}

.detail {
    font-size:15px;
    margin:6px 0;
    color:#333;
    line-height:1.5;
}

/* status box */
.status-box {
    background:#e7f8ed;
    color:#1B8D50;
    padding:7px 11px;
    font-weight:600;
    border-left:4px solid #1B8D50;
    border-radius:10px;
    display:inline-block;
    margin-top:12px;
}

/* =========================================== */
/* BUTTONS */
/* =========================================== */

.btn {
    padding:10px 16px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
    display:inline-block;
    margin:6px 6px 0 0;
    transition:0.25s;
    border: none;
    cursor: pointer;
}

.btn:hover {
    transform:translateY(-3px);
}

/* map */
.map-btn {
    background:#0d6efd;
    color:white;
}
.map-btn:hover { background:#0b5ed7; }

/* call (now opens modal) */
.call-btn {
    background:#198754;
    color:white;
}
.call-btn:hover { background:#157347; }

/* status buttons */
.status-btn {
    background:#1B8D50;
    color:white;
    border:none;
    cursor:pointer;
}
.status-btn:hover { background:#147a3e; }

/* =========================================== */
/* PHONE MODAL (shows number, copy and call) */
/* =========================================== */

.modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1200;
}

.modal {
    background: #fff;
    width: 320px;
    max-width: 90%;
    border-radius: 12px;
    padding: 18px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    text-align: center;
}

.modal h3 {
    margin: 0 0 8px 0;
    color: #1B8D50;
}

.modal p.number {
    font-size: 20px;
    font-weight: 700;
    margin: 8px 0 16px 0;
    letter-spacing: 1px;
}

.modal .modal-actions {
    display:flex;
    gap:8px;
    justify-content:center;
}

.modal .modal-actions a,
.modal .modal-actions button {
    padding: 8px 12px;
    border-radius: 8px;
    text-decoration:none;
    border: none;
    font-weight: 600;
    cursor:pointer;
}

.copy-btn {
    background: #f0f0f0;
    color: #333;
}
.copy-btn:hover { background:#e6e6e6; }

.call-now {
    background:#198754;
    color:white;
}
.call-now:hover { background:#157347; }

.close-btn {
    background: transparent;
    color: #777;
    margin-top: 12px;
    font-size:14px;
}

/* small helper text */
.modal .hint {
    font-size:12px;
    color:#666;
    margin-top:8px;
}

/* responsive tweaks */
@media (max-width:420px) {
    .header { grid-template-columns:48px auto 80px; padding:14px; }
    .header-logo { width:40px; height:40px; font-size:18px; }
}

</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="header-logo">
        <i class="fa-solid fa-truck-fast"></i>
    </div>

    <div class="header-center-title">
        Driver Dashboard (<?= htmlspecialchars($driver_name) ?>)
    </div>

    <a href="driverlogout.php" class="logout">Logout</a>
</div>

<div class="container">

<?php if($result->num_rows == 0): ?>
    <p style="font-size:18px;color:#555;">No orders assigned yet.</p>
<?php endif; ?>

<?php while($row = $result->fetch_assoc()): ?>

<div class="order-card">

    <div class="order-title">🚚 Order #<?= $row['id'] ?></div>

    <div class="detail"><b>Customer:</b> <?= htmlspecialchars($row['customer_name']) ?></div>
    <div class="detail"><b>Phone:</b> <?= htmlspecialchars($row['customer_phone']) ?></div>

    <div class="detail">
        <b>Address:</b><br>
        <?= htmlspecialchars($row['house_no']) ?>, <?= htmlspecialchars($row['street']) ?><br>
        <?= htmlspecialchars($row['city']) ?> - <?= htmlspecialchars($row['pincode']) ?>
    </div>

    <div class="detail"><b>Fuel:</b> <?= htmlspecialchars($row['fuel_type']) ?> (<?= htmlspecialchars($row['quantity']) ?> L)</div>
    <div class="detail"><b>Price:</b> ₹<?= htmlspecialchars($row['total_price']) ?></div>

    <div class="detail">
        <b>Payment:</b>
        <?php 
            if($row['payment_method'] == "Cash on Delivery") {
                echo "<span style='color:#d9534f;font-weight:bold;'>Cash on Delivery</span>";
            } else {
                echo "<span style='color:#198754;font-weight:bold;'>Paid via ".htmlspecialchars($row['payment_method'])."</span>";
            }
        ?>
    </div>

    <div class="detail"><b>Delivery:</b> <?= htmlspecialchars($row['delivery_date']) ?> @ <?= htmlspecialchars($row['delivery_time']) ?></div>

    <div class="status-box">Status: <?= htmlspecialchars($row['status']) ?></div>

    <a class="btn map-btn"
       href="https://www.google.com/maps/dir/?api=1&destination=<?= urlencode($row['latitude']) ?>,<?= urlencode($row['longitude']) ?>"
       target="_blank">📍 Navigate</a>

    <!-- CALL BUTTON: will show modal with number -->
    <button class="btn call-btn show-phone" data-phone="<?= htmlspecialchars($row['customer_phone']) ?>">📞 Call Customer</button>

    <br><br>

    <form method="POST" action="updatedriverstatus.php" style="display:inline;">
        <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
        <input type="hidden" name="status" value="On The Way">
        <button class="btn status-btn">Start Delivery</button>
    </form>

    <form method="POST" action="updatedriverstatus.php" style="display:inline;">
        <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
        <input type="hidden" name="status" value="Delivered">
        <button class="btn status-btn">Delivered</button>
    </form>

</div>

<?php endwhile; ?>

</div>

<!-- PHONE MODAL -->
<div class="modal-backdrop" id="phoneModal" role="dialog" aria-hidden="true">
    <div class="modal" role="document" aria-labelledby="modalTitle">
        <h3 id="modalTitle">Customer Phone</h3>
        <p class="number" id="phoneNumber">+91 00000 00000</p>

        <div class="modal-actions">
            <button class="copy-btn" id="copyNumberBtn"><i class="fa-regular fa-copy"></i> Copy</button>
            <!-- call-now is an anchor that will use tel: when on phone -->
            <a href="#" class="call-now" id="callNowBtn"><i class="fa-solid fa-phone"></i> Call</a>
        </div>

        <p class="hint">If you're on a desktop, use Copy to paste the number into your phone app.</p>

        <button class="close-btn" id="closeModalBtn">Close</button>
    </div>
</div>

<script>
// Modal logic
const modal = document.getElementById('phoneModal');
const phoneNumberEl = document.getElementById('phoneNumber');
const copyBtn = document.getElementById('copyNumberBtn');
const callNowBtn = document.getElementById('callNowBtn');
const closeBtn = document.getElementById('closeModalBtn');

function showModal(phone) {
    // Normalize phone for display and tel link
    const display = phone;
    const tel = 'tel:' + phone.replace(/\s+/g, '');

    phoneNumberEl.textContent = display;
    callNowBtn.setAttribute('href', tel);

    modal.style.display = 'flex';
    modal.setAttribute('aria-hidden', 'false');
}

function hideModal() {
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
}

// attach click handlers to all call buttons
document.querySelectorAll('.show-phone').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const phone = this.getAttribute('data-phone') || this.dataset.phone;
        if (!phone) {
            alert('Phone number not available');
            return;
        }
        showModal(phone);
    });
});

// copy to clipboard
copyBtn.addEventListener('click', async function() {
    const text = phoneNumberEl.textContent.trim();
    try {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            await navigator.clipboard.writeText(text);
            copyBtn.textContent = 'Copied ✓';
            setTimeout(() => copyBtn.innerHTML = '<i class="fa-regular fa-copy"></i> Copy', 1500);
        } else {
            // fallback
            const ta = document.createElement('textarea');
            ta.value = text;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            copyBtn.textContent = 'Copied ✓';
            setTimeout(() => copyBtn.innerHTML = '<i class="fa-regular fa-copy"></i> Copy', 1500);
        }
    } catch (err) {
        alert('Copy failed. Please copy manually: ' + text);
    }
});

// close
closeBtn.addEventListener('click', hideModal);

// hide modal when clicking outside the box
modal.addEventListener('click', function(e) {
    if (e.target === modal) hideModal();
});

// close on Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') hideModal();
});
</script>

</body>
</html>
