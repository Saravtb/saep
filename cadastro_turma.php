<?php
require_once 'config.php';
if (empty($_SESSION['id_prof'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cadastro de Turma</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f9fafb;margin:0;padding:40px}
    .card{background:#fff;padding:24px;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,.08);max-width:400px;margin:auto}
    h2{margin-top:0;text-align:center}
    label{display:block;margin:12px 0 4px}
    input[type="text"]{width:100%;padding:10px;border:1px solid #ccc;border-radius:6px}
    button{margin-top:16px;width:100%;padding:10px;border:none;border-radius:6px;background:#2b6cb0;color:#fff;cursor:pointer}
    a{display:block;text-align:center;margin-top:16px;color:#2b6cb0;text-decoration:none}
  </style>
</head>
<body>
  <div class="card">
    <h2>Cadastrar Turma</h2>
    <form method="post" action="cadastrar_turma.php">
      <label for="nome">Nome da turma</label>
      <input id="nome" name="nome" type="text" required>
      <button type="submit">Cadastrar</button>
    </form>
    <a href="main.php">Voltar</a>
  </div>
</body>
</html>
