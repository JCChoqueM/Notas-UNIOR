<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<div class="contenedor-sm">
    <?php include_once __DIR__ . '/../templates/alertas.php'; ?>

    <a href="/cambiar-password" class="enlace">Cambiar contraseña →</a>

    <div class="card-form">
        <div class="perfil-cabecera">
            <?= avatarUsuarioHtml((int) $usuario->id, $usuario->nombre, $usuario->foto, 'avatar-perfil') ?>
            <div>
                <h3><?= s($usuario->nombre) ?></h3>
                <p class="nota">
                    Rol: <strong><?= s(ucfirst($usuario->rol)) ?></strong>
                    <?php if ($usuario->codigo): ?> · Código: <strong><?= s($usuario->codigo) ?></strong><?php endif; ?>
                    <?php if ($usuario->semestre): ?> · Semestre: <strong><?= (int) $usuario->semestre ?>.º</strong><?php endif; ?>
                </p>
            </div>
        </div>

        <form class="formulario" method="POST" action="/perfil" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

            <div class="campo">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" value="<?= s($usuario->nombre) ?>" required>
            </div>

            <div class="campo">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" value="<?= s($usuario->email ?? '') ?>" placeholder="nombre@unior.edu.bo">
            </div>

            <div class="campo">
                <label for="foto">Fotografía de perfil (JPG, PNG o WebP, máx. 2 MB)</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
            </div>

            <input type="submit" class="boton" value="Guardar Cambios">
        </form>
    </div>
</div>
<?php include_once __DIR__ . '/../templates/footer-panel.php'; ?>
