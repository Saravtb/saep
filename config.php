<?php
// config.php - conexão com o banco de dados
// Ajuste os valores conforme seu ambiente
$DB_HOST = 'localhost';
$DB_NAME = 'saep_db';
$DB_USER = 'root';
$DB_PASS = 'Senai@118';

try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erro de conexão: ' . $e->getMessage());
}
session_start();
?>
