<?php

namespace Controllers;

use Model\Inscripcion;
use Model\Materia;
use Model\Modulo;
use Model\Nota;
use Model\Oferta;
use Model\Usuario;
use MVC\Router;

class ModuloOfertaController
{
    private static function texto(string $clave): string
    {
        $v = $_POST[$clave] ?? '';
        return is_string($v) ? $v : '';
    }

    public static function index(Router $router)
    {
        isAdministrativo();

        $moduloFiltro = (int) ($_GET['modulo'] ?? 0);
        $modulos = Modulo::todosOrdenados();
        $materias = Materia::todasOrdenadas();
        $docentes = Usuario::SQL("SELECT * FROM usuarios WHERE rol = 'docente' AND activo = 1 ORDER BY nombre ASC");
        $ofertas = Oferta::listarDetalladas($moduloFiltro > 0 ? $moduloFiltro : null);

        $router->render('admin/modulos', [
            'titulo' => 'Módulos y Ofertas',
            'modulos' => $modulos,
            'materias' => $materias,
            'docentes' => $docentes,
            'ofertas' => $ofertas,
            'filtroModulo' => $moduloFiltro,
        ]);
    }

    public static function crearModulo()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $mod = new Modulo([
            'gestion' => self::texto('gestion'),
            'numero' => (int) self::texto('numero'),
            'fecha_inicio' => self::texto('fecha_inicio'),
            'fecha_fin' => self::texto('fecha_fin'),
        ]);

