<?php
require_once 'config.php';

// Verifica se usuário está logado
if (empty($_SESSION['id_prof'])) {
    header('Location: login.php');
    exit;
}

// Só permite método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: main.php');
    exit;
}

// Recebe dados do formulário
$id_turma = intval($_POST['id_turma'] ?? 0);
$descricao = trim($_POST['descricao'] ?? '');

if ($id_turma <= 0 || $descricao === '') {
    header('Location: main.php');
    exit;
}

// Verifica se a turma pertence ao professor logado
$stmt = $pdo->prepare('SELECT id_turma FROM Turma WHERE id_turma = ? AND id_prof = ?');
$stmt->execute([$id_turma, $_SESSION['id_prof']]);
if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
    echo '<p>Acesso negado ou turma inválida.</p>';
    echo '<p><a href="main.php">Voltar</a></p>';
    exit;
}

// Insere a atividade no banco
$stmt = $pdo->prepare('INSERT INTO Atividade (descricao, id_turma) VALUES (?, ?)');
$stmt->execute([$descricao, $id_turma]);

// Redireciona de volta para a tela de atividades
header('Location: atividades.php?id=' . $id_turma);
exit;
?>
