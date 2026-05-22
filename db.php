<?php
$host = 'localhost';
$db   = 'covoiturage';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     if ($e->getCode() == 1049) {
         die("❌ La base de données 'covoiturage' n'existe pas. Veuillez lancer le script d'installation : <a href='setup.php'>setup.php</a>");
     }
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
