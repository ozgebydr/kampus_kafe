
<?php

$host = 'localhost';
$db   = 'ozg3e1drsite_kampuskafe';
$user = 'ozg3e1drsite_kafeuser';
$pass = 'Ozge08baydar';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    exit('Veritabani baglantisi kurulamadi.');
}
