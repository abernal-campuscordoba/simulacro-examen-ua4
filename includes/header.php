<?php
/**
 * Cabecera común. Espera que la página defina $pageTitle.
 * Usa getTheme(), takeFlashes(), csrfToken() y la sesión.
 */
$currentUser = $_SESSION['user'] ?? null;
$cartCount = array_sum($_SESSION['cart'] ?? []);
$theme = getTheme();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · MovilShop</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="theme-<?= e($theme) ?>">
<header class="site-header">
    <a class="brand" href="<?= BASE_URL ?>/index.php">📱 MovilShop</a>
    <nav>
        <a href="<?= BASE_URL ?>/index.php">Catálogo</a>
        <a href="<?= BASE_URL ?>/cart.php">Carrito (<?= (int) $cartCount ?>)</a>
        <?php if ($currentUser !== null) { ?>
            <a href="<?= BASE_URL ?>/account.php">Mi cuenta</a>
            <?php if ($currentUser['role'] === 'admin') { ?>
                <a href="<?= BASE_URL ?>/admin.php">Admin</a>
            <?php } ?>
            <form class="inline" action="<?= BASE_URL ?>/logout.php" method="post">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <button type="submit" class="link-button">Salir (<?= e($currentUser['name']) ?>)</button>
            </form>
        <?php } else { ?>
            <a href="<?= BASE_URL ?>/login.php">Entrar</a>
        <?php } ?>
    </nav>
</header>
<main class="container">
<?php foreach (takeFlashes() as $flash) { ?>
    <p class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
<?php } ?>
<h1><?= e($pageTitle) ?></h1>
