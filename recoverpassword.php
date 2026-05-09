<?php include 'includes/connection.php';?>
<?php include 'includes/header.php';?>
<?php include 'includes/navbar.php';?>

<?php
if (isset($_POST['recover'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<center> <font color = 'red' > Invalid email type </font><center> ";
    } else {
        $query = "SELECT email FROM users WHERE email = '$email'";
        $run = mysqli_query($conn, $query) or die(mysqli_error($conn));

        if (mysqli_num_rows($run) <= 0) {
            echo "<center> <font color = 'red' > Entered email does not match to any record </font><center> ";
        } else {
            function generateRandomString($length = 24) {
                return substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length);
            }

            $token_tmp = generateRandomString();
            $token = hash('sha256', $token_tmp);

            $query2 = "UPDATE users set token = '$token' WHERE email = '$email'";
            mysqli_query($conn, $query2) or die(mysqli_error($conn));

            $dir = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'];
            $path = rtrim(str_replace('\\', '/', dirname($_SERVER['PHP_SELF'])), '/');
            $resetLink = $dir . $path . "/verifytoken.php?token=" . urlencode($token);

            if (defined('MAIL_ENABLED') && MAIL_ENABLED) {
                // Email sending is intentionally not bundled by default.
                // Configure your own mailer integration (SMTP/API) and set MAIL_ENABLED=true.
                echo "<center> <font color = 'red' > Email sending is enabled but not configured. </font><center> ";
                echo "<center> <font color = 'green' > Reset link: <a href='" . htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') . "'>Open</a></font><center> ";
            } else {
                echo "<center> <font color = 'green' > Password reset link (local/dev): <a href='" . htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') . "'>Open</a></font><center> ";
            }
        }
    }
}
?>

 <div class="login-card">
    <h1>Recover Password</h1><br>
  <form action = "" method="POST">
    <input type="text" name="email" placeholder="Enter your Email" required="">
     <input type="submit" name="recover" class="login login-submit" value="send">
  </form>
    
  <div class="login-help">
    <a href="signup.php">Register</a> • <a href="login.php">Login</a>
  </div>
</div>

</body>
</html>

