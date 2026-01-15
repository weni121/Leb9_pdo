<?php

require_once 'db_connect_pdo.php';

try {
   
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        sex VARCHAR(10) NOT NULL,
        phone VARCHAR(20),
        email VARCHAR(100),
        birthday DATE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";

    
    $pdo->exec($sql);
    
    echo "<h1>✅ สร้างตาราง 'users' สำเร็จแล้ว!</h1>";
    echo "<p>ตอนนี้คุณสามารถกลับไปที่หน้า <a href='show_users_pdo.php'>show_users_pdo.php</a> เพื่อใช้งานได้เลย</p>";
    
} catch (PDOException $e) {
    echo "<h1>❌ เกิดข้อผิดพลาด</h1>";
    echo "Error: " . $e->getMessage();
}
?>