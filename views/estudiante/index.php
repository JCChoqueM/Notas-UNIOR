<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<?php
$esMateriaUnica = !empty($materiaSeleccionada);
$inscripcionActiva = (int) ($inscripcionSeleccionadaId ?? 0);
?>
<div class="contenedor">
    <?php if ($esMateriaUnica): ?>
        <div class="barra-contexto-materia">
            <a href="/mis-calificaciones" class="enlace">← Volver a Mis Calificaciones (todas las materias)</a>
            <?php if (!empty($publicadas)): ?>
                <a href="/mis-calificaciones/imprimir?inscripcion=<?= $inscripcionActiva ?>" class="btn-sec btn-sm" target="_blank">
                    Vista imprimible
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="kpi-grid">
            <div class="kpi-card">
                <span>Materias publicadas</span>
                <strong><?= (int) $resumen['publicadas'] ?> <small class="kpi-total">/ <?= (int) $resumen['total_materias'] ?></small></strong>
                <small class="kpi-detalle">
                    <?= (int) $resumen['finalizadas'] ?> con nota final · <?= (int) $resumen['parciales'] ?> parcial(es) · <?= (int) $resumen['en_curso'] ?> sin publicar
                </small>
            </div>
            <div class="kpi-card">
                <span>Aprobadas (≥ <?= NOTA_APROBACION ?>)</span>
                <strong class="texto-exito"><?= (int) $resumen['aprobadas'] ?></strong>
                <small class="kpi-detalle">
                    <?= $resumen['finalizadas'] > 0
                        ? 'De ' . (int) $resumen['finalizadas'] . ' materia(s) con nota final'
                        : 'Aún sin notas finales cerradas' ?>
                </small>
            </div>
            <div class="kpi-card">
                <span>Reprobadas (&lt; <?= NOTA_APROBACION ?>)</span>
                <strong class="<?= $resumen['reprobadas'] > 0 ? 'texto-peligro' : '' ?>"><?= (int) $resumen['reprobadas'] ?></strong>
                <small class="kpi-detalle">
                    <?= $resumen['parciales'] > 0
                        ? (int) $resumen['parciales'] . ' materia(s) aún en evaluación parcial'
                        : 'Nota final menor a ' . NOTA_APROBACION . ' o abandono' ?>
                </small>
            </div>
            <div class="kpi-card">
                <span>Promedio general</span>
                <strong><?= $resumen['promedio'] !== null ? number_format($resumen['promedio'], 1) : '—' ?></strong>
                <small class="kpi-detalle">
                    <?= $resumen['finalizadas'] > 0
                        ? 'Escala 0–100 sobre ' . (int) $resumen['finalizadas'] . ' nota(s) final(es)'
                        : 'Se calcula al cerrar al menos 1 materia' ?>
                </small>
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
                <?php if ($filtroGestion !== '' || $filtroModulo > 0): ?>
                    <a href="/mis-calificaciones" class="btn-sec">Ver todas</a>
                <?php endif; ?>
                <a href="/mis-calificaciones/imprimir?gestion=<?= urlencode($filtroGestion) ?>&amp;modulo=<?= (int) $filtroModulo ?>" class="btn-sec" target="_blank">
                    Vista imprimible
                </a>
            </form>
        </div>
    <?php endif; ?>

    <?php if (!$esMateriaUnica || !empty($publicadas)): ?>
        <h3 class="subtitulo"><?= $esMateriaUnica ? 'Calificación oficial publicada' : 'Calificaciones oficiales publicadas' ?></h3>
        <?php if (!empty($publicadas)): ?>
            <?php if ($esMateriaUnica):
                $unica = $publicadas[0];
                $unicaCompleta = $unica['parcial_1'] !== null && $unica['parcial_2'] !== null && $unica['examen_final'] !== null && $unica['valor'] !== null;
                $llenosUnica = \Model\Nota::contarComponentes(
                    $unica['parcial_1'] !== null ? (int) $unica['parcial_1'] : null,
                    $unica['parcial_2'] !== null ? (int) $unica['parcial_2'] : null,
                    $unica['examen_final'] !== null ? (int) $unica['examen_final'] : null
                );
            ?>
                <?php if ($unicaCompleta): ?>
                    <div class="aviso-estado aviso-publicada">
                        <strong>Calificación oficial publicada:</strong> esta asignatura ya cuenta con su nota final oficial publicada por tu docente.
                    </div>
                <?php else: ?>
                    <div class="aviso-estado aviso-borrador">
                        <strong>Publicación parcial en curso (<?= $llenosUnica ?>/3):</strong> tu docente ya publicó las evaluaciones parciales disponibles; la Nota Final se calculará cuando se publique el examen final.
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="aviso-estado aviso-publicada">
                    <strong><?= count($publicadas) ?> materia(s) publicada(s):</strong> estas calificaciones ya fueron publicadas oficialmente por tus docentes.
                    <?php if (!empty($enCurso)): ?>
                        Tienes <strong><?= count($enCurso) ?></strong> materia(s) pendiente(s) de publicación más abajo.
                    <?php endif; ?>
                </div>
            <?php endif; ?>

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
                    <article class="tarjeta nota-card-est<?= $esMateriaUnica ? ' nota-card-destacada' : '' ?>" id="materia-<?= (int) $n['inscripcion_id'] ?>" data-color="<?= s($n['materia_color'] ?? '#9e0b0f') ?>">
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
        <?php else: ?>
            <div class="estado-vacio">
                <h4>Sin calificaciones publicadas</h4>
                <p>Las notas aparecerán aquí en cuanto tus docentes publiquen las calificaciones de cada módulo.</p>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!empty($enCurso)): ?>
        <h3 class="subtitulo"><?= $esMateriaUnica ? 'Materia aún sin calificaciones publicadas' : 'Materias aún no publicadas' ?></h3>
        <?php if ($esMateriaUnica):
            $c = $enCurso[0];
            $tieneDocente = !empty($c['docente_id']) && !empty($c['docente_nombre']);
            $enBorrador = ($c['estado_publicacion'] ?? '') === 'en_borrador';
        ?>
            <?php if (!$tieneDocente): ?>
                <div class="aviso-estado aviso-borrador">
                    <strong>Materia aún sin docente asignado:</strong> esta asignatura todavía no tiene un docente asignado por Coordinación Académica, por lo que aún no cuenta con calificaciones registradas ni publicadas.
                </div>
            <?php elseif ($enBorrador): ?>
                <div class="aviso-estado aviso-borrador">
                    <strong>Calificaciones en borrador (sin publicar):</strong> tu docente ya registró evaluaciones en borrador, pero todavía no las ha publicado oficialmente.
                </div>
            <?php else: ?>
                <div class="aviso-estado aviso-pendiente">
                    <strong>Aún sin calificaciones publicadas:</strong> tu docente todavía no ha cargado ni publicado notas para esta materia.
                </div>
            <?php endif; ?>

            <article class="tarjeta nota-card-est nota-card-destacada nota-card-pendiente" id="materia-<?= (int) $c['inscripcion_id'] ?>" data-color="<?= s($c['materia_color'] ?? '#9e0b0f') ?>">
                <div class="nota-card-info">
                    <span class="materia-tag" data-color="<?= s($c['materia_color'] ?? '#9e0b0f') ?>">
                        <i class="materia-dot" aria-hidden="true"></i>
                        <span><?= s($c['materia_nombre']) ?></span>
                    </span>
                    <p class="meta">
                        <span><?= s($c['gestion']) ?> · Módulo <?= (int) $c['modulo_numero'] ?></span>
                        <span>Semestre <?= (int) $c['semestre'] ?>.º</span>
                        <span><?= s($c['turno']) ?> (<?= s($c['aula']) ?>)</span>
                        <span>
                            Docente:
                            <?php if ($tieneDocente): ?>
                                <?= s($c['docente_nombre']) ?>
                            <?php else: ?>
                                <strong class="texto-aviso">Sin docente asignado</strong>
                            <?php endif; ?>
                        </span>
                    </p>
                    <small class="nota">
                        <?php if (!$tieneDocente): ?>
                            En espera de asignación docente para habilitar la carga de calificaciones.
                        <?php elseif ($enBorrador): ?>
                            Las notas en borrador no se muestran hasta que el docente realice la publicación oficial.
                        <?php else: ?>
                            Las notas aparecerán aquí en cuanto el docente realice una publicación parcial o final.
                        <?php endif; ?>
                    </small>
                </div>
                <div class="nota-card-valor">
                    <?php if (!$tieneDocente): ?>
                        <span class="est est-pendiente">Sin docente asignado</span>
                    <?php elseif ($enBorrador): ?>
                        <span class="est est-hecha">Borrador del docente (sin publicar)</span>
                    <?php else: ?>
                        <span class="est est-pendiente">Aún sin notas publicadas</span>
                    <?php endif; ?>
                </div>
            </article>
        <?php else: ?>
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
                            $tieneDocente = !empty($c['docente_id']) && !empty($c['docente_nombre']);
                            $enBorrador = ($c['estado_publicacion'] ?? '') === 'en_borrador';
                        ?>
                            <tr id="materia-<?= (int) $c['inscripcion_id'] ?>">
                                <td data-label="Módulo"><?= s($c['gestion']) ?> · Mód. <?= (int) $c['modulo_numero'] ?></td>
                                <td data-label="Materia">
                                    <a href="/mis-calificaciones?inscripcion=<?= (int) $c['inscripcion_id'] ?>" class="materia-tag" data-color="<?= s($c['materia_color'] ?? '#9e0b0f') ?>">
                                        <i class="materia-dot" aria-hidden="true"></i>
                                        <span><?= s($c['materia_nombre']) ?></span>
                                    </a>
                                </td>
                                <td data-label="Turno"><?= s($c['turno']) ?> (<?= s($c['aula']) ?>)</td>
                                <td data-label="Docente">
                                    <?php if ($tieneDocente): ?>
                                        <?= s($c['docente_nombre']) ?>
                                    <?php else: ?>
                                        <span class="est est-pendiente">Sin docente asignado</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Estado">
                                    <?php if (!$tieneDocente): ?>
                                        <span class="est est-pendiente">Sin docente · Sin publicar</span>
                                    <?php elseif ($enBorrador): ?>
                                        <span class="est est-hecha">Borrador del docente (sin publicar)</span>
                                    <?php else: ?>
                                        <span class="est est-pendiente">Aún sin notas publicadas</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php
$script = vite_script('src/js/notas-ui.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
