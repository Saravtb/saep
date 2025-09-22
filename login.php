<?php
require_once 'config.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';

    if (!$email || !$senha) {
        $erro = 'Preencha email e senha corretamente.';
    } else {
        $stmt = $pdo->prepare('SELECT id_prof, nome, email, senha FROM Professor WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $prof = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($prof) {
            $hash = $prof['senha'];
            $autenticado = false;

            // 1) Se senha estiver com hash (password_hash), verificar com password_verify
            if (strpos($hash, '$') === 0) {
                if (password_verify($senha, $hash)) $autenticado = true;
            } else {
                // 2) Compatibilidade temporária com senhas em texto plano (apenas se ainda existirem)
                if ($senha === $hash) $autenticado = true;
            }

            if ($autenticado) {
                $_SESSION['id_prof'] = $prof['id_prof'];
                $_SESSION['nome_prof'] = $prof['nome'];
                header('Location: main.php');
                exit;
            } else {
                $erro = 'Email ou senha inválidos.';
            }
        } else {
            $erro = 'Email ou senha inválidos.';
        }
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Sistema de Turmas</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;background:#f4f4f4;margin:0}
    .card{background:#fff;padding:24px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,.06);width:360px}
    h2{margin-top:0}
    label{display:block;margin:12px 0 4px}
    input[type="email"],input[type="password"]{width:100%;padding:10px;border:1px solid #ccc;border-radius:4px}
    button{width:100%;padding:10px;margin-top:16px;background:#2b6cb0;color:#fff;border:none;border-radius:6px;cursor:pointer}
    .error{color:#c53030;margin-top:12px}
  </style>
</head>
<body>
  <div class="card">
    <h2>Login</h2>
    <?php if ($erro): ?>
      <div class="error"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>
    <form method="post" action="login.php" autocomplete="off">
      <label for="email">E-mail</label>
      <input id="email" name="email" type="email" required>

      <label for="senha">Senha</label>
      <input id="senha" name="senha" type="password" required>

      <button type="submit">Entrar</button>
    </form>
  </div>
</body>
</html>
