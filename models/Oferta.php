<?php

namespace Model;

class Oferta extends ActiveRecord
{
    protected static $tabla = 'ofertas';
    protected static $columnasDB = [
        'id', 'materia_id', 'modulo_id', 'docente_id',
        'turno', 'hora_inicio', 'hora_fin', 'aula', 'fecha_cierre', 'entregada_en'
    ];

    public $id = null;
    public $materia_id = 0;
    public $modulo_id = 0;
    public $docente_id = null;
    public $turno = 'MAÑANA';
    public $hora_inicio = '';
    public $hora_fin = '';
    public $aula = '';
    public $fecha_cierre = '';
    public $entregada_en = null;

    public function __construct($args = [])
    {
        $this->id = isset($args['id']) ? (int) $args['id'] : null;
        $this->materia_id = isset($args['materia_id']) ? (int) $args['materia_id'] : 0;
        $this->modulo_id = isset($args['modulo_id']) ? (int) $args['modulo_id'] : 0;
        $this->docente_id = isset($args['docente_id']) && $args['docente_id'] !== '' ? (int) $args['docente_id'] : null;
        $this->turno = trim((string) ($args['turno'] ?? 'MAÑANA'));
        $this->hora_inicio = self::normalizarHora((string) ($args['hora_inicio'] ?? ''));
        $this->hora_fin = self::normalizarHora((string) ($args['hora_fin'] ?? ''));
        $this->aula = trim((string) ($args['aula'] ?? ''));
        $this->fecha_cierre = trim((string) ($args['fecha_cierre'] ?? ''));
        $this->entregada_en = $args['entregada_en'] ?? null;
    }

    /** Calcula si el docente aún puede editar directamente (antes de entregar o dentro de 1 semana). */
    public static function estadoEdicionDocente(?string $entregadaEn): array
    {
        if (!$entregadaEn) {
            return [
                'entregada' => false,
                'puede_editar' => true,
                'dias_restantes' => null,
                'vence_en' => null,
            ];
        }
        try {
            $entrega = new \DateTimeImmutable($entregadaEn);
            $vence = $entrega->modify('+' . DIAS_EDICION_DOCENTE . ' days');
            $ahora = new \DateTimeImmutable('now');
            $puede = $ahora <= $vence;
            $diasRestantes = $puede ? max(1, (int) ceil(($vence->getTimestamp() - $ahora->getTimestamp()) / 86400)) : 0;
            return [
                'entregada' => true,
                'puede_editar' => $puede,
                'dias_restantes' => $diasRestantes,
                'vence_en' => $vence->format('Y-m-d H:i'),
            ];
        } catch (\Throwable) {
            return [
                'entregada' => true,
                'puede_editar' => false,
                'dias_restantes' => 0,
                'vence_en' => null,
            ];
        }
    }

    private static function normalizarHora(string $hora): string
    {
        $hora = trim($hora);
        if (preg_match('/^\d{2}:\d{2}$/', $hora)) {
            return $hora . ':00';
        }
        return $hora;
    }

