<?php

namespace Model;

/**
 * Registro inmutable de cambios sobre calificaciones.
 * Solo permite inserciones y consultas (sin actualizar ni eliminar).
 */
class AuditoriaNota extends ActiveRecord
{
    protected static $tabla = 'auditoria_notas';
    protected static $columnasDB = [
        'id', 'nota_id', 'usuario_id', 'accion',
        'valor_anterior', 'valor_nuevo', 'motivo', 'created_at'
    ];

    public $id = null;
    public $nota_id = 0;
    public $usuario_id = 0;
    public $accion = 'cargar';
    public $valor_anterior = null;
    public $valor_nuevo = null;
    public $motivo = null;
    public $created_at = null;

    public function __construct($args = [])
    {
        $this->id = isset($args['id']) ? (int) $args['id'] : null;
        $this->nota_id = isset($args['nota_id']) ? (int) $args['nota_id'] : 0;
        $this->usuario_id = isset($args['usuario_id']) ? (int) $args['usuario_id'] : 0;
        $this->accion = $args['accion'] ?? 'cargar';
        $this->valor_anterior = isset($args['valor_anterior']) && $args['valor_anterior'] !== '' ? (int) $args['valor_anterior'] : null;
        $this->valor_nuevo = isset($args['valor_nuevo']) && $args['valor_nuevo'] !== '' ? (int) $args['valor_nuevo'] : null;
        $this->motivo = isset($args['motivo']) && trim((string) $args['motivo']) !== '' ? trim((string) $args['motivo']) : null;
        $this->created_at = $args['created_at'] ?? date('Y-m-d H:i:s');
    }

    public static function registrar(
        int $notaId,
        int $usuarioId,
        string $accion,
        ?int $valorAnterior,
        ?int $valorNuevo,
        ?string $motivo = null
    ): bool {
        $aud = new self([
            'nota_id' => $notaId,
            'usuario_id' => $usuarioId,
            'accion' => $accion,
            'valor_anterior' => $valorAnterior,
            'valor_nuevo' => $valorNuevo,
            'motivo' => $motivo,
        ]);
        $r = $aud->crear();
        return !empty($r['resultado']);
    }

    /** Desactiva actualización en auditoría. */
    public function actualizar()
    {
        throw new \LogicException('Los registros de auditoría no pueden modificarse.');
    }

    /** Desactiva eliminación en auditoría. */
    public function eliminar()
    {
        throw new \LogicException('Los registros de auditoría no pueden eliminarse.');
    }

    public static function porNota(int $notaId): array
    {
        $id = (int) $notaId;
        $sql = "SELECT a.*, u.nombre AS usuario_nombre, u.rol AS usuario_rol
                FROM auditoria_notas a
                JOIN usuarios u ON u.id = a.usuario_id
                WHERE a.nota_id = {$id}
                ORDER BY a.created_at DESC, a.id DESC";
        $res = self::$db->query($sql);
        $lista = [];
        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $lista[] = $fila;
            }
            $res->free();
        }
        return $lista;
    }
}
