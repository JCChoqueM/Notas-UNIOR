<div class="hoja-impresion">
    <div class="imp-acciones no-imprimir">
        <button type="button" class="btn-prim" data-accion="imprimir">Imprimir / Guardar PDF</button>
        <a href="/mis-calificaciones<?= !empty($inscripcionSeleccionadaId) ? '?inscripcion=' . (int) $inscripcionSeleccionadaId : '' ?>" class="btn-sec">Volver</a>
    </div>

    <header class="imp-cabecera">
        <div class="imp-marca">
            <div class="imp-logo-box">
                <img src="/img/logo-unior-white.webp" alt="UNIOR — Universidad Privada de Oruro" class="imp-logo">
            </div>
            <div>
                <h1>Universidad Privada de Oruro — UNIOR</h1>
                <p>Carrera de <?= s(APP_CARRERA) ?> · Historial de Calificaciones Publicadas</p>
            </div>
        </div>
        <div class="imp-meta">
            <p><strong>Estudiante:</strong> <?= s($estudiante->nombre) ?></p>
            <p><strong>Código:</strong> <?= s($estudiante->codigo ?? '—') ?></p>
            <p><strong>Emisión:</strong> <?= date('Y-m-d H:i') ?></p>
        </div>
    </header>

    <table class="tabla-impresion">
        <thead>
            <tr>
                <th>Gestión</th>
                <th>Módulo</th>
                <th>Semestre</th>
                <th>Asignatura</th>
                <th>Docente</th>
                <th>1P (35%)</th>
                <th>2P (35%)</th>
                <th>Final (30%)</th>
                <th>Nota Final</th>
                <th>Resultado</th>
                <th>Publicación</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($publicadas)): ?>
                <tr><td colspan="11">No hay calificaciones publicadas.</td></tr>
            <?php else: ?>
                <?php foreach ($publicadas as $n):
                    $p1 = $n['parcial_1'] !== null ? (int) $n['parcial_1'] : null;
                    $p2 = $n['parcial_2'] !== null ? (int) $n['parcial_2'] : null;
                    $ef = $n['examen_final'] !== null ? (int) $n['examen_final'] : null;
                    $val = $n['valor'] !== null ? (int) $n['valor'] : null;
                    $llenos = \Model\Nota::contarComponentes($p1, $p2, $ef);
                ?>
                    <tr>
                        <td><?= s($n['gestion']) ?></td>
                        <td>Módulo <?= (int) $n['modulo_numero'] ?></td>
                        <td><?= (int) $n['semestre'] ?>.º</td>
                        <td><?= s($n['materia_nombre']) ?></td>
                        <td><?= s($n['docente_nombre'] ?? 'Por asignar') ?></td>
                        <td><?= $p1 !== null ? $p1 : '—' ?></td>
                        <td><?= $p2 !== null ? $p2 : '—' ?></td>
                        <td><?= $ef !== null ? $ef : '—' ?></td>
                        <td><strong><?= $val !== null ? $val : '—' ?></strong></td>
                        <td><?= $val !== null ? s(\Model\Nota::etiquetaResultado($val, $n['observacion'] ?? null)) : "En curso ({$llenos}/3)" ?></td>
                        <td><?= s($n['publicada_en']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $script = vite_script('src/js/notas-ui.js'); ?>
