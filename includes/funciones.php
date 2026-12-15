<?php

function debuguear($variable): string
{
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}

// Escapa / Sanitizar el HTML
function s($html): string
{
    return htmlspecialchars((string) $html, ENT_QUOTES, 'UTF-8');
}

// Comprueba autenticación, cuenta activa y cambio obligatorio de contraseña
function isAuth(bool $api = false, bool $permitirCambioPassword = false): void
{
    if (empty($_SESSION['login']) || empty($_SESSION['id'])) {
        if ($api) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Sesión no iniciada.'], 401);
        }
        header('Location: /');
        exit;
    }

    // Verifica que la cuenta siga activa en BD
    $usuario = \Model\Usuario::find((int) $_SESSION['id']);
    if (!$usuario || !(int) $usuario->activo) {
        $_SESSION = [];
        if ($api) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Acceso denegado.'], 403);
        }
        header('Location: /');
        exit;
    }

    $_SESSION['rol'] = $usuario->rol;
    $_SESSION['nombre'] = $usuario->nombre;
    $_SESSION['debe_cambiar_password'] = (int) $usuario->debe_cambiar_password === 1;

    if (!$permitirCambioPassword && $_SESSION['debe_cambiar_password']) {
        $ruta = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
        if (!in_array($ruta, ['/cambiar-password', '/logout'], true)) {
            if ($api) {
                responderJson(['tipo' => 'error', 'mensaje' => 'Debes cambiar tu contraseña antes de continuar.'], 403);
            }
            header('Location: /cambiar-password');
            exit;
        }
    }
}

// Exige uno o varios roles. En páginas redirige; en la API responde JSON 403.
function exigirRol(string|array $roles, bool $api = false): void
{
    isAuth($api);
    $permitidos = is_array($roles) ? $roles : [$roles];
    if (!in_array($_SESSION['rol'] ?? '', $permitidos, true)) {
        if ($api) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Acceso denegado.'], 403);
        }
        header('Location: /');
        exit;
    }
}

function isEstudiante(bool $api = false): void { exigirRol('estudiante', $api); }
function isDocente(bool $api = false): void { exigirRol('docente', $api); }
function isAdministrativo(bool $api = false): void { exigirRol('administrativo', $api); }

function responderJson(array $datos, int $codigo = 200): void
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verificarCsrf(bool $api = false): void
{
    $enviado = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (($_SESSION['csrf'] ?? '') === '' || !hash_equals($_SESSION['csrf'], (string) $enviado)) {
        if ($api) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Token CSRF no válido.'], 403);
        }
        http_response_code(403);
        exit('Token CSRF no válido.');
    }
}

// ¿Entorno de desarrollo? Solo si ENVIRONMENT=development.
function esDesarrollo(): bool
{
    return ($_ENV['ENVIRONMENT'] ?? '') === 'development';
}

// Manifest de Vite (public/build/.vite/manifest.json), leído una vez por petición; null si no existe
function manifestVite(): ?array
{
    static $manifest = false;
    if ($manifest === false) {
        $ruta = __DIR__ . '/../public/build/.vite/manifest.json';
        $datos = is_file($ruta) ? json_decode((string) file_get_contents($ruta), true) : null;
        $manifest = is_array($datos) ? $datos : null;
    }
    return $manifest;
}

function cspNonce(): string
{
    static $nonce = null;
    if ($nonce === null) {
        $nonce = base64_encode(random_bytes(16));
    }
    return $nonce;
}

function enviarCabecerasSeguridad(): void
{
    if (headers_sent()) {
        return;
    }
    if (esDesarrollo()) {
        $csp = "default-src 'self' http://localhost:5173 ws://localhost:5173; "
            . "script-src 'self' 'unsafe-inline' 'unsafe-eval' http://localhost:5173 ws://localhost:5173; "
            . "style-src 'self' 'unsafe-inline' http://localhost:5173 https://fonts.googleapis.com; "
            . "font-src 'self' data: https://fonts.gstatic.com; "
            . "img-src 'self' data:; "
            . "connect-src 'self' ws://localhost:5173 http://localhost:5173;";
    } else {
        $csp = "default-src 'self'; "
            . "script-src 'self' 'nonce-" . cspNonce() . "'; "
            . "style-src 'self' https://fonts.googleapis.com; "
            . "font-src 'self' data: https://fonts.gstatic.com; "
            . "img-src 'self' data:; "
            . "connect-src 'self'; "
            . "object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none';";
    }
    header('Content-Security-Policy: ' . $csp);
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header_remove('X-Powered-By');
}

function vite_script($archivo)
{
    if (preg_match('/^https?:\/\//', $archivo)) {
        return '<script src="' . s($archivo) . '"></script>';
    }

    if (esDesarrollo()) {
        return "<script type=\"module\" src=\"http://localhost:5173/{$archivo}\"></script>";
    }

    $file = manifestVite()[$archivo]['file'] ?? '';
    if ($file === '') {
        error_log("Vite: '{$archivo}' no esta en public/build/.vite/manifest.json (falta npm run prod?)");
        return '';
    }

    return '<script type="module" src="/build/' . s($file) . '"></script>';
}

/**
 * Días hábiles (lunes a viernes) entre fecha de cierre y fecha de publicación.
 * Negativo si se publicó antes del cierre; 0 si el mismo día.
 */
function diasHabilesEntre(?string $fechaCierre, ?string $fechaPublicacion): ?int
{
    if (!$fechaCierre || !$fechaPublicacion) {
        return null;
    }
    try {
        $inicio = new DateTimeImmutable(substr($fechaCierre, 0, 10));
        $fin = new DateTimeImmutable(substr($fechaPublicacion, 0, 10));
    } catch (Throwable) {
        return null;
    }

    if ($inicio == $fin) {
        return 0;
    }

    $signo = $fin > $inicio ? 1 : -1;
    $desde = $signo > 0 ? $inicio : $fin;
    $hasta = $signo > 0 ? $fin : $inicio;

    $dias = 0;
    $cursor = $desde->modify('+1 day');
    while ($cursor <= $hasta) {
        $diaSemana = (int) $cursor->format('N'); // 1=Lun .. 7=Dom
        if ($diaSemana <= 5) {
            $dias++;
        }
        $cursor = $cursor->modify('+1 day');
    }

    return $dias * $signo;
}

/** Evita inyección de fórmulas al abrir CSV en Excel / Calc. */
function csvSeguro(string $valor): string
{
    if ($valor !== '' && in_array($valor[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'" . $valor;
    }
    return $valor;
}

/** Renderiza la foto del usuario si existe en disco; si no, sus iniciales. */
function avatarUsuarioHtml(int $usuarioId, string $nombre, ?string $foto, string $clase = 'avatar-usuario'): string
{
    $iniciales = \Model\Usuario::calcularIniciales($nombre);
    $ruta = \Model\Usuario::resolverRutaFoto($foto);
    if ($ruta !== null) {
        return '<span class="' . s($clase) . ' avatar-con-foto">'
            . '<img src="/foto?id=' . (int) $usuarioId . '&amp;v=' . urlencode((string) filemtime($ruta)) . '" alt="' . s($nombre) . '">'
            . '</span>';
    }
    return '<span class="' . s($clase) . '" aria-hidden="true">' . s($iniciales) . '</span>';
}
