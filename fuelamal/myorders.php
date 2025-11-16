<?php
session_start(); 

// Block page if user is NOT logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$user_id = $_SESSION['user_id'];

$query = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");

if(!$query){
    die("SQL Error: " . $conn->error);
}

$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders | Fuel On</title>

<!-- FONT AWESOME FOR LOGO ✔✔✔ -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #f5f7fa;
  margin: 0;
  padding: 0;
  animation: fadeIn 0.6s ease;
}

/* HEADER */
header {
  background: #1B8D50;
  padding: 18px 24px;
  color: white;
  font-size: 24px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}

/* FUELON LOGO FIXED ✔ */
.logo-icon {
  font-size: 32px;
  color: white;
  animation: popIn 0.5s ease;
  filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
}

/* MAIN CONTAINER */
.container {
  width: 90%;
  max-width: 900px;
  margin: 30px auto;
  animation: slideUp 0.6s ease;
}

/* ORDER CARD */
.order-card {
  background: white;
  padding: 22px;
  margin-bottom: 25px;
  border-radius: 16px;
  border-left: 5px solid #1B8D50;
  box-shadow: 0 5px 18px rgba(0,0,0,0.12);
  transition: 0.2s ease;
  position: relative;
  overflow: hidden;
}

.order-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.18);
}

/* Shine effect */
.order-card::after {
  content: "";
  position: absolute;
  top: 0;
  left: -120%;
  width: 70%;
  height: 100%;
  background: linear-gradient(120deg, transparent, rgba(255,255,255,0.45), transparent);
  transition: 0.6s ease;
}

.order-card:hover::after {
  left: 120%;
}

/* TEXT */
.order-card h3 {
  margin-top: 0;
  color: #1B8D50;
  font-size: 22px;
}

.row {
  margin: 8px 0;
  padding-bottom: 6px;
  border-bottom: 1px solid #e5e5e5;
}

.row:last-child {
  border-bottom: none;
}

/* STATUS BADGES */
.status {
  font-weight: bold;
  padding: 4px 12px;
  border-radius: 10px;
  font-size: 14px;
}

.pending { background: #fff1d6; color: #c48500; }
.accepted { background: #e2eaff; color: #004ed1; }
.out { background: #e7f4ff; color: #0d6efd; }
.delivered { background: #ddf8e1; color: #1b8d30; }
.cancelled { background: #ffe3e3; color: #ca2020; }

/* EMPTY MESSAGE */
.no-orders {
  text-align: center;
  margin-top: 50px;
  font-size: 20px;
  color: #777;
}

/* ANIMATIONS */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideUp {
  from { transform: translateY(25px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

@keyframes popIn {
  from { transform: scale(0.5); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}
</style>
</head>

<body>

<header>
    <i class="fa-solid fa-gas-pump logo-icon"></i>
    Fuel On – My Orders
</header>

<div class="container">

<?php if($result->num_rows == 0): ?>
    <p class="no-orders">No orders found.</p>
<?php endif; ?>

<?php while($row = $result->fetch_assoc()): ?>
<div class="order-card">

    <h3>Order #<?= $row['id'] ?></h3>

    <div class="row"><strong>Fuel Type:</strong> <?= ucfirst($row['fuel_type']) ?></div>
    <div class="row"><strong>Quantity:</strong> <?= $row['quantity'] ?> Litre</div>
    <div class="row"><strong>Total Price:</strong> ₹<?= $row['total_price'] ?></div>
    <div class="row"><strong>Payment Method:</strong> <?= $row['payment_method'] ?></div>

    <div class="row"><strong>Delivery Date:</strong> <?= $row['delivery_date'] ?></div>
    <div class="row"><strong>Delivery Time:</strong> <?= $row['delivery_time'] ?></div>

    <div class="row">
        <strong>Status:</strong>
        <span class="status 
            <?php 
            if($row['status'] == 'Pending') echo 'pending';
            elseif($row['status'] == 'Accepted') echo 'accepted';
            elseif($row['status'] == 'Out for Delivery') echo 'out';
            elseif($row['status'] == 'Delivered') echo 'delivered';
            elseif($row['status'] == 'Cancelled') echo 'cancelled';
            ?>">
            <?= $row['status'] ?>
        </span>
    </div>

</div>
<?php endwhile; ?>

</div>

</body>
</html>
