<?php
session_start();
include 'includes/connection.php';

if (isset($_POST['login'])) {
  $username  = trim((string)($_POST['user'] ?? ''));
  $password = (string)($_POST['pass'] ?? '');

  $stmt = mysqli_prepare($conn, "SELECT id, username, password, name, email, role, course FROM users WHERE username = ? LIMIT 1");
  if (!$stmt) {
    die(mysqli_error($conn));
  }
  mysqli_stmt_bind_param($stmt, 's', $username);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $passHash = (string)($row['password'] ?? '');

    if ($passHash !== '' && password_verify($password, $passHash)) {
      $_SESSION['id'] = $row['id'];
      $_SESSION['username'] = $row['username'];
      $_SESSION['name'] = $row['name'];
      $_SESSION['email']  = $row['email'];
      $_SESSION['role'] = $row['role'];
      $_SESSION['course'] = $row['course'];
      header('location: dashboard/');
      exit;
    }
  }

  echo "<script>alert('invalid username/password');
  window.location.href= 'login.php';</script>";
}
?>

<?php include 'includes/header.php';?>
<?php include 'includes/navbar.php';?>


  <div class="login-card">
    <h1>Log-in</h1><br>
  <form method="POST">
    <input type="text" name="user" placeholder="Username" required="">
    <input type="password" name="pass" placeholder="Password" required="">
    <input type="submit" name="login" class="login login-submit" value="login">
  </form>
    
  <div class="login-help">
    <a href="signup.php">Register</a> • <a href="recoverpassword.php">Forgot password?</a>
  </div>
</div>

  <script src='css/jquery.min.js'></script>
<script src='css/jquery-ui.min.js'></script>

  
</body>
</html>
