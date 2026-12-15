<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<div class="contenedor">
    <div class="panel-filtros barra-herramientas">
        <form method="GET" action="/admin/usuarios" class="filtros-linea">
            <div class="campo-inline">
                <label for="f-rol">Rol</label>
                <select id="f-rol" name="rol">
                    <option value="">Todos</option>
                    <option value="estudiante" <?= $rolFiltro === 'estudiante' ? 'selected' : '' ?>>Estudiantes</option>
                    <option value="docente" <?= $rolFiltro === 'docente' ? 'selected' : '' ?>>Docentes</option>
                    <option value="administrativo" <?= $rolFiltro === 'administrativo' ? 'selected' : '' ?>>Administrativos</option>
                </select>
            </div>
            <div class="campo-inline">
                <label for="f-q">Buscar</label>
                <input type="search" id="f-q" name="q" value="<?= s($busqueda) ?>" placeholder="Nombre, correo o código">
            </div>
            <button type="submit" class="btn-sec">Filtrar</button>
        </form>
        <button type="button" id="btn-nuevo-usuario" class="btn-prim">+ Nuevo usuario</button>
    </div>

    <div class="tabla-responsive">
        <table class="tabla-datos">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Código</th>
                    <th>Correo</th>
                    <th>Sem.</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($usuarios)): ?>
                    <tr><td colspan="7">No se encontraron usuarios.</td></tr>
                <?php else: ?>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td data-label="Usuario">
                                <div class="celda-usuario">
                                    <?= avatarUsuarioHtml((int) $u->id, $u->nombre, $u->foto, 'avatar-mini') ?>
                                    <div>
                                        <strong><?= s($u->nombre) ?></strong>
                                        <?php if ((int) $u->debe_cambiar_password === 1): ?>
                                            <small class="nota d-block">Cambio de clave pendiente</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Rol"><?= s(ucfirst($u->rol)) ?></td>
                            <td data-label="Código"><?= $u->codigo ? '<code>' . s($u->codigo) . '</code>' : '—' ?></td>
                            <td data-label="Correo"><?= s($u->email ?? '—') ?></td>
                            <td data-label="Sem."><?= $u->semestre ? (int) $u->semestre . '.º' : '—' ?></td>
                            <td data-label="Estado">
                                <span class="est <?= (int) $u->activo === 1 ? 'est-aprobada' : 'est-devuelta' ?>">
                                    <?= (int) $u->activo === 1 ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td data-label="Acciones" class="celda-acciones">
                                <button
                                    type="button"
                                    class="btn-link js-editar-usuario"
                                    data-id="<?= (int) $u->id ?>"
                                    data-nombre="<?= s($u->nombre) ?>"
                                    data-email="<?= s($u->email ?? '') ?>"
                                    data-codigo="<?= s($u->codigo ?? '') ?>"
                                    data-rol="<?= s($u->rol) ?>"
                                    data-semestre="<?= s($u->semestre ?? '') ?>"
                                    data-activo="<?= (int) $u->activo ?>">
                                    Editar
                                </button>
                                <button
                                    type="button"
                                    class="btn-link js-reset-pass"
                                    data-id="<?= (int) $u->id ?>"
                                    data-nombre="<?= s($u->nombre) ?>">
                                    Restablecer clave
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<dialog id="dlg-usuario" class="modal-dialogo">
    <form id="form-usuario" class="formulario">
        <div class="modal-cab">
            <h4 id="dlg-usuario-titulo">Nuevo usuario</h4>
            <button type="button" class="btn-link" data-act="cerrar">Cerrar</button>
        </div>
        <input type="hidden" id="u-id" name="id" value="">
        <div class="campo">
            <label for="u-nombre">Nombre completo</label>
            <input type="text" id="u-nombre" name="nombre" required>
        </div>
        <div class="campo">
            <label for="u-rol">Rol</label>
            <select id="u-rol" name="rol" required>
                <option value="estudiante">Estudiante</option>
                <option value="docente">Docente</option>
                <option value="administrativo">Administrativo</option>
            </select>
        </div>
        <div class="campo">
            <label for="u-codigo">Código (ej. EST-001)</label>
            <input type="text" id="u-codigo" name="codigo" placeholder="Opcional para docentes/admin">
        </div>
        <div class="campo">
            <label for="u-email">Correo electrónico</label>
            <input type="email" id="u-email" name="email" placeholder="usuario@demo.test">
        </div>
        <div class="campo" id="grupo-semestre">
            <label for="u-semestre">Semestre (solo estudiante)</label>
            <select id="u-semestre" name="semestre">
                <option value="">Sin especificar</option>
                <?php for ($s = 1; $s <= 9; $s++): ?>
                    <option value="<?= $s ?>"><?= $s ?>.º Semestre</option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="campo" id="grupo-activo" hidden>
            <label for="u-activo">Estado de cuenta</label>
            <select id="u-activo" name="activo">
                <option value="1">Activa</option>
                <option value="0">Inactiva (sin acceso)</option>
            </select>
        </div>
        <div class="campo" id="grupo-password">
            <label for="u-password">Contraseña provisional (mín. 6 caracteres)</label>
            <input type="password" id="u-password" name="password">
        </div>
        <div class="modal-pie">
            <button type="button" class="btn-sec" data-act="cerrar">Cancelar</button>
            <button type="submit" class="btn-prim">Guardar</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-reset-pass" class="modal-dialogo">
    <form id="form-reset-pass" class="formulario">
        <div class="modal-cab">
            <h4>Restablecer contraseña</h4>
            <button type="button" class="btn-link" data-act="cerrar">Cerrar</button>
        </div>
        <input type="hidden" id="rp-id" name="id">
        <p class="nota">Usuario: <strong id="rp-nombre"></strong>. Al iniciar sesión deberá cambiar esta contraseña.</p>
        <div class="campo">
            <label for="rp-password">Nueva contraseña provisional</label>
            <input type="password" id="rp-password" name="password" minlength="6" required>
        </div>
        <div class="modal-pie">
            <button type="button" class="btn-sec" data-act="cerrar">Cancelar</button>
            <button type="submit" class="btn-prim">Restablecer</button>
        </div>
    </form>
</dialog>

<?php
$script = vite_script('src/js/admin-usuarios.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
