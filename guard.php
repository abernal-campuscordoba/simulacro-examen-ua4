<?php
declare(strict_types=1);

//@sol // TODO 4.1: este fichero protege cualquier página que lo incluya.
//@sol // Debe incluir functions.php, iniciar la sesión y exigir el rol 'admin'
//@sol // reutilizando las funciones que ya has hecho. No imprimas nada.
require_once __DIR__ . '/functions.php';
startSession();
requireRole('admin');
//@end
