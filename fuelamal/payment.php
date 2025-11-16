<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "GET" && !empty($_GET)){
    $_SESSION['order_data'] = $_GET;
}

if(!isset($_SESSION['order_data'])){
    echo "<script>alert('No order data found. Please place an order first.'); window.location.href='order.html';</script>";
    exit();
}

$order = $_SESSION['order_data'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment | Fuel On</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root {
  --primary-green: #1B8D50;
  --light-green: #E9F7EF;
  --hover-green: #157A42;
  --card-radius: 16px;
}

body {
  font-family: 'Poppins', sans-serif;
  background-color: #f5f7fa;
  margin: 0;
  padding: 0;
}

/* Navbar */
header.navbar {
  background-color: var(--primary-green);
  color: white;
  padding: 15px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.logo {
  font-size: 22px;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 8px;
}
.nav-links a {
  color: white;
  margin-left: 25px;
  text-decoration: none;
  font-weight: 500;
}
.nav-links a:hover {
  text-decoration: underline;
}

/* Payment box */
.payment-container {
  background: white;
  width: 90%;
  max-width: 650px;
  margin: 60px auto;
  padding: 40px;
  border-radius: var(--card-radius);
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  animation: fadeUp 0.6s ease-in-out;
}

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.payment-container h2 {
  text-align: center;
  color: var(--primary-green);
  margin-bottom: 20px;
  font-weight: 600;
}

.payment-summary {
  text-align: center;
  margin-bottom: 25px;
  line-height: 1.8;
  color: #333;
}

.payment-summary strong {
  color: var(--primary-green);
}

/* Payment options */
.payment-options {
  display: flex;
  justify-content: space-around;
  gap: 15px;
  flex-wrap: wrap;
}

.option-card {
  flex: 1;
  min-width: 160px;
  text-align: center;
  background: var(--light-green);
  border: 2px solid transparent;
  border-radius: var(--card-radius);
  padding: 25px 15px;
  transition: all 0.3s ease;
  cursor: pointer;
  box-shadow: 0 3px 8px rgba(0,0,0,0.08);
}

.option-card i {
  font-size: 36px;
  color: var(--primary-green);
  margin-bottom: 8px;
  transition: transform 0.3s;
}

.option-card:hover {
  transform: translateY(-5px);
  border-color: var(--primary-green);
  background: #dcf8ea;
}

.option-card.selected {
  background: var(--primary-green);
  color: white;
  border-color: var(--primary-green);
  box-shadow: 0 6px 15px rgba(27,141,80,0.3);
}
.option-card.selected i {
  color: white;
  transform: scale(1.1);
}
.option-card span {
  display: block;
  font-weight: 600;
}

/* Button */
button {
  display: block;
  width: 100%;
  background-color: var(--primary-green);
  color: white;
  border: none;
  padding: 14px;
  font-size: 16px;
  font-weight: 600;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.3s, transform 0.2s;
  margin-top: 25px;
}
button:hover {
  background-color: var(--hover-green);
  transform: translateY(-2px);
}

/* Footer */
footer {
  text-align: center;
  color: #777;
  margin: 50px 0 20px;
  font-size: 14px;
}
</style>
</head>
<body>

<header class="navbar">
  <div class="logo"><i class="fa-solid fa-gas-pump"></i> Fuel On</div>
  <nav class="nav-links">
      <a href="userhome.php">Dashboard</a>
      <a href="order.html">Place Order</a>
      <a href="my_orders.php">My Orders</a>
      <a href="logout.php">Logout</a>
  </nav>
</header>

<div class="payment-container">
  <h2><i class="fa-solid fa-credit-card"></i> Payment</h2>
  
  <div class="payment-summary">
    <p><strong>Fuel Type:</strong> <?= ucfirst($order['fuelType']) ?></p>
    <p><strong>Quantity:</strong> <?= $order['quantity'] ?> Litres</p>
    <p><strong>Total Price:</strong> ₹<?= $order['price'] ?></p>
  </div>

  <form action="paymentsucess.php" method="POST">
    <input type="hidden" name="fuelType" value="<?= $order['fuelType'] ?>">
    <input type="hidden" name="quantity" value="<?= $order['quantity'] ?>">
    <input type="hidden" name="price" value="<?= $order['price'] ?>">
    <input type="hidden" name="payment_method" id="payment_method" required>

    <div class="payment-options">
      <div class="option-card" data-method="Credit Card">
        <i class="fa-solid fa-credit-card"></i>
        <span>Credit Card</span>
      </div>
      <div class="option-card" data-method="UPI">
        <i class="fa-brands fa-google-pay"></i>
        <span>UPI</span>
      </div>
      <div class="option-card" data-method="Cash on Delivery">
        <i class="fa-solid fa-money-bill-wave"></i>
        <span>Cash on Delivery</span>
      </div>
    </div>

    <button type="submit">Proceed to Pay</button>
  </form>
</div>

<footer>
  <p>&copy; 2024 Fuel On. All rights reserved.</p>
</footer>

<script>
const cards = document.querySelectorAll('.option-card');
const paymentInput = document.getElementById('payment_method');

cards.forEach(card => {
  card.addEventListener('click', () => {
    cards.forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
    paymentInput.value = card.dataset.method;
  });
});
</script>

</body>
</html>
