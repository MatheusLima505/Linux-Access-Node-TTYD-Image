<?php
// auth.php

// Configurações de usuário e senha
$users = [
    'user1' => 'password1', // Exemplo de credenciais e URLs
    'user2' => 'password2',
];

// Mapear usuários para URLs de containers
$container_urls = [
    'user1' => 'http://172.18.0.2:7681', // URL do primeiro container
    'user2' => 'http://localhost:8082', // URL do segundo container
];

header('Content-Type: text/plain');

if (!isset($_SERVER['PHP_AUTH_USER'])) {
    header('WWW-Authenticate: Basic realm="Private Area"');
    header('HTTP/1.0 401 Unauthorized');
    echo 'Authentication required.';
    exit;
} else {
    $username = $_SERVER['PHP_AUTH_USER'];
    $password = $_SERVER['PHP_AUTH_PW'];

    if (isset($users[$username]) && $users[$username] === $password) {
        $redirect_url = isset($container_urls[$username]) ? $container_urls[$username] : null;
        if ($redirect_url) {
            header('Location: ' . $redirect_url);
            exit;
        } else { 
            header('HTTP/1.0 404 Not Found');
            echo 'Container URL not found.';
            exit;
        }
    } else {
        header('HTTP/1.0 403 Forbidden');
        echo 'Invalid credentials.';
        exit;
    }
}
?>
