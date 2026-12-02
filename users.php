<?php
declare(strict_types=1);

/**
 * Usuarios de prueba, indexados por correo. Las contraseñas NO están aquí: solo sus hashes.
 * Administrador: Admin123!   ·   Cliente: Cliente123!
 *
 * @var array<string, array<string, string>> $users
 */
$users = [
    'admin@movilshop.test' => [
        'name' => 'Admin MovilShop',
        'role' => 'admin',
        'hash' => '$2y$10$y7EbJreE6jpa/H8BvcKNXOBbR4drusbxqFdwRDHaxIMUSFuFgOmRK',
    ],
    'cliente@movilshop.test' => [
        'name' => 'Lucía Cliente',
        'role' => 'customer',
        'hash' => '$2y$10$FCAInQDXrpTfR5aOYjDXP.wRdqOZXS0yph810RJ5k5ocJhG8te5Zq',
    ],
];
