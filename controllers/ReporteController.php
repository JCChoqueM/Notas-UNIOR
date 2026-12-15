<?php

namespace Controllers;

use Model\Modulo;
use Model\Oferta;
use Model\Reporte;
use Model\Usuario;
use MVC\Router;

class ReporteController
{
    private static function datosReporte(string $tipo): array
    {
        $ofertas = Oferta::listarDetalladas();
        $modulos = Modulo::todosOrdenados();
        $estudiantes = Usuario::SQL("SELECT * FROM usuarios WHERE rol = 'estudiante' ORDER BY nombre ASC");

        $ofertaId = (int) ($_GET['oferta'] ?? ($ofertas[0]['id'] ?? 0));
        $estudianteId = (int) ($_GET['estudiante'] ?? ($estudiantes[0]->id ?? 0));
        $moduloId = (int) ($_GET['modulo'] ?? 0);
        $accion = isset($_GET['accion']) && is_string($_GET['accion']) ? trim($_GET['accion']) : '';

        $datos = match ($tipo) {
            'acta' => $ofertaId > 0 ? Reporte::actaPorOferta($ofertaId) : [],
            'historial' => $estudianteId > 0 ? Reporte::historialEstudiante($estudianteId) : [],
            'publicacion' => Reporte::estadoPublicacion($moduloId > 0 ? $moduloId : null),
            'auditoria' => Reporte::auditoria($moduloId > 0 ? $moduloId : null, $accion !== '' ? $accion : null, $ofertaId > 0 && isset($_GET['oferta']) ? $ofertaId : null),
            default => [],
        };

        return [
            'tipo' => $tipo,
            'ofertas' => $ofertas,
            'modulos' => $modulos,
            'estudiantes' => $estudiantes,
            'ofertaId' => $ofertaId,
            'estudianteId' => $estudianteId,
            'moduloId' => $moduloId,
            'accion' => $accion,
            'ofertaActual' => $ofertaId > 0 ? Oferta::detallePorId($ofertaId) : null,
            'estudianteActual' => $estudianteId > 0 ? Usuario::find($estudianteId) : null,
            'datos' => $datos,
        ];
    }

    public static function index(Router $router)
    {
        isAdministrativo();

        $tipo = $_GET['tipo'] ?? 'acta';
        if (!in_array($tipo, ['acta', 'historial', 'publicacion', 'auditoria'], true)) {
            $tipo = 'acta';
        }
        $info = self::datosReporte($tipo);

        $router->render('admin/reportes', [
            'titulo' => 'Reportes',
            ...$info,
        ]);
    }

    public static function imprimir(Router $router)
    {
        isAdministrativo();

        $tipo = $_GET['tipo'] ?? 'acta';
        if (!in_array($tipo, ['acta', 'historial', 'publicacion', 'auditoria'], true)) {
            $tipo = 'acta';
        }
        $info = self::datosReporte($tipo);

        $router->render('admin/reportes-imprimir', [
            'titulo' => 'Imprimir Reporte',
            'soloImpresion' => true,
            ...$info,
        ]);
    }

