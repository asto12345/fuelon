<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
$user_id = $_SESSION['user_id'];

// Fetch user info
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

// Fetch user's orders (optional, for demo)
$orders_query = mysqli_query($conn, "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard | Fuel On</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
/* Global */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #f9f9f9;
}
a { text-decoration: none; color: inherit; }
.container { max-width: 1200px; margin: auto; padding: 20px; }

/* Header */
header {
    background: #2c7a36;
    color: #fff;
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header .logo { font-size: 28px; font-weight: 800; display: flex; align-items: center; }
header .logo i { color: #4caf50; margin-right: 10px; }
header nav a { color: #fff; margin-left: 25px; font-weight: 500; }
header nav a:hover { text-decoration: underline; }

/* Welcome Section */
.welcome {
    background: linear-gradient(135deg, #2c7a36, #4caf50);
    color: #fff;
    padding: 40px 20px;
    border-radius: 15px;
    margin-bottom: 30px;
    text-align: center;
}
.welcome h2 { margin-bottom: 10px; }
.welcome p { margin-bottom: 0; }

/* Cards */
.cards { display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 30px; }
.card {
    background: #fff;
    flex: 1;
    min-width: 250px;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    transition: 0.3s;
    text-align: center;
}
.card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.12); }
.card i { font-size: 30px; margin-bottom: 10px; color: #4caf50; }

/* Orders Table */
.orders-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
.orders-table th, .orders-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
.orders-table th { background: #4caf50; color: #fff; }
.orders-table tr:last-child td { border-bottom: none; }
.track-status { padding: 5px 10px; border-radius: 8px; color: #fff; font-weight: 500; }
.track-pending { background: #ff9800; }
.track-onway { background: #2196f3; }
.track-delivered { background: #4caf50; }

/* Footer */
footer { text-align: center; padding: 20px; background: #2b2b2b; color: #fff; border-radius: 15px; }

/* Buttons */
.btn { display: inline-block; padding: 10px 20px; background: #4caf50; color: #fff; border-radius: 8px; font-weight: 600; transition: 0.3s; margin-top: 10px; }
.btn:hover { background: #2c7a36; }

@media(max-width:900px){ .cards{ flex-direction: column; } }
</style>
</head>
<body>

<header>
    <div class="logo"><i class="fa-solid fa-gas-pump"></i> Fuel On</div>
    <nav>
        <a href="index.html" class="active">Dashboard</a> <!-- Goes to public homepage -->
        <a href="order.html">Place Order</a>
        <a href="myorders.php">My Orders</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>


<div class="container">
    <!-- Welcome -->
    <div class="welcome">
        <h2>Welcome, <?php echo $user['name']; ?> 👋</h2>
        <p>Manage your account, track orders, and place new fuel orders here.</p>
    </div>

    <!-- Quick Access Cards -->
    <div class="cards">
        <div class="card">
            <i class="fa-solid fa-user"></i>
            <h3>Account Info</h3>
            <p>Name: <?php echo $user['name']; ?><br>Email: <?php echo $user['email']; ?><br>Phone: <?php echo $user['phone']; ?></p>
            <a href="editaccount.php" class="btn">Edit Account</a>
        </div>
        <div class="card">
            <i class="fa-solid fa-gas-pump"></i>
            <h3>Place New Order</h3>
            <p>Order fuel quickly and safely to your location.</p>
            <a href="order.html" class="btn">Place Order</a>
        </div>
        <div class="card">
            <i class="fa-solid fa-truck-fast"></i>
            <h3>Track Orders</h3>
            <p>Check the status of your current or previous orders.</p>
            <a href="trackorder.php" class="btn">Track Orders</a>

        </div>
    </div>

    <!-- Orders Table (recent orders) -->
    <h3>Recent Orders</h3>
    <table class="orders-table">
        <tr>
            <th>Order ID</th>
            <th>Fuel Type</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Ordered At</th>
        </tr>
        <?php
        if(mysqli_num_rows($orders_query) > 0){
            while($order = mysqli_fetch_assoc($orders_query)){
                $status_class = '';
                if($order['status']=='Pending') $status_class='track-pending';
                elseif($order['status']=='On the Way') $status_class='track-onway';
                elseif($order['status']=='Delivered') $status_class='track-delivered';
                echo "<tr>
                        <td>".$order['id']."</td>
                        <td>".$order['fuel_type']."</td>
                        <td>".$order['quantity']." L</td>
                        <td><span class='track-status $status_class'>".$order['status']."</span></td>
                        <td>".$order['created_at']."</td>
                      </tr>";
            }
        }else{
            echo "<tr><td colspan='5' style='text-align:center;'>No orders yet.</td></tr>";
        }
        ?>
    </table>
</div>

<footer>
    &copy; 2025 Fuel On. All Rights Reserved.
</footer>

</body>
</html>
