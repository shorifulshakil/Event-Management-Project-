<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "event_management";
    $socket = "/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock";

    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$dbname;unix_socket=$socket", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        error_log("Connection failed in db_connect.php: " . $e->getMessage());
        // In production, redirect or show user-friendly message instead of die
        die("Database connection failed. Please try again later.");
    }
?>