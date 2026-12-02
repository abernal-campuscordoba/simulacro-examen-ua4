<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/users.php';
startSession();
requireRole('admin');

$pageTitle = 'Panel de administración';
require __DIR__ . '/includes/header.php';
?>

<h2>Usuarios registrados</h2>
<table>
    <thead>
        <tr><th>Nombre</th><th>Correo</th><th>Rol</th></tr>
    </thead>
    <tbody>
    <?php foreach ($users as $email => $user) { ?>
        <tr>
            <td><?= e($user['name']) ?></td>
            <td><?= e($email) ?></td>
            <td><span class="badge"><?= e($user['role']) ?></span></td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<h2>Herramientas antiguas</h2>
<p>
    <a class="button" href="<?= BASE_URL ?>/legacy/inventory.php">Inventario</a>
    <a class="button" href="<?= BASE_URL ?>/legacy/orders.php">Pedidos</a>
</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
