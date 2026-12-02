<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
startSession();
requireLogin();

$currentUser = $_SESSION['user'];
$pageTitle = 'Mi cuenta';
require __DIR__ . '/includes/header.php';
?>

<div class="card form-card">
    <p><strong>Nombre:</strong> <?= e($currentUser['name']) ?></p>
    <p><strong>Correo:</strong> <?= e($currentUser['email']) ?></p>
    <p><strong>Rol:</strong> <span class="badge"><?= e($currentUser['role']) ?></span></p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
