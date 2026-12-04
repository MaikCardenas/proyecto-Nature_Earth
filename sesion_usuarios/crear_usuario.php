<?php
/**
 * Basic user creation flow.
 *
 * Single-file example: renders a registration form, validates the input,
 * hashes the password and stores the user in a local JSON file.
 *
 * This is a learning example only. In a real application use a database,
 * prepared statements and a proper authentication/session layer.
 */

declare(strict_types=1);

session_start();

const STORAGE_FILE = __DIR__ . '/usuarios.json';

/**
 * Load all users from the JSON storage file.
 *
 * @return array<int, array<string, string>>
 */
function cargarUsuarios(): array
{
    if (!file_exists(STORAGE_FILE)) {
        return [];
    }

    $contenido = file_get_contents(STORAGE_FILE);
    if ($contenido === false) {
        return [];
    }

    $usuarios = json_decode($contenido, true);
    return is_array($usuarios) ? $usuarios : [];
}

/**
 * Persist the given users to the JSON storage file.
 *
 * @param array<int, array<string, string>> $usuarios
 */
function guardarUsuarios(array $usuarios): bool
{
    $json = json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }

    return file_put_contents(STORAGE_FILE, $json, LOCK_EX) !== false;
}

/**
 * Validate and create a user.
 *
 * @return array{ok: bool, message: string}
 */
function crearUsuario(string $nombre, string $email, string $password): array
{
    $nombre = trim($nombre);
    $email = trim($email);

    if ($nombre === '') {
        return ['ok' => false, 'message' => 'El nombre es obligatorio.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'message' => 'El correo electrónico no es válido.'];
    }

    if (strlen($password) < 8) {
        return ['ok' => false, 'message' => 'La contraseña debe tener al menos 8 caracteres.'];
    }

    $usuarios = cargarUsuarios();

    foreach ($usuarios as $usuario) {
        if (isset($usuario['email']) && $usuario['email'] === $email) {
            return ['ok' => false, 'message' => 'Ya existe un usuario con ese correo.'];
        }
    }

    $usuarios[] = [
        'id' => uniqid('usr_', true),
        'nombre' => $nombre,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'creado_en' => date('c'),
    ];

    if (!guardarUsuarios($usuarios)) {
        return ['ok' => false, 'message' => 'No se pudo guardar el usuario.'];
    }

    return ['ok' => true, 'message' => 'Usuario creado correctamente.'];
}

$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $resultado = crearUsuario($nombre, $email, $password);

    if ($resultado['ok']) {
        $_SESSION['usuario_creado'] = $email;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear usuario</title>
</head>
<body>
    <h1>Crear usuario</h1>

    <?php if ($resultado !== null): ?>
        <p><?= htmlspecialchars($resultado['message'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
        <br>

        <label for="email">Correo electrónico:</label>
        <input type="email" id="email" name="email" required>
        <br>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required minlength="8">
        <br>

        <button type="submit">Crear usuario</button>
    </form>
</body>
</html>
