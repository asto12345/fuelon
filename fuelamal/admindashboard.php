<?php
session_start();
include 'db.php';

// Protect admin dashboard
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

/* --------------------------------------------------------
   AUTO-CREATE drivers TABLE + driver_id COLUMN (SAFE)
---------------------------------------------------------*/
$conn->query("
CREATE TABLE IF NOT EXISTS drivers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150),
  phone VARCHAR(50),
  password VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
");

$conn->query("ALTER TABLE orders ADD COLUMN IF NOT EXISTS driver_id INT NULL;");

/* --------------------------------------------------------
   FLASH MESSAGE HANDLER
---------------------------------------------------------*/
function flash($m){
    $_SESSION['flash']=$m;
}

/* --------------------------------------------------------
   CSV EXPORT
---------------------------------------------------------*/
if(isset($_GET['export']) && $_GET['export']=="csv"){
    $sql="SELECT o.*, u.name AS user_name, d.name AS driver_name
          FROM orders o
          LEFT JOIN users u ON o.user_id=u.id
          LEFT JOIN drivers d ON o.driver_id=d.id
          ORDER BY o.id DESC";
    $res=$conn->query($sql);

    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=orders_".time().".csv");

    $out=fopen("php://output","w");

    $headers=[
        "id","user_id","user_name","fuel_type","quantity",
        "house_no","street","landmark","city","state","pincode",
        "mobile","latitude","longitude","delivery_date","delivery_time",
        "total_price","status","created_at","payment_method","driver_id","driver_name"
    ];
    fputcsv($out,$headers);

    while($r=$res->fetch_assoc()){
        $row=[];
        foreach($headers as $h){ $row[]=$r[$h] ?? ""; }
        fputcsv($out,$row);
    }
    fclose($out);
    exit();
}

/* --------------------------------------------------------
   POST ACTIONS
---------------------------------------------------------*/
if($_SERVER["REQUEST_METHOD"]=="POST"){

    /* ADD DRIVER */
    if($_POST['action']=="add_driver"){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $phone=$_POST['phone'];
        $pwd=$_POST['password'];

        if($name==""||$pwd==""){
            flash("Driver name & password required.");
        } else {
            $hashed=password_hash($pwd,PASSWORD_DEFAULT);
            $stmt=$conn->prepare("INSERT INTO drivers(name,email,phone,password) VALUES(?,?,?,?)");
            $stmt->bind_param("ssss",$name,$email,$phone,$hashed);
            $stmt->execute();
            flash("Driver added successfully.");
        }
        header("Location: admindashboard.php");
        exit();
    }

    /* ASSIGN DRIVER */
    if($_POST['action']=="assign_driver"){
        $order_id=$_POST['order_id'];
        $driver_id=$_POST['driver_id'];

        if($driver_id==""){
            $stmt=$conn->prepare("UPDATE orders SET driver_id=NULL, status='Pending' WHERE id=?");
            $stmt->bind_param("i",$order_id);
        } else {
            $stmt=$conn->prepare("UPDATE orders SET driver_id=?, status='Driver Assigned' WHERE id=?");
            $stmt->bind_param("ii",$driver_id,$order_id);
        }
        $stmt->execute();
        flash("Driver assignment updated.");
        header("Location: admindashboard.php");
        exit();
    }

    /* UPDATE STATUS */
    if($_POST['action']=="update_status"){
        $order_id=$_POST['order_id'];
        $status=$_POST['status'];

        $stmt=$conn->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->bind_param("si",$status,$order_id);
        $stmt->execute();

        flash("Order #$order_id status changed to $status");
        header("Location: admindashboard.php");
        exit();
    }

    /* REMOVE DRIVER */
    if($_POST['action']=="remove_driver"){
        $driver_id=$_POST['driver_id'];

        $conn->query("UPDATE orders SET driver_id=NULL, status='Pending' WHERE driver_id=$driver_id");
        $conn->query("DELETE FROM drivers WHERE id=$driver_id");

        flash("Driver removed.");
        header("Location: admindashboard.php");
        exit();
    }
}

/* FETCH STATS */
function fetch_count($conn,$sql){
    $res=$conn->query($sql);
    if($res){
        $row=$res->fetch_assoc();
        return (int)($row['c']??0);
    }
    return 0;
}

$stats=[
    "total_orders"      => fetch_count($conn,"SELECT COUNT(*) AS c FROM orders"),
    "pending"           => fetch_count($conn,"SELECT COUNT(*) AS c FROM orders WHERE status LIKE 'Pending%'"),
    "assigned"          => fetch_count($conn,"SELECT COUNT(*) AS c FROM orders WHERE status LIKE 'Driver Assigned%'"),
    "out_for_delivery"  => fetch_count($conn,"SELECT COUNT(*) AS c FROM orders WHERE status LIKE 'On the Way%'"),
    "delivered"         => fetch_count($conn,"SELECT COUNT(*) AS c FROM orders WHERE status LIKE 'Delivered%'"),
    "total_users"       => fetch_count($conn,"SELECT COUNT(*) AS c FROM users")
];

