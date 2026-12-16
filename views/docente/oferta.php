<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<?php
$edicion = $edicion ?? \Model\Oferta::estadoEdicionDocente($oferta['entregada_en'] ?? null);
$solicitudesPendientes = $solicitudesPendientes ?? [];
$solicitudesOferta = $solicitudesOferta ?? [];
$puedeEditar = (bool) ($edicion['puede_editar'] ?? true);
$entregada = (bool) ($edicion['entregada'] ?? false);
?>
<div class="contenedor">
    <a href="/docente" class="enlace">← Volver a Mis Materias</a>

    <div class="tarjeta oferta-resumen">
        <span class="materia-tag" data-color="<?= s($oferta['materia_color']) ?>">
            <i class="materia-dot" aria-hidden="true"></i>
            <span><?= s($oferta['materia_nombre']) ?></span>
        </span>
        <p class="meta">
            <span><?= s($oferta['gestion']) ?> · Módulo <?= (int) $oferta['modulo_numero'] ?></span>
            <span><?= (int) $oferta['semestre'] ?>.º Semestre</span>
            <span><?= s($oferta['turno']) ?> <?= s(substr($oferta['hora_inicio'], 0, 5)) ?>–<?= s(substr($oferta['hora_fin'], 0, 5)) ?></span>
            <span>Aula <?= s($oferta['aula']) ?></span>
            <span>Cierre: <?= s($oferta['fecha_cierre']) ?></span>
        </p>
        <p class="nota">
            Ponderación: <strong>1.er Parcial <?= PESO_PARCIAL_1 ?>%</strong> · <strong>2.do Parcial <?= PESO_PARCIAL_2 ?>%</strong> · <strong>Examen Final <?= PESO_EXAMEN_FINAL ?>%</strong>.
            Escala <?= NOTA_MIN ?>–<?= NOTA_MAX ?> (aprobado ≥ <?= NOTA_APROBACION ?>).
        </p>
        <?php
        $totalInscritos = count($inscritos);
        $cntPub = 0;
        $cntBorr = 0;
        foreach ($inscritos as $eTmp) {
            if (($eTmp['nota_estado'] ?? '') === 'publicada') {
                $cntPub++;
            } elseif (in_array($eTmp['nota_estado'] ?? '', ['borrador', 'observada'], true)) {
                $cntBorr++;
            }
        }
        ?>
        <?php if ($entregada && !$puedeEditar): ?>
            <div class="aviso-estado aviso-borrador">
                <strong>Plazo de edición directa vencido:</strong> el acta fue entregada el <strong><?= s(substr((string) $oferta['entregada_en'], 0, 16)) ?></strong> y la ventana de <?= DIAS_EDICION_DOCENTE ?> días venció el <?= s($edicion['vence_en'] ?? '') ?>. Para modificar una nota, usa <strong>«Solicitar rectificación»</strong> y Coordinación aprobará el cambio.
            </div>
        <?php elseif ($entregada && $puedeEditar): ?>
            <div class="aviso-estado aviso-publicada">
                <strong>Acta entregada (edición directa disponible):</strong> te quedan <strong><?= (int) $edicion['dias_restantes'] ?> día(s)</strong> (hasta <?= s($edicion['vence_en'] ?? '') ?>) para ajustar notas directamente. Después de ese plazo, los cambios requieren solicitud a Coordinación.
            </div>
        <?php elseif ($cntPub > 0): ?>
            <div class="aviso-estado aviso-publicada">
                <strong>Publicación parcial en curso:</strong> <?= $cntPub ?> de <?= $totalInscritos ?> estudiante(s) ya pueden ver sus evaluaciones publicadas. Puedes seguir cargando 1.er parcial, 2.do parcial o examen final y pulsar <strong>«Publicar notas cargadas»</strong>, o cerrar la materia con <strong>«Entregar acta final»</strong>.
            </div>
        <?php elseif ($cntBorr > 0): ?>
            <div class="aviso-estado aviso-borrador">
                <strong>Borradores listos para publicar:</strong> <?= $cntBorr ?> nota(s) guardada(s) aún no son visibles para los estudiantes. Puedes publicar parciales individuales con <strong>«Publicar notas cargadas»</strong> sin esperar a tener los 3 exámenes, o entregar el acta completa al finalizar el módulo.
            </div>
        <?php else: ?>
            <div class="aviso-estado aviso-borrador">
                <strong>Evaluaciones abiertas:</strong> no necesitas llenar los 3 parciales al mismo tiempo. Carga el 1.er parcial (o los que correspondan) y pulsa <strong>«Publicar notas cargadas»</strong> para que los estudiantes conozcan su nota de inmediato.
            </div>
        <?php endif; ?>
    </div>

    <?php if (empty($inscritos)): ?>
        <div class="estado-vacio">
            <h4>No hay estudiantes inscritos</h4>
            <p>Solicita a Dirección de Carrera registrar las inscripciones para esta oferta.</p>
        </div>
    <?php else: ?>
        <form id="form-notas-lote" data-oferta-id="<?= (int) $oferta['id'] ?>">
            <div class="tabla-responsive">
                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Estudiante</th>
                            <th>1.er Parcial (<?= PESO_PARCIAL_1 ?>%)</th>
                            <th>2.do Parcial (<?= PESO_PARCIAL_2 ?>%)</th>
                            <th>Final (<?= PESO_EXAMEN_FINAL ?>%)</th>
                            <th>Nota Final / Avance</th>
                            <th>Estado</th>
                            <th>Observación</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inscritos as $est):
                            $estado = $est['nota_estado'] ?? 'sin_cargar';
                            $insId = (int) $est['inscripcion_id'];
                            $notaId = $est['nota_id'] !== null ? (int) $est['nota_id'] : null;
                            $p1Val = $est['parcial_1'] !== null ? (int) $est['parcial_1'] : null;
                            $p2Val = $est['parcial_2'] !== null ? (int) $est['parcial_2'] : null;
                            $efVal = $est['examen_final'] !== null ? (int) $est['examen_final'] : null;
                            $llenos = \Model\Nota::contarComponentes($p1Val, $p2Val, $efVal);
                            $tresCompletas = $llenos === 3 && $est['valor'] !== null;
                            $esAbandono = ($est['observacion'] ?? '') === 'Abandono';
                            $valorFinal = $tresCompletas ? (int) $est['valor'] : null;
                            $acum = \Model\Nota::acumuladoParcial($p1Val, $p2Val, $efVal);

                            $badgeClase = match ($estado) {
                                'borrador' => 'est-pendiente',
                                'enviada' => 'est-hecha',
                                'observada' => 'est-devuelta',
                                'publicada' => $tresCompletas ? 'est-aprobada' : 'est-hecha',
                                default => 'est-pendiente',
                            };
                            $badgeTexto = match ($estado) {
                                'borrador' => $llenos > 0 && $llenos < 3 ? "Borrador ({$llenos}/3)" : 'Borrador',
                                'enviada' => 'Enviada',
                                'observada' => 'Observada',
                                'publicada' => $tresCompletas ? 'Publicada' : "Parcial ({$llenos}/3)",
                                default => 'Sin cargar',
                            };
                            $solPendiente = $notaId !== null ? ($solicitudesPendientes[$notaId] ?? null) : null;
                        ?>
                            <tr data-inscripcion-id="<?= $insId ?>">
                                <td data-label="Código"><code><?= s($est['estudiante_codigo'] ?? '—') ?></code></td>
                                <td data-label="Estudiante"><?= s($est['estudiante_nombre']) ?></td>
                                <td data-label="1.er Parcial (<?= PESO_PARCIAL_1 ?>%)">
                                    <?php if ($puedeEditar): ?>
                                        <input
                                            type="number"
                                            class="input-nota js-p1"
                                            name="notas[<?= $insId ?>][parcial_1]"
                                            min="<?= NOTA_MIN ?>"
                                            max="<?= NOTA_MAX ?>"
                                            step="1"
                                            value="<?= $p1Val !== null ? $p1Val : '' ?>"
                                            placeholder="0–100">
                                    <?php else: ?>
                                        <span class="nota-parcial-fija"><?= $p1Val !== null ? $p1Val : '—' ?></span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="2.do Parcial (<?= PESO_PARCIAL_2 ?>%)">
                                    <?php if ($puedeEditar): ?>
                                        <input
                                            type="number"
                                            class="input-nota js-p2"
                                            name="notas[<?= $insId ?>][parcial_2]"
                                            min="<?= NOTA_MIN ?>"
                                            max="<?= NOTA_MAX ?>"
                                            step="1"
                                            value="<?= $p2Val !== null ? $p2Val : '' ?>"
                                            placeholder="0–100">
                                    <?php else: ?>
                                        <span class="nota-parcial-fija"><?= $p2Val !== null ? $p2Val : '—' ?></span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Final (<?= PESO_EXAMEN_FINAL ?>%)">
                                    <?php if ($puedeEditar): ?>
                                        <input
                                            type="number"
                                            class="input-nota js-ef"
                                            name="notas[<?= $insId ?>][examen_final]"
                                            min="<?= NOTA_MIN ?>"
                                            max="<?= NOTA_MAX ?>"
                                            step="1"
                                            value="<?= $efVal !== null ? $efVal : '' ?>"
                                            placeholder="0–100">
                                    <?php else: ?>
                                        <span class="nota-parcial-fija"><?= $efVal !== null ? $efVal : '—' ?></span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Nota Final / Avance">
                                    <?php if ($tresCompletas): ?>
                                        <strong class="nota-final-celda js-nota-final <?= $valorFinal >= NOTA_APROBACION ? 'aprobada' : 'reprobada' ?>"><?= $valorFinal ?></strong>
                                        <small class="nota-resultado-celda js-nota-resultado"><?= $esAbandono ? 'Abandono' : ($valorFinal >= NOTA_APROBACION ? 'Aprobado' : 'Reprobado') ?></small>
                                    <?php elseif ($llenos > 0): ?>
                                        <strong class="nota-final-celda js-nota-final"><?= number_format($acum['puntos'], 1) ?></strong>
                                        <small class="nota-resultado-celda js-nota-resultado">de <?= $acum['peso_evaluado'] ?> pts (<?= $llenos ?>/3)</small>
                                    <?php else: ?>
                                        <strong class="nota-final-celda js-nota-final">—</strong>
                                        <small class="nota-resultado-celda js-nota-resultado">Sin evaluar</small>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Estado">
                                    <span class="est <?= $badgeClase ?> js-estado-badge"><?= s($badgeTexto) ?></span>
                                </td>
                                <td data-label="Observación">
                                    <?php if (!empty($est['observacion'])): ?>
                                        <span class="texto-peligro"><?= s($est['observacion']) ?></span>
                                    <?php else: ?>
                                        <span class="nota">—</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Acción">
                                    <?php if ($puedeEditar): ?>
                                        <button type="button" class="btn-sec btn-sm js-guardar-nota" data-inscripcion-id="<?= $insId ?>">
                                            Guardar
                                        </button>
                                    <?php elseif ($solPendiente): ?>
                                        <span class="est est-pendiente" title="Propuesta: <?= (int) $solPendiente['parcial_1_nuevo'] ?>/<?= (int) $solPendiente['parcial_2_nuevo'] ?>/<?= (int) $solPendiente['examen_final_nuevo'] ?> → <?= (int) $solPendiente['valor_nuevo'] ?>">
                                            Solicitud pendiente (→ <?= (int) $solPendiente['valor_nuevo'] ?>)
                                        </span>
                                    <?php elseif ($notaId !== null): ?>
                                        <button
                                            type="button"
                                            class="btn-sec btn-sm js-solicitar-rectificacion"
                                            data-nota-id="<?= $notaId ?>"
                                            data-p1="<?= $p1Val ?? 0 ?>"
                                            data-p2="<?= $p2Val ?? 0 ?>"
                                            data-ef="<?= $efVal ?? 0 ?>"
                                            data-valor="<?= $valorFinal ?? 0 ?>"
                                            data-estudiante="<?= s($est['estudiante_nombre']) ?>">
                                            Solicitar rectificación
                                        </button>
                                    <?php else: ?>
                                        <span class="nota">Bloqueada</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($puedeEditar): ?>
                <div class="acciones-barra-fija">
                    <button type="submit" class="btn-sec">
                        <?= $entregada ? 'Guardar cambios' : 'Guardar borrador' ?>
                    </button>
                    <?php if (!$entregada): ?>
                        <button type="button" id="btn-publicar-parciales" class="btn-sec" data-oferta-id="<?= (int) $oferta['id'] ?>">
                            Publicar notas cargadas
                        </button>
                    <?php endif; ?>
                    <button type="button" id="btn-publicar-notas" class="btn-prim" data-oferta-id="<?= (int) $oferta['id'] ?>" data-entregada="<?= $entregada ? '1' : '0' ?>">
                        <?= $entregada ? 'Actualizar acta' : 'Entregar acta final' ?>
                    </button>
                </div>
            <?php endif; ?>
        </form>
    <?php endif; ?>

    <?php if (!empty($solicitudesOferta)): ?>
        <h3 class="subtitulo">Solicitudes de rectificación enviadas a Coordinación</h3>
        <div class="tabla-responsive">
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Estudiante</th>
                        <th>Propuesta (1P / 2P / EF)</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                        <th>Respuesta de Coordinación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($solicitudesOferta as $sol):
                        $estSol = $sol['estado'] ?? 'pendiente';
                        $claseSol = match ($estSol) {
                            'aprobada' => 'est-aprobada',
                            'rechazada' => 'est-devuelta',
                            default => 'est-pendiente',
                        };
                        $textoSol = match ($estSol) {
                            'aprobada' => 'Aprobada',
                            'rechazada' => 'Rechazada',
                            default => 'Pendiente',
                        };
                    ?>
                        <tr>
                            <td data-label="Estudiante">
                                <?= s($sol['estudiante_nombre']) ?>
                                <small class="nota">(<?= s($sol['estudiante_codigo'] ?? '') ?>)</small>
                            </td>
                            <td data-label="Propuesta">
                                <strong><?= (int) $sol['valor_nuevo'] ?></strong>
                                <small class="nota d-block"><?= (int) $sol['parcial_1_nuevo'] ?> / <?= (int) $sol['parcial_2_nuevo'] ?> / <?= (int) $sol['examen_final_nuevo'] ?></small>
                            </td>
                            <td data-label="Motivo">
                                <?= s($sol['motivo']) ?>
                                <small class="nota d-block"><?= s($sol['creada_en']) ?></small>
                            </td>
                            <td data-label="Estado">
                                <span class="est <?= $claseSol ?>"><?= $textoSol ?></span>
                            </td>
                            <td data-label="Respuesta de Coordinación">
                                <?php if ($estSol === 'pendiente'): ?>
                                    <span class="nota">En revisión por Coordinación</span>
                                <?php else: ?>
                                    <?= s($sol['respuesta_admin'] ?? '—') ?>
                                    <?php if (!empty($sol['resuelta_por_nombre']) || !empty($sol['resuelta_en'])): ?>
                                        <small class="nota d-block">
                                            <?= s($sol['resuelta_por_nombre'] ?? '') ?>
                                            <?= !empty($sol['resuelta_en']) ? ' · ' . s($sol['resuelta_en']) : '' ?>
                                        </small>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<dialog id="dlg-solicitar-rectificacion" class="modal-dialogo">
    <form id="form-solicitar-rectificacion" class="formulario">
        <div class="modal-cab">
            <h4>Solicitar rectificación a Coordinación</h4>
            <button type="button" class="btn-link" data-act="cerrar">Cerrar</button>
        </div>
        <input type="hidden" id="sol-nota-id" name="nota_id">
        <p class="nota">Estudiante: <strong id="sol-estudiante"></strong> · Nota actual: <strong id="sol-actual"></strong></p>
        <div class="grid-3">
            <div class="campo">
                <label for="sol-p1">1.er Parcial (<?= PESO_PARCIAL_1 ?>%)</label>
                <input type="number" id="sol-p1" name="parcial_1" min="<?= NOTA_MIN ?>" max="<?= NOTA_MAX ?>" step="1" required>
            </div>
            <div class="campo">
                <label for="sol-p2">2.do Parcial (<?= PESO_PARCIAL_2 ?>%)</label>
                <input type="number" id="sol-p2" name="parcial_2" min="<?= NOTA_MIN ?>" max="<?= NOTA_MAX ?>" step="1" required>
            </div>
            <div class="campo">
                <label for="sol-ef">Final (<?= PESO_EXAMEN_FINAL ?>%)</label>
                <input type="number" id="sol-ef" name="examen_final" min="<?= NOTA_MIN ?>" max="<?= NOTA_MAX ?>" step="1" required>
            </div>
        </div>
        <p class="nota">Nueva nota final propuesta: <strong id="sol-preview">—</strong></p>
        <div class="campo">
            <label for="sol-motivo">Motivo de la rectificación (obligatorio)</label>
            <textarea id="sol-motivo" name="motivo" rows="3" maxlength="500" required placeholder="Ej. Revisión de examen con respaldo físico..."></textarea>
        </div>
        <div class="modal-pie">
            <button type="button" class="btn-sec" data-act="cerrar">Cancelar</button>
            <button type="submit" class="btn-prim">Enviar solicitud</button>
        </div>
    </form>
</dialog>

<?php
$script = vite_script('src/js/docente.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
