<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<div class="contenedor">
    <div class="panel-filtros">
        <form method="GET" action="/admin/validacion" class="filtros-linea">
            <div class="campo-inline">
                <label for="f-mod">Módulo</label>
                <select id="f-mod" name="modulo">
                    <option value="0">Todos</option>
                    <?php foreach ($modulos as $mod): ?>
                        <option value="<?= (int) $mod->id ?>" <?= $filtroModulo === (int) $mod->id ? 'selected' : '' ?>>
                            <?= s($mod->gestion) ?> · Módulo <?= (int) $mod->numero ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo-inline">
                <label for="f-of">Oferta (rectificaciones)</label>
                <select id="f-of" name="oferta">
                    <option value="0">Todas</option>
                    <?php foreach ($ofertas as $o): ?>
                        <option value="<?= (int) $o['id'] ?>" <?= $filtroOferta === (int) $o['id'] ? 'selected' : '' ?>>
                            Mód.<?= (int) $o['modulo_numero'] ?> · <?= s($o['materia_nombre']) ?> (<?= s($o['turno']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo-inline">
                <label for="f-q">Buscar estudiante / materia</label>
                <input type="search" id="f-q" name="q" value="<?= s($busqueda) ?>" placeholder="Código, nombre o materia">
            </div>
            <button type="submit" class="btn-sec">Filtrar</button>
        </form>
    </div>

    <h3 class="subtitulo">
        Solicitudes de rectificación de docentes
        <?php if (!empty($solicitudesPendientes)): ?>
            <span class="chip"><?= count($solicitudesPendientes) ?> pendiente(s)</span>
        <?php endif; ?>
    </h3>
    <?php if (empty($solicitudesPendientes)): ?>
        <div class="aviso-estado aviso-publicada">
            No hay solicitudes de rectificación pendientes de aprobación.
        </div>
    <?php else: ?>
        <div class="aviso-estado aviso-borrador">
            <strong><?= count($solicitudesPendientes) ?> solicitud(es) pendiente(s):</strong> revisa el motivo y el desglose propuesto por el docente antes de aprobar o rechazar.
        </div>
        <div class="tabla-responsive">
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Módulo / Materia</th>
                        <th>Docente</th>
                        <th>Estudiante</th>
                        <th>Actual (1P/2P/EF)</th>
                        <th>Propuesta (1P/2P/EF)</th>
                        <th>Motivo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($solicitudesPendientes as $sol):
                        $actDesglose = (int) $sol['parcial_1_actual'] . ' / ' . (int) $sol['parcial_2_actual'] . ' / ' . (int) $sol['examen_final_actual'];
                        $propDesglose = (int) $sol['parcial_1_nuevo'] . ' / ' . (int) $sol['parcial_2_nuevo'] . ' / ' . (int) $sol['examen_final_nuevo'];
                    ?>
                        <tr>
                            <td data-label="Módulo / Materia">
                                <strong><?= s($sol['materia_nombre']) ?></strong>
                                <small class="nota d-block"><?= s($sol['gestion']) ?> · Mód. <?= (int) $sol['modulo_numero'] ?></small>
                            </td>
                            <td data-label="Docente">
                                <?= s($sol['docente_nombre']) ?>
                                <small class="nota d-block"><?= s($sol['creada_en']) ?></small>
                            </td>
                            <td data-label="Estudiante">
                                <?= s($sol['estudiante_nombre']) ?>
                                <small class="nota">(<?= s($sol['estudiante_codigo'] ?? '') ?>)</small>
                            </td>
                            <td data-label="Actual">
                                <strong><?= $sol['valor_actual'] !== null ? (int) $sol['valor_actual'] : '—' ?></strong>
                                <small class="nota d-block"><?= $actDesglose ?></small>
                            </td>
                            <td data-label="Propuesta">
                                <strong class="texto-aviso"><?= (int) $sol['valor_nuevo'] ?></strong>
                                <small class="nota d-block"><?= $propDesglose ?></small>
                            </td>
                            <td data-label="Motivo"><?= s($sol['motivo']) ?></td>
                            <td data-label="Acciones" class="celda-acciones">
                                <button
                                    type="button"
                                    class="btn-prim btn-sm js-aprobar-solicitud"
                                    data-id="<?= (int) $sol['id'] ?>"
                                    data-estudiante="<?= s($sol['estudiante_nombre']) ?>"
                                    data-materia="<?= s($sol['materia_nombre']) ?>"
                                    data-docente="<?= s($sol['docente_nombre']) ?>"
                                    data-actual="<?= $sol['valor_actual'] !== null ? (int) $sol['valor_actual'] : '—' ?>"
                                    data-actual-desglose="<?= s($actDesglose) ?>"
                                    data-nuevo="<?= (int) $sol['valor_nuevo'] ?>"
                                    data-propuesta-desglose="<?= s($propDesglose) ?>"
                                    data-motivo="<?= s($sol['motivo']) ?>">
                                    Aprobar
                                </button>
                                <button
                                    type="button"
                                    class="btn-link peligro js-rechazar-solicitud"
                                    data-id="<?= (int) $sol['id'] ?>"
                                    data-estudiante="<?= s($sol['estudiante_nombre']) ?>"
                                    data-materia="<?= s($sol['materia_nombre']) ?>"
                                    data-docente="<?= s($sol['docente_nombre']) ?>"
                                    data-actual="<?= $sol['valor_actual'] !== null ? (int) $sol['valor_actual'] : '—' ?>"
                                    data-nuevo="<?= (int) $sol['valor_nuevo'] ?>"
                                    data-motivo="<?= s($sol['motivo']) ?>">
                                    Rechazar
                                </button>
                                <button type="button" class="btn-link js-historial-nota" data-id="<?= (int) $sol['nota_id'] ?>">
                                    Auditoría
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if (!empty($gruposEnviadas)): ?>
        <h3 class="subtitulo">Pendientes de validación</h3>
        <?php foreach ($gruposEnviadas as $g): ?>
            <section class="tarjeta grupo-validacion">
                <header>
                    <div>
                        <span class="materia-tag" data-color="<?= s($g['materia_color']) ?>">
                            <i class="materia-dot" aria-hidden="true"></i>
                            <span><?= s($g['materia_nombre']) ?></span>
                        </span>
                        <p class="meta">
                            <span><?= s($g['gestion']) ?> · Módulo <?= (int) $g['modulo_numero'] ?></span>
                            <span>Docente: <?= s($g['docente_nombre'] ?? '—') ?></span>
                            <span><?= count($g['notas']) ?> nota(s) enviada(s)</span>
                        </p>
                    </div>
                    <button type="button" class="btn-prim js-validar-oferta" data-oferta-id="<?= (int) $g['oferta_id'] ?>">
                        Validar y publicar todo
                    </button>
                </header>

                <div class="tabla-responsive">
                    <table class="tabla-datos">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Estudiante</th>
                                <th>1P (35%)</th>
                                <th>2P (35%)</th>
                                <th>Final (30%)</th>
                                <th>Nota Final</th>
                                <th>Enviada</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($g['notas'] as $n): ?>
                                <tr>
                                    <td data-label="Código"><code><?= s($n['estudiante_codigo'] ?? '—') ?></code></td>
                                    <td data-label="Estudiante"><?= s($n['estudiante_nombre']) ?></td>
                                    <td data-label="1P (35%)"><?= (int) $n['parcial_1'] ?></td>
                                    <td data-label="2P (35%)"><?= (int) $n['parcial_2'] ?></td>
                                    <td data-label="Final (30%)"><?= (int) $n['examen_final'] ?></td>
                                    <td data-label="Nota Final"><strong><?= (int) $n['valor'] ?></strong></td>
                                    <td data-label="Enviada"><?= s($n['enviada_en']) ?></td>
                                    <td data-label="Acciones" class="celda-acciones">
                                        <button type="button" class="btn-sec btn-sm js-validar-nota" data-id="<?= (int) $n['nota_id'] ?>">Publicar</button>
                                        <button
                                            type="button"
                                            class="btn-link peligro js-observar-nota"
                                            data-id="<?= (int) $n['nota_id'] ?>"
                                            data-estudiante="<?= s($n['estudiante_nombre']) ?>">
                                            Observar
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>

    <h3 class="subtitulo">Calificaciones publicadas (rectificación directa y auditoría)</h3>
    <div class="tabla-responsive">
        <table class="tabla-datos">
            <thead>
                <tr>
                    <th>Módulo</th>
                    <th>Materia</th>
                    <th>Estudiante</th>
                    <th>1P / 2P / EF</th>
                    <th>Final vigente</th>
                    <th>Original</th>
                    <th>Publicada</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($publicadas)): ?>
                    <tr><td colspan="8">No hay calificaciones publicadas con los filtros actuales.</td></tr>
                <?php else: ?>
                    <?php foreach ($publicadas as $p):
                        $fueRectificada = $p['valor_original'] !== null && (int) $p['valor_original'] !== (int) $p['valor'];
                    ?>
                        <tr>
                            <td data-label="Módulo"><?= s($p['gestion']) ?> · Mód. <?= (int) $p['modulo_numero'] ?></td>
                            <td data-label="Materia"><?= s($p['materia_nombre']) ?></td>
                            <td data-label="Estudiante">
                                <?= s($p['estudiante_nombre']) ?>
                                <small class="nota">(<?= s($p['estudiante_codigo'] ?? '') ?>)</small>
                            </td>
                            <td data-label="1P / 2P / EF"><?= (int) $p['parcial_1'] ?> / <?= (int) $p['parcial_2'] ?> / <?= (int) $p['examen_final'] ?></td>
                            <td data-label="Final vigente">
                                <strong><?= (int) $p['valor'] ?></strong>
                                <?php if ($fueRectificada): ?>
                                    <span class="chip">Rectificada</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Original"><?= $p['valor_original'] !== null ? (int) $p['valor_original'] : (int) $p['valor'] ?></td>
                            <td data-label="Publicada"><?= s($p['publicada_en']) ?></td>
                            <td data-label="Acciones" class="celda-acciones">
                                <button
                                    type="button"
                                    class="btn-link js-rectificar-nota"
                                    data-id="<?= (int) $p['nota_id'] ?>"
                                    data-p1="<?= (int) $p['parcial_1'] ?>"
                                    data-p2="<?= (int) $p['parcial_2'] ?>"
                                    data-ef="<?= (int) $p['examen_final'] ?>"
                                    data-valor="<?= (int) $p['valor'] ?>"
                                    data-estudiante="<?= s($p['estudiante_nombre']) ?>"
                                    data-materia="<?= s($p['materia_nombre']) ?>">
                                    Rectificar
                                </button>
                                <button type="button" class="btn-link js-historial-nota" data-id="<?= (int) $p['nota_id'] ?>">
                                    Auditoría
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($solicitudesHistorial)): ?>
        <h3 class="subtitulo">Historial de solicitudes resueltas</h3>
        <div class="tabla-responsive">
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Módulo / Materia</th>
                        <th>Docente</th>
                        <th>Estudiante</th>
                        <th>Propuesta</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                        <th>Respuesta Coordinación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($solicitudesHistorial as $sh):
                        $aprobada = ($sh['estado'] ?? '') === 'aprobada';
                    ?>
                        <tr>
                            <td data-label="Módulo / Materia">
                                <strong><?= s($sh['materia_nombre']) ?></strong>
                                <small class="nota d-block"><?= s($sh['gestion']) ?> · Mód. <?= (int) $sh['modulo_numero'] ?></small>
                            </td>
                            <td data-label="Docente"><?= s($sh['docente_nombre']) ?></td>
                            <td data-label="Estudiante">
                                <?= s($sh['estudiante_nombre']) ?>
                                <small class="nota">(<?= s($sh['estudiante_codigo'] ?? '') ?>)</small>
                            </td>
                            <td data-label="Propuesta">
                                <strong><?= (int) $sh['valor_nuevo'] ?></strong>
                                <small class="nota d-block"><?= (int) $sh['parcial_1_nuevo'] ?> / <?= (int) $sh['parcial_2_nuevo'] ?> / <?= (int) $sh['examen_final_nuevo'] ?></small>
                            </td>
                            <td data-label="Motivo"><?= s($sh['motivo']) ?></td>
                            <td data-label="Estado">
                                <span class="est <?= $aprobada ? 'est-aprobada' : 'est-devuelta' ?>">
                                    <?= $aprobada ? 'Aprobada' : 'Rechazada' ?>
                                </span>
                            </td>
                            <td data-label="Respuesta Coordinación">
                                <?= s($sh['respuesta_admin'] ?? '—') ?>
                                <?php if (!empty($sh['resuelta_por_nombre']) || !empty($sh['resuelta_en'])): ?>
                                    <small class="nota d-block">
                                        <?= s($sh['resuelta_por_nombre'] ?? '') ?>
                                        <?= !empty($sh['resuelta_en']) ? ' · ' . s($sh['resuelta_en']) : '' ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<dialog id="dlg-observar" class="modal-dialogo">
    <form id="form-observar" class="formulario">
        <div class="modal-cab">
            <h4>Observar calificación</h4>
            <button type="button" class="btn-link" data-act="cerrar">Cerrar</button>
        </div>
        <input type="hidden" id="obs-nota-id" name="nota_id">
        <p class="nota">Estudiante: <strong id="obs-estudiante"></strong>. Se devolverá al docente para corrección.</p>
        <div class="campo">
            <label for="obs-motivo">Motivo de la observación (obligatorio)</label>
            <textarea id="obs-motivo" name="motivo" rows="3" maxlength="500" required></textarea>
        </div>
        <div class="modal-pie">
            <button type="button" class="btn-sec" data-act="cerrar">Cancelar</button>
            <button type="submit" class="btn-prim">Devolver con observación</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-rectificar" class="modal-dialogo">
    <form id="form-rectificar" class="formulario">
        <div class="modal-cab">
            <h4>Rectificar calificación publicada</h4>
            <button type="button" class="btn-link" data-act="cerrar">Cerrar</button>
        </div>
        <input type="hidden" id="rec-nota-id" name="nota_id">
        <p class="nota"><strong id="rec-estudiante"></strong> · <span id="rec-materia"></span></p>
        <p class="nota">Valor actual: <strong id="rec-actual"></strong>. La nota original se conserva en el registro de auditoría.</p>
        <div class="grid-3">
            <div class="campo">
                <label for="rec-p1">1.er Parcial (35%)</label>
                <input type="number" id="rec-p1" name="parcial_1" min="<?= NOTA_MIN ?>" max="<?= NOTA_MAX ?>" step="1" required>
            </div>
            <div class="campo">
                <label for="rec-p2">2.do Parcial (35%)</label>
                <input type="number" id="rec-p2" name="parcial_2" min="<?= NOTA_MIN ?>" max="<?= NOTA_MAX ?>" step="1" required>
            </div>
            <div class="campo">
                <label for="rec-ef">Final (30%)</label>
                <input type="number" id="rec-ef" name="examen_final" min="<?= NOTA_MIN ?>" max="<?= NOTA_MAX ?>" step="1" required>
            </div>
        </div>
        <p class="nota">Nota final calculada: <strong id="rec-preview">—</strong></p>
        <div class="campo">
            <label for="rec-motivo">Motivo / respaldo de la rectificación (obligatorio)</label>
            <textarea id="rec-motivo" name="motivo" rows="3" maxlength="500" required></textarea>
        </div>
        <div class="modal-pie">
            <button type="button" class="btn-sec" data-act="cerrar">Cancelar</button>
            <button type="submit" class="btn-prim">Confirmar rectificación</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-aprobar-solicitud" class="modal-dialogo">
    <form id="form-aprobar-solicitud" class="formulario">
        <div class="modal-cab">
            <h4>Aprobar solicitud de rectificación</h4>
            <button type="button" class="btn-link" data-act="cerrar">Cerrar</button>
        </div>
        <input type="hidden" id="apr-solicitud-id" name="solicitud_id">
        <p class="nota">
            <strong id="apr-estudiante"></strong> · <span id="apr-materia"></span><br>
            Docente: <strong id="apr-docente"></strong>
        </p>
        <div class="aviso-estado aviso-publicada">
            Cambio solicitado: <strong id="apr-actual"></strong> (<span id="apr-actual-desglose"></span>) →
            <strong id="apr-nuevo"></strong> (<span id="apr-propuesta-desglose"></span>)
        </div>
        <p class="nota">Motivo del docente: <em id="apr-motivo"></em></p>
        <div class="campo">
            <label for="apr-respuesta">Observación de Coordinación (opcional)</label>
            <textarea id="apr-respuesta" name="respuesta" rows="2" maxlength="500" placeholder="Ej. Respaldo verificado en acta física."></textarea>
        </div>
        <div class="modal-pie">
            <button type="button" class="btn-sec" data-act="cerrar">Cancelar</button>
            <button type="submit" class="btn-prim">Aprobar y rectificar nota</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-rechazar-solicitud" class="modal-dialogo">
    <form id="form-rechazar-solicitud" class="formulario">
        <div class="modal-cab">
            <h4>Rechazar solicitud de rectificación</h4>
            <button type="button" class="btn-link" data-act="cerrar">Cerrar</button>
        </div>
        <input type="hidden" id="rech-solicitud-id" name="solicitud_id">
        <p class="nota">
            <strong id="rech-estudiante"></strong> · <span id="rech-materia"></span><br>
            Docente: <strong id="rech-docente"></strong> · Cambio propuesto: <strong id="rech-actual"></strong> → <strong id="rech-nuevo"></strong>
        </p>
        <p class="nota">Motivo del docente: <em id="rech-motivo"></em></p>
        <div class="campo">
            <label for="rech-respuesta">Motivo del rechazo (obligatorio)</label>
            <textarea id="rech-respuesta" name="respuesta" rows="3" maxlength="500" required placeholder="Indica al docente por qué se rechaza la rectificación..."></textarea>
        </div>
        <div class="modal-pie">
            <button type="button" class="btn-sec" data-act="cerrar">Cancelar</button>
            <button type="submit" class="btn-prim">Confirmar rechazo</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-auditoria" class="modal-dialogo">
    <div class="modal-cab">
        <h4>Historial de cambios</h4>
        <button type="button" class="btn-link" data-act="cerrar">Cerrar</button>
    </div>
    <ul id="lista-auditoria" class="lista-historial"></ul>
</dialog>

<?php
$script = vite_script('src/js/admin-validacion.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
