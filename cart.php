<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/data.php';
startSession();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
//@sol         // TODO 1.2: lee 'id' de $_POST (como entero) y busca el móvil con findPhone().
//@sol         // - Si el móvil no existe: setFlash('error', ...) y no añadas nada.
//@sol         // - Si existe: suma 1 unidad en $_SESSION['cart'][$id]
//@sol         //   (el carrito es un array id => cantidad; si todavía no estaba, empieza en 1)
//@sol         //   y usa setFlash('ok', ...).
        $id = (int) ($_POST['id'] ?? 0);
        $phone = findPhone($phones, $id);

        if ($phone === null) {
            setFlash('error', 'Ese móvil no existe.');
        } else {
            $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
            setFlash('ok', $phone['name'] . ' añadido al carrito.');
        }
//@end
    } elseif ($action === 'remove') {
//@sol         // TODO 1.4: quita del carrito la línea del móvil cuyo 'id' llega por POST.
        $id = (int) ($_POST['id'] ?? 0);
        unset($_SESSION['cart'][$id]);
        setFlash('ok', 'Producto eliminado del carrito.');
//@end
    } elseif ($action === 'clear') {
//@sol         // TODO 1.4: vacía el carrito entero.
        unset($_SESSION['cart']);
        setFlash('ok', 'Carrito vaciado.');
//@end
    }

    // Ya está hecho: patrón Post/Redirect/Get para que F5 no repita la acción.
    header('Location: ' . BASE_URL . '/cart.php', true, 303);
    exit;
}

// Líneas del carrito que se mostrarán abajo: cada una es un array con
// las claves 'phone' (el móvil), 'quantity' y 'subtotal'.
$lines = [];
$total = 0.0;

//@sol // TODO 1.3: recorre $_SESSION['cart'] (id => cantidad). Para cada id busca el móvil con findPhone(),
//@sol // calcula el subtotal (precio × cantidad), añade la línea a $lines y suma el subtotal a $total.
//@sol // Si el carrito no existe, $lines debe quedar vacío y $total en 0.
foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {
    $phone = findPhone($phones, (int) $id);
    if ($phone !== null) {
        $subtotal = $phone['price'] * $quantity;
        $lines[] = ['phone' => $phone, 'quantity' => $quantity, 'subtotal' => $subtotal];
        $total += $subtotal;
    }
}
//@end

$pageTitle = 'Tu carrito';
require __DIR__ . '/includes/header.php';
?>

<?php if (count($lines) === 0) { ?>
    <p>El carrito está vacío. <a href="<?= BASE_URL ?>/index.php">Ver el catálogo</a>.</p>
<?php } else { ?>
    <table>
        <thead>
            <tr><th>Móvil</th><th class="num">Precio</th><th class="num">Cantidad</th><th class="num">Subtotal</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($lines as $line) { ?>
            <tr>
                <td><?= e($line['phone']['name']) ?></td>
                <td class="num"><?= e(formatPrice($line['phone']['price'])) ?></td>
                <td class="num"><?= (int) $line['quantity'] ?></td>
                <td class="num"><?= e(formatPrice($line['subtotal'])) ?></td>
                <td>
                    <form class="inline" method="post">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="id" value="<?= (int) $line['phone']['id'] ?>">
                        <button type="submit" class="secondary">Quitar</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
        </tbody>
        <tfoot>
            <tr><td colspan="3">Total</td><td class="num"><?= e(formatPrice($total)) ?></td><td></td></tr>
        </tfoot>
    </table>
    <form method="post" style="margin-top: 1rem;">
        <input type="hidden" name="action" value="clear">
        <button type="submit" class="secondary">Vaciar carrito</button>
    </form>
<?php } ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
