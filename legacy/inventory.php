<?php
//@sol // TODO 4.2: esta página es antigua y cualquiera puede verla. Protégela añadiendo aquí,
//@sol // en la primera línea de PHP y sin cambiar nada más del fichero, la inclusión de ../guard.php.
//@sol // Si falta guard.php, la página debe detenerse con un error.
require_once __DIR__ . '/../guard.php';
//@end

// ----- Código antiguo: no lo toques -----
require __DIR__ . '/../data.php';
?>
<html>
<head><title>Inventario (antiguo)</title></head>
<body style="font-family: Arial; margin: 20px;">
<h2>Inventario de móviles</h2>
<table border="1" cellpadding="6" cellspacing="0">
<tr bgcolor="#cccccc"><th>Id</th><th>Modelo</th><th>Marca</th><th>Stock</th></tr>
<?php foreach ($phones as $p) { ?>
<tr>
    <td><?php echo $p['id']; ?></td>
    <td><?php echo $p['name']; ?></td>
    <td><?php echo $p['brand']; ?></td>
    <td><?php echo $p['stock']; ?></td>
</tr>
<?php } ?>
</table>
<p><a href="../admin.php">Volver al panel</a></p>
</body>
</html>
