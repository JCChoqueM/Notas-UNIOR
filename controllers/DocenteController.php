<?php

namespace Controllers;

use Model\Inscripcion;
use Model\Modulo;
use Model\Nota;
use Model\Oferta;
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

        $router->render('docente/oferta', [
            'titulo' => $oferta['materia_nombre'],
            'oferta' => $oferta,
            'inscritos' => $inscritos,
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
            if ($p1 === '' || $p2 === '' || $ef === '') {
                $errores[] = 'Completa los tres componentes (1.er parcial, 2.do parcial y examen final) en cada fila editada.';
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

    public static function enviarAValidacion()
    {
        isDocente(true);
        verificarCsrf(true);

        $yo = (int) $_SESSION['id'];
        $ofertaId = (int) ($_POST['oferta_id'] ?? 0);

        $res = Nota::enviarAValidacion($ofertaId, $yo);
        responderJson(
            ['tipo' => $res['ok'] ? 'exito' : 'error', 'mensaje' => $res['mensaje'], 'cantidad' => $res['cantidad'] ?? 0],
            $res['codigo']
        );
    }
}
