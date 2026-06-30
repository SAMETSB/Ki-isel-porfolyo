<?php
// Bu dosya sitemizin veritabanı ile konuşmasını sağlar.
try {
    $db = new PDO("mysql:host=localhost;dbname=portfolyo_db;charset=utf8", "root", "");
} catch (PDOException $e) {
    die("Bağlantı hatası: " . $e->getMessage());
}
?>