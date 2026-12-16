<?php

namespace Model;

class SolicitudRectificacion extends ActiveRecord
{
    protected static $tabla = 'solicitudes_rectificacion';
    protected static $columnasDB = [
        'id', 'nota_id', 'docente_id',
        'parcial_1_nuevo', 'parcial_2_nuevo', 'examen_final_nuevo', 'valor_nuevo',
        'motivo', 'estado', 'resuelta_por', 'respuesta_admin', 'creada_en', 'resuelta_en'
    ];

    public $id = null;
    public $nota_id = 0;
    public $docente_id = 0;
    public $parcial_1_nuevo = 0;
    public $parcial_2_nuevo = 0;
    public $examen_final_nuevo = 0;
    public $valor_nuevo = 0;
    public $motivo = '';
    public $estado = 'pendiente';
    public $resuelta_por = null;
    public $respuesta_admin = null;
    public $creada_en = null;
    public $resuelta_en = null;

    public function __construct($args = [])
    {
        $this->id = isset($args['id']) ? (int) $args['id'] : null;
        $this->nota_id = isset($args['nota_id']) ? (int) $args['nota_id'] : 0;
        $this->docente_id = isset($args['docente_id']) ? (int) $args['docente_id'] : 0;
        $this->parcial_1_nuevo = isset($args['parcial_1_nuevo']) ? (int) $args['parcial_1_nuevo'] : 0;
        $this->parcial_2_nuevo = isset($args['parcial_2_nuevo']) ? (int) $args['parcial_2_nuevo'] : 0;
        $this->examen_final_nuevo = isset($args['examen_final_nuevo']) ? (int) $args['examen_final_nuevo'] : 0;
        $this->valor_nuevo = isset($args['valor_nuevo']) ? (int) $args['valor_nuevo'] : 0;
        $this->motivo = trim((string) ($args['motivo'] ?? ''));
        $this->estado = $args['estado'] ?? 'pendiente';
        $this->resuelta_por = isset($args['resuelta_por']) && $args['resuelta_por'] !== '' ? (int) $args['resuelta_por'] : null;
        $this->respuesta_admin = isset($args['respuesta_admin']) && trim((string) $args['respuesta_admin']) !== '' ? trim((string) $args['respuesta_admin']) : null;
        $this->creada_en = $args['creada_en'] ?? date('Y-m-d H:i:s');
        $this->resuelta_en = $args['resuelta_en'] ?? null;
    }

