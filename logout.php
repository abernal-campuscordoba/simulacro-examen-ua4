<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
startSession();

// Solo se cierra la sesión con POST y token CSRF válido (el botón «Salir» de la cabecera ya los envía).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();

//@sol     // TODO 3.3: cierra la sesión por completo, en este orden:
//@sol     // 1) vacía $_SESSION;
//@sol     // 2) borra la cookie de sesión del navegador (usa session_name() y session_get_cookie_params());
//@sol     // 3) destruye la sesión con session_destroy().
    $_SESSION = [];
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $params['path'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'],
    ]);
    session_destroy();
//@end
}

// Ya está hecho: vuelve al catálogo.
header('Location: ' . BASE_URL . '/index.php', true, 303);
exit;
