<?php

namespace Controllers;

use Database\Seeders\SeederUNIOR;
use Model\ActiveRecord;
use Model\AuditoriaNota;
use Model\Modulo;
use Model\Nota;
use Model\Oferta;
use Model\Reporte;
use Model\SolicitudRectificacion;
use Model\Usuario;
use MVC\Router;

class AdminController
{
    private static function texto(string $clave): string
    {
        $v = $_POST[$clave] ?? '';
        return is_string($v) ? $v : '';
    }

    public static function index(Router $router)
    {
        isAdministrativo();

        $db = ActiveRecord::db();
        $conteo = function (string $sql) use ($db): int {
            $r = $db->query($sql);
            $fila = $r ? $r->fetch_assoc() : null;
            if ($r) {
                $r->free();
            }
            return (int) ($fila['n'] ?? 0);
        };

        $stats = [
            'estudiantes' => $conteo("SELECT COUNT(*) AS n FROM usuarios WHERE rol = 'estudiante' AND activo = 1"),
            'docentes' => $conteo("SELECT COUNT(*) AS n FROM usuarios WHERE rol = 'docente' AND activo = 1"),
            'ofertas' => $conteo("SELECT COUNT(*) AS n FROM ofertas"),
            'borrador' => $conteo("SELECT COUNT(*) AS n FROM notas WHERE estado IN ('borrador', 'observada', 'enviada')"),
            'publicadas' => $conteo("SELECT COUNT(*) AS n FROM notas WHERE estado = 'publicada'"),
            'solicitudes_pendientes' => $conteo("SELECT COUNT(*) AS n FROM solicitudes_rectificacion WHERE estado = 'pendiente'"),
            'rectificadas' => $conteo("SELECT COUNT(*) AS n FROM auditoria_notas WHERE accion = 'rectificar'"),
        ];

        $ultimasPublicadas = array_slice(Nota::publicadasParaRectificar(), 0, 10);
        $ultimasRectificaciones = array_slice(Reporte::auditoria(null, 'rectificar'), 0, 5);
        $solicitudesPendientes = SolicitudRectificacion::listar('pendiente');

        $router->render('admin/index', [
            'titulo' => 'Panel Administrativo',
            'stats' => $stats,
            'ultimasPublicadas' => $ultimasPublicadas,
            'ultimasRectificaciones' => $ultimasRectificaciones,
            'solicitudesPendientes' => $solicitudesPendientes,
        ]);
    }

    public static function usuarios(Router $router)
    {
        isAdministrativo();

        $rolFiltro = isset($_GET['rol']) && in_array($_GET['rol'], ROLES_VALIDOS, true) ? $_GET['rol'] : '';
        $busqueda = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';

        $filtros = [];
        if ($rolFiltro !== '') {
            $rEsc = ActiveRecord::db()->escape_string($rolFiltro);
            $filtros[] = "rol = '{$rEsc}'";
        }
        if ($busqueda !== '') {
            $qEsc = ActiveRecord::db()->escape_string($busqueda);
            $filtros[] = "(nombre LIKE '%{$qEsc}%' OR email LIKE '%{$qEsc}%' OR codigo LIKE '%{$qEsc}%')";
        }
        $where = $filtros ? 'WHERE ' . implode(' AND ', $filtros) : '';
        $usuarios = Usuario::SQL("SELECT * FROM usuarios {$where} ORDER BY activo DESC, FIELD(rol, 'administrativo', 'docente', 'estudiante'), nombre ASC");

        $router->render('admin/usuarios', [
            'titulo' => 'Usuarios',
            'usuarios' => $usuarios,
            'rolFiltro' => $rolFiltro,
            'busqueda' => $busqueda,
        ]);
    }

    public static function crearUsuario()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $u = new Usuario([
            'nombre' => self::texto('nombre'),
            'email' => self::texto('email'),
            'codigo' => self::texto('codigo'),
            'rol' => self::texto('rol'),
            'semestre' => self::texto('semestre'),
            'password' => self::texto('password'),
            'activo' => 1,
            'debe_cambiar_password' => 1,
        ]);

        $alertas = $u->validarCreacion();
        if (!empty($alertas['error'])) {
            responderJson(['tipo' => 'error', 'mensaje' => $alertas['error'][0]], 400);
        }

