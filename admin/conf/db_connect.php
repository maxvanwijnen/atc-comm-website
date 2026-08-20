
<?php

try {
    $connect = new PDO(
        'mysql:host=localhost;dbname=mwwebdev_atc;charset=utf8mb4',
        'mwwebdev',
        'h0YcRTb1rSf7',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );    
    $connect->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
} catch (PDOException $e) {
    // Voor development (niet in productie!)
    echo 'Verbinding mislukt: ' . $e->getMessage();

    // Voor productie beter:
    // echo 'Er is een probleem met de databaseverbinding.';
}
?>