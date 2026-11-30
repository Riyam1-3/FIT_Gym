<?php
// Added by Maysm: Start PHP session before any HTML tag
session_start();
// Added by Nood: Connect to MySQL database
include "db_connect.php";
$error_message = "";

// Added by Maysm: Server-side validation when Login form is submitted via POST
if (isset($_POST['login_submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if inputs are empty using PHP empty() function
    if (empty($email) || empty($password)) {
        $error_message = "Please enter both email and password!";
    } 
    else {
        /* -------------------------------------------------------------------
           TODO for نوض (Database - MySQL):
           Check user credentials from 'users' table using SELECT query:
           $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
           $result = mysqli_query($con, $query) or die(mysqli_connect_error());
           if ($row = mysqli_fetch_array($result)) {
               $_SESSION['user_name'] = $row['full_name'];
               $_SESSION['user_email'] = $row['email'];
               header("Location: account.php");
               exit();
           } else {
               $error_message = "Invalid email or password!";
           }
           ------------------------------------------------------------------- */

       // Added by Nood: Check email and password from users table
$query = "SELECT * FROM users WHERE email = ?";

$stmt = mysqli_prepare($con, $query);

mysqli_stmt_bind_param($stmt, "s", $email);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$row = mysqli_fetch_assoc($result);

if ($row && password_verify($password, $row['password'])) {

// Added by Nood: Save member data in session
$_SESSION['user_id'] = $row['user_id'];
$_SESSION['user_name'] = $row['full_name'];
$_SESSION['user_email'] = $row['email'];

// Added by Maysm: Return user to requested page
if (isset($_SESSION['redirect_after_login'])) {

    $target = $_SESSION['redirect_after_login'];
    unset($_SESSION['redirect_after_login']);

    header("Location: " . $target);

} else {

    header("Location: account.php");

}

exit();
} else {

// Added by Nood: Display error for incorrect login
$error_message = "Invalid email or password!";
}
        // Added by Maysm: Return user to booking/subscription page if redirected from there, otherwise go to account.php
        if (isset($_SESSION['redirect_after_login'])) {
            $target = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            header("Location: " . $target);
        } else {
            header("Location: account.php");
        }
        exit();

    }
}
?>
<!-- Added by Maysm: Updated link from account.html to account.php -->
<a href="account.php" class="back-link">← BACK</a>
 <link rel="stylesheet" href="style.css">
<div class="form-box">

    <h1>WELCOME BACK</h1>
    <p>Login to continue your fitness journey</p>

    <!-- Added by Maysm: Display PHP error message if login fails -->
    <?php if (!empty($error_message)) { ?>
        <p style="color: #ff6b6b; font-weight: bold;"><?php echo $error_message; ?></p>
    <?php } ?>

    <!-- Added by Maysm: Added method="post", action, and JS onsubmit validation -->
    <form method="post" action="login.php" onsubmit="return validateLogin()">
        <label>Email Address</label>
        <!-- Added by Maysm: Added id (for JS) and name (for PHP $_POST) -->
        <input type="email" id="login_email" name="email" placeholder="Enter your email" required>
        
        <label>Password</label>
        <!-- Added by Maysm: Added id (for JS) and name (for PHP $_POST) -->
        <input type="password" id="login_password" name="password" placeholder="Enter your password" required>
        
        <!-- Added by Maysm: Added name attribute to submit button -->
        <button type="submit" name="login_submit">LOGIN</button>
    </form>

    <p>Don't have an account?
        <!-- Added by Maysm: Updated link from signup.html to signup.php -->
        <a href="signup.php">Sign Up</a>
    </p>
</div>
<a href="account.php" class="back-link">← BACK</a>
<p>Don't have an account?
    <a href="signup.php">Sign Up</a>
</p>
<a href="account.php" class="nav-account">
    Login / Sign Up
</a>

<footer class="footer">
    <a href="index.html" class="logo">FIT<span>.</span></a>
    <div class="social-links">
        <a href="https://web.whatsapp.com//"
           target="_blank">whatsapp</a>
        <a href="https://www.instagram.com/"
           target="_blank">Instagram</a>
        <a href="https://www.youtube.com/"
           target="_blank">YouTube</a>
        <a href="https://www.tiktok.com/"
           target="_blank">TikTok</a>
        <a href="https://www.snapchat.com/"
           target="_blank">Snapchat</a>
    </div>
    <small>
        © 2026 FIT Gym. All Rights Reserved.
    </small>
</footer>

<!-- Added by Maysm: Link external JavaScript validation file -->
<script src="script.js"></script>