        $u->hashPassword();
        unset($u->password2, $u->password_actual, $u->password_nuevo);
        $r = $u->guardar();
        if (empty($r['resultado'])) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No se pudo crear el usuario.'], 500);
        }
        $u->id = (int) $r['id'];

        responderJson([
            'tipo' => 'exito',
            'mensaje' => 'Usuario creado. Deberá cambiar su contraseña en el primer ingreso.',
            'usuario' => $u->aArreglo(),
        ]);
    }

    public static function actualizarUsuario()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $id = (int) self::texto('id');
        $u = Usuario::find($id);
        if (!$u) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Usuario no encontrado.'], 404);
        }

        $u->nombre = trim(self::texto('nombre'));
        $email = trim(self::texto('email'));
        $u->email = $email !== '' ? strtolower($email) : null;
        $codigo = trim(self::texto('codigo'));
        $u->codigo = $codigo !== '' ? strtoupper($codigo) : null;
        $u->rol = self::texto('rol');
        $semestre = trim(self::texto('semestre'));
        $u->semestre = $semestre !== '' ? (int) $semestre : null;
        $activo = self::texto('activo');
        if ($activo !== '') {
            $nuevoActivo = (int) (bool) $activo;
            if ((int) $u->id === (int) $_SESSION['id'] && $nuevoActivo === 0) {
                responderJson(['tipo' => 'error', 'mensaje' => 'No puedes desactivar tu propia cuenta.'], 400);
            }
            $u->activo = $nuevoActivo;
        }

        $alertas = $u->validarEdicion();
        if (!empty($alertas['error'])) {
            responderJson(['tipo' => 'error', 'mensaje' => $alertas['error'][0]], 400);
        }

        if (!$u->guardar()) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No se pudo actualizar el usuario.'], 500);
        }

        responderJson([
            'tipo' => 'exito',
            'mensaje' => 'Usuario actualizado.',
            'usuario' => $u->aArreglo(),
        ]);
    }

    public static function resetPassword()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $id = (int) self::texto('id');
        $u = Usuario::find($id);
        if (!$u) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Usuario no encontrado.'], 404);
        }

        $nueva = self::texto('password');
        if (strlen($nueva) < 6 || strlen($nueva) > 72) {
            responderJson(['tipo' => 'error', 'mensaje' => 'La nueva contraseña debe tener entre 6 y 72 caracteres.'], 400);
        }

        $u->password = $nueva;
        $u->hashPassword();
        $u->debe_cambiar_password = 1;
        if (!$u->guardar()) {
            responderJson(['tipo' => 'error', 'mensaje' => 'No se pudo restablecer la contraseña.'], 500);
        }

        responderJson([
            'tipo' => 'exito',
            'mensaje' => 'Contraseña restablecida. El usuario deberá cambiarla al ingresar.',
        ]);
    }

    public static function validacion(Router $router)
    {
        isAdministrativo();

        $moduloId = (int) ($_GET['modulo'] ?? 0);
        $ofertaId = (int) ($_GET['oferta'] ?? 0);
        $busqueda = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';

        $enviadas = Nota::bandejaEnviadas($moduloId > 0 ? $moduloId : null);
        // Agrupar enviadas por oferta para validar todo un curso con un clic
        $porOferta = [];
        foreach ($enviadas as $fila) {
            $oid = (int) $fila['oferta_id'];
            if (!isset($porOferta[$oid])) {
                $porOferta[$oid] = [
                    'oferta_id' => $oid,
                    'materia_nombre' => $fila['materia_nombre'],
                    'materia_color' => $fila['materia_color'],
                    'semestre' => $fila['semestre'],
                    'gestion' => $fila['gestion'],
                    'modulo_numero' => $fila['modulo_numero'],
                    'docente_nombre' => $fila['docente_nombre'],
                    'notas' => [],
                ];
            }
            $porOferta[$oid]['notas'][] = $fila;
        }

        $publicadas = Nota::publicadasParaRectificar($ofertaId > 0 ? $ofertaId : null, $busqueda);
        $solicitudesPendientes = SolicitudRectificacion::listar('pendiente', $moduloId > 0 ? $moduloId : null);
        $solicitudesHistorial = array_slice(
            array_values(array_filter(
                SolicitudRectificacion::listar(null, $moduloId > 0 ? $moduloId : null),
                static fn(array $s): bool => ($s['estado'] ?? '') !== 'pendiente'
            )),
            0,
            15
        );
        $modulos = Modulo::todosOrdenados();
        $ofertas = Oferta::listarDetalladas();

        $router->render('admin/validacion', [
            'titulo' => 'Rectificaciones y Auditoría',
            'gruposEnviadas' => array_values($porOferta),
            'publicadas' => $publicadas,
            'solicitudesPendientes' => $solicitudesPendientes,
            'solicitudesHistorial' => $solicitudesHistorial,
            'modulos' => $modulos,
            'ofertas' => $ofertas,
            'filtroModulo' => $moduloId,
            'filtroOferta' => $ofertaId,
            'busqueda' => $busqueda,
        ]);
    }

    public static function validarNota()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $notaId = (int) self::texto('nota_id');
        $res = Nota::validarPublicar($notaId, (int) $_SESSION['id']);
        responderJson(['tipo' => $res['ok'] ? 'exito' : 'error', 'mensaje' => $res['mensaje']], $res['codigo']);
    }

    public static function validarOferta()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $ofertaId = (int) self::texto('oferta_id');
        $res = Nota::validarPublicarOferta($ofertaId, (int) $_SESSION['id']);
        responderJson(
            ['tipo' => $res['ok'] ? 'exito' : 'error', 'mensaje' => $res['mensaje'], 'cantidad' => $res['cantidad'] ?? 0],
            $res['codigo']
        );
    }

    public static function observarNota()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $notaId = (int) self::texto('nota_id');
        $motivo = self::texto('motivo');
        $res = Nota::observar($notaId, $motivo, (int) $_SESSION['id']);
        responderJson(['tipo' => $res['ok'] ? 'exito' : 'error', 'mensaje' => $res['mensaje']], $res['codigo']);
    }

    public static function rectificarNota()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $notaId = (int) self::texto('nota_id');
        $p1 = $_POST['parcial_1'] ?? null;
        $p2 = $_POST['parcial_2'] ?? null;
        $ef = $_POST['examen_final'] ?? null;
        $valor = self::texto('valor');
        $motivo = self::texto('motivo');
        $res = Nota::rectificar($notaId, $p1, $p2, $ef, $motivo, (int) $_SESSION['id'], $valor);
        responderJson([
            'tipo' => $res['ok'] ? 'exito' : 'error',
            'mensaje' => $res['mensaje'],
            'valor_anterior' => $res['valor_anterior'] ?? null,
            'valor_nuevo' => $res['valor_nuevo'] ?? null,
            'valor_original' => $res['valor_original'] ?? null,
        ], $res['codigo']);
    }

    public static function aprobarSolicitud()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $solicitudId = (int) self::texto('solicitud_id');
        $respuesta = self::texto('respuesta');
        $res = SolicitudRectificacion::aprobar($solicitudId, (int) $_SESSION['id'], $respuesta);
        responderJson([
            'tipo' => $res['ok'] ? 'exito' : 'error',
            'mensaje' => $res['mensaje'],
            'valor_anterior' => $res['valor_anterior'] ?? null,
            'valor_nuevo' => $res['valor_nuevo'] ?? null,
        ], $res['codigo']);
    }

    public static function rechazarSolicitud()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        $solicitudId = (int) self::texto('solicitud_id');
        $respuesta = self::texto('respuesta');
        $res = SolicitudRectificacion::rechazar($solicitudId, (int) $_SESSION['id'], $respuesta);
        responderJson([
            'tipo' => $res['ok'] ? 'exito' : 'error',
            'mensaje' => $res['mensaje'],
        ], $res['codigo']);
    }

    public static function reiniciarBd()
    {
        isAdministrativo(true);
        verificarCsrf(true);

        try {
            if (!class_exists(SeederUNIOR::class)) {
                require_once __DIR__ . '/../database/seeders/SeederUNIOR.php';
            }
            $resumen = SeederUNIOR::ejecutar(true);
            $admin = Usuario::buscarPorIdentificador('admin@demo.test');
            if ($admin) {
                $_SESSION['id'] = (int) $admin->id;
                $_SESSION['nombre'] = $admin->nombre;
                $_SESSION['rol'] = $admin->rol;
                $_SESSION['debe_cambiar_password'] = false;
            }
            responderJson([
                'tipo' => 'exito',
                'mensaje' => 'Base de datos reiniciada a los datos de demostración (8.º semestre).',
                'resumen' => $resumen,
            ]);
        } catch (\Throwable $e) {
            responderJson([
                'tipo' => 'error',
                'mensaje' => 'No se pudo reiniciar la base de datos.',
            ], 500);
        }
    }

    public static function historialNota()
    {
        isAdministrativo(true);
        $notaId = (int) ($_GET['nota_id'] ?? 0);
        if ($notaId <= 0) {
            responderJson(['tipo' => 'error', 'mensaje' => 'Nota no válida.'], 400);
        }
        responderJson(['tipo' => 'exito', 'historial' => AuditoriaNota::porNota($notaId)]);
    }
}
