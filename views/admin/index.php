<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<div class="contenedor">
    <div class="kpi-grid">
        <div class="kpi-card">
            <span>Estudiantes activos</span>
            <strong><?= (int) $stats['estudiantes'] ?></strong>
        </div>
        <div class="kpi-card">
            <span>Docentes activos</span>
            <strong><?= (int) $stats['docentes'] ?></strong>
        </div>
        <div class="kpi-card">
            <span>Ofertas académicas</span>
            <strong><?= (int) $stats['ofertas'] ?></strong>
        </div>
        <div class="kpi-card">
            <span>En borrador</span>
            <strong class="<?= $stats['borrador'] > 0 ? 'texto-aviso' : '' ?>"><?= (int) $stats['borrador'] ?></strong>
        </div>
        <div class="kpi-card">
            <span>Publicadas</span>
            <strong class="texto-exito"><?= (int) $stats['publicadas'] ?></strong>
        </div>
        <div class="kpi-card">
            <span>Solicitudes pendientes</span>
            <strong class="<?= ($stats['solicitudes_pendientes'] ?? 0) > 0 ? 'texto-aviso' : '' ?>"><?= (int) ($stats['solicitudes_pendientes'] ?? 0) ?></strong>
        </div>
        <div class="kpi-card">
            <span>Rectificaciones realizadas</span>
            <strong><?= (int) $stats['rectificadas'] ?></strong>
        </div>
    </div>

    <div class="accesos-rapidos">
        <a href="/admin/validacion" class="btn-prim">Rectificaciones y Auditoría</a>
        <a href="/admin/usuarios" class="btn-sec">Gestionar Usuarios</a>
        <a href="/admin/inscripciones" class="btn-sec">Inscripciones</a>
        <a href="/admin/reportes" class="btn-sec">Ver Reportes</a>
        <button type="button" id="btn-reiniciar-bd" class="btn-sec btn-peligro-suave">
            Reiniciar BD a datos por defecto
        </button>
    </div>

    <?php if (!empty($solicitudesPendientes)): ?>
        <div class="aviso-estado aviso-borrador">
            <strong><?= count($solicitudesPendientes) ?> solicitud(es) de rectificación pendiente(s):</strong>
            hay docentes esperando aprobación de Coordinación.
            <a href="/admin/validacion" class="enlace">Revisar y aprobar ahora →</a>
        </div>
    <?php endif; ?>

    <h3 class="subtitulo">Últimas calificaciones publicadas</h3>
    <?php if (empty($ultimasPublicadas)): ?>
        <div class="estado-vacio">
            <h4>Sin calificaciones publicadas</h4>
            <p>Cuando los docentes publiquen calificaciones, aparecerán aquí para seguimiento y eventuales rectificaciones.</p>
        </div>
    <?php else: ?>
        <div class="tabla-responsive">
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Módulo</th>
                        <th>Materia</th>
                        <th>Estudiante</th>
                        <th>1P / 2P / EF</th>
                        <th>Final</th>
                        <th>Publicada</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ultimasPublicadas as $p):
                        $fueRectificada = $p['valor_original'] !== null && (int) $p['valor_original'] !== (int) $p['valor'];
                    ?>
                        <tr>
                            <td data-label="Módulo"><?= s($p['gestion']) ?> · Mód. <?= (int) $p['modulo_numero'] ?></td>
                            <td data-label="Materia"><?= s($p['materia_nombre']) ?></td>
                            <td data-label="Estudiante"><?= s($p['estudiante_nombre']) ?> <small class="nota">(<?= s($p['estudiante_codigo'] ?? '') ?>)</small></td>
                            <td data-label="1P / 2P / EF"><?= (int) $p['parcial_1'] ?> / <?= (int) $p['parcial_2'] ?> / <?= (int) $p['examen_final'] ?></td>
                            <td data-label="Final">
                                <strong><?= (int) $p['valor'] ?></strong>
                                <?php if ($fueRectificada): ?><span class="chip">Rectificada</span><?php endif; ?>
                            </td>
                            <td data-label="Publicada"><?= s($p['publicada_en']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="nota"><a href="/admin/validacion" class="enlace">Ir a Rectificaciones y Auditoría →</a></p>
    <?php endif; ?>
</div>
<?php
$script = vite_script('src/js/notas-ui.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