    public static function csv()
    {
        isAdministrativo();

        $tipo = $_GET['tipo'] ?? 'acta';
        if (!in_array($tipo, ['acta', 'historial', 'publicacion', 'auditoria'], true)) {
            http_response_code(400);
            exit('Tipo de reporte no válido.');
        }

        $info = self::datosReporte($tipo);
        $filas = $info['datos'];

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="reporte-' . $tipo . '-' . date('Ymd-His') . '.csv"');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8

        $escribir = function (array $fila) use ($out): void {
            fputcsv($out, array_map(fn($v) => csvSeguro((string) ($v ?? '')), $fila));
        };

        if ($tipo === 'acta') {
            $escribir(['Código', 'Estudiante', 'Correo', '1.er Parcial (35%)', '2.do Parcial (35%)', 'Examen Final (30%)', 'Nota Final', 'Estado', 'Resultado', 'Publicada en']);
            foreach ($filas as $f) {
                $val = $f['valor'] !== null ? (int) $f['valor'] : null;
                $res = $val === null ? 'Sin nota' : ($val >= NOTA_APROBACION ? 'Aprobado' : 'Reprobado');
                $escribir([
                    $f['estudiante_codigo'] ?? '',
                    $f['estudiante_nombre'],
                    $f['estudiante_email'] ?? '',
                    $f['parcial_1'] !== null ? (string) (int) $f['parcial_1'] : '',
                    $f['parcial_2'] !== null ? (string) (int) $f['parcial_2'] : '',
                    $f['examen_final'] !== null ? (string) (int) $f['examen_final'] : '',
                    $val === null ? '' : (string) $val,
                    $f['estado'] ?? 'sin_cargar',
                    $res,
                    $f['publicada_en'] ?? '',
                ]);
            }
        } elseif ($tipo === 'historial') {
            $escribir(['Gestión', 'Módulo', 'Semestre', 'Materia', 'Docente', '1.er Parcial (35%)', '2.do Parcial (35%)', 'Examen Final (30%)', 'Nota Final', 'Estado', 'Resultado', 'Publicada en']);
            foreach ($filas as $f) {
                $val = $f['valor'] !== null ? (int) $f['valor'] : null;
                $res = $val === null ? 'Sin nota' : ($val >= NOTA_APROBACION ? 'Aprobado' : 'Reprobado');
                $escribir([
                    $f['gestion'],
                    'Módulo ' . $f['modulo_numero'],
                    $f['semestre'],
                    $f['materia_nombre'],
                    $f['docente_nombre'] ?? 'Por asignar',
                    $f['parcial_1'] !== null ? (string) (int) $f['parcial_1'] : '',
                    $f['parcial_2'] !== null ? (string) (int) $f['parcial_2'] : '',
                    $f['examen_final'] !== null ? (string) (int) $f['examen_final'] : '',
                    $val === null ? '' : (string) $val,
                    $f['estado'] ?? 'sin_cargar',
                    $res,
                    $f['publicada_en'] ?? '',
                ]);
            }
        } elseif ($tipo === 'publicacion') {
            $escribir(['Gestión', 'Módulo', 'Materia', 'Turno', 'Docente', 'Inscritos', 'Sin nota', 'Borrador', 'Enviada', 'Observada', 'Publicada', 'Fecha cierre', 'Última publicación', 'Días hábiles']);
            foreach ($filas as $f) {
                $escribir([
                    $f['gestion'],
                    'Módulo ' . $f['modulo_numero'],
                    $f['materia_nombre'],
                    $f['turno'],
                    $f['docente_nombre'] ?? 'Sin asignar',
                    $f['total_inscritos'],
                    $f['sin_nota'],
                    $f['borrador'],
                    $f['enviada'],
                    $f['observada'],
                    $f['publicada'],
                    $f['fecha_cierre'],
                    $f['ultima_publicacion'] ?? '',
                    $f['dias_habiles'] === null ? '' : (string) $f['dias_habiles'],
                ]);
            }
        } elseif ($tipo === 'auditoria') {
            $escribir(['Fecha', 'Usuario', 'Rol', 'Acción', 'Gestión', 'Módulo', 'Materia', 'Código Est.', 'Estudiante', 'Valor anterior', 'Valor nuevo', 'Motivo']);
            foreach ($filas as $f) {
                $escribir([
                    $f['created_at'],
                    $f['actor_nombre'],
                    $f['actor_rol'],
                    $f['accion'],
                    $f['gestion'],
                    'Módulo ' . $f['modulo_numero'],
                    $f['materia_nombre'],
                    $f['estudiante_codigo'] ?? '',
                    $f['estudiante_nombre'],
                    $f['valor_anterior'] ?? '',
                    $f['valor_nuevo'],
                    $f['motivo'] ?? '',
                ]);
            }
        }

        fclose($out);
        exit;
    }
}
