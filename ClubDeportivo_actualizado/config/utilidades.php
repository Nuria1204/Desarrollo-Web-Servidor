<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function usuarioConectado() {
    return isset($_SESSION['usuario']);
}

function esAdmin() {
    return usuarioConectado() && $_SESSION['usuario']['tipo'] === 'admin';
}

function esSocio() {
    return usuarioConectado() && $_SESSION['usuario']['tipo'] === 'socio';
}

function exigirAcceso($tipo = null) {
    if (!usuarioConectado()) {
        header('Location: index.php?pagina=acceder');
        exit;
    }
    if ($tipo === 'admin' && !esAdmin()) {
        header('Location: index.php?pagina=inicio');
        exit;
    }
    if ($tipo === 'socio' && !esSocio()) {
        header('Location: index.php?pagina=inicio');
        exit;
    }
}

function h($valor) {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}
