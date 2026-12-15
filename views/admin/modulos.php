<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<div class="contenedor">
    <div class="dos-columnas-admin">
        <section class="tarjeta">
            <h3>Módulos académicos</h3>
            <form id="form-modulo" class="formulario">
                <div class="grid-2">
                    <div class="campo">
                        <label for="mod-gestion">Gestión</label>
                        <input type="text" id="mod-gestion" name="gestion" value="II/2026" required>
                    </div>
                    <div class="campo">
                        <label for="mod-numero">Módulo N.º</label>
                        <input type="number" id="mod-numero" name="numero" min="1" max="12" value="1" required>
                    </div>
                    <div class="campo">
                        <label for="mod-inicio">Fecha inicio</label>
                        <input type="date" id="mod-inicio" name="fecha_inicio" required>
                    </div>
                    <div class="campo">
                        <label for="mod-fin">Fecha fin</label>
                        <input type="date" id="mod-fin" name="fecha_fin" required>
                    </div>
                </div>
                <button type="submit" class="btn-prim">Crear módulo</button>
            </form>

            <ul class="lista-simple">
                <?php foreach ($modulos as $mod): ?>
                    <li>
                        <span>
                            <strong><?= s($mod->gestion) ?> · Módulo <?= (int) $mod->numero ?></strong>
                            <small class="nota d-block"><?= s($mod->fecha_inicio) ?> al <?= s($mod->fecha_fin) ?></small>
                        </span>
                        <button type="button" class="btn-link peligro js-eliminar-modulo" data-id="<?= (int) $mod->id ?>">Eliminar</button>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="tarjeta">
            <h3 id="titulo-form-oferta">Nueva oferta de materia</h3>
            <form id="form-oferta" class="formulario">
                <input type="hidden" id="of-id" name="id" value="">
                <div class="grid-2">
                    <div class="campo">
                        <label for="of-modulo">Módulo</label>
                        <select id="of-modulo" name="modulo_id" required>
                            <?php foreach ($modulos as $mod): ?>
                                <option value="<?= (int) $mod->id ?>"><?= s($mod->gestion) ?> · Módulo <?= (int) $mod->numero ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="of-materia">Materia</label>
                        <select id="of-materia" name="materia_id" required>
                            <?php foreach ($materias as $m): ?>
                                <option value="<?= (int) $m->id ?>"><?= (int) $m->semestre ?>.º · <?= s($m->nombre) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="of-docente">Docente (opcional)</label>
                        <select id="of-docente" name="docente_id">
                            <option value="">Sin docente asignado</option>
                            <?php foreach ($docentes as $d): ?>
                                <option value="<?= (int) $d->id ?>"><?= s($d->nombre) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="of-turno">Turno</label>
                        <select id="of-turno" name="turno" required>
                            <?php foreach (TURNOS_VALIDOS as $t): ?>
                                <option value="<?= s($t) ?>"><?= s($t) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="of-hi">Hora inicio</label>
                        <input type="time" id="of-hi" name="hora_inicio" value="19:00" required>
                    </div>
                    <div class="campo">
                        <label for="of-hf">Hora fin</label>
                        <input type="time" id="of-hf" name="hora_fin" value="20:30" required>
                    </div>
                    <div class="campo">
                        <label for="of-aula">Aula</label>
                        <input type="text" id="of-aula" name="aula" placeholder="Ej. 603J" required>
                    </div>
                    <div class="campo">
                        <label for="of-cierre">Fecha cierre</label>
                        <input type="date" id="of-cierre" name="fecha_cierre" required>
                    </div>
                </div>
                <div class="acciones-tarjeta">
                    <button type="submit" class="btn-prim">Guardar oferta</button>
                    <button type="button" class="btn-sec" id="btn-cancelar-oferta" hidden>Cancelar</button>
                </div>
            </form>
        </section>
    </div>

    <div class="panel-filtros">
        <form method="GET" action="/admin/modulos" class="filtros-linea">
            <div class="campo-inline">
                <label for="f-mod-oferta">Filtrar ofertas por módulo</label>
                <select id="f-mod-oferta" name="modulo">
                    <option value="0">Todos</option>
                    <?php foreach ($modulos as $mod): ?>
                        <option value="<?= (int) $mod->id ?>" <?= $filtroModulo === (int) $mod->id ? 'selected' : '' ?>>
                            <?= s($mod->gestion) ?> · Módulo <?= (int) $mod->numero ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-sec">Filtrar</button>
        </form>
    </div>

    <div class="tabla-responsive">
        <table class="tabla-datos">
            <thead>
                <tr>
                    <th>Módulo</th>
                    <th>Materia</th>
                    <th>Docente</th>
                    <th>Horario</th>
                    <th>Aula</th>
                    <th>Inscritos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($ofertas)): ?>
                    <tr><td colspan="7">No hay ofertas registradas.</td></tr>
                <?php else: ?>
                    <?php foreach ($ofertas as $o): ?>
                        <tr>
                            <td data-label="Módulo"><?= s($o['gestion']) ?> · Mód. <?= (int) $o['modulo_numero'] ?></td>
                            <td data-label="Materia">
                                <span class="materia-tag" data-color="<?= s($o['materia_color']) ?>">
                                    <i class="materia-dot" aria-hidden="true"></i>
                                    <span><?= (int) $o['semestre'] ?>.º · <?= s($o['materia_nombre']) ?></span>
                                </span>
                            </td>
                            <td data-label="Docente"><?= s($o['docente_nombre'] ?? 'Sin asignar') ?></td>
                            <td data-label="Horario"><?= s($o['turno']) ?> <?= s(substr($o['hora_inicio'], 0, 5)) ?>–<?= s(substr($o['hora_fin'], 0, 5)) ?></td>
                            <td data-label="Aula"><?= s($o['aula']) ?></td>
                            <td data-label="Inscritos">
                                <a href="/admin/inscripciones?oferta=<?= (int) $o['id'] ?>" class="btn-link">
                                    <?= (int) $o['total_inscritos'] ?> inscritos
                                </a>
                            </td>
                            <td data-label="Acciones" class="celda-acciones">
                                <button
                                    type="button"
                                    class="btn-link js-editar-oferta"
                                    data-id="<?= (int) $o['id'] ?>"
                                    data-materia="<?= (int) $o['materia_id'] ?>"
                                    data-modulo="<?= (int) $o['modulo_id'] ?>"
                                    data-docente="<?= s($o['docente_id'] ?? '') ?>"
                                    data-turno="<?= s($o['turno']) ?>"
                                    data-hi="<?= s(substr($o['hora_inicio'], 0, 5)) ?>"
                                    data-hf="<?= s(substr($o['hora_fin'], 0, 5)) ?>"
                                    data-aula="<?= s($o['aula']) ?>"
                                    data-cierre="<?= s($o['fecha_cierre']) ?>">
                                    Editar
                                </button>
                                <button type="button" class="btn-link peligro js-eliminar-oferta" data-id="<?= (int) $o['id'] ?>">Eliminar</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$script = vite_script('src/js/admin-modulos.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
