<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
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
            Escala <?= NOTA_MIN ?>–<?= NOTA_MAX ?> (aprobado ≥ <?= NOTA_APROBACION ?>). Solo editables en borrador u observadas.
        </p>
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
                            <th>Nota Final</th>
                            <th>Estado</th>
                            <th>Observación</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $hayEditables = false;
                        foreach ($inscritos as $est):
                            $estado = $est['nota_estado'] ?? 'sin_cargar';
                            $editable = in_array($estado, ['sin_cargar', 'borrador', 'observada'], true);
                            if ($editable) {
                                $hayEditables = true;
                            }
                            $badgeClase = match ($estado) {
                                'borrador' => 'est-pendiente',
                                'enviada' => 'est-hecha',
                                'observada' => 'est-devuelta',
                                'publicada' => 'est-aprobada',
                                default => 'est-pendiente',
                            };
                            $badgeTexto = match ($estado) {
                                'borrador' => 'Borrador',
                                'enviada' => 'Enviada',
                                'observada' => 'Observada',
                                'publicada' => 'Publicada',
                                default => 'Sin cargar',
                            };
                            $insId = (int) $est['inscripcion_id'];
                            $tieneNota = $est['valor'] !== null;
                        ?>
                            <tr data-inscripcion-id="<?= $insId ?>">
                                <td data-label="Código"><code><?= s($est['estudiante_codigo'] ?? '—') ?></code></td>
                                <td data-label="Estudiante"><?= s($est['estudiante_nombre']) ?></td>
                                <td data-label="1.er Parcial (<?= PESO_PARCIAL_1 ?>%)">
                                    <?php if ($editable): ?>
                                        <input
                                            type="number"
                                            class="input-nota js-p1"
                                            name="notas[<?= $insId ?>][parcial_1]"
                                            min="<?= NOTA_MIN ?>"
                                            max="<?= NOTA_MAX ?>"
                                            step="1"
                                            value="<?= $tieneNota ? (int) $est['parcial_1'] : '' ?>"
                                            placeholder="0–100">
                                    <?php else: ?>
                                        <span><?= (int) $est['parcial_1'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="2.do Parcial (<?= PESO_PARCIAL_2 ?>%)">
                                    <?php if ($editable): ?>
                                        <input
                                            type="number"
                                            class="input-nota js-p2"
                                            name="notas[<?= $insId ?>][parcial_2]"
                                            min="<?= NOTA_MIN ?>"
                                            max="<?= NOTA_MAX ?>"
                                            step="1"
                                            value="<?= $tieneNota ? (int) $est['parcial_2'] : '' ?>"
                                            placeholder="0–100">
                                    <?php else: ?>
                                        <span><?= (int) $est['parcial_2'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Final (<?= PESO_EXAMEN_FINAL ?>%)">
                                    <?php if ($editable): ?>
                                        <input
                                            type="number"
                                            class="input-nota js-ef"
                                            name="notas[<?= $insId ?>][examen_final]"
                                            min="<?= NOTA_MIN ?>"
                                            max="<?= NOTA_MAX ?>"
                                            step="1"
                                            value="<?= $tieneNota ? (int) $est['examen_final'] : '' ?>"
                                            placeholder="0–100">
                                    <?php else: ?>
                                        <span><?= (int) $est['examen_final'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Nota Final">
                                    <strong class="nota-final-celda js-nota-final"><?= $tieneNota ? (int) $est['valor'] : '—' ?></strong>
                                </td>
                                <td data-label="Estado">
                                    <span class="est <?= $badgeClase ?> js-estado-badge"><?= $badgeTexto ?></span>
                                </td>
                                <td data-label="Observación">
                                    <?php if (!empty($est['observacion'])): ?>
                                        <span class="texto-peligro"><?= s($est['observacion']) ?></span>
                                    <?php else: ?>
                                        <span class="nota">—</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Acción">
                                    <?php if ($editable): ?>
                                        <button type="button" class="btn-sec btn-sm js-guardar-nota" data-inscripcion-id="<?= $insId ?>">
                                            Guardar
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

            <div class="acciones-barra-fija">
                <?php if ($hayEditables): ?>
                    <button type="submit" class="btn-sec">Guardar todos los cambios</button>
                <?php endif; ?>
                <button type="button" id="btn-enviar-validacion" class="btn-prim" data-oferta-id="<?= (int) $oferta['id'] ?>">
                    Enviar notas a validación
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>
<?php
$script = vite_script('src/js/docente.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
