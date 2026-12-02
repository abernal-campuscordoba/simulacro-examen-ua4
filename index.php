<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/data.php';
startSession();

$pageTitle = 'Catálogo de móviles';
require __DIR__ . '/includes/header.php';
?>

<div class="toolbar">
    <span>Tema:</span>
    <a href="<?= BASE_URL ?>/theme.php?value=light">☀️ Claro</a>
    <a href="<?= BASE_URL ?>/theme.php?value=dark">🌙 Oscuro</a>
    <a href="<?= BASE_URL ?>/theme.php?value=reset">Restablecer</a>
</div>

<div class="grid">
<?php foreach ($phones as $phone) { ?>
    <article class="card">
        <p class="brand-name"><?= e($phone['brand']) ?> · <?= (int) $phone['storage'] ?> GB</p>
        <h2><?= e($phone['name']) ?></h2>
        <p class="price"><?= e(formatPrice($phone['price'])) ?></p>
        <?php if ($phone['stock'] === 0) { ?>
            <p class="stock out">Agotado</p>
        <?php } else { ?>
            <p class="stock">Quedan <?= (int) $phone['stock'] ?> unidades</p>
        <?php } ?>
        <form action="<?= BASE_URL ?>/cart.php" method="post">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="<?= (int) $phone['id'] ?>">
            <div class="row">
                <button type="submit" <?= $phone['stock'] === 0 ? 'disabled' : '' ?>>Añadir al carrito</button>
            </div>
        </form>
    </article>
<?php } ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
