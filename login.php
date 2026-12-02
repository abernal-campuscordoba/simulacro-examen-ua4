<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/users.php'; // define el array $users
startSession();

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

//@sol     // TODO 3.4: lo primero, llama a requireCsrf() para comprobar el token del formulario.
//@sol     //
//@sol     // TODO 3.1: busca al usuario en $users (indexado por correo) y comprueba la contraseña
//@sol     // con password_verify() contra su 'hash'.
//@sol     // - Si falla (correo inexistente o contraseña incorrecta), pon en $error el MISMO mensaje
//@sol     //   en los dos casos: «Correo o contraseña incorrectos.»
//@sol     // - Si es correcto: regenera el id de sesión con session_regenerate_id(true),
//@sol     //   guarda en $_SESSION['user'] solo name, email y role (nunca el hash)
//@sol     //   y redirige a account.php con código 303.
    requireCsrf();

    $user = $users[$email] ?? null;
    if ($user === null || !password_verify($password, $user['hash'])) {
        $error = 'Correo o contraseña incorrectos.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'name' => $user['name'],
            'email' => $email,
            'role' => $user['role'],
        ];
        header('Location: ' . BASE_URL . '/account.php', true, 303);
        exit;
    }
//@end
}

$pageTitle = 'Iniciar sesión';
require __DIR__ . '/includes/header.php';
?>

<?php if ($error !== '') { ?>
    <p class="flash flash-error"><?= e($error) ?></p>
<?php } ?>

<form class="card form-card" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label for="email">Correo</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>">

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password">

    <button type="submit">Entrar</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
