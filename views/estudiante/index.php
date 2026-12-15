<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<div class="contenedor">
    <div class="kpi-grid">
        <div class="kpi-card">
            <span>Publicadas</span>
            <strong><?= (int) $resumen['publicadas'] ?></strong>
        </div>
        <div class="kpi-card">
            <span>Aprobadas (≥ <?= NOTA_APROBACION ?>)</span>
            <strong class="texto-exito"><?= (int) $resumen['aprobadas'] ?></strong>
        </div>
        <div class="kpi-card">
            <span>Reprobadas</span>
            <strong class="texto-peligro"><?= (int) $resumen['reprobadas'] ?></strong>
        </div>
        <div class="kpi-card">
            <span>Promedio</span>
            <strong><?= $resumen['promedio'] !== null ? number_format($resumen['promedio'], 1) : '—' ?></strong>
        </div>
    </div>

    <div class="panel-filtros">
        <form method="GET" action="/mis-calificaciones" class="filtros-linea">
            <div class="campo-inline">
                <label for="f-gestion">Gestión</label>
                <select id="f-gestion" name="gestion">
                    <option value="">Todas</option>
                    <?php foreach ($gestiones as $g): ?>
                        <option value="<?= s($g) ?>" <?= $filtroGestion === $g ? 'selected' : '' ?>><?= s($g) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo-inline">
                <label for="f-modulo">Módulo</label>
                <select id="f-modulo" name="modulo">
                    <option value="0">Todos</option>
                    <?php foreach ($modulos as $mod): ?>
                        <option value="<?= (int) $mod->id ?>" <?= $filtroModulo === (int) $mod->id ? 'selected' : '' ?>>
                            <?= s($mod->gestion) ?> · Módulo <?= (int) $mod->numero ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-prim">Filtrar</button>
            <a href="/mis-calificaciones/imprimir?gestion=<?= urlencode($filtroGestion) ?>&amp;modulo=<?= (int) $filtroModulo ?>" class="btn-sec" target="_blank">
                Vista imprimible
            </a>
        </form>
    </div>

    <h3 class="subtitulo">Calificaciones oficiales publicadas</h3>
    <?php if (empty($publicadas)): ?>
        <div class="estado-vacio">
            <h4>Sin calificaciones publicadas</h4>
            <p>Las notas aparecerán aquí únicamente después de ser validadas y publicadas por Dirección de Carrera.</p>
        </div>
    <?php else: ?>
        <div class="lista-notas-estudiante">
            <?php foreach ($publicadas as $n):
                $valor = (int) $n['valor'];
                $aprobado = $valor >= NOTA_APROBACION;
            ?>
                <article class="tarjeta nota-card-est" id="materia-<?= (int) $n['inscripcion_id'] ?>">
                    <div class="nota-card-info">
                        <span class="materia-tag" data-color="<?= s($n['materia_color'] ?? '#9e0b0f') ?>">
                            <i class="materia-dot" aria-hidden="true"></i>
                            <span><?= s($n['materia_nombre']) ?></span>
                        </span>
                        <p class="meta">
                            <span><?= s($n['gestion']) ?> · Módulo <?= (int) $n['modulo_numero'] ?></span>
                            <span>Semestre <?= (int) $n['semestre'] ?>.º</span>
                            <span><?= s($n['turno']) ?> (<?= s($n['aula']) ?>)</span>
                            <span>Docente: <?= s($n['docente_nombre'] ?? 'Por asignar') ?></span>
                        </p>
                        <p class="nota-desglose">
                            <span>1.er Parcial (<?= PESO_PARCIAL_1 ?>%): <strong><?= (int) $n['parcial_1'] ?></strong></span>
                            <span>2.do Parcial (<?= PESO_PARCIAL_2 ?>%): <strong><?= (int) $n['parcial_2'] ?></strong></span>
                            <span>Final (<?= PESO_EXAMEN_FINAL ?>%): <strong><?= (int) $n['examen_final'] ?></strong></span>
                        </p>
                        <small class="nota">Publicada: <?= s($n['publicada_en']) ?></small>
                    </div>
                    <div class="nota-card-valor">
                        <span class="nota-numero <?= $aprobado ? 'aprobada' : 'reprobada' ?>"><?= $valor ?></span>
                        <span class="est <?= $aprobado ? 'est-aprobada' : 'est-devuelta' ?>">
                            <?= $aprobado ? 'Aprobado' : 'Reprobado' ?>
                        </span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($enCurso)): ?>
        <h3 class="subtitulo">Materias inscritas pendientes de publicación</h3>
        <div class="tabla-responsive">
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Gestión / Módulo</th>
                        <th>Materia</th>
                        <th>Turno / Aula</th>
                        <th>Docente</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($enCurso as $c): ?>
                        <tr id="materia-<?= (int) $c['inscripcion_id'] ?>">
                            <td data-label="Módulo"><?= s($c['gestion']) ?> · Mód. <?= (int) $c['modulo_numero'] ?></td>
                            <td data-label="Materia"><?= s($c['materia_nombre']) ?></td>
                            <td data-label="Turno"><?= s($c['turno']) ?> (<?= s($c['aula']) ?>)</td>
                            <td data-label="Docente"><?= s($c['docente_nombre'] ?? 'Por asignar') ?></td>
                            <td data-label="Estado"><span class="est est-pendiente">En proceso de validación</span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php
$script = vite_script('src/js/notas-ui.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
