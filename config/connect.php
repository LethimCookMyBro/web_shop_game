<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

function database(){
    $servername = "localhost";
    // --- 1. แก้ไขชื่อ DB ให้ถูกต้อง ---
    $db = "web_shop_game"; 
    $username = "root";
    $password = "";

    try {
        // --- 2. แก้ไขตัวแปรให้ถูกต้อง ---
        $stmt = new PDO("mysql:host=$servername;dbname=$db;charset=utf8;", $username, $password);
        $stmt->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $stmt;
    } catch (Exception $e) {
        // ใช้ die() เพื่อให้สคริปต์หยุดทำงานและแสดงข้อผิดพลาดทันที
        die("Connection failed: " . $e->getMessage());
    }
}
?>