<?php
    require_once __DIR__ . '/config.php';

    // Prevent reconnect if included multiple times.
    if (!isset($conn) || !($conn instanceof mysqli)) {
        // Connect to MySQL server first (DB might not exist yet).
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS);
        if (!$conn) {
            die("Database connection error: " . mysqli_connect_error());
        }

        if (!mysqli_select_db($conn, DB_NAME)) {
            $dbName = htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8');
            die(
                "Database <b>{$dbName}</b> not found.<br><br>" .
                "Fix: create the database and import <code>db/notes.sql</code> via phpMyAdmin, " .
                "or change <code>DB_NAME</code> in <code>includes/config.php</code>."
            );
        }

        mysqli_set_charset($conn, 'utf8mb4');
    }
?>
