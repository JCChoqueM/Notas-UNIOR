<?php

namespace Controllers;

use Model\Materia;
use MVC\Router;

class MateriaController
{
    private static function texto(string $clave): string
    {
        $v = $_POST[$clave] ?? '';
        return is_string($v) ? $v : '';
    }

    public static function index(Router $router)
    {
        isAdministrativo();

        $materias = Materia::todasOrdenadas();
        $router->render('admin/materias', [
            'titulo' => 'Materias',
            'materias' => $materias,
            'coloresSugeridos' => Materia::COLORES_SUGERIDOS,
        ]);
    }

    public static function crear()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $m = new Materia([
            'nombre' => self::texto('nombre'),
            'semestre' => (int) self::texto('semestre'),
            'color' => self::texto('color') ?: '#9e0b0f',
        ]);

        $alertas = $m->validar();
        if (!empty($alertas['error'])) {
            responderJson(['tipo' => 'error', 'mensaje' => $alertas['error'][0]], 400);
        }
        if (Materia::existeEnSemestre($m->nombre, $m->semestre)) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Ya existe esa materia en el semestre seleccionado.'], 400);
        }

        $r = $m->guardar();
        if (empty($r['resultado'])) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No se pudo guardar la materia.'], 500);
        }
        $m->id = (int) $r['id'];

        responderJson([
            'tipo' => 'exito',
            'mensaje' => 'Materia creada.',
            'materia' => $m->aArreglo(),
        ]);
    }

    public static function actualizar()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $m = Materia::find((int) self::texto('id'));
        if (!$m) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Materia no encontrada.'], 404);
        }

        $m->nombre = trim(self::texto('nombre'));
        $m->semestre = (int) self::texto('semestre');
        $m->color = strtolower(trim(self::texto('color') ?: $m->color));

        $alertas = $m->validar();
        if (!empty($alertas['error'])) {
            responderJson(['tipo' => 'error', 'mensaje' => $alertas['error'][0]], 400);
        }
        if (Materia::existeEnSemestre($m->nombre, $m->semestre, (int) $m->id)) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Ya existe otra materia con ese nombre en ese semestre.'], 400);
        }

        $m->guardar();
        responderJson([
            'tipo' => 'exito',
            'mensaje' => 'Materia actualizada.',
            'materia' => $m->aArreglo(),
        ]);
    }

    public static function eliminar()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $m = Materia::find((int) self::texto('id'));
        if (!$m) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Materia no encontrada.'], 404);
        }
        if ($m->tieneOfertas()) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No se puede eliminar una materia con ofertas registradas.'], 409);
        }

        $m->eliminar();
        responderJson(['tipo' => 'exito', 'mensaje' => 'Materia eliminada.']);
    }
}
