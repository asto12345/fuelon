

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Fuel On</title>
  <link rel="stylesheet" href="auth.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
  <div class="auth-container">
    <a href="index.html" class="back-home">← Back to Home</a>
    <div class="logo-area">
      <i class="fa-solid fa-gas-pump"></i>
      <span>Fuel On</span>
    </div>
    <h2>Welcome Back!</h2>
    <p>Login to continue your fuel orders</p>

    <form action="loginaction.php" method="POST">
      <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required placeholder="Enter your email" />
      </div>
      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="Enter your password" />
      </div>
      <button type="submit" class="btn"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
    </form>

    <div class="auth-link">
      <p>Don’t have an account? <a href="register.php">Register Now</a></p>
    </div>
  </div>
</body>
</html>
