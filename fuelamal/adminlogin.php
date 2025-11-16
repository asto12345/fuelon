<?php
session_start();

// FIXED ADMIN LOGIN (no database needed)
$ADMIN_EMAIL = "admin@fuelon.com";
$ADMIN_PASS = "admin123";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($email === $ADMIN_EMAIL && $password === $ADMIN_PASS){
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_email'] = $ADMIN_EMAIL;

        echo "<script>alert('Admin Login Successful'); window.location='admindashboard.php';</script>";
        exit();
    } else {
        echo "<script>alert('Invalid Admin Email or Password!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login | Fuel On</title>

<!-- FontAwesome Icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ----------------------------- */
/* FULL PAGE BACKGROUND          */
/* ----------------------------- */
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    height: 100vh;
    background: linear-gradient(135deg, #0e6b41, #20b971);
    display: flex;
    justify-content: center;
    align-items: center;
    animation: fadeIn 1s ease;
}

/* ----------------------------- */
/* LOGIN CARD (Glass Effect)     */
/* ----------------------------- */
.container {
    width: 360px;
    padding: 35px 28px;
    text-align: center;
    border-radius: 16px;
    background: rgba(255,255,255,0.15);
    box-shadow: 0 10px 40px rgba(0,0,0,0.25);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.3);
    animation: slideUp 0.8s ease;
}

/* ----------------------------- */
/* FuelOn Logo Animation         */
/* ----------------------------- */
.logo-box {
    width: 70px;
    height: 70px;
    margin: auto;
    border-radius: 18px;
    background: linear-gradient(135deg, #1B8D50, #14723A);
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 32px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    animation: logoPop 0.9s ease;
}

/* Heading */
h2 {
    margin: 18px 0 10px;
    color: white;
    font-size: 26px;
    letter-spacing: 0.5px;
    animation: fadeIn 1.2s ease;
}

/* ----------------------------- */
/* Input Fields                  */
/* ----------------------------- */
input {
    width: 100%;
    padding: 12px 14px;
    margin-top: 12px;
    border-radius: 10px;
    border: none;
    outline: none;
    font-size: 15px;
    background: rgba(255,255,255,0.8);
    transition: 0.3s;
}

input:focus {
    background: white;
    box-shadow: 0 0 8px rgba(27,141,80,0.6);
}

/* ----------------------------- */
/* Login Button                  */
/* ----------------------------- */
button {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: linear-gradient(135deg, #1B8D50, #14723A);
    color: white;
    font-size: 17px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    box-shadow: 0 8px 20px rgba(27,141,80,0.4);
    transition: 0.3s ease;
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 26px rgba(0,0,0,0.25);
}

/* ----------------------------- */
/* Animations                    */
/* ----------------------------- */
@keyframes fadeIn {
    from { opacity:0; }
    to   { opacity:1; }
}

@keyframes slideUp {
    from { transform: translateY(40px); opacity:0; }
    to   { transform: translateY(0); opacity:1; }
}

@keyframes logoPop {
    0%   { transform: scale(0.4) rotate(-20deg); opacity:0; }
    70%  { transform: scale(1.12) rotate(0deg); opacity:1; }
    100% { transform: scale(1); }
}
</style>
</head>
<body>

<div class="container">

    <!-- FuelOn Logo -->
    <div class="logo-box">
        <i class="fa-solid fa-gas-pump"></i>
    </div>

    <h2>Admin Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Admin Password" required>
        <button type="submit">Login</button>
    </form>

</div>

</body>
</html>
