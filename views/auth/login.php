<div class="auth-pagina login">
    <div class="auth-shell">
        <section class="auth-showcase" aria-label="Identidad institucional UNIOR">
            <div class="auth-showcase-inner">
                <div class="auth-logo-wrap">
                    <img src="/img/logo-unior-white.webp" alt="UNIOR — Universidad Privada de Oruro" class="auth-logo">
                </div>
                <span class="auth-carrera-badge">Facultad · <?= s(APP_CARRERA) ?></span>
                <h1 class="auth-titulo">Sistema Académico de Calificaciones</h1>
                <p class="auth-subtitulo">Plataforma institucional para el registro, publicación directa, rectificación y consulta oficial de calificaciones modulares.</p>

                <ul class="auth-pilares" aria-label="Módulos del sistema">
                    <li><strong>Docentes</strong><span>Carga y publicación directa</span></li>
                    <li><strong>Dirección</strong><span>Rectificación y auditoría</span></li>
                    <li><strong>Estudiantes</strong><span>Historial y boletas</span></li>
                </ul>

                <p class="auth-lema">«Gnoscere Iustitia in Disciplina»</p>
            </div>
        </section>

        <section class="auth-card-wrap">
            <div class="auth-card">
                <div class="auth-card-cab">
                    <h2>Iniciar Sesión</h2>
                    <p class="descripcion-pagina">Ingresa con tu correo institucional o código de estudiante.</p>
                </div>
                <?php include_once __DIR__ . '/../templates/alertas.php'; ?>

                <form action="/" method="POST" class="formulario" novalidate>
                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

                    <div class="campo">
                        <label for="identificador">Correo electrónico o código</label>
                        <input
                            type="text"
                            id="identificador"
                            name="identificador"
                            value="<?= s($identificador ?? '') ?>"
                            placeholder="ej. docente@demo.test o EST-001"
                            autocomplete="username">
                    </div>

                    <div class="campo">
                        <label for="password">Contraseña</label>
                        <div class="campo-pass">
                            <input
                                type="password"
                                id="password"
                                placeholder="Tu contraseña"
                                name="password"
                                autocomplete="current-password">
                            <button type="button" class="btn-ver-pass" aria-label="Ver contraseña" aria-pressed="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <input type="submit" class="boton" value="Iniciar Sesión">
                </form>

                <?php
                $claveDemo = defined('Database\Seeders\SeederUNIOR::PASSWORD_DEMO')
                    ? \Database\Seeders\SeederUNIOR::PASSWORD_DEMO
                    : 'unior2026';
                $usuariosDemo = [
                    ['rol' => 'Administrativo', 'clase' => 'rol-admin', 'nombre' => 'Coordinación Académica', 'identificador' => 'admin@demo.test'],
                    ['rol' => 'Docente (8.º)', 'clase' => 'rol-docente', 'nombre' => 'Marcelo Vargas', 'identificador' => 'marcelo.vargas@demo.test'],
                    ['rol' => 'Docente (8.º)', 'clase' => 'rol-docente', 'nombre' => 'Patricia Colque', 'identificador' => 'patricia.colque@demo.test'],
                    ['rol' => 'Estudiante (8.º)', 'clase' => 'rol-est', 'nombre' => 'Diego Mamani', 'identificador' => 'EST-001'],
                    ['rol' => 'Estudiante (8.º)', 'clase' => 'rol-est', 'nombre' => 'Andrea Poma', 'identificador' => 'EST-003'],
                    ['rol' => 'Estudiante (8.º)', 'clase' => 'rol-est', 'nombre' => 'Pilar Saavedra', 'identificador' => 'EST-006'],
                ];
                ?>
                <div class="demo-acceso" aria-label="Autocompletar usuarios de prueba">
                    <div class="demo-acceso-cab">
                        <span>Acceso rápido (demo)</span>
                        <label class="demo-auto-check">
                            <input type="checkbox" id="demo-auto-submit">
                            <span>Entrar al elegir</span>
                        </label>
                    </div>
                    <div class="demo-usuarios-grid">
                        <?php foreach ($usuariosDemo as $uDemo): ?>
                            <button
                                type="button"
                                class="demo-usuario-btn <?= s($uDemo['clase']) ?>"
                                data-demo-user="<?= s($uDemo['identificador']) ?>"
                                data-demo-pass="<?= s($claveDemo) ?>">
                                <span class="demo-rol"><?= s($uDemo['rol']) ?></span>
                                <strong><?= s($uDemo['nombre']) ?></strong>
                                <small><?= s($uDemo['identificador']) ?></small>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <p class="demo-clave-nota">Contraseña demo: <code><?= s($claveDemo) ?></code></p>
                </div>

                <p class="nota-acceso">Las cuentas son administradas por Dirección de Carrera. Si olvidaste tu contraseña, solicita el restablecimiento en Administración.</p>
            </div>
        </section>
    </div>
</div>
<?php $script = vite_script('src/js/app.js'); ?>
