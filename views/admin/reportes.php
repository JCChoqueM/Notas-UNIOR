<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<div class="contenedor">
    <div class="tabs-reportes">
        <a class="tab-btn <?= $tipo === 'acta' ? 'activo' : '' ?>" href="/admin/reportes?tipo=acta">1. Acta por materia y módulo</a>
        <a class="tab-btn <?= $tipo === 'historial' ? 'activo' : '' ?>" href="/admin/reportes?tipo=historial">2. Historial por estudiante</a>
        <a class="tab-btn <?= $tipo === 'publicacion' ? 'activo' : '' ?>" href="/admin/reportes?tipo=publicacion">3. Estado de publicación</a>
        <a class="tab-btn <?= $tipo === 'auditoria' ? 'activo' : '' ?>" href="/admin/reportes?tipo=auditoria">4. Auditoría de cambios</a>
    </div>

    <div class="panel-filtros barra-herramientas">
        <form method="GET" action="/admin/reportes" class="filtros-linea">
            <input type="hidden" name="tipo" value="<?= s($tipo) ?>">

            <?php if ($tipo === 'acta'): ?>
                <div class="campo-inline campo-ancho">
                    <label for="r-oferta">Oferta</label>
                    <select id="r-oferta" name="oferta">
                        <?php foreach ($ofertas as $o): ?>
                            <option value="<?= (int) $o['id'] ?>" <?= $ofertaId === (int) $o['id'] ? 'selected' : '' ?>>
                                <?= s($o['gestion']) ?> Mód.<?= (int) $o['modulo_numero'] ?> · <?= s($o['materia_nombre']) ?> (<?= s($o['turno']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php elseif ($tipo === 'historial'): ?>
                <div class="campo-inline campo-ancho">
                    <label for="r-est">Estudiante</label>
                    <select id="r-est" name="estudiante">
                        <?php foreach ($estudiantes as $e): ?>
                            <option value="<?= (int) $e->id ?>" <?= $estudianteId === (int) $e->id ? 'selected' : '' ?>>
                                <?= s($e->codigo ? $e->codigo . ' — ' : '') ?><?= s($e->nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <div class="campo-inline">
                    <label for="r-mod">Módulo</label>
                    <select id="r-mod" name="modulo">
                        <option value="0">Todos</option>
                        <?php foreach ($modulos as $mod): ?>
                            <option value="<?= (int) $mod->id ?>" <?= $moduloId === (int) $mod->id ? 'selected' : '' ?>>
                                <?= s($mod->gestion) ?> · Módulo <?= (int) $mod->numero ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if ($tipo === 'auditoria'): ?>
                    <div class="campo-inline">
                        <label for="r-accion">Acción</label>
                        <select id="r-accion" name="accion">
                            <option value="">Todas</option>
                            <?php foreach (['cargar', 'enviar', 'observar', 'validar_publicar', 'editar_en_plazo', 'solicitar_cambio', 'rectificar', 'rechazar_cambio'] as $acc): ?>
                                <option value="<?= s($acc) ?>" <?= $accion === $acc ? 'selected' : '' ?>><?= s($acc) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <button type="submit" class="btn-prim">Generar</button>
        </form>

        <div class="acciones-reporte">
            <?php
            $qs = http_build_query([
                'tipo' => $tipo,
                'oferta' => $ofertaId,
                'estudiante' => $estudianteId,
                'modulo' => $moduloId,
                'accion' => $accion,
            ]);
            ?>
            <a href="/admin/reportes/csv?<?= s($qs) ?>" class="btn-sec">Descargar CSV</a>
            <a href="/admin/reportes/imprimir?<?= s($qs) ?>" class="btn-sec" target="_blank">Vista imprimible</a>
        </div>
    </div>

    <div class="tabla-responsive">
        <?php if ($tipo === 'acta'): ?>
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Estudiante</th>
                        <th>1P (35%)</th>
                        <th>2P (35%)</th>
                        <th>EF (30%)</th>
                        <th>Final</th>
                        <th>Estado</th>
                        <th>Resultado</th>
                        <th>Publicada</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($datos)): ?>
                        <tr><td colspan="9">Sin registros para esta oferta.</td></tr>
                    <?php else: ?>
                        <?php foreach ($datos as $f):
                            $val = $f['valor'] !== null ? (int) $f['valor'] : null;
                        ?>
                            <tr>
                                <td data-label="Código"><code><?= s($f['estudiante_codigo'] ?? '—') ?></code></td>
                                <td data-label="Estudiante"><?= s($f['estudiante_nombre']) ?></td>
                                <td data-label="1P (35%)"><?= $f['parcial_1'] !== null ? (int) $f['parcial_1'] : '—' ?></td>
                                <td data-label="2P (35%)"><?= $f['parcial_2'] !== null ? (int) $f['parcial_2'] : '—' ?></td>
                                <td data-label="EF (30%)"><?= $f['examen_final'] !== null ? (int) $f['examen_final'] : '—' ?></td>
                                <td data-label="Final"><strong><?= $val !== null ? $val : '—' ?></strong></td>
                                <td data-label="Estado"><?= s($f['estado'] ?? 'sin_cargar') ?></td>
                                <td data-label="Resultado"><?= s(\Model\Nota::etiquetaResultado($val, $f['observacion'] ?? null)) ?></td>
                                <td data-label="Publicada"><?= s($f['publicada_en'] ?? '—') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php elseif ($tipo === 'historial'): ?>
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Módulo</th>
                        <th>Materia</th>
                        <th>Docente</th>
                        <th>1P / 2P / EF</th>
                        <th>Final</th>
                        <th>Estado</th>
                        <th>Resultado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($datos)): ?>
                        <tr><td colspan="7">El estudiante no tiene inscripciones registradas.</td></tr>
                    <?php else: ?>
                        <?php foreach ($datos as $f):
                            $val = $f['valor'] !== null ? (int) $f['valor'] : null;
                        ?>
                            <tr>
                                <td data-label="Módulo"><?= s($f['gestion']) ?> · Mód. <?= (int) $f['modulo_numero'] ?></td>
                                <td data-label="Materia"><?= (int) $f['semestre'] ?>.º · <?= s($f['materia_nombre']) ?></td>
                                <td data-label="Docente"><?= s($f['docente_nombre'] ?? 'Por asignar') ?></td>
                                <td data-label="1P / 2P / EF"><?= $val !== null ? (int) $f['parcial_1'] . ' / ' . (int) $f['parcial_2'] . ' / ' . (int) $f['examen_final'] : '—' ?></td>
                                <td data-label="Final"><strong><?= $val !== null ? $val : '—' ?></strong></td>
                                <td data-label="Estado"><?= s($f['estado'] ?? 'sin_cargar') ?></td>
                                <td data-label="Resultado"><?= s(\Model\Nota::etiquetaResultado($val, $f['observacion'] ?? null)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php elseif ($tipo === 'publicacion'): ?>
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Módulo</th>
                        <th>Materia</th>
                        <th>Docente</th>
                        <th>Insc.</th>
                        <th>Borr./Obs.</th>
                        <th>Env.</th>
                        <th>Pub.</th>
                        <th>Cierre</th>
                        <th>Últ. pub.</th>
                        <th>Días hábiles</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($datos)): ?>
                        <tr><td colspan="10">Sin ofertas registradas.</td></tr>
                    <?php else: ?>
                        <?php foreach ($datos as $f): ?>
                            <tr>
                                <td data-label="Módulo"><?= s($f['gestion']) ?> M<?= (int) $f['modulo_numero'] ?></td>
                                <td data-label="Materia"><?= s($f['materia_nombre']) ?> <small class="nota">(<?= s($f['turno']) ?>)</small></td>
                                <td data-label="Docente"><?= s($f['docente_nombre'] ?? 'Sin asignar') ?></td>
                                <td data-label="Inscritos"><?= (int) $f['total_inscritos'] ?></td>
                                <td data-label="Borr./Obs."><?= (int) $f['borrador'] + (int) $f['observada'] ?></td>
                                <td data-label="Enviadas"><?= (int) $f['enviada'] ?></td>
                                <td data-label="Publicadas"><?= (int) $f['publicada'] ?></td>
                                <td data-label="Cierre"><?= s($f['fecha_cierre']) ?></td>
                                <td data-label="Publicación"><?= $f['ultima_publicacion'] ? s(substr($f['ultima_publicacion'], 0, 10)) : '—' ?></td>
                                <td data-label="Días hábiles"><strong><?= $f['dias_habiles'] !== null ? (int) $f['dias_habiles'] : '—' ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php else: ?>
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Materia</th>
                        <th>Estudiante</th>
                        <th>Cambio</th>
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($datos)): ?>
                        <tr><td colspan="7">Sin eventos de auditoría registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($datos as $f): ?>
                            <tr>
                                <td data-label="Fecha"><?= s($f['created_at']) ?></td>
                                <td data-label="Usuario"><?= s($f['actor_nombre']) ?> <small class="nota">(<?= s($f['actor_rol']) ?>)</small></td>
                                <td data-label="Acción"><code><?= s($f['accion']) ?></code></td>
                                <td data-label="Materia"><?= s($f['materia_nombre']) ?> (M<?= (int) $f['modulo_numero'] ?>)</td>
                                <td data-label="Estudiante"><?= s($f['estudiante_nombre']) ?></td>
                                <td data-label="Cambio">
                                    <?= $f['valor_anterior'] !== null ? (int) $f['valor_anterior'] . ' → ' : '' ?>
                                    <strong><?= (int) $f['valor_nuevo'] ?></strong>
                                </td>
                                <td data-label="Motivo"><?= s($f['motivo'] ?? '—') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php include_once __DIR__ . '/../templates/footer-panel.php'; ?>
