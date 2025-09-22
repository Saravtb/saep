<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: main.php'); exit;
}
if (empty($_SESSION['id_prof'])) {
    header('Location: login.php'); exit;
}
$nome = trim($_POST['nome'] ?? '');
if ($nome === '') {
    header('Location: main.php'); exit;
}
$stmt = $pdo->prepare('INSERT INTO Turma (nome, id_prof) VALUES (?, ?)');
$stmt->execute([$nome, $_SESSION['id_prof']]);
header('Location: main.php');
exit;
?>
