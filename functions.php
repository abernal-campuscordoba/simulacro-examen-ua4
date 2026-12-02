<?php
declare(strict_types=1);

/** Carpeta de la aplicación dentro de htdocs (para las redirecciones). */
const BASE_URL = '/examen-ua4';

/**
 * Escapa un texto para mostrarlo en HTML.
 *
 * @param string $text Texto a escapar.
 * @return string Texto seguro.
 */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Da formato de precio a un número (por ejemplo 699,00 €).
 *
 * @param float $price Precio en euros.
 * @return string Precio formateado.
 */
function formatPrice(float $price): string
{
    return number_format($price, 2, ',', '.') . ' €';
}

/**
 * Busca un móvil por su id.
 *
 * @param array<int, array<string, mixed>> $phones Catálogo.
 * @param int $id Id del móvil.
 * @return array<string, mixed>|null El móvil, o null si no existe.
 */
function findPhone(array $phones, int $id): ?array
{
    foreach ($phones as $phone) {
        if ($phone['id'] === $id) {
            return $phone;
        }
    }
    return null;
}

/**
 * Guarda un mensaje flash en la sesión para mostrarlo en la siguiente página.
 *
 * @param string $type 'ok' o 'error'.
 * @param string $message Texto del mensaje.
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Devuelve los mensajes flash pendientes y los borra de la sesión.
 *
 * @return array<int, array<string, string>> Mensajes pendientes.
 */
function takeFlashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

/**
 * Indica si hay un usuario con sesión iniciada.
 *
 * @return bool true si ha iniciado sesión.
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}

// ---------------------------------------------------------------
// Funciones del examen (las que debes completar)
// ---------------------------------------------------------------

//@sol // TODO 1.1: arranca la sesión solo si todavía no está iniciada.
//@sol // Antes de arrancarla, configura la cookie de sesión con session_set_cookie_params():
//@sol // con las opciones httponly y samesite (Lax).
//@sol // Si se llama dos veces seguidas no debe salir ningún aviso.
//@stub function startSession(): void
//@stub {
//@stub 
//@stub }
/**
 * Inicia la sesión con una cookie de sesión segura, si no estaba iniciada.
 */
function startSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
        session_start();
    }
}
startSession();
//@end

//@sol // TODO 2.2: lee la cookie 'theme' y devuelve 'dark' o 'light'.
//@sol // Solo es válido 'dark'; cualquier otro valor, o que no exista la cookie, es 'light'.
//@stub function getTheme(): string
//@stub {
//@stub     return 'light';
//@stub }
/**
 * Devuelve el tema elegido por el usuario según su cookie.
 *
 * @return string 'dark' o 'light'.
 */
function getTheme(): string
{
    if (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') {
        return 'dark';
    }
    return 'light';
}
//@end

//@sol // TODO 3.2: exige sesión iniciada. Si no hay usuario en sesión, redirige a login.php
//@sol // (BASE_URL . '/login.php') con código 303 y detén el script.
//@stub function requireLogin(): void
//@stub {
//@stub 
//@stub }
/**
 * Exige que haya una sesión iniciada; si no, redirige al login.
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/login.php', true, 303);
        exit;
    }
}
//@end

//@sol // TODO 3.2: exige un rol concreto. Si no hay sesión, actúa como requireLogin().
//@sol // Si hay sesión pero el rol del usuario ($_SESSION['user']['role']) es distinto de $role,
//@sol // responde con código 403, muestra «Acceso denegado» y detén el script.
//@sol // TODO 5: escribe también el PHPDoc de esta función.
//@stub function requireRole(string $role): void
//@stub {
//@stub 
//@stub }
/**
 * Exige que el usuario tenga un rol concreto.
 *
 * Sin sesión redirige al login; con otro rol responde 403.
 *
 * @param string $role Rol necesario (por ejemplo 'admin').
 */
function requireRole(string $role): void
{
    requireLogin();
    if ($_SESSION['user']['role'] !== $role) {
        http_response_code(403);
        echo 'Acceso denegado';
        exit;
    }
}
//@end

//@sol // TODO 3.4: devuelve el token CSRF de la sesión.
//@sol // Si no existe $_SESSION['csrf'], créalo con bin2hex(random_bytes(32)).
//@sol // TODO 5: escribe también el PHPDoc de esta función.
//@stub function csrfToken(): string
//@stub {
//@stub     return '';
//@stub }
/**
 * Devuelve el token CSRF de la sesión, creándolo si no existe.
 *
 * @return string Token de 64 caracteres hexadecimales.
 */
function csrfToken(): string
{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
//@end

//@sol // TODO 3.4: comprueba el token recibido en $_POST['csrf'] (campo oculto del formulario).
//@sol // Si no coincide con el de la sesión (compara con hash_equals(), nunca con ==),
//@sol // responde con código 403, muestra «Petición no válida» y detén el script.
//@sol // TODO 5: escribe también el PHPDoc de esta función.
//@stub function requireCsrf(): void
//@stub {
//@stub 
//@stub }
/**
 * Exige que el formulario POST traiga el token CSRF correcto; si no, responde 403.
 */
function requireCsrf(): void
{
    if (!hash_equals(csrfToken(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Petición no válida');
    }
}
//@end
