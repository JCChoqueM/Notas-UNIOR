<?php

namespace Controllers;

use Model\Inscripcion;
use Model\Modulo;
use Model\Nota;
use Model\Oferta;
use Model\SolicitudRectificacion;
use MVC\Router;

class DocenteController
{
    public static function index(Router $router)
    {
        isDocente();
        $yo = (int) $_SESSION['id'];
        $moduloId = (int) ($_GET['modulo'] ?? 0);

        $ofertas = Oferta::listarDetalladas($moduloId > 0 ? $moduloId : null, $yo);
        $modulos = Modulo::todosOrdenados();

        $router->render('docente/index', [
            'titulo' => 'Mis Materias',
            'ofertas' => $ofertas,
            'modulos' => $modulos,
            'filtroModulo' => $moduloId,
        ]);
    }

    public static function oferta(Router $router)
    {
        isDocente();
        $yo = (int) $_SESSION['id'];
        $ofertaId = (int) ($_GET['id'] ?? 0);
        $oferta = $ofertaId > 0 ? Oferta::detallePorId($ofertaId) : null;

        if (!$oferta || (int) ($oferta['docente_id'] ?? 0) !== $yo) {
            header('Location: /docente');
            exit;
        }

        $inscritos = Inscripcion::deOferta($ofertaId);
        $edicion = Oferta::estadoEdicionDocente($oferta['entregada_en'] ?? null);
        $solicitudesPendientes = SolicitudRectificacion::pendientesPorOferta($ofertaId);
        $solicitudesOferta = SolicitudRectificacion::porOferta($ofertaId);

        $router->render('docente/oferta', [
            'titulo' => $oferta['materia_nombre'],
            'oferta' => $oferta,
            'inscritos' => $inscritos,
            'edicion' => $edicion,
            'solicitudesPendientes' => $solicitudesPendientes,
            'solicitudesOferta' => $solicitudesOferta,
        ]);
    }

    public static function guardarNota()
    {
        isDocente(true);
        verificarCsrf(true);

        $yo = (int) $_SESSION['id'];
        $inscripcionId = (int) ($_POST['inscripcion_id'] ?? 0);
        $p1 = $_POST['parcial_1'] ?? '';
        $p2 = $_POST['parcial_2'] ?? '';
        $ef = $_POST['examen_final'] ?? '';

        $res = Nota::guardarBorrador($inscripcionId, $p1, $p2, $ef, $yo);
        responderJson(
            ['tipo' => $res['ok'] ? 'exito' : 'error', 'mensaje' => $res['mensaje'], 'nota' => $res['nota'] ?? null],
            $res['codigo']
        );
    }

    public static function guardarLote()
    {
        isDocente(true);
        verificarCsrf(true);

        $yo = (int) $_SESSION['id'];
        $ofertaId = (int) ($_POST['oferta_id'] ?? 0);
        $oferta = $ofertaId > 0 ? Oferta::find($ofertaId) : null;
        if (!$oferta || (int) ($oferta->docente_id ?? 0) !== $yo) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No tienes permiso sobre esta oferta.'], 403);
        }

