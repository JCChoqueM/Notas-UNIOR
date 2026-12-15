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
        <p class="nota">Escala: <?= NOTA_MIN ?> a <?= NOTA_MAX ?> (nota mínima de aprobación: <?= NOTA_APROBACION ?>). Solo se pueden editar notas en borrador u observadas.</p>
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
                            <th>Nota (0–100)</th>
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
                        ?>
                            <tr data-inscripcion-id="<?= (int) $est['inscripcion_id'] ?>">
                                <td data-label="Código"><code><?= s($est['estudiante_codigo'] ?? '—') ?></code></td>
                                <td data-label="Estudiante"><?= s($est['estudiante_nombre']) ?></td>
                                <td data-label="Nota (0–100)">
                                    <?php if ($editable): ?>
                                        <input
                                            type="number"
                                            class="input-nota"
                                            name="notas[<?= (int) $est['inscripcion_id'] ?>]"
                                            min="<?= NOTA_MIN ?>"
                                            max="<?= NOTA_MAX ?>"
                                            step="1"
                                            value="<?= $est['valor'] !== null ? (int) $est['valor'] : '' ?>"
                                            placeholder="0–100">
                                    <?php else: ?>
                                        <strong><?= (int) $est['valor'] ?></strong>
                                    <?php endif; ?>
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
                                        <button type="button" class="btn-sec btn-sm js-guardar-nota" data-inscripcion-id="<?= (int) $est['inscripcion_id'] ?>">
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
