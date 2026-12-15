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
            <span>Por validar</span>
            <strong class="<?= $stats['pendientes_validacion'] > 0 ? 'texto-aviso' : '' ?>"><?= (int) $stats['pendientes_validacion'] ?></strong>
        </div>
        <div class="kpi-card">
            <span>Observadas</span>
            <strong><?= (int) $stats['observadas'] ?></strong>
        </div>
        <div class="kpi-card">
            <span>Publicadas</span>
            <strong class="texto-exito"><?= (int) $stats['publicadas'] ?></strong>
        </div>
    </div>

    <div class="accesos-rapidos">
        <a href="/admin/validacion" class="btn-prim">Ir a Bandeja de Validación</a>
        <a href="/admin/usuarios" class="btn-sec">Gestionar Usuarios</a>
        <a href="/admin/inscripciones" class="btn-sec">Inscripciones</a>
        <a href="/admin/reportes" class="btn-sec">Ver Reportes</a>
        <button type="button" id="btn-reiniciar-bd" class="btn-sec btn-peligro-suave">
            Reiniciar BD a datos por defecto
        </button>
    </div>

    <h3 class="subtitulo">Últimas notas enviadas pendientes de validación</h3>
    <?php if (empty($pendientes)): ?>
        <div class="estado-vacio">
            <h4>Bandeja al día</h4>
            <p>No hay calificaciones enviadas esperando validación en este momento.</p>
        </div>
    <?php else: ?>
        <div class="tabla-responsive">
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Módulo</th>
                        <th>Materia</th>
                        <th>Estudiante</th>
                        <th>Docente</th>
                        <th>1P / 2P / EF</th>
                        <th>Final</th>
                        <th>Enviada</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendientes as $p): ?>
                        <tr>
                            <td data-label="Módulo"><?= s($p['gestion']) ?> · Mód. <?= (int) $p['modulo_numero'] ?></td>
                            <td data-label="Materia"><?= s($p['materia_nombre']) ?></td>
                            <td data-label="Estudiante"><?= s($p['estudiante_nombre']) ?> <small class="nota">(<?= s($p['estudiante_codigo'] ?? '') ?>)</small></td>
                            <td data-label="Docente"><?= s($p['docente_nombre'] ?? '—') ?></td>
                            <td data-label="1P / 2P / EF"><?= (int) $p['parcial_1'] ?> / <?= (int) $p['parcial_2'] ?> / <?= (int) $p['examen_final'] ?></td>
                            <td data-label="Final"><strong><?= (int) $p['valor'] ?></strong></td>
                            <td data-label="Enviada"><?= s($p['enviada_en']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="nota"><a href="/admin/validacion" class="enlace">Abrir bandeja completa de validación →</a></p>
    <?php endif; ?>
</div>
<?php
$script = vite_script('src/js/notas-ui.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