        $notasRaw = $_POST['notas'] ?? [];
        if (!is_array($notasRaw) || empty($notasRaw)) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No se recibieron calificaciones para guardar.'], 400);
        }

        $guardadas = 0;
        $errores = [];
        foreach ($notasRaw as $insId => $componentes) {
            if (!is_array($componentes)) {
                continue;
            }
            $p1 = trim((string) ($componentes['parcial_1'] ?? ''));
            $p2 = trim((string) ($componentes['parcial_2'] ?? ''));
            $ef = trim((string) ($componentes['examen_final'] ?? ''));

            if ($p1 === '' && $p2 === '' && $ef === '') {
                continue;
            }
            $res = Nota::guardarBorrador((int) $insId, $p1, $p2, $ef, $yo);
            if ($res['ok']) {
                $guardadas++;
            } else {
                $errores[] = $res['mensaje'];
            }
        }

        if (!empty($errores) && $guardadas === 0) {
            responderJson(['tipo' => 'error', 'mensaje' => $errores[0]], 400);
        }

        $mensaje = $guardadas . ' calificación(es) guardada(s).';
        if (!empty($errores)) {
            $mensaje .= ' Algunas filas tuvieron error: ' . $errores[0];
        }
        responderJson(['tipo' => empty($errores) ? 'exito' : 'error', 'mensaje' => $mensaje, 'guardadas' => $guardadas]);
    }

    /** Publica notas cargadas (1/3, 2/3 o 3/3) para que el estudiante vea su avance desde el primer parcial. */
    public static function publicarParciales()
    {
        isDocente(true);
        verificarCsrf(true);

        $yo = (int) $_SESSION['id'];
        $ofertaId = (int) ($_POST['oferta_id'] ?? 0);
        $oferta = $ofertaId > 0 ? Oferta::find($ofertaId) : null;
        if (!$oferta) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Oferta no encontrada.'], 404);
        }
        if ((int) ($oferta->docente_id ?? 0) !== $yo) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No tienes permiso sobre esta oferta.'], 403);
        }

        $actualizadas = 0;
        $notasRaw = $_POST['notas'] ?? null;
        if (is_array($notasRaw) && !empty($notasRaw)) {
            foreach ($notasRaw as $insId => $componentes) {
                if (!is_array($componentes)) {
                    continue;
                }
                $p1 = trim((string) ($componentes['parcial_1'] ?? ''));
                $p2 = trim((string) ($componentes['parcial_2'] ?? ''));
                $ef = trim((string) ($componentes['examen_final'] ?? ''));
                if ($p1 === '' && $p2 === '' && $ef === '') {
                    continue;
                }
                $resGuardar = Nota::guardarBorrador((int) $insId, $p1, $p2, $ef, $yo);
                if (!$resGuardar['ok'] && $resGuardar['codigo'] !== 409) {
                    responderJson(['tipo' => 'error', 'mensaje' => $resGuardar['mensaje']], $resGuardar['codigo']);
                }
                if ($resGuardar['ok']) {
                    $actualizadas++;
                }
            }
        }

        $res = Nota::publicarParcialesPorDocente($ofertaId, $yo);
        if (!$res['ok'] && $res['codigo'] === 400 && $actualizadas > 0) {
            responderJson([
                'tipo' => 'exito',
                'mensaje' => "{$actualizadas} calificación(es) parcial(es) actualizada(s) y visible(s) para los estudiantes.",
                'cantidad' => $actualizadas,
            ]);
        }

        responderJson(
            [
                'tipo' => $res['ok'] ? 'exito' : 'error',
                'mensaje' => $res['mensaje'],
                'cantidad' => $res['cantidad'] ?? 0,
            ],
            $res['codigo']
        );
    }

    public static function publicar()
    {
        isDocente(true);
        verificarCsrf(true);

        $yo = (int) $_SESSION['id'];
        $ofertaId = (int) ($_POST['oferta_id'] ?? 0);
        $oferta = $ofertaId > 0 ? Oferta::find($ofertaId) : null;
        if (!$oferta) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Oferta no encontrada.'], 404);
        }
        if ((int) ($oferta->docente_id ?? 0) !== $yo) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No tienes permiso sobre esta oferta.'], 403);
        }

        // Si el docente envió cambios en la tabla junto con la entrega de acta, guardarlos primero
        // Las filas cuyos 3 cuadros estén vacíos se marcan como abandono (nota 0)
        $abandonoIds = [];
        $notasRaw = $_POST['notas'] ?? null;
        if (is_array($notasRaw) && !empty($notasRaw)) {
            foreach ($notasRaw as $insId => $componentes) {
                if (!is_array($componentes)) {
                    continue;
                }
                $p1 = trim((string) ($componentes['parcial_1'] ?? ''));
                $p2 = trim((string) ($componentes['parcial_2'] ?? ''));
                $ef = trim((string) ($componentes['examen_final'] ?? ''));
                if ($p1 === '' && $p2 === '' && $ef === '') {
                    $abandonoIds[] = (int) $insId;
                    continue;
                }
                $resGuardar = Nota::guardarBorrador((int) $insId, $p1, $p2, $ef, $yo);
                if (!$resGuardar['ok'] && $resGuardar['codigo'] !== 409) {
                    responderJson(['tipo' => 'error', 'mensaje' => $resGuardar['mensaje']], $resGuardar['codigo']);
                }
            }
        }

        $res = Nota::publicarPorDocente($ofertaId, $yo, $abandonoIds);
        responderJson(
            [
                'tipo' => $res['ok'] ? 'exito' : 'error',
                'mensaje' => $res['mensaje'],
                'cantidad' => $res['cantidad'] ?? 0,
                'abandonos' => $res['abandonos'] ?? 0,
            ],
            $res['codigo']
        );
    }

    public static function solicitarRectificacion()
    {
        isDocente(true);
        verificarCsrf(true);

        $yo = (int) $_SESSION['id'];
        $notaId = (int) ($_POST['nota_id'] ?? 0);
        $p1 = $_POST['parcial_1'] ?? '';
        $p2 = $_POST['parcial_2'] ?? '';
        $ef = $_POST['examen_final'] ?? '';
        $motivo = (string) ($_POST['motivo'] ?? '');

        $res = SolicitudRectificacion::crearSolicitud($notaId, $yo, $p1, $p2, $ef, $motivo);
        responderJson(
            [
                'tipo' => $res['ok'] ? 'exito' : 'error',
                'mensaje' => $res['mensaje'],
                'solicitud_id' => $res['solicitud_id'] ?? null,
            ],
            $res['codigo']
        );
    }

    public static function enviarAValidacion()
    {
        self::publicar();
    }
}
