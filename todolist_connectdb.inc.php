<?php
$host='mysql-igbal.alwaysdata.net';
$user='igbal_tester';
$passwd='SAzxYA78A_asQW';
$db='igbal_to_do_list';

try {
    $pdo=new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $passwd,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (Exception $e) {
    echo "Database connection error, Code: " . htmlspecialchars((string)$e->getCode());
    exit();
}
?>