<?php

declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

// Copias aisladas: nunca modifica los intentos reales ni conecta con MySQL.
$raiz = sys_get_temp_dir() . '/cruce_autenticacion_' . bin2hex(random_bytes(8));
mkdir($raiz . '/app/Servicios', 0700, true);
mkdir($raiz . '/public', 0700, true);
mkdir($raiz . '/config', 0700, true);
copy(__DIR__ . '/../app/Servicios/autenticacion.php', $raiz . '/app/Servicios/autenticacion.php');
copy(__DIR__ . '/../public/iniciar_sesion.php', $raiz . '/public/iniciar_sesion.php');
file_put_contents($raiz . '/config/conexion.php', '<?php function obtener_conexion(): PDO { throw new PDOException("SECRETO_SIMULADO", 1045); }');
ini_set('error_log', $raiz . '/error.log');
session_set_save_handler(new class implements SessionHandlerInterface {
    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }
    public function read(string $id): string|false { return ''; }
    public function write(string $id, string $data): bool { return true; }
    public function destroy(string $id): bool { return true; }
    public function gc(int $max_lifetime): int|false { return 0; }
}, true);

$casos = 0;
function comprobar_autenticacion(bool $resultado, string $detalle): void
{
    global $casos;
    if (!$resultado) { throw new RuntimeException($detalle); }
    $casos++;
}
function mostrar_acceso_prueba(string $raiz): string
{
    ob_start();
    try {
        include $raiz . '/public/iniciar_sesion.php';
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}

try {
    require $raiz . '/app/Servicios/autenticacion.php';
    $_SERVER['SCRIPT_NAME'] = '/pagina_web_ferreteria/public/iniciar_sesion.php';
    $_SERVER['REMOTE_ADDR'] = '192.0.2.123';
    $_SERVER['REQUEST_METHOD'] = 'POST';
    iniciar_sesion_segura();
    comprobar_autenticacion(session_name() === 'ferreteria_el_cruce', 'Nombre de sesion propio');
    $cookie = session_get_cookie_params();
    comprobar_autenticacion($cookie['path'] === '/pagina_web_ferreteria/public', 'Ruta de cookie limitada al proyecto');
    comprobar_autenticacion($cookie['domain'] === '' && $cookie['httponly'] && $cookie['samesite'] === 'Lax', 'Dominio y protecciones de cookie');
    $_POST = ['correo' => 'invalido', 'contrasena' => 'SECRETO_SIMULADO', 'token_csrf' => obtener_token_csrf()];
    comprobar_autenticacion(validar_token_csrf($_POST['token_csrf']) && !validar_token_csrf('otro'), 'Validacion CSRF');
    for ($intento = 0; $intento < 5; $intento++) {
        comprobar_autenticacion(str_contains(mostrar_acceso_prueba($raiz), 'Verifica tus datos'), 'Intento fallido normal');
    }
    comprobar_autenticacion(str_contains(mostrar_acceso_prueba($raiz), 'No se pudo iniciar sesión. Inténtalo nuevamente más tarde.'), 'Mensaje exacto del bloqueo');
    comprobar_autenticacion(str_contains(file_get_contents($raiz . '/error.log'), 'Inicio bloqueado por limite de intentos'), 'Bloqueo registrado');

    $ruta_limite = $raiz . '/almacenamiento/registros/intentos_inicio_sesion/' . hash('sha256', $_SERVER['REMOTE_ADDR']) . '.log';
    file_put_contents($ruta_limite, json_encode(['intentos' => 5, 'inicio_ventana' => time() - 901]));
    comprobar_autenticacion(actualizar_limite_inicio_sesion('consultar') === 0, 'Bloqueo vence a los 15 minutos');
    $_POST['correo'] = 'prueba@example.test';
    $pagina = mostrar_acceso_prueba($raiz);
    comprobar_autenticacion(str_contains($pagina, 'No fue posible procesar el inicio de sesión.'), 'Excepcion muestra un mensaje distinto');
    $registro = file_get_contents($raiz . '/error.log');
    comprobar_autenticacion(str_contains($registro, 'Tipo: PDOException; codigo: 1045; origen: conexion.php:'), 'Excepcion identificable en registro');
    comprobar_autenticacion(!str_contains($registro . $pagina, 'SECRETO_SIMULADO'), 'Sin datos sensibles en registro ni pagina');
    echo "OK: $casos comprobaciones de sesiones, cookies, CSRF, bloqueo y registro; sin MySQL.\n";
} finally {
    if (session_status() === PHP_SESSION_ACTIVE) { session_destroy(); }
    $archivos = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($raiz, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($archivos as $archivo) {
        if ($archivo->isDir()) { rmdir($archivo->getPathname()); }
        else { unlink($archivo->getPathname()); }
    }
    rmdir($raiz);
}
