<?php
require_once 'config.php';

// Verifica se usuário está logado
if (empty($_SESSION['id_prof'])) {
    header('Location: login.php');
    exit;
}

// Recebe id da turma
$id_turma = intval($_GET['id'] ?? 0);
if ($id_turma <= 0) {
    header('Location: main.php');
    exit;
}

// Verifica se a turma pertence ao professor
$stmt = $pdo->prepare('SELECT nome FROM Turma WHERE id_turma = ? AND id_prof = ?');
$stmt->execute([$id_turma, $_SESSION['id_prof']]);
$turma = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$turma) {
    echo '<p>Turma não encontrada ou acesso negado.</p>';
    echo '<p><a href="main.php">Voltar</a></p>';
    exit;
}

// Listar atividades
$stmt = $pdo->prepare('SELECT id_atividade, descricao FROM Atividade WHERE id_turma = ?');
$stmt->execute([$id_turma]);
$atividades = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Atividades - <?php echo htmlspecialchars($turma['nome']); ?></title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f9fafb;margin:0;padding:20px}
    h2{margin-top:0}
    .btn{padding:8px 12px;text-decoration:none;border-radius:6px;color:#fff}
    .btn-add{background:#2b6cb0}
    .btn-back{background:#718096}
    ul{background:#fff;padding:16px;border-radius:8px;list-style-type:none}
    li{padding:8px 0;border-bottom:1px solid #eee}
    li:last-child{border-bottom:none}
    textarea{width:100%;padding:8px;border-radius:6px;border:1px solid #ccc}
    button{margin-top:8px;padding:8px 12px;border:none;border-radius:6px;background:#2b6cb0;color:#fff;cursor:pointer}
    .card{background:#fff;padding:16px;border-radius:8px;margin-top:16px}
  </style>
</head>
<body>
  <h2>Atividades da Turma: <?php echo htmlspecialchars($turma['nome']); ?></h2>
  <p>
    <a class="btn btn-back" href="main.php">Voltar</a>
    <a class="btn btn-add" href="logout.php">Sair</a>
  </p>

  <div class="card">
    <h3>Cadastrar Nova Atividade</h3>
    <form method="post" action="cadastrar_atividade.php">
      <input type="hidden" name="id_turma" value="<?php echo $id_turma; ?>">
      <textarea name="descricao" rows="3" required></textarea><br>
      <button type="submit">Cadastrar</button>
    </form>
  </div>

  <div class="card">
    <h3>Lista de Atividades</h3>
    <?php if (!$atividades): ?>
      <p>Nenhuma atividade cadastrada.</p>
    <?php else: ?>
      <ul>
        <?php foreach ($atividades as $a): ?>
          <li><?php echo htmlspecialchars($a['descricao']); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</body>
</html>
