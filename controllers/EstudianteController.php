<?php

namespace Controllers;

use Model\Inscripcion;
use Model\Modulo;
use Model\Nota;
use Model\Usuario;
use MVC\Router;

class EstudianteController
{
    public static function index(Router $router)
    {
        isEstudiante();

        $yo = (int) $_SESSION['id'];
        $estudiante = Usuario::find($yo);

        // Registra la primera consulta de notas publicadas
        Nota::marcarPrimeraVistaEstudiante($yo);

        $inscripcionId = isset($_GET['inscripcion']) ? (int) $_GET['inscripcion'] : 0;
        $materiaSeleccionada = null;
        if ($inscripcionId > 0) {
            $materiaSeleccionada = Inscripcion::deEstudiantePorId($yo, $inscripcionId);
            if (!$materiaSeleccionada) {
                header('Location: /mis-calificaciones');
                exit;
            }
            $gestion = '';
            $moduloId = 0;
            $publicadas = Nota::publicadasDeEstudiante($yo, null, null, $inscripcionId);
            $enCurso = Nota::materiasEnCursoEstudiante($yo, null, null, $inscripcionId);
        } else {
            $gestion = isset($_GET['gestion']) && is_string($_GET['gestion']) ? trim($_GET['gestion']) : '';
            $moduloId = isset($_GET['modulo']) ? (int) $_GET['modulo'] : 0;
            $publicadas = Nota::publicadasDeEstudiante($yo, $gestion !== '' ? $gestion : null, $moduloId > 0 ? $moduloId : null);
            $enCurso = Nota::materiasEnCursoEstudiante($yo, $gestion !== '' ? $gestion : null, $moduloId > 0 ? $moduloId : null);
        }

        $modulos = Modulo::todosOrdenados();
        $gestiones = Modulo::gestionesDisponibles();

        $totalPub = count($publicadas);
        $totalEnCurso = count($enCurso);
        $totalMaterias = $totalPub + $totalEnCurso;
        $parcialesPub = 0;
        $finalizadas = 0;
        $aprobadas = 0;
        $reprobadas = 0;
        $suma = 0;
        foreach ($publicadas as $n) {
            if ($n['valor'] !== null) {
                $v = (int) $n['valor'];
                $finalizadas++;
                $suma += $v;
                if ($v >= NOTA_APROBACION) {
                    $aprobadas++;
                } else {
                    $reprobadas++;
                }
            } else {
                $parcialesPub++;
            }
        }
        $sinDocente = 0;
        foreach ($enCurso as $c) {
            if (empty($c['docente_id'])) {
                $sinDocente++;
            }
        }
        $promedio = $finalizadas > 0 ? round($suma / $finalizadas, 1) : null;

        $router->render('estudiante/index', [
            'titulo' => $materiaSeleccionada ? $materiaSeleccionada['materia_nombre'] : 'Mis Calificaciones',
            'estudiante' => $estudiante,
            'publicadas' => $publicadas,
            'enCurso' => $enCurso,
            'modulos' => $modulos,
            'gestiones' => $gestiones,
            'filtroGestion' => $gestion,
            'filtroModulo' => $moduloId,
            'inscripcionSeleccionadaId' => $inscripcionId,
            'materiaSeleccionada' => $materiaSeleccionada,
            'resumen' => [
                'publicadas' => $totalPub,
                'en_curso' => $totalEnCurso,
                'total_materias' => $totalMaterias,
                'parciales' => $parcialesPub,
                'finalizadas' => $finalizadas,
                'aprobadas' => $aprobadas,
                'reprobadas' => $reprobadas,
                'sin_docente' => $sinDocente,
                'promedio' => $promedio,
            ],
        ]);
    }

    public static function imprimir(Router $router)
    {
        isEstudiante();

        $yo = (int) $_SESSION['id'];
        $estudiante = Usuario::find($yo);
        Nota::marcarPrimeraVistaEstudiante($yo);

        $inscripcionId = isset($_GET['inscripcion']) ? (int) $_GET['inscripcion'] : 0;
        if ($inscripcionId > 0 && !Inscripcion::deEstudiantePorId($yo, $inscripcionId)) {
            $inscripcionId = 0;
        }
        $gestion = $inscripcionId > 0 ? '' : (isset($_GET['gestion']) && is_string($_GET['gestion']) ? trim($_GET['gestion']) : '');
        $moduloId = $inscripcionId > 0 ? 0 : (isset($_GET['modulo']) ? (int) $_GET['modulo'] : 0);
        $publicadas = Nota::publicadasDeEstudiante(
            $yo,
            $gestion !== '' ? $gestion : null,
            $moduloId > 0 ? $moduloId : null,
            $inscripcionId > 0 ? $inscripcionId : null
        );

        $router->render('estudiante/imprimir', [
            'titulo' => 'Historial Académico',
            'soloImpresion' => true,
            'estudiante' => $estudiante,
            'publicadas' => $publicadas,
            'filtroGestion' => $gestion,
            'inscripcionSeleccionadaId' => $inscripcionId,
        ]);
    }

    /** Consulta individual JSON con verificación estricta de propiedad y estado publicado (PF-08 / PF-13). */
    public static function notaIndividual()
    {
        isEstudiante(true);
        $yo = (int) $_SESSION['id'];
        $inscripcionId = (int) ($_GET['inscripcion_id'] ?? 0);
        if ($inscripcionId <= 0) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Identificador no válido.'], 400);
        }

        $nota = Nota::publicadaIndividual($inscripcionId, $yo);
        if (!$nota) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Acceso denegado o calificación no disponible.'], 403);
        }

        responderJson(['tipo' => 'exito', 'nota' => $nota]);
    }
}
