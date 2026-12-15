<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<div class="contenedor">
    <div class="panel-filtros">
        <form method="GET" action="/admin/inscripciones" class="filtros-linea">
            <div class="campo-inline campo-ancho">
                <label for="f-oferta">Oferta académica</label>
                <select id="f-oferta" name="oferta">
                    <?php foreach ($ofertas as $o): ?>
                        <option value="<?= (int) $o['id'] ?>" <?= ($ofertaActual && (int) $ofertaActual['id'] === (int) $o['id']) ? 'selected' : '' ?>>
                            <?= s($o['gestion']) ?> Mód.<?= (int) $o['modulo_numero'] ?> · <?= s($o['materia_nombre']) ?> (<?= s($o['turno']) ?> <?= s(substr($o['hora_inicio'], 0, 5)) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-prim">Seleccionar</button>
        </form>
    </div>

    <?php if (!$ofertaActual): ?>
        <div class="estado-vacio">
            <h4>No hay ofertas disponibles</h4>
            <p>Primero crea al menos un módulo y una oferta en <a href="/admin/modulos">Módulos y Ofertas</a>.</p>
        </div>
    <?php else: ?>
        <div class="dos-columnas-admin">
            <section class="tarjeta">
                <h3>Inscripción manual</h3>
                <p class="nota">
                    <strong><?= s($ofertaActual['materia_nombre']) ?></strong> · <?= s($ofertaActual['gestion']) ?> Mód. <?= (int) $ofertaActual['modulo_numero'] ?> ·
                    Docente: <?= s($ofertaActual['docente_nombre'] ?? 'Sin asignar') ?>
                </p>
                <form id="form-inscripcion-manual" class="formulario">
                    <input type="hidden" name="oferta_id" value="<?= (int) $ofertaActual['id'] ?>">
                    <div class="campo">
                        <label for="ins-est">Estudiante disponible</label>
                        <select id="ins-est" name="estudiante_id" required>
                            <option value="">Selecciona un estudiante...</option>
                            <?php foreach ($disponibles as $est): ?>
                                <option value="<?= (int) $est->id ?>">
                                    <?= s($est->codigo ? $est->codigo . ' — ' : '') ?><?= s($est->nombre) ?>
                                    <?= $est->semestre ? '(' . (int) $est->semestre . '.º)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn-prim">Inscribir estudiante</button>
                </form>
            </section>

            <section class="tarjeta">
                <h3>Importar desde CSV</h3>
                <p class="nota">Una fila por estudiante (primera columna: código o correo, con o sin cabecera).</p>
                <form id="form-inscripcion-csv" class="formulario" enctype="multipart/form-data">
                    <input type="hidden" name="oferta_id" value="<?= (int) $ofertaActual['id'] ?>">
                    <div class="campo">
                        <label for="csv-archivo">Archivo CSV (opcional si pegas lista)</label>
                        <input type="file" id="csv-archivo" name="archivo_csv" accept=".csv,text/csv,text/plain">
                    </div>
                    <div class="campo">
                        <label for="csv-texto">O pega códigos/correos aquí</label>
                        <textarea id="csv-texto" name="csv_texto" rows="4" placeholder="EST-001&#10;EST-002"></textarea>
                    </div>
                    <button type="submit" class="btn-sec">Importar inscripciones</button>
                </form>
                <div id="csv-resultado" class="nota mt-1"></div>
            </section>
        </div>

        <h3 class="subtitulo">Estudiantes inscritos (<?= count($inscritos) ?>)</h3>
        <div class="tabla-responsive">
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Estudiante</th>
                        <th>Semestre</th>
                        <th>Estado nota</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($inscritos)): ?>
                        <tr><td colspan="5">Todavía no hay estudiantes inscritos en esta oferta.</td></tr>
                    <?php else: ?>
                        <?php foreach ($inscritos as $i):
                            $estado = $i['nota_estado'] ?? 'sin_cargar';
                        ?>
                            <tr>
                                <td data-label="Código"><code><?= s($i['estudiante_codigo'] ?? '—') ?></code></td>
                                <td data-label="Estudiante"><?= s($i['estudiante_nombre']) ?></td>
                                <td data-label="Semestre"><?= $i['estudiante_semestre'] ? (int) $i['estudiante_semestre'] . '.º' : '—' ?></td>
                                <td data-label="Estado nota">
                                    <?= $i['valor'] !== null ? s($estado) . ' (' . (int) $i['valor'] . ')' : 'Sin nota' ?>
                                </td>
                                <td data-label="Acción">
                                    <?php if ($estado !== 'publicada'): ?>
                                        <button type="button" class="btn-link peligro js-retirar-inscripcion" data-id="<?= (int) $i['inscripcion_id'] ?>">Retirar</button>
                                    <?php else: ?>
                                        <span class="nota">Publicada</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php
$script = vite_script('src/js/admin-inscripciones.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
