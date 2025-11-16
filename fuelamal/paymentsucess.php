<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Check if POST data is available
if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)){
    $order = $_SESSION['order_data'];

    // Update with selected payment method and total
    $order['payment_method'] = $_POST['payment_method'];
    $_SESSION['order_data'] = $order;
} else {
    echo "<script>alert('Invalid payment access!'); window.location.href='order.html';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$order = $_SESSION['order_data'];

// Map correct variable names
$fuel_type = $order['fuelType'];
$quantity = $order['quantity'];
$total_price = $order['price'];
$payment_method = $order['payment_method'];

// ✅ Add address details (if present from order page)
$house_no = $order['house_no'] ?? '';
$street = $order['street'] ?? '';
$landmark = $order['landmark'] ?? '';
$city = $order['city'] ?? '';
$state = $order['state'] ?? '';
$pincode = $order['pincode'] ?? '';
$mobile = $order['mobile'] ?? '';
$latitude = $order['latitude'] ?? 0;
$longitude = $order['longitude'] ?? 0;
$delivery_date = $order['delivery_date'] ?? '';
$delivery_time = $order['delivery_time'] ?? '';

// Prepare SQL
$stmt = $conn->prepare("INSERT INTO orders 
(user_id, fuel_type, quantity, house_no, street, landmark, city, state, pincode, mobile, latitude, longitude, delivery_date, delivery_time, total_price, payment_method) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isdsssssssddssds",
    $user_id,
    $fuel_type,
    $quantity,
    $house_no,
    $street,
    $landmark,
    $city,
    $state,
    $pincode,
    $mobile,
    $latitude,
    $longitude,
    $delivery_date,
    $delivery_time,
    $total_price,
    $payment_method
);

if($stmt->execute()){
    echo "
    <html>
    <head>
    <title>Payment Success | Fuel On</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #E9F7EF;
            text-align: center;
            padding-top: 100px;
            color: #1B8D50;
        }
        .box {
            background: white;
            margin: 0 auto;
            width: 400px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .box h2 { color: #1B8D50; }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            color: white;
            background-color: #1B8D50;
            border-radius: 8px;
            text-decoration: none;
        }
        a:hover { background-color: #157A42; }
    </style>
    </head>
    <body>
    <div class='box'>
        <h2>✅ Payment Successful!</h2>
        <p>Your order has been placed successfully.</p>
        <p><strong>Fuel Type:</strong> $fuel_type</p>
        <p><strong>Quantity:</strong> $quantity L</p>
        <p><strong>Amount Paid:</strong> ₹$total_price</p>
        <p><strong>Payment Method:</strong> $payment_method</p>
        <a href='my_orders.php'>View My Orders</a>
    </div>
    </body>
    </html>
    ";
} else {
    echo "Error: " . $stmt->error;
}
?>
