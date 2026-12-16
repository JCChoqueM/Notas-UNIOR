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
    <?php if (!empty($publicadas)): ?>
        <div class="aviso-estado aviso-publicada">
            <strong><?= count($publicadas) ?> materia(s) publicada(s):</strong> estas calificaciones ya fueron publicadas oficialmente por tus docentes.
            <?php if (!empty($enCurso)): ?>
                Tienes <strong><?= count($enCurso) ?></strong> materia(s) pendiente(s) de publicación más abajo.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($publicadas)): ?>
        <div class="estado-vacio">
            <h4>Sin calificaciones publicadas</h4>
            <p>Las notas aparecerán aquí en cuanto tus docentes publiquen las calificaciones de cada módulo.</p>
        </div>
    <?php else: ?>
        <div class="lista-notas-estudiante">
            <?php foreach ($publicadas as $n):
                $p1 = $n['parcial_1'] !== null ? (int) $n['parcial_1'] : null;
                $p2 = $n['parcial_2'] !== null ? (int) $n['parcial_2'] : null;
                $ef = $n['examen_final'] !== null ? (int) $n['examen_final'] : null;
                $tresCompletas = $p1 !== null && $p2 !== null && $ef !== null && $n['valor'] !== null;
                $valor = $tresCompletas ? (int) $n['valor'] : null;
                $aprobado = $valor !== null && $valor >= NOTA_APROBACION;
                $esAbandono = ($n['observacion'] ?? '') === 'Abandono';
                $etiquetaRes = $tresCompletas
                    ? \Model\Nota::etiquetaResultado($valor, $n['observacion'] ?? null)
                    : 'En curso';
                $acum = \Model\Nota::acumuladoParcial($p1, $p2, $ef);
                $fueRectificada = $valor !== null && $n['valor_original'] !== null && (int) $n['valor_original'] !== $valor;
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
                        <div class="nota-desglose">
                            <span class="nota-comp">
                                <small>1.er Parcial (<?= PESO_PARCIAL_1 ?>%)</small>
                                <strong><?= $p1 !== null ? $p1 : 'Pend.' ?></strong>
                            </span>
                            <span class="nota-comp">
                                <small>2.do Parcial (<?= PESO_PARCIAL_2 ?>%)</small>
                                <strong><?= $p2 !== null ? $p2 : 'Pend.' ?></strong>
                            </span>
                            <span class="nota-comp">
                                <small>Examen Final (<?= PESO_EXAMEN_FINAL ?>%)</small>
                                <strong><?= $ef !== null ? $ef : 'Pend.' ?></strong>
                            </span>
                        </div>
                        <small class="nota">
                            Publicada: <?= s($n['publicada_en']) ?>
                            <?php if ($fueRectificada): ?>
                                · <span class="chip">Rectificada (original: <?= (int) $n['valor_original'] ?>)</span>
                            <?php endif; ?>
                        </small>
                    </div>
                    <div class="nota-card-valor">
                        <?php if ($tresCompletas): ?>
                            <div class="nota-final-bloque">
                                <span class="nota-final-etiqueta">Nota Final</span>
                                <span class="nota-numero <?= $aprobado ? 'aprobada' : 'reprobada' ?>"><?= $valor ?></span>
                            </div>
                            <span class="est <?= $esAbandono ? 'est-devuelta' : ($aprobado ? 'est-aprobada' : 'est-devuelta') ?>">
                                <?= s($etiquetaRes) ?>
                            </span>
                        <?php else: ?>
                            <div class="nota-final-bloque">
                                <span class="nota-final-etiqueta">Acumulado (<?= (int) $acum['peso_evaluado'] ?>%)</span>
                                <span class="nota-numero"><?= number_format($acum['puntos'], 1) ?></span>
                            </div>
                            <span class="est est-hecha">
                                Parcial <?= (int) $acum['llenos'] ?>/3
                            </span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($enCurso)): ?>
        <h3 class="subtitulo">Materias aún no publicadas</h3>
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
                    <?php foreach ($enCurso as $c):
                        $enBorrador = ($c['estado_publicacion'] ?? '') === 'en_borrador';
                    ?>
                        <tr id="materia-<?= (int) $c['inscripcion_id'] ?>">
                            <td data-label="Módulo"><?= s($c['gestion']) ?> · Mód. <?= (int) $c['modulo_numero'] ?></td>
                            <td data-label="Materia"><?= s($c['materia_nombre']) ?></td>
                            <td data-label="Turno"><?= s($c['turno']) ?> (<?= s($c['aula']) ?>)</td>
                            <td data-label="Docente"><?= s($c['docente_nombre'] ?? 'Por asignar') ?></td>
                            <td data-label="Estado">
                                <span class="est <?= $enBorrador ? 'est-hecha' : 'est-pendiente' ?>">
                                    <?= $enBorrador ? 'Borrador del docente (sin publicar)' : 'Aún sin notas publicadas' ?>
                                </span>
                            </td>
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