        $alertas = $mod->validar();
        if (!empty($alertas['error'])) {
            responderJson(['tipo' => 'error', 'mensaje' => $alertas['error'][0]], 400);
        }
        if (Modulo::existeGestionNumero($mod->gestion, $mod->numero)) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Ya existe ese número de módulo en esa gestión.'], 400);
        }

        $r = $mod->guardar();
        if (empty($r['resultado'])) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No se pudo guardar el módulo.'], 500);
        }
        $mod->id = (int) $r['id'];
        responderJson(['tipo' => 'exito', 'mensaje' => 'Módulo creado.', 'modulo' => $mod->aArreglo()]);
    }

    public static function eliminarModulo()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $mod = Modulo::find((int) self::texto('id'));
        if (!$mod) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Módulo no encontrado.'], 404);
        }
        if ($mod->tieneOfertas()) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No se puede eliminar un módulo que tiene ofertas asignadas.'], 409);
        }
        $mod->eliminar();
        responderJson(['tipo' => 'exito', 'mensaje' => 'Módulo eliminado.']);
    }

    public static function crearOferta()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $oferta = new Oferta([
            'materia_id' => (int) self::texto('materia_id'),
            'modulo_id' => (int) self::texto('modulo_id'),
            'docente_id' => self::texto('docente_id'),
            'turno' => self::texto('turno'),
            'hora_inicio' => self::texto('hora_inicio'),
            'hora_fin' => self::texto('hora_fin'),
            'aula' => self::texto('aula'),
            'fecha_cierre' => self::texto('fecha_cierre'),
        ]);

        $alertas = $oferta->validar();
        if (!empty($alertas['error'])) {
            responderJson(['tipo' => 'error', 'mensaje' => $alertas['error'][0]], 400);
        }

        $r = $oferta->guardar();
        if (empty($r['resultado'])) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No se pudo crear la oferta.'], 500);
        }
        responderJson([
            'tipo' => 'exito',
            'mensaje' => 'Oferta registrada.',
            'oferta' => Oferta::detallePorId((int) $r['id']),
        ]);
    }

    public static function actualizarOferta()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $oferta = Oferta::find((int) self::texto('id'));
        if (!$oferta) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Oferta no encontrada.'], 404);
        }

        $docRaw = trim(self::texto('docente_id'));
        $oferta->materia_id = (int) self::texto('materia_id');
        $oferta->modulo_id = (int) self::texto('modulo_id');
        $oferta->docente_id = $docRaw !== '' ? (int) $docRaw : null;
        $oferta->turno = trim(self::texto('turno'));
        $hi = trim(self::texto('hora_inicio'));
        $hf = trim(self::texto('hora_fin'));
        $oferta->hora_inicio = strlen($hi) === 5 ? $hi . ':00' : $hi;
        $oferta->hora_fin = strlen($hf) === 5 ? $hf . ':00' : $hf;
        $oferta->aula = trim(self::texto('aula'));
        $oferta->fecha_cierre = trim(self::texto('fecha_cierre'));

        $alertas = $oferta->validar();
        if (!empty($alertas['error'])) {
            responderJson(['tipo' => 'error', 'mensaje' => $alertas['error'][0]], 400);
        }

        $oferta->guardar();
        responderJson([
            'tipo' => 'exito',
            'mensaje' => 'Oferta actualizada.',
            'oferta' => Oferta::detallePorId((int) $oferta->id),
        ]);
    }

    public static function eliminarOferta()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $oferta = Oferta::find((int) self::texto('id'));
        if (!$oferta) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Oferta no encontrada.'], 404);
        }
        if ($oferta->tieneInscripciones()) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No se puede eliminar una oferta con estudiantes inscritos.'], 409);
        }
        $oferta->eliminar();
        responderJson(['tipo' => 'exito', 'mensaje' => 'Oferta eliminada.']);
    }

    public static function inscripciones(Router $router)
    {
        isAdministrativo();

        $ofertas = Oferta::listarDetalladas();
        $ofertaId = (int) ($_GET['oferta'] ?? ($ofertas[0]['id'] ?? 0));
        $ofertaActual = $ofertaId > 0 ? Oferta::detallePorId($ofertaId) : null;
        $inscritos = $ofertaActual ? Inscripcion::deOferta($ofertaId) : [];

        $inscritosIds = array_column($inscritos, 'estudiante_id');
        $todosEstudiantes = Usuario::SQL("SELECT * FROM usuarios WHERE rol = 'estudiante' AND activo = 1 ORDER BY nombre ASC");
        $disponibles = array_values(array_filter(
            $todosEstudiantes,
            fn(Usuario $e) => !in_array((int) $e->id, array_map('intval', $inscritosIds), true)
        ));

        $router->render('admin/inscripciones', [
            'titulo' => 'Inscripciones',
            'ofertas' => $ofertas,
            'ofertaActual' => $ofertaActual,
            'inscritos' => $inscritos,
            'disponibles' => $disponibles,
        ]);
    }

    public static function crearInscripcion()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $ofertaId = (int) self::texto('oferta_id');
        $estudianteId = (int) self::texto('estudiante_id');
        $res = Inscripcion::inscribir($ofertaId, $estudianteId);
        responderJson(
            ['tipo' => $res['ok'] ? 'exito' : 'error', 'mensaje' => $res['mensaje'], 'id' => $res['id'] ?? null],
            $res['ok'] ? 200 : 400
        );
    }

    public static function eliminarInscripcion()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $ins = Inscripcion::find((int) self::texto('id'));
        if (!$ins) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Inscripción no encontrada.'], 404);
        }
        $nota = Nota::where('inscripcion_id', (int) $ins->id);
        if ($nota && $nota->estado === 'publicada') {
            responderJson(['tipo' => 'error', 'mensaje' => 'No se puede retirar una inscripción con nota publicada.'], 409);
        }
        $ins->eliminar();
        responderJson(['tipo' => 'exito', 'mensaje' => 'Inscripción retirada.']);
    }

    public static function importarInscripcionesCsv()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $ofertaId = (int) self::texto('oferta_id');
        $contenido = self::texto('csv_texto');

        if ($contenido === '' && isset($_FILES['archivo_csv']) && ($_FILES['archivo_csv']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $size = (int) ($_FILES['archivo_csv']['size'] ?? 0);
            if ($size > 1024 * 1024) {
                responderJson(['tipo' => 'error', 'mensaje' => 'El archivo CSV no puede superar 1 MB.'], 400);
            }
            $contenido = (string) file_get_contents($_FILES['archivo_csv']['tmp_name']);
        }

        if (trim($contenido) === '') {
            responderJson(['tipo' => 'error', 'mensaje' => 'Sube un archivo CSV o pega los códigos de estudiante.'], 400);
        }

        $res = Inscripcion::importarCsv($ofertaId, $contenido);
        responderJson([
            'tipo' => $res['ok'] ? 'exito' : 'error',
            'mensaje' => $res['mensaje'],
            'inscritos' => $res['inscritos'],
            'omitidos' => $res['omitidos'],
            'errores' => $res['errores'],
        ], $res['ok'] ? 200 : 400);
    }
}
