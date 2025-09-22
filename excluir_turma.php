<?php
require_once 'config.php';

// Verifica se usuário está logado
if (empty($_SESSION['id_prof'])) {
    header('Location: login.php');
    exit;
}

// Recebe o id da turma
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: main.php');
    exit;
}

// Verifica se a turma pertence ao professor logado
$stmt = $pdo->prepare('SELECT id_turma FROM Turma WHERE id_turma = ? AND id_prof = ?');
$stmt->execute([$id, $_SESSION['id_prof']]);
$turma = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$turma) {
    echo '<p>Turma não encontrada ou você não tem permissão para excluir.</p>';
    echo '<p><a href="main.php">Voltar</a></p>';
    exit;
}

// Verifica se existem atividades vinculadas à turma
$stmt = $pdo->prepare('SELECT COUNT(*) as cnt FROM Atividade WHERE id_turma = ?');
$stmt->execute([$id]);
$cnt = $stmt->fetch(PDO::FETCH_ASSOC)['cnt'] ?? 0;

if ($cnt > 0) {
    echo '<p>Você não pode excluir uma turma que possui atividades cadastradas.</p>';
    echo '<p><a href="main.php">Voltar</a></p>';
    exit;
}

// Se passou nas verificações, exclui a turma
$stmt = $pdo->prepare('DELETE FROM Turma WHERE id_turma = ?');
$stmt->execute([$id]);

header('Location: main.php');
exit;
?>
