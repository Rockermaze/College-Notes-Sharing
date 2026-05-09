<?php include 'includes/connection.php';?>
<?php include 'includes/header.php';?>
<?php include 'includes/navbar.php';?>

<style>
    body {
        background-color: #f5f5f5;
        font-family: Arial, sans-serif;
    }
    .about-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 40px 20px;
        text-align: center;
    }
    .about-container h1 {
        color: #333;
        margin-bottom: 20px;
    }
    .about-container p {
        color: #555;
        font-size: 16px;
        line-height: 1.65;
        margin: 0 0 14px;
    }
</style>

<br><br><br><br>
<div class="about-container">
    <h1>About</h1>
    <p>Welcome to <b><?php require_once __DIR__ . '/includes/config.php'; echo htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8'); ?></b> — a simple place to upload, share, and discover course notes.</p>
    <p>This project is designed for students and teachers to collaborate around learning resources and keep notes organized by course.</p>
    <p>If you’re running this locally on XAMPP, import the database from <code>db/notes.sql</code> and configure the DB settings in <code>includes/config.php</code>.</p>
</div>
