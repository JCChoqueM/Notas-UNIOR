<div class="hoja-impresion">
    <div class="imp-acciones no-imprimir">
        <button type="button" class="btn-prim" data-accion="imprimir">Imprimir / Guardar PDF</button>
        <a href="/admin/reportes?tipo=<?= urlencode($tipo) ?>" class="btn-sec">Volver</a>
    </div>

    <header class="imp-cabecera">
        <div class="imp-marca">
            <div class="imp-logo-box">
                <img src="/img/logo-unior-white.webp" alt="UNIOR — Universidad Privada de Oruro" class="imp-logo">
            </div>
            <div>
                <h1>Universidad Privada de Oruro — UNIOR</h1>
                <p>Carrera de <?= s(APP_CARRERA) ?> · Reporte: <?= s(strtoupper($tipo)) ?></p>
            </div>
        </div>
        <div class="imp-meta">
            <?php if ($tipo === 'acta' && $ofertaActual): ?>
                <p><strong>Materia:</strong> <?= s($ofertaActual['materia_nombre']) ?></p>
                <p><strong>Módulo:</strong> <?= s($ofertaActual['gestion']) ?> · Mód. <?= (int) $ofertaActual['modulo_numero'] ?></p>
                <p><strong>Docente:</strong> <?= s($ofertaActual['docente_nombre'] ?? 'Por asignar') ?></p>
            <?php elseif ($tipo === 'historial' && $estudianteActual): ?>
                <p><strong>Estudiante:</strong> <?= s($estudianteActual->nombre) ?></p>
                <p><strong>Código:</strong> <?= s($estudianteActual->codigo ?? '—') ?></p>
            <?php endif; ?>
            <p><strong>Emisión:</strong> <?= date('Y-m-d H:i') ?></p>
        </div>
    </header>

    <table class="tabla-impresion">
        <?php if ($tipo === 'acta'): ?>
            <thead><tr><th>Código</th><th>Estudiante</th><th>1P (35%)</th><th>2P (35%)</th><th>EF (30%)</th><th>Final</th><th>Estado</th><th>Resultado</th><th>Publicada</th></tr></thead>
            <tbody>
                <?php foreach ($datos as $f): $val = $f['valor'] !== null ? (int) $f['valor'] : null; ?>
                    <tr>
                        <td><?= s($f['estudiante_codigo'] ?? '—') ?></td>
                        <td><?= s($f['estudiante_nombre']) ?></td>
                        <td><?= $f['parcial_1'] !== null ? (int) $f['parcial_1'] : '—' ?></td>
                        <td><?= $f['parcial_2'] !== null ? (int) $f['parcial_2'] : '—' ?></td>
                        <td><?= $f['examen_final'] !== null ? (int) $f['examen_final'] : '—' ?></td>
                        <td><strong><?= $val !== null ? $val : '—' ?></strong></td>
                        <td><?= s($f['estado'] ?? 'sin_cargar') ?></td>
                        <td><?= $val === null ? 'Pendiente' : ($val >= NOTA_APROBACION ? 'Aprobado' : 'Reprobado') ?></td>
                        <td><?= s($f['publicada_en'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        <?php elseif ($tipo === 'historial'): ?>
            <thead><tr><th>Gestión</th><th>Módulo</th><th>Materia</th><th>Docente</th><th>1P / 2P / EF</th><th>Final</th><th>Estado</th><th>Resultado</th></tr></thead>
            <tbody>
                <?php foreach ($datos as $f): $val = $f['valor'] !== null ? (int) $f['valor'] : null; ?>
                    <tr>
                        <td><?= s($f['gestion']) ?></td>
                        <td>Módulo <?= (int) $f['modulo_numero'] ?></td>
                        <td><?= s($f['materia_nombre']) ?></td>
                        <td><?= s($f['docente_nombre'] ?? 'Por asignar') ?></td>
                        <td><?= $val !== null ? (int) $f['parcial_1'] . ' / ' . (int) $f['parcial_2'] . ' / ' . (int) $f['examen_final'] : '—' ?></td>
                        <td><strong><?= $val !== null ? $val : '—' ?></strong></td>
                        <td><?= s($f['estado'] ?? 'sin_cargar') ?></td>
                        <td><?= $val === null ? 'Pendiente' : ($val >= NOTA_APROBACION ? 'Aprobado' : 'Reprobado') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        <?php elseif ($tipo === 'publicacion'): ?>
            <thead><tr><th>Gestión</th><th>Mód.</th><th>Materia</th><th>Insc.</th><th>Env.</th><th>Pub.</th><th>Cierre</th><th>Últ. pub.</th><th>Días hábiles</th></tr></thead>
            <tbody>
                <?php foreach ($datos as $f): ?>
                    <tr>
                        <td><?= s($f['gestion']) ?></td>
                        <td><?= (int) $f['modulo_numero'] ?></td>
                        <td><?= s($f['materia_nombre']) ?></td>
                        <td><?= (int) $f['total_inscritos'] ?></td>
                        <td><?= (int) $f['enviada'] ?></td>
                        <td><?= (int) $f['publicada'] ?></td>
                        <td><?= s($f['fecha_cierre']) ?></td>
                        <td><?= $f['ultima_publicacion'] ? s(substr($f['ultima_publicacion'], 0, 10)) : '—' ?></td>
                        <td><?= $f['dias_habiles'] !== null ? (int) $f['dias_habiles'] : '—' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        <?php else: ?>
            <thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Materia</th><th>Estudiante</th><th>Cambio</th><th>Motivo</th></tr></thead>
            <tbody>
                <?php foreach ($datos as $f): ?>
                    <tr>
                        <td><?= s($f['created_at']) ?></td>
                        <td><?= s($f['actor_nombre']) ?></td>
                        <td><?= s($f['accion']) ?></td>
                        <td><?= s($f['materia_nombre']) ?></td>
                        <td><?= s($f['estudiante_nombre']) ?></td>
                        <td><?= ($f['valor_anterior'] !== null ? (int) $f['valor_anterior'] . ' → ' : '') . (int) $f['valor_nuevo'] ?></td>
                        <td><?= s($f['motivo'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        <?php endif; ?>
    </table>
</div>
<?php $script = vite_script('src/js/notas-ui.js'); ?>
