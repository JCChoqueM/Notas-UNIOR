<?php include_once __DIR__ . '/../templates/header-panel.php'; ?>
<div class="contenedor">
    <div class="panel-filtros">
        <form method="GET" action="/docente" class="filtros-linea">
            <div class="campo-inline">
                <label for="f-modulo">Módulo</label>
                <select id="f-modulo" name="modulo">
                    <option value="0">Todos los módulos</option>
                    <?php foreach ($modulos as $mod): ?>
                        <option value="<?= (int) $mod->id ?>" <?= $filtroModulo === (int) $mod->id ? 'selected' : '' ?>>
                            <?= s($mod->gestion) ?> · Módulo <?= (int) $mod->numero ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-prim">Filtrar</button>
        </form>
    </div>

    <?php if (empty($ofertas)): ?>
        <div class="estado-vacio">
            <h4>No tienes materias asignadas</h4>
            <p>Cuando Dirección de Carrera te asigne una oferta académica, aparecerá aquí para el registro de notas.</p>
        </div>
    <?php else: ?>
        <div class="ofertas-grid">
            <?php foreach ($ofertas as $o):
                $inscritos = (int) $o['total_inscritos'];
                $borrador = (int) $o['total_borrador'];
                $observada = (int) $o['total_observada'];
                $publicada = (int) $o['total_publicada'];
                $edicion = \Model\Oferta::estadoEdicionDocente($o['entregada_en'] ?? null);
            ?>
                <article class="tarjeta oferta-card">
                    <header>
                        <div>
                            <span class="materia-tag" data-color="<?= s($o['materia_color']) ?>">
                                <i class="materia-dot" aria-hidden="true"></i>
                                <span><?= s($o['materia_nombre']) ?></span>
                            </span>
                            <p class="meta">
                                <span><?= s($o['gestion']) ?> · Módulo <?= (int) $o['modulo_numero'] ?></span>
                                <span><?= (int) $o['semestre'] ?>.º Semestre</span>
                                <span><?= s($o['turno']) ?> <?= s(substr($o['hora_inicio'], 0, 5)) ?>–<?= s(substr($o['hora_fin'], 0, 5)) ?></span>
                                <span>Aula: <?= s($o['aula']) ?></span>
                            </p>
                        </div>
                    </header>
                    <div class="estado-resumen-chips">
                        <span class="chip">Inscritos: <?= $inscritos ?></span>
                        <?php if ($edicion['entregada'] && !$edicion['puede_editar']): ?>
                            <span class="est est-aprobada">Acta cerrada (solicitud a Coordinación)</span>
                        <?php elseif ($edicion['entregada'] && $edicion['puede_editar']): ?>
                            <span class="est est-aprobada">Acta entregada (<?= (int) $edicion['dias_restantes'] ?>d para editar)</span>
                        <?php elseif ($publicada > 0): ?>
                            <span class="est est-hecha">Parciales publicados: <?= $publicada ?>/<?= $inscritos ?></span>
                        <?php endif; ?>
                        <?php if ($borrador > 0): ?><span class="est est-pendiente">Borrador (sin publicar): <?= $borrador ?></span><?php endif; ?>
                        <?php if ($observada > 0): ?><span class="est est-devuelta">Observadas: <?= $observada ?></span><?php endif; ?>
                        <?php if ($publicada === 0 && $borrador === 0 && $observada === 0): ?>
                            <span class="est est-pendiente">Sin notas cargadas</span>
                        <?php endif; ?>
                    </div>
                    <footer>
                        <div class="footer-izq">
                            <span class="fecha-chip">Cierre: <?= s($o['fecha_cierre']) ?></span>
                        </div>
                        <div class="footer-der">
                            <a href="/docente/oferta?id=<?= (int) $o['id'] ?>" class="btn-prim">
                                <?= ($edicion['entregada'] && !$edicion['puede_editar']) ? 'Ver acta / solicitar cambio' : 'Cargar / publicar notas' ?>
                            </a>
                        </div>
                    </footer>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php
$script = vite_script('src/js/notas-ui.js');
include_once __DIR__ . '/../templates/footer-panel.php';
?>
