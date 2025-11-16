<?php
session_start();
include 'db.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $update = mysqli_query($conn, "UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id='$user_id'");

    if($update){
        $success = "Profile updated successfully!";
        // Refresh user data
        $result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
        $user = mysqli_fetch_assoc($result);
    } else {
        $error = "Failed to update profile.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Account | Fuel On</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<style>
/* --- AUTH FORM STYLING --- */
body {
    font-family: "Poppins", sans-serif;
    background: #f9f9f9;
    margin: 0;
    padding: 0;
}
.auth-container {
    max-width: 450px;
    margin: 60px auto;
    padding: 40px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.1);
    text-align: center;
}
.auth-container .logo {
    font-size: 28px;
    font-weight: 800;
    color: #2c7a36;
    margin-bottom: 20px;
}
.auth-container .logo i {
    color: #4caf50;
    margin-right: 10px;
}
.auth-container h2 {
    font-size: 26px;
    margin-bottom: 25px;
    color: #222;
}
.auth-container form {
    display: flex;
    flex-direction: column;
    text-align: left;
}
.auth-container label {
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}
.auth-container input {
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
}
.auth-container button {
    padding: 12px;
    background: #4caf50;
    color: #fff;
    border: none;
    border-radius: 30px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
.auth-container button:hover {
    background: #2c7a36;
}
.auth-container .back-btn {
    display: inline-block;
    margin-top: 15px;
    color: #4caf50;
    text-decoration: none;
    font-weight: 500;
}
.auth-container .back-btn i {
    margin-right: 6px;
}
.success {
    color: green;
    text-align: center;
    margin-bottom: 15px;
}
.error {
    color: red;
    text-align: center;
    margin-bottom: 15px;
}
/* Responsive */
@media(max-width: 500px){
    .auth-container{
        margin: 30px 15px;
        padding: 25px;
    }
}
</style>
</head>
<body>

<div class="auth-container">
    <div class="logo"><i class="fa-solid fa-gas-pump"></i> Fuel On</div>
    <h2>Edit Account</h2>
    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required>

        <button type="submit">Update Profile</button>
    </form>
    <a href="userhome.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
</div>

</body>
</html>
