<?php
session_start();

// Enable error reporting (for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = mysqli_connect("localhost", "root", "", "tiplost");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Registration 
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = strtolower(trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // ✅ Validate TIP email pattern
    if (!preg_match("/^m[a-z]+@tip\.edu\.ph$/", $email)) {
        echo "<script>alert('⚠️ Only valid TIP emails are allowed');</script>";
    } else {
        // Check if username OR email already exists
        $checkUser = "SELECT * FROM register WHERE rusername='$username' OR remail='$email' LIMIT 1";
        $checkResult = mysqli_query($conn, $checkUser);

        if ($checkResult && mysqli_num_rows($checkResult) > 0) {
            echo "<script>alert('⚠️ Username or Email already exists. Please use another.');</script>";
        } else {
            // Insert new account (role defaults to 'user' in DB)
            $query = "INSERT INTO register (rusername, remail, rpassword) VALUES ('$username', '$email', '$password')";
            $result = mysqli_query($conn, $query);

            if ($result) {
                // ✅ Save session and redirect to security setup
                $_SESSION['username'] = $username;
                $_SESSION['user_id'] = mysqli_insert_id($conn);
                $_SESSION['role'] = "user"; // new accounts default to user
                header("Location: security_setup.php");
                exit();
            } else {
                echo "<script>alert('❌ Error: " . mysqli_error($conn) . "');</script>";
            }
        }
    }
}

// Login (via email)
if (isset($_POST['login'])) {
    $email = strtolower(trim($_POST['login_email']));
    $password = $_POST['login_password'];

    // Check if email exists at all
    $checkEmailQuery = "SELECT * FROM register WHERE remail='$email' LIMIT 1";
    $checkEmailResult = mysqli_query($conn, $checkEmailQuery);

    if ($checkEmailResult && mysqli_num_rows($checkEmailResult) > 0) {
        $row = mysqli_fetch_assoc($checkEmailResult);

        // Check if account is active
        if ($row['status'] !== 'active') {
            echo "<script>alert('⚠️ This account no longer exist.');</script>";
        } else {
            // Verify password
            if (password_verify($password, $row['rpassword'])) {
                $_SESSION['username'] = $row['rusername'];
                $_SESSION['user_id'] = $row['rid'];
                $_SESSION['role'] = $row['role'];
                header("Location: homepage.php");
                exit();
            } else {
                echo "<script>alert('⚠️ Invalid password.');</script>";
            }
        }
    } else {
        echo "<script>alert('⚠️ Email not found. Please use your TIP email.');</script>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Lost and Found</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="container" id="container">
    
    <section class="welcome">
      <div class="branding">
        <img src="TIP logo.png" alt="Logo">
        <h1>Lost and Found</h1>
      </div>
      <h2>Hello, Welcome!</h2>
      <p id="toggle-text">Don't have an account?</p>
      <button id="toggle-btn">Register</button>
    </section>

    <!-- LOGIN CARD -->
    <div class="card login-card">
      <h2>Login</h2>
      <form method="POST" action="">
        <input type="email" name="login_email" placeholder="Enter TIP Email" required />
        <input type="password" name="login_password" placeholder="Enter Password" required />
        <button type="submit" name="login">Login</button>
      </form>
      <div class="forgot-password">
        <a href="forgot_password.php">Forgot Password?</a>
      </div>
    </div>

    <!-- REGISTER CARD -->
    <div class="card register-card">
      <h2>Register</h2>
      <form method="POST" action="">
        <input type="text" name="username" placeholder="Enter Username" required />
        <input type="email" name="email" placeholder="Enter TIP Email" required />
        <input type="password" name="password" placeholder="Enter Password" required />
        <button type="submit" name="register">Register</button>
      </form>
    </div>
  </div>

  <script>
    const container = document.getElementById('container');
    const toggleBtn = document.getElementById('toggle-btn');
    const toggleText = document.getElementById('toggle-text');

    toggleBtn.addEventListener('click', () => {
      container.classList.toggle('active');
      const registerMode = container.classList.contains('active');
      toggleBtn.textContent = registerMode ? 'Login' : 'Register';
      toggleText.textContent = registerMode 
        ? 'Already have an account?' 
        : "Don't have an account?";
    });
  </script>
</body>
</html>
