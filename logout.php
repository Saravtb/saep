<?php
require_once 'config.php';

// Limpa todas as variáveis de sessão
$_SESSION = [];

// Destrói o cookie de sessão, se existir
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

// Destroi a sessão
session_destroy();

// Redireciona para a tela de login
header('Location: login.php');
exit;
?>
