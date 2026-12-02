<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

// Valor recibido por GET: 'light', 'dark' o 'reset'
$value = $_GET['value'] ?? '';

//@sol // TODO 2.1: si $value es 'light' o 'dark' (ningún otro valor), guarda la cookie 'theme'
//@sol // con setcookie() y el array de opciones: dura 30 días, path '/', HttpOnly y SameSite=Lax.
//@sol // TODO 2.3: si $value es 'reset', borra la cookie 'theme' (mismo path que al crearla).
if ($value === 'light' || $value === 'dark') {
    setcookie('theme', $value, [
        'expires' => time() + 60 * 60 * 24 * 30,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
} elseif ($value === 'reset') {
    setcookie('theme', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
//@end

// Ya está hecho: vuelve al catálogo para que la cookie se lea en la siguiente petición.
header('Location: ' . BASE_URL . '/index.php', true, 303);
exit;
