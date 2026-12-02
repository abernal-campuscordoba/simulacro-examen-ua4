<?php
//@sol // TODO 4.2: esta página es antigua y cualquiera puede verla. Protégela añadiendo aquí,
//@sol // en la primera línea de PHP y sin cambiar nada más del fichero, la inclusión de ../guard.php.
//@sol // Si falta guard.php, la página debe detenerse con un error.
require_once __DIR__ . '/../guard.php';
//@end

// ----- Código antiguo: no lo toques -----
$orders = array(
    array('number' => 1001, 'customer' => 'Lucía Cliente', 'total' => '699,00 €'),
    array('number' => 1002, 'customer' => 'Marcos Peña', 'total' => '228,00 €'),
    array('number' => 1003, 'customer' => 'Ana Ruiz', 'total' => '1.099,00 €'),
);
?>
<html>
<head><title>Pedidos (antiguo)</title></head>
<body style="font-family: Arial; margin: 20px;">
<h2>Pedidos recibidos</h2>
<table border="1" cellpadding="6" cellspacing="0">
<tr bgcolor="#cccccc"><th>Nº</th><th>Cliente</th><th>Total</th></tr>
<?php foreach ($orders as $o) { ?>
<tr>
    <td><?php echo $o['number']; ?></td>
    <td><?php echo $o['customer']; ?></td>
    <td><?php echo $o['total']; ?></td>
</tr>
<?php } ?>
</table>
<p><a href="../admin.php">Volver al panel</a></p>
</body>
</html>
