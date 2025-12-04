<?php
session_start();

$host = 'localhost';        // or '127.0.0.1'
$dbname = 'caribesounds';   // Your database name from phpMyAdmin
$username = 'root';         // Default XAMPP username
$password = '';        

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>