/* GET DRIVERS */
$drivers=[];
$d=$conn->query("SELECT * FROM drivers ORDER BY name ASC");
while($dr=$d->fetch_assoc()){ $drivers[]=$dr; }

/* GET ORDERS */
$orders=[];
$sql="SELECT o.*, u.name AS user_name, d.name AS driver_name
      FROM orders o
      LEFT JOIN users u ON o.user_id=u.id
      LEFT JOIN drivers d ON o.driver_id=d.id
      ORDER BY o.id DESC";
$q=$conn->query($sql);
while($row=$q->fetch_assoc()){ $orders[]=$row; }

?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard | Fuel On</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<style>




/* ----------------------------------------------
   ✨ PREMIUM UI + ANIMATED ADMIN DASHBOARD ✨
---------------------------------------------- */

body{
    margin:0;
    padding:0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#e7f4ee,#f4faf8);
}

.container{
    max-width: 1250px;
    margin: auto;
    padding: 35px 25px;
}

/* Admin Dashboard title */
h1{
    font-size: 32px;
    font-weight: 700;
    color: #0e6640;
    letter-spacing: -1px;
    margin: 0;
    position: relative;
    animation: slideFade 0.9s ease forwards;
    opacity: 0;
}

@keyframes slideFade {
    0% { opacity:0; transform: translateY(-18px) scale(0.97); }
    100% { opacity:1; transform: translateY(0); }
}

/* Flash Message */
.flash{
    padding:15px;
    background:#d6ffe8;
    color:#0c6e3b;
    border-radius:12px;
    font-weight:600;
    margin:15px 0;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    animation: fadeIn .6s ease;
}

@keyframes fadeIn { from{opacity:0;} to{opacity:1;} }

/* Stat Cards */
.top-cards{
    display:flex;
    gap:20px;
    margin-top:25px;
    flex-wrap:wrap;
}

.card{
    flex:1;
    min-width:190px;
    background:rgba(255,255,255,0.85);
    backdrop-filter: blur(12px);
    padding:20px;
    border-radius:14px;
    border:1px solid rgba(255,255,255,0.4);
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:.3s ease;
    animation: fadeUp 0.6s forwards;
    opacity:0;
}

.card:nth-child(1){ animation-delay: .1s; }
.card:nth-child(2){ animation-delay: .2s; }
.card:nth-child(3){ animation-delay: .3s; }
.card:nth-child(4){ animation-delay: .4s; }
.card:nth-child(5){ animation-delay: .5s; }
.card:nth-child(6){ animation-delay: .6s; }

@keyframes fadeUp {
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

.card:hover{
    transform: translateY(-8px);
    box-shadow:0 18px 40px rgba(0,0,0,0.12);
}

.card-title{
    font-size:13px;
    color:#6f6f6f;
    margin-bottom:5px;
}

.card-num{
    font-size:28px;
    font-weight:700;
    color:#0b6b35;
}

/* Form Card */
.card h3{
    margin-top:0;
    margin-bottom:12px;
    color:#0a5c35;
}

/* INPUTS */
.input{
    padding:10px;
    border-radius:10px;
    border:1px solid #cfcfcf;
    margin-right:8px;
    margin-top:5px;
    transition:.2s;
}

.input:focus{
    border-color:#1c8b53;
    box-shadow: 0 0 6px rgba(28,139,83,0.4);
}

/* BUTTONS */
.btn{
    padding:8px 16px;
    border-radius:10px;
    font-weight:600;
    border:none;
    cursor:pointer;
    transition:.3s;
    margin-top:5px;
}

.btn-green{
    background:#1B8D50;
    color:white;
    box-shadow:0 6px 15px rgba(27,141,80,0.3);
}
.btn-green:hover{
    background:#14723A;
    transform:translateY(-3px);
}

.btn-blue{
    background:#2563EB;
    color:white;
    box-shadow:0 6px 15px rgba(37,99,235,0.3);
}
.btn-blue:hover{
    background:#1749c4;
    transform:translateY(-3px);
}

.btn-red{
    background:#D93A3A;
    color:white;
    box-shadow:0 6px 15px rgba(217,58,58,0.3);
}
.btn-red:hover{
    background:#b22b2b;
    transform:translateY(-3px);
}

/* TABLE */
.table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
    overflow:hidden;
    animation: fadeUp .6s ease;
}

.table th{
    background:#0e6a40;
    color:white;
    padding:12px;
    text-align:left;
    border:none;
    font-size:15px;
}

.table tr{
    background:rgba(255,255,255,0.85);
    border-bottom:1px solid #ddd;
    transition:.25s;
}

.table tr:hover{
    background:#eafff1;
    transform: scale(1.01);
}

.table td{
    padding:12px;
    font-size:14px;
}

/* STATUS TAGS */
.status{
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:700;
    color:white;
}

