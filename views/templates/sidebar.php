<?php
$rol = $_SESSION['rol'] ?? '';
$homeHref = match ($rol) {
    'administrativo' => '/admin',
    'docente' => '/docente',
    default => '/mis-calificaciones',
};

$pendientesValidacion = 0;
$materiasNav = [];
$yoNav = (int) ($_SESSION['id'] ?? 0);
if ($rol === 'administrativo') {
    $r = \Model\ActiveRecord::db()->query("SELECT COUNT(*) AS n FROM notas WHERE estado = 'enviada'");
    if ($r) {
        $pendientesValidacion = (int) ($r->fetch_assoc()['n'] ?? 0);
        $r->free();
    }
} elseif ($rol === 'docente' && $yoNav > 0) {
    $materiasNav = \Model\Oferta::listarDetalladas(null, $yoNav);
} elseif ($rol === 'estudiante' && $yoNav > 0) {
    $materiasNav = \Model\Inscripcion::deEstudianteParaNav($yoNav);
}
?>
<aside class="sidebar" id="sidebar" aria-label="Navegación principal">
    <div class="contenedor-sidebar">
        <a href="<?= $homeHref ?>" class="marca-sidebar" aria-label="UNIOR Notas — Inicio">
            <img src="/img/logo-unior-white.webp" alt="UNIOR — Universidad Privada de Oruro" class="marca-logo-img">
            <span class="marca-subtitulo">Notas · <?= s(APP_CARRERA) ?></span>
        </a>
        <div class="cerrar-menu">
            <button type="button" id="cerrar-menu" class="icono-btn" aria-label="Cerrar menú">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    </div>

    <nav class="sidebar-nav">
        <?php if ($rol === 'administrativo'): ?>
            <a class="<?= ($titulo === 'Panel Administrativo') ? 'activo' : '' ?>" href="/admin">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                <span>Panel</span>
            </a>
            <a class="<?= ($titulo === 'Usuarios') ? 'activo' : '' ?>" href="/admin/usuarios">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Usuarios</span>
            </a>
            <a class="<?= ($titulo === 'Materias') ? 'activo' : '' ?>" href="/admin/materias">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                <span>Materias</span>
            </a>
            <a class="<?= ($titulo === 'Módulos y Ofertas') ? 'activo' : '' ?>" href="/admin/modulos">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                <span>Módulos y Ofertas</span>
            </a>
            <a class="<?= ($titulo === 'Inscripciones') ? 'activo' : '' ?>" href="/admin/inscripciones">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                <span>Inscripciones</span>
            </a>
            <a class="<?= ($titulo === 'Validación y Rectificaciones') ? 'activo' : '' ?>" href="/admin/validacion">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <span>Validación</span>
                <?php if ($pendientesValidacion > 0): ?>
                    <span class="insignia-num" title="Notas pendientes de validación"><?= $pendientesValidacion ?></span>
                <?php endif; ?>
            </a>
            <a class="<?= ($titulo === 'Reportes') ? 'activo' : '' ?>" href="/admin/reportes">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <span>Reportes</span>
            </a>
        <?php elseif ($rol === 'docente'): ?>
            <a class="<?= ($titulo === 'Mis Materias') ? 'activo' : '' ?>" href="/docente">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                <span>Mis Materias</span>
            </a>
            <?php if (!empty($materiasNav)):
                $ofertaActivaId = (int) ($oferta['id'] ?? ($_GET['id'] ?? 0));
                $abiertoDoc = !empty($oferta);
            ?>
                <div class="sidebar-grupo <?= $abiertoDoc ? 'abierto' : '' ?>">
                    <button type="button" class="sidebar-grupo-btn" data-toggle-sublista aria-expanded="<?= $abiertoDoc ? 'true' : 'false' ?>">
                        <span>Desplegar materias</span>
                        <span class="insignia-num"><?= count($materiasNav) ?></span>
                        <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="sidebar-sublista" <?= $abiertoDoc ? '' : 'hidden' ?>>
                        <?php foreach ($materiasNav as $mNav):
                            $oid = (int) $mNav['id'];
                        ?>
                            <a href="/docente/oferta?id=<?= $oid ?>" class="<?= $ofertaActivaId === $oid ? 'activo' : '' ?>">
                                <i class="sub-dot" data-color="<?= s($mNav['materia_color'] ?? '#ee8c00') ?>" aria-hidden="true"></i>
                                <span class="sub-texto">
                                    <strong><?= s($mNav['materia_nombre']) ?></strong>
                                    <small>Mód. <?= (int) $mNav['modulo_numero'] ?> · <?= s($mNav['turno']) ?></small>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <a class="<?= ($titulo === 'Mis Calificaciones') ? 'activo' : '' ?>" href="/mis-calificaciones">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <span>Mis Calificaciones</span>
            </a>
            <?php if (!empty($materiasNav)):
                $abiertoEst = ($titulo === 'Mis Calificaciones');
            ?>
                <div class="sidebar-grupo <?= $abiertoEst ? 'abierto' : '' ?>">
                    <button type="button" class="sidebar-grupo-btn" data-toggle-sublista aria-expanded="<?= $abiertoEst ? 'true' : 'false' ?>">
                        <span>Mis Materias</span>
                        <span class="insignia-num"><?= count($materiasNav) ?></span>
                        <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="sidebar-sublista" <?= $abiertoEst ? '' : 'hidden' ?>>
                        <?php foreach ($materiasNav as $mNav):
                            $publicada = ($mNav['nota_estado'] ?? '') === 'publicada';
                        ?>
                            <a href="/mis-calificaciones?modulo=<?= (int) $mNav['modulo_id'] ?>#materia-<?= (int) $mNav['inscripcion_id'] ?>">
                                <i class="sub-dot" data-color="<?= s($mNav['materia_color'] ?? '#ee8c00') ?>" aria-hidden="true"></i>
                                <span class="sub-texto">
                                    <strong><?= s($mNav['materia_nombre']) ?></strong>
                                    <small>Mód. <?= (int) $mNav['modulo_numero'] ?> · <?= $publicada ? 'Nota: ' . (int) $mNav['valor'] : 'En curso' ?></small>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <a class="<?= ($titulo === 'Perfil' || $titulo === 'Cambiar Contraseña') ? 'activo' : '' ?>" href="/perfil">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>Perfil</span>
        </a>
    </nav>

    <div class="cerrar-sesion-mobile">
        <a href="/logout" class="cerrar-sesion">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebar-backdrop" aria-hidden="true"></div>
