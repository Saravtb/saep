<?php
require_once 'config.php';

// Verifica se usuário está logado
if (empty($_SESSION['id_prof'])) {
    header('Location: login.php');
    exit;
}

$nome = $_SESSION['nome_prof'];

// Buscar turmas do professor
$stmt = $pdo->prepare('SELECT id_turma, nome FROM Turma WHERE id_prof = ?');
$stmt->execute([$_SESSION['id_prof']]);
$turmas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tela Principal - Professor</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f9fafb;margin:0;padding:20px}
    header{display:flex;align-items:center;justify-content:space-between;background:#2b6cb0;color:#fff;padding:14px 20px;border-radius:8px}
    header .actions a{margin-left:10px;text-decoration:none;padding:8px 14px;border-radius:6px;background:#e53e3e;color:#fff}
    h2{margin-top:0}
    .btn{padding:8px 12px;text-decoration:none;border-radius:6px;color:#fff}
    .btn-add{background:#2b6cb0}
    .btn-del{background:#e53e3e}
    .btn-view{background:#38a169}
    table{width:100%;border-collapse:collapse;margin-top:16px;background:#fff}
    th,td{padding:10px;border:1px solid #ddd;text-align:center}
    th{background:#edf2f7}
  </style>
</head>
<body>
  <header>
    <div>Professor: <strong><?php echo htmlspecialchars($nome); ?></strong></div>
    <div class="actions">
      <a href="logout.php">Sair</a>
    </div>
  </header>

  <main>
    <h2>Tela Principal</h2>

    <!-- Botão de acesso ao cadastro de turma -->
    <p>
      <a class="btn btn-add" href="cadastro_turma.php">Cadastrar Turma</a>
    </p>

    <h3>Minhas Turmas</h3>
    <?php if (!$turmas): ?>
      <p>Nenhuma turma cadastrada.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Número</th>
            <th>Nome da Turma</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($turmas as $t): ?>
            <tr>
              <td><?php echo $t['id_turma']; ?></td>
              <td><?php echo htmlspecialchars($t['nome']); ?></td>
              <td>
                <a class="btn btn-view" href="atividades.php?id=<?php echo $t['id_turma']; ?>">Visualizar</a>
                <a class="btn btn-del" href="excluir_turma.php?id=<?php echo $t['id_turma']; ?>" onclick="return confirm('Confirma exclusão da turma?')">Excluir</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>
</body>
</html>