.status.pending{ background:#D88A09; }
.status.assigned{ background:#0A84FF; }
.status.ontheway{ background:#b035f0; }
.status.delivered{ background:#1B8D50; }

/* smoother select */
select.input{
    padding:10px;
    border-radius:10px;
}



</style>
</head>
<body>

<div class="container">

<div class="dash-title">
    <div class="fuelon-logo">
        <i class="fa-solid fa-gas-pump"></i>
    </div>
    <h1>Admin Dashboard</h1>
</div>


<?php if(isset($_SESSION['flash'])){ ?>
  <div class="flash"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></div>
<?php } ?>

<!-- =======================
     STAT CARDS
======================= -->
<div class="top-cards">
  <div class="card"><div class="card-title">Total Orders</div><div class="card-num"><?= $stats['total_orders'] ?></div></div>
  <div class="card"><div class="card-title">Pending</div><div class="card-num"><?= $stats['pending'] ?></div></div>
  <div class="card"><div class="card-title">Driver Assigned</div><div class="card-num"><?= $stats['assigned'] ?></div></div>
  <div class="card"><div class="card-title">Out For Delivery</div><div class="card-num"><?= $stats['out_for_delivery'] ?></div></div>
  <div class="card"><div class="card-title">Delivered</div><div class="card-num"><?= $stats['delivered'] ?></div></div>
  <div class="card"><div class="card-title">Users</div><div class="card-num"><?= $stats['total_users'] ?></div></div>
</div>

<!-- Add Driver -->
<div class="card" style="margin-top:25px;">
  <h3>Add Driver</h3>
  <form method="POST">
    <input type="hidden" name="action" value="add_driver">
    <input class="input" type="text" name="name" placeholder="Driver Name" required>
    <input class="input" type="email" name="email" placeholder="Email">
    <input class="input" type="text" name="phone" placeholder="Phone">
    <input class="input" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-green">Add Driver</button>
  </form>
</div>

<!-- Drivers List -->
<div class="card" style="margin-top:25px;">
  <h3>Drivers</h3>
  <?php if(empty($drivers)){ echo "<i>No drivers added yet.</i>"; } else { ?>
  <table class="table">
    <tr><th>Name</th><th>Phone</th><th>Action</th></tr>
    <?php foreach($drivers as $dr){ ?>
    <tr>
      <td><?= $dr['name'] ?></td>
      <td><?= $dr['phone'] ?: $dr['email'] ?></td>
      <td>
        <form method="POST" onsubmit="return confirm('Delete driver?')">
          <input type="hidden" name="action" value="remove_driver">
          <input type="hidden" name="driver_id" value="<?= $dr['id'] ?>">
          <button class="btn btn-red">Remove</button>
        </form>
      </td>
    </tr>
    <?php } ?>
  </table>
  <?php } ?>
</div>

<!-- Orders Table -->
<div class="card" style="margin-top:25px;">
  <h3>All Orders</h3>
  <table class="table">
    <tr>
      <th>ID</th><th>User</th><th>Fuel</th><th>Address</th><th>Date</th><th>Phone</th><th>Payment</th><th>Status</th><th>Driver</th><th>Actions</th>
    </tr>

    <?php foreach($orders as $o){ ?>
    <tr>
      <td><?= $o['id'] ?></td>
      <td><?= $o['user_name'] ?></td>
      <td><?= $o['fuel_type']." / ".$o['quantity']."L" ?></td>
      <td><?= $o['house_no']." ".$o['street']." ".$o['city'] ?></td>
      <td><?= $o['delivery_date']." ".$o['delivery_time'] ?></td>
      <td><?= $o['mobile'] ?></td>
      <td><?= $o['payment_method'] ?></td>
      <td>
        <?php 
          $s=strtolower($o['status']);
          $cls = str_contains($s,"deliver")?"delivered":
                 (str_contains($s,"way")?"ontheway":
                 (str_contains($s,"assign")?"assigned":"pending"));
        ?>
        <span class="status <?= $cls ?>"><?= $o['status'] ?></span>
      </td>

      <td><?= $o['driver_name'] ?? "—" ?></td>

      <td>
        <!-- Assign -->
        <form method="POST" style="margin-bottom:8px;">
            <input type="hidden" name="action" value="assign_driver">
            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
            <select class="input" name="driver_id">
                <option value="">--NONE--</option>
                <?php foreach($drivers as $dr){ ?>
                    <option value="<?= $dr['id'] ?>" <?= ($o['driver_id']==$dr['id'])?"selected":"" ?>>
                        <?= $dr['name'] ?>
                    </option>
                <?php } ?>
            </select>
            <button class="btn btn-green">OK</button>
        </form>

        <!-- Update Status -->
        <form method="POST">
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
            <select class="input" name="status">
                <option>Pending</option>
                <option>Driver Assigned</option>
                <option>On the Way</option>
                <option>Delivered</option>
                <option>Cancelled</option>
            </select>
            <button class="btn btn-blue">Set</button>
        </form>

      </td>
    </tr>
    <?php } ?>
  </table>
</div>
 
</div>
</body>
</html>
