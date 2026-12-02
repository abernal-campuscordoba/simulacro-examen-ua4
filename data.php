<?php
declare(strict_types=1);

/**
 * Catálogo de móviles de MovilShop.
 *
 * Cada móvil es un array asociativo con las claves:
 * id, name, brand, price (euros), stock (unidades) y storage (GB).
 *
 * @var array<int, array<string, mixed>> $phones
 */
$phones = [
    ['id' => 1, 'name' => 'Zenit Nova 8',     'brand' => 'Zenit', 'price' => 699.0,  'stock' => 5, 'storage' => 128],
    ['id' => 2, 'name' => 'Zenit Nova 8 Pro', 'brand' => 'Zenit', 'price' => 899.0,  'stock' => 2, 'storage' => 256],
    ['id' => 3, 'name' => 'Orbita X1',        'brand' => 'Orbita', 'price' => 549.0, 'stock' => 8, 'storage' => 128],
    ['id' => 4, 'name' => 'Orbita X1 Max',    'brand' => 'Orbita', 'price' => 749.0, 'stock' => 0, 'storage' => 512],
    ['id' => 5, 'name' => 'Nexa Lite',        'brand' => 'Nexa',  'price' => 229.0,  'stock' => 12, 'storage' => 64],
    ['id' => 6, 'name' => 'Nexa Plus',        'brand' => 'Nexa',  'price' => 379.0,  'stock' => 6, 'storage' => 128],
    ['id' => 7, 'name' => 'Zenit Flip',       'brand' => 'Zenit', 'price' => 1099.0, 'stock' => 1, 'storage' => 256],
    ['id' => 8, 'name' => 'Orbita Go',        'brand' => 'Orbita', 'price' => 199.0, 'stock' => 15, 'storage' => 64],
];
