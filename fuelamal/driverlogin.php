<?php
session_start();
include 'db.php';

// -----------------------------
// LOGIN PROCESSING
// -----------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch driver by email
    $stmt = $conn->prepare("SELECT * FROM drivers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $driver = $result->fetch_assoc();

        if(password_verify($password, $driver['password'])){

            $_SESSION['driver_id'] = $driver['id'];
            $_SESSION['driver_name'] = $driver['name'];

            echo "<script>alert('Login successful!'); window.location='driverdash.php';</script>";
            exit();

        } else {
            $error = "❌ Incorrect password!";
        }
    } else {
        $error = "❌ Driver not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Driver Login | Fuel On</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Google Font + Icons -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* -------------------------------------- */
/* Background Gradient                    */
/* -------------------------------------- */
body {
    margin:0;
    font-family: 'Poppins', sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#0e6b41,#20b971);
    animation: fadeInBg 1s ease;
}

@keyframes fadeInBg {
    from { opacity: 0; }
    to   { opacity: 1; }
}

/* -------------------------------------- */
/* Glass Login Box                        */
/* -------------------------------------- */
.login-box {
    width: 360px;
    padding: 35px 28px;
    border-radius: 16px;
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.3);
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.25);
    text-align: center;
    animation: slideUp 0.7s ease;
}

@keyframes slideUp {
    from{ transform:translateY(40px); opacity:0; }
    to  { transform:translateY(0); opacity:1; }
}

/* -------------------------------------- */
/* FIXED LOGO (No Disappear)              */
/* -------------------------------------- */
.logo-box {
    width: 75px;
    height: 75px;
    margin:auto;
    border-radius:20px;
    background: linear-gradient(135deg,#1B8D50,#14723A);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:34px;
    color:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.25);
    
    /* FIX: Always visible */
    opacity: 1 !important;

    /* Nice entrance but stays visible */
    animation: logoZoom 0.6s ease;
}

@keyframes logoZoom {
    0%   { transform: scale(0.4); }
    70%  { transform: scale(1.12); }
    100% { transform: scale(1); }
}

/* -------------------------------------- */
/* HEADINGS                                */
/* -------------------------------------- */
h2 {
    font-size:27px;
    color:white;
    margin-top:18px;
}

p {
    color:#e1ffef;
    margin-bottom:25px;
}

/* -------------------------------------- */
/* Inputs                                  */
/* -------------------------------------- */
input {
    width:100%;
    padding:13px;
    margin-top:12px;
    border-radius:10px;
    border:none;
    outline:none;
    background: rgba(255,255,255,0.85);
    font-size:15px;
    transition:.3s;
}

input:focus {
    background:white;
    box-shadow:0 0 8px rgba(27,141,80,0.6);
}

/* -------------------------------------- */
/* Login Button                             */
/* -------------------------------------- */
button {
    width:100%;
    padding:12px;
    margin-top:18px;
    border:none;
    border-radius:10px;
    background: linear-gradient(135deg,#1B8D50,#14723A);
    color:white;
    font-size:17px;
    font-weight:600;
    cursor:pointer;
    box-shadow:0 8px 20px rgba(27,141,80,0.4);
    transition: .3s;
}

button:hover {
    transform:translateY(-3px);
    box-shadow:0 12px 26px rgba(0,0,0,0.25);
}

/* -------------------------------------- */
/* Error Box                                */
/* -------------------------------------- */
.error-box {
    background: #ffdddd;
    border-left: 5px solid #d00000;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 12px;
    color: #a30000;
    font-weight:600;
}

</style>
</head>

<body>

<div class="login-box">

    <!-- FIXED LOGO (no disappear now) -->
    <div class="logo-box">
        <i class="fa-solid fa-truck-fast"></i>
    </div>

    <h2>Driver Login</h2>
    <p>Fuel On Delivery Partner</p>

    <?php if(isset($error)): ?>
        <div class="error-box"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Driver Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Login</button>
    </form>

</div>

</body>
</html>
