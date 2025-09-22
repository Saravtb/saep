<?php
$DB_HOST = 'localhost';
$DB_NAME = 'saep_db';
$DB_USER = 'root';
$DB_PASS = 'Senai@118';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexão com o banco de dados OK!";
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