    public function validar(): array
    {
        self::$alertas = [];
        if ($this->materia_id <= 0 || !Materia::find($this->materia_id)) {
            self::$alertas['error'][] = 'Selecciona una materia válida.';
        }
        if ($this->modulo_id <= 0 || !Modulo::find($this->modulo_id)) {
            self::$alertas['error'][] = 'Selecciona un módulo válido.';
        }
        if ($this->docente_id !== null) {
            $docente = Usuario::find($this->docente_id);
            if (!$docente || $docente->rol !== 'docente' || !(int) $docente->activo) {
                self::$alertas['error'][] = 'El docente seleccionado no es válido o está inactivo.';
            }
        }
        if (!in_array($this->turno, TURNOS_VALIDOS, true)) {
            self::$alertas['error'][] = 'Turno no válido.';
        }
        if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $this->hora_inicio) || !preg_match('/^\d{2}:\d{2}:\d{2}$/', $this->hora_fin)) {
            self::$alertas['error'][] = 'Indica un horario válido (inicio y fin).';
        } elseif ($this->hora_inicio >= $this->hora_fin) {
            self::$alertas['error'][] = 'La hora de inicio debe ser anterior a la hora de fin.';
        }
        if ($this->aula === '' || mb_strlen($this->aula) > 60) {
            self::$alertas['error'][] = 'Indica el aula (máximo 60 caracteres).';
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->fecha_cierre)) {
            self::$alertas['error'][] = 'Indica una fecha de cierre válida (AAAA-MM-DD).';
        }

        if (empty(self::$alertas['error']) && $this->docente_id !== null) {
            $choque = self::docenteTieneChoque(
                $this->docente_id,
                $this->modulo_id,
                $this->hora_inicio,
                $this->hora_fin,
                $this->id
            );
            if ($choque !== null) {
                self::$alertas['error'][] = sprintf(
                    'El docente ya tiene asignada "%s" (%s - %s) en ese módulo.',
                    $choque['materia_nombre'],
                    substr($choque['hora_inicio'], 0, 5),
                    substr($choque['hora_fin'], 0, 5)
                );
            }
        }

        return self::$alertas;
    }

    /** Comprueba si un docente tiene otra oferta solapada en el mismo módulo. */
    public static function docenteTieneChoque(
        int $docenteId,
        int $moduloId,
        string $horaInicio,
        string $horaFin,
        ?int $excluirOfertaId = null
    ): ?array {
        $hi = self::$db->escape_string($horaInicio);
        $hf = self::$db->escape_string($horaFin);
        $extra = $excluirOfertaId ? ' AND o.id != ' . (int) $excluirOfertaId : '';
        $sql = "SELECT o.id, o.hora_inicio, o.hora_fin, m.nombre AS materia_nombre
                FROM ofertas o
                JOIN materias m ON m.id = o.materia_id
                WHERE o.docente_id = {$docenteId}
                  AND o.modulo_id = {$moduloId}
                  AND o.hora_inicio < '{$hf}'
                  AND o.hora_fin > '{$hi}'{$extra}
                LIMIT 1";
        $res = self::$db->query($sql);
        if (!$res) {
            return null;
        }
        $fila = $res->fetch_assoc();
        $res->free();
        return $fila ?: null;
    }

    /** Listado enriquecido para administración y filtros. */
    public static function listarDetalladas(?int $moduloId = null, ?int $docenteId = null): array
    {
        $filtros = [];
        if ($moduloId !== null && $moduloId > 0) {
            $filtros[] = 'o.modulo_id = ' . (int) $moduloId;
        }
        if ($docenteId !== null && $docenteId > 0) {
            $filtros[] = 'o.docente_id = ' . (int) $docenteId;
        }
        $where = $filtros ? 'WHERE ' . implode(' AND ', $filtros) : '';

        $sql = "SELECT o.*,
                       m.nombre AS materia_nombre, m.semestre, m.color AS materia_color,
                       mo.gestion, mo.numero AS modulo_numero, mo.fecha_inicio AS modulo_inicio, mo.fecha_fin AS modulo_fin,
                       u.nombre AS docente_nombre, u.email AS docente_email, u.foto AS docente_foto,
                       COUNT(DISTINCT i.id) AS total_inscritos,
                       SUM(CASE WHEN n.estado = 'borrador' THEN 1 ELSE 0 END) AS total_borrador,
                       SUM(CASE WHEN n.estado = 'enviada' THEN 1 ELSE 0 END) AS total_enviada,
                       SUM(CASE WHEN n.estado = 'observada' THEN 1 ELSE 0 END) AS total_observada,
                       SUM(CASE WHEN n.estado = 'publicada' THEN 1 ELSE 0 END) AS total_publicada
                FROM ofertas o
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                LEFT JOIN usuarios u ON u.id = o.docente_id
                LEFT JOIN inscripciones i ON i.oferta_id = o.id
                LEFT JOIN notas n ON n.inscripcion_id = i.id
                {$where}
                GROUP BY o.id
                ORDER BY mo.gestion DESC, mo.numero ASC, m.semestre ASC, o.turno ASC, o.hora_inicio ASC, m.nombre ASC";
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

    public static function detallePorId(int $ofertaId): ?array
    {
        $id = (int) $ofertaId;
        $sql = "SELECT o.*,
                       m.nombre AS materia_nombre, m.semestre, m.color AS materia_color,
                       mo.gestion, mo.numero AS modulo_numero, mo.fecha_inicio AS modulo_inicio, mo.fecha_fin AS modulo_fin,
                       u.nombre AS docente_nombre, u.email AS docente_email
                FROM ofertas o
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                LEFT JOIN usuarios u ON u.id = o.docente_id
                WHERE o.id = {$id}
                LIMIT 1";
        $res = self::$db->query($sql);
        if (!$res) {
            return null;
        }
        $fila = $res->fetch_assoc();
        $res->free();
        return $fila ?: null;
    }

    public function tieneInscripciones(): bool
    {
        $id = (int) $this->id;
        $res = self::$db->query("SELECT id FROM inscripciones WHERE oferta_id = {$id} LIMIT 1");
        return $res && $res->num_rows > 0;
    }
}