    /** Crea una solicitud de rectificación presentada por el docente titular tras vencer la semana de edición directa. */
    public static function crearSolicitud(
        int $notaId,
        int $docenteId,
        mixed $p1Crudo,
        mixed $p2Crudo,
        mixed $efCrudo,
        string $motivo
    ): array {
        $p1 = Nota::parsearValor($p1Crudo);
        $p2 = Nota::parsearValor($p2Crudo);
        $ef = Nota::parsearValor($efCrudo);
        if ($p1 === null || $p2 === null || $ef === null) {
            return [
                'ok' => false,
                'codigo' => 400,
                'mensaje' => '1.er parcial, 2.do parcial y examen final deben ser enteros entre ' . NOTA_MIN . ' y ' . NOTA_MAX . '.',
            ];
        }

        $motivo = trim($motivo);
        if ($motivo === '' || mb_strlen($motivo) > 500) {
            return ['ok' => false, 'codigo' => 400, 'mensaje' => 'Indica el motivo de la solicitud (máximo 500 caracteres).'];
        }

        $id = (int) $notaId;
        $res = self::$db->query(
            "SELECT n.*, o.docente_id, o.entregada_en
             FROM notas n
             JOIN inscripciones i ON i.id = n.inscripcion_id
             JOIN ofertas o ON o.id = i.oferta_id
             WHERE n.id = {$id}
             LIMIT 1"
        );
        $fila = $res ? $res->fetch_assoc() : null;
        if ($res) {
            $res->free();
        }
        if (!$fila) {
            return ['ok' => false, 'codigo' => 404, 'mensaje' => 'Calificación no encontrada.'];
        }
        if ((int) ($fila['docente_id'] ?? 0) !== $docenteId) {
            return ['ok' => false, 'codigo' => 403, 'mensaje' => 'No tienes permiso sobre esta calificación.'];
        }
        if ($fila['estado'] !== 'publicada') {
            return ['ok' => false, 'codigo' => 409, 'mensaje' => 'Solo se solicitan cambios sobre calificaciones ya publicadas.'];
        }

        $edicion = Oferta::estadoEdicionDocente($fila['entregada_en'] ?? null);
        if ($edicion['puede_editar']) {
            return [
                'ok' => false,
                'codigo' => 409,
                'mensaje' => 'Aún puedes editar esta calificación directamente sin solicitar aprobación de Coordinación.',
            ];
        }

        $nuevoValor = Nota::calcularFinal($p1, $p2, $ef);
        $cambioParcial = (int) $fila['parcial_1'] !== $p1
            || (int) $fila['parcial_2'] !== $p2
            || (int) $fila['examen_final'] !== $ef;
        if ((int) $fila['valor'] === $nuevoValor && !$cambioParcial) {
            return ['ok' => false, 'codigo' => 400, 'mensaje' => 'La propuesta coincide con la calificación vigente.'];
        }

        $dup = self::$db->query("SELECT id FROM solicitudes_rectificacion WHERE nota_id = {$id} AND estado = 'pendiente' LIMIT 1");
        if ($dup && $dup->num_rows > 0) {
            $dup->free();
            return ['ok' => false, 'codigo' => 409, 'mensaje' => 'Ya existe una solicitud pendiente para este estudiante.'];
        }
        if ($dup) {
            $dup->free();
        }

        self::beginTransaction();
        try {
            $sol = new self([
                'nota_id' => $id,
                'docente_id' => $docenteId,
                'parcial_1_nuevo' => $p1,
                'parcial_2_nuevo' => $p2,
                'examen_final_nuevo' => $ef,
                'valor_nuevo' => $nuevoValor,
                'motivo' => $motivo,
                'estado' => 'pendiente',
            ]);
            $r = $sol->crear();
            if (empty($r['resultado'])) {
                throw new \RuntimeException('No se pudo crear la solicitud.');
            }
            $sol->id = (int) $r['id'];
            AuditoriaNota::registrar(
                $id,
                $docenteId,
                'solicitar_cambio',
                $fila['valor'] !== null ? (int) $fila['valor'] : null,
                $nuevoValor,
                $motivo
            );
            self::commit();
            return [
                'ok' => true,
                'codigo' => 200,
                'mensaje' => 'Solicitud enviada a Coordinación para su aprobación.',
                'solicitud_id' => (int) $sol->id,
            ];
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'codigo' => 500, 'mensaje' => 'No se pudo registrar la solicitud.'];
        }
    }

    /** Lista solicitudes de cambio (opcionalmente filtradas por estado y módulo). */
    public static function listar(?string $estado = 'pendiente', ?int $moduloId = null): array
    {
        $filtros = [];
        if ($estado !== null && $estado !== '') {
            $eEsc = self::$db->escape_string($estado);
            $filtros[] = "s.estado = '{$eEsc}'";
        }
        if ($moduloId !== null && $moduloId > 0) {
            $filtros[] = 'o.modulo_id = ' . (int) $moduloId;
        }
        $where = $filtros ? 'WHERE ' . implode(' AND ', $filtros) : '';

        $sql = "SELECT s.*,
                       n.parcial_1 AS parcial_1_actual, n.parcial_2 AS parcial_2_actual,
                       n.examen_final AS examen_final_actual, n.valor AS valor_actual,
                       n.valor_original, n.observacion AS nota_observacion,
                       doc.nombre AS docente_nombre,
                       adm.nombre AS resuelta_por_nombre,
                       est.nombre AS estudiante_nombre, est.codigo AS estudiante_codigo,
                       m.nombre AS materia_nombre, m.color AS materia_color,
                       mo.gestion, mo.numero AS modulo_numero,
                       o.id AS oferta_id
                FROM solicitudes_rectificacion s
                JOIN notas n ON n.id = s.nota_id
                JOIN inscripciones i ON i.id = n.inscripcion_id
                JOIN usuarios est ON est.id = i.estudiante_id
                JOIN usuarios doc ON doc.id = s.docente_id
                LEFT JOIN usuarios adm ON adm.id = s.resuelta_por
                JOIN ofertas o ON o.id = i.oferta_id
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                {$where}
                ORDER BY s.creada_en DESC, s.id DESC";
        $res = self::$db->query($sql);
        $lista = [];
        if ($res) {
            while ($f = $res->fetch_assoc()) {
                $lista[] = $f;
            }
            $res->free();
        }
        return $lista;
    }

    /** Mapa nota_id => solicitud pendiente para una oferta del docente. */
    public static function pendientesPorOferta(int $ofertaId): array
    {
        $id = (int) $ofertaId;
        $sql = "SELECT s.*
                FROM solicitudes_rectificacion s
                JOIN notas n ON n.id = s.nota_id
                JOIN inscripciones i ON i.id = n.inscripcion_id
                WHERE i.oferta_id = {$id} AND s.estado = 'pendiente'";
        $res = self::$db->query($sql);
        $mapa = [];
        if ($res) {
            while ($f = $res->fetch_assoc()) {
                $mapa[(int) $f['nota_id']] = $f;
            }
            $res->free();
        }
        return $mapa;
    }

    /** Lista todas las solicitudes (pendientes y resueltas) de una oferta para seguimiento del docente. */
    public static function porOferta(int $ofertaId): array
    {
        $id = (int) $ofertaId;
        $sql = "SELECT s.*,
                       est.nombre AS estudiante_nombre, est.codigo AS estudiante_codigo,
                       adm.nombre AS resuelta_por_nombre
                FROM solicitudes_rectificacion s
                JOIN notas n ON n.id = s.nota_id
                JOIN inscripciones i ON i.id = n.inscripcion_id
                JOIN usuarios est ON est.id = i.estudiante_id
                LEFT JOIN usuarios adm ON adm.id = s.resuelta_por
                WHERE i.oferta_id = {$id}
                ORDER BY s.creada_en DESC, s.id DESC";
        $res = self::$db->query($sql);
        $lista = [];
        if ($res) {
            while ($f = $res->fetch_assoc()) {
                $lista[] = $f;
            }
            $res->free();
        }
        return $lista;
    }

    /** Coordinación aprueba la solicitud del docente y ejecuta la rectificación con trazabilidad. */
    public static function aprobar(int $solicitudId, int $adminId, string $respuesta = ''): array
    {
        $id = (int) $solicitudId;
        $respuesta = trim($respuesta);
        if (mb_strlen($respuesta) > 500) {
            return ['ok' => false, 'codigo' => 400, 'mensaje' => 'La observación no puede superar 500 caracteres.'];
        }

        $sol = self::find($id);
        if (!$sol) {
            return ['ok' => false, 'codigo' => 404, 'mensaje' => 'Solicitud no encontrada.'];
        }
        if ($sol->estado !== 'pendiente') {
            return ['ok' => false, 'codigo' => 409, 'mensaje' => 'Esta solicitud ya fue resuelta.'];
        }

        $motivoFinal = $sol->motivo;
        if ($respuesta !== '') {
            $motivoFinal .= ' · Resp. Coordinación: ' . $respuesta;
        }
        if (mb_strlen($motivoFinal) > 500) {
            $motivoFinal = mb_substr($motivoFinal, 0, 500);
        }

        $resRec = Nota::rectificar(
            (int) $sol->nota_id,
            (int) $sol->parcial_1_nuevo,
            (int) $sol->parcial_2_nuevo,
            (int) $sol->examen_final_nuevo,
            $motivoFinal,
            $adminId
        );
        if (!$resRec['ok']) {
            return $resRec;
        }

        $sol->estado = 'aprobada';
        $sol->resuelta_por = $adminId;
        $sol->respuesta_admin = $respuesta !== '' ? $respuesta : 'Cambio aprobado por Coordinación.';
        $sol->resuelta_en = date('Y-m-d H:i:s');
        $sol->actualizar();

        return [
            'ok' => true,
            'codigo' => 200,
            'mensaje' => 'Solicitud aprobada. ' . $resRec['mensaje'],
            'valor_anterior' => $resRec['valor_anterior'],
            'valor_nuevo' => $resRec['valor_nuevo'],
        ];
    }

    /** Coordinación rechaza la solicitud del docente dejando registro en auditoría. */
    public static function rechazar(int $solicitudId, int $adminId, string $respuesta): array
    {
        $id = (int) $solicitudId;
        $respuesta = trim($respuesta);
        if ($respuesta === '' || mb_strlen($respuesta) > 500) {
            return ['ok' => false, 'codigo' => 400, 'mensaje' => 'Indica el motivo del rechazo (máximo 500 caracteres).'];
        }

        $sol = self::find($id);
        if (!$sol) {
            return ['ok' => false, 'codigo' => 404, 'mensaje' => 'Solicitud no encontrada.'];
        }
        if ($sol->estado !== 'pendiente') {
            return ['ok' => false, 'codigo' => 409, 'mensaje' => 'Esta solicitud ya fue resuelta.'];
        }

        $nota = Nota::find((int) $sol->nota_id);
        $valActual = $nota && $nota->valor !== null ? (int) $nota->valor : null;

        self::beginTransaction();
        try {
            $sol->estado = 'rechazada';
            $sol->resuelta_por = $adminId;
            $sol->respuesta_admin = $respuesta;
            $sol->resuelta_en = date('Y-m-d H:i:s');
            if (!$sol->actualizar()) {
                throw new \RuntimeException('Error al rechazar.');
            }
            if ($nota) {
                AuditoriaNota::registrar((int) $nota->id, $adminId, 'rechazar_cambio', $valActual, $valActual, $respuesta);
            }
            self::commit();
            return ['ok' => true, 'codigo' => 200, 'mensaje' => 'Solicitud rechazada. La calificación vigente se mantuvo sin cambios.'];
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'codigo' => 500, 'mensaje' => 'No se pudo rechazar la solicitud.'];
        }
    }
}
