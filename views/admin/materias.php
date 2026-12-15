<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<div class="contenedor">
    <div class="tarjeta">
        <h3 id="titulo-form-materia">Nueva materia</h3>
        <form id="form-materia" class="formulario">
            <input type="hidden" id="m-id" name="id" value="">
            <div class="materia-form-grid">
                <div class="campo">
                    <label for="m-nombre">Nombre de la materia</label>
                    <input type="text" id="m-nombre" name="nombre" placeholder="Ej. INGENIERÍA DE SOFTWARE" required>
                </div>
                <div class="campo">
                    <label for="m-semestre">Semestre</label>
                    <select id="m-semestre" name="semestre" required>
                        <?php for ($s = 1; $s <= 9; $s++): ?>
                            <option value="<?= $s ?>"><?= $s ?>.º Semestre</option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <div class="campo">
                <label>Color identificativo</label>
                <div class="color-selector">
                    <div class="color-swatches">
                        <?php foreach ($coloresSugeridos as $idx => $hex): ?>
                            <button type="button" class="color-swatch <?= $idx === 0 ? 'activo' : '' ?>" data-color="<?= s($hex) ?>" aria-label="Color <?= s($hex) ?>"></button>
                        <?php endforeach; ?>
                    </div>
                    <input type="color" id="m-color" name="color" value="#9e0b0f">
                </div>
            </div>
            <div class="acciones-tarjeta">
                <button type="submit" class="btn-prim" id="btn-guardar-materia">Guardar materia</button>
                <button type="button" class="btn-sec" id="btn-cancelar-materia" hidden>Cancelar edición</button>
            </div>
        </form>
    </div>

    <div class="tabla-responsive">
        <table class="tabla-datos">
            <thead>
                <tr>
                    <th>Semestre</th>
                    <th>Materia</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($materias)): ?>
                    <tr><td colspan="3">No hay materias registradas.</td></tr>
                <?php else: ?>
                    <?php foreach ($materias as $m): ?>
                        <tr>
                            <td data-label="Semestre"><?= (int) $m->semestre ?>.º Semestre</td>
                            <td data-label="Materia">
                                <span class="materia-tag" data-color="<?= s($m->color) ?>">
                                    <i class="materia-dot" aria-hidden="true"></i>
                                    <span><?= s($m->nombre) ?></span>
                                </span>
                            </td>
                            <td data-label="Acciones" class="celda-acciones">
                                <button
                                    type="button"
                                    class="btn-link js-editar-materia"
                                    data-id="<?= (int) $m->id ?>"
                                    data-nombre="<?= s($m->nombre) ?>"
                                    data-semestre="<?= (int) $m->semestre ?>"
                                    data-color="<?= s($m->color) ?>">
                                    Editar
                                </button>
                                <button
                                    type="button"
                                    class="btn-link peligro js-eliminar-materia"
                                    data-id="<?= (int) $m->id ?>"
                                    data-nombre="<?= s($m->nombre) ?>">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$script = vite_script('src/js/admin-materias.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
