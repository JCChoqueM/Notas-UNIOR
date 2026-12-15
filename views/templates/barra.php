<?php
$usuarioBarra = \Model\Usuario::find((int) ($_SESSION['id'] ?? 0));
$nombreBarra = $usuarioBarra ? $usuarioBarra->nombre : trim((string) ($_SESSION['nombre'] ?? ''));
$rolBarra = $_SESSION['rol'] ?? '';
$rolEtiqueta = match ($rolBarra) {
    'administrativo' => 'Administrativo',
    'docente' => 'Docente',
    default => 'Estudiante',
};
$avatarBarra = $usuarioBarra
    ? avatarUsuarioHtml((int) $usuarioBarra->id, $usuarioBarra->nombre, $usuarioBarra->foto)
    : '<span class="avatar-usuario" aria-hidden="true">U</span>';
?>
<div class="barra-mobile">
    <div class="barra-mobile-izq">
        <button type="button" id="mobile-menu" class="icono-btn" aria-label="Abrir menú" aria-expanded="false" aria-controls="sidebar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <img src="/img/logo-unior-white.webp" alt="UNIOR" class="barra-mobile-logo">
        <h1 class="sr-only">UNIOR Notas</h1>
    </div>
    <span class="chip-rol-mobile"><?= s($rolEtiqueta) ?></span>
</div>

<header class="barra">
    <div class="barra-usuario">
        <?= $avatarBarra ?>
        <p>Hola, <span><?= s($nombreBarra) ?></span>
            <small class="rol"><?= s($rolEtiqueta) ?></small>
        </p>
    </div>
    <div class="barra-acciones">
        <span class="barra-facultad"><?= s(APP_CARRERA) ?></span>
        <a href="/logout" class="cerrar-sesion">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</header>
