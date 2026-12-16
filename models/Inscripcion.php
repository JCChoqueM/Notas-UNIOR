<?php

namespace Model;

class Inscripcion extends ActiveRecord
{
    protected static $tabla = 'inscripciones';
    protected static $columnasDB = ['id', 'oferta_id', 'estudiante_id', 'creado_en'];

    public $id = null;
    public $oferta_id = 0;
    public $estudiante_id = 0;
    public $creado_en = null;

    public function __construct($args = [])
    {
        $this->id = isset($args['id']) ? (int) $args['id'] : null;
        $this->oferta_id = isset($args['oferta_id']) ? (int) $args['oferta_id'] : 0;
        $this->estudiante_id = isset($args['estudiante_id']) ? (int) $args['estudiante_id'] : 0;
        $this->creado_en = $args['creado_en'] ?? date('Y-m-d H:i:s');
    }

    public static function existe(int $ofertaId, int $estudianteId): bool
    {
        $res = self::$db->query(
            "SELECT id FROM inscripciones WHERE oferta_id = {$ofertaId} AND estudiante_id = {$estudianteId} LIMIT 1"
        );
        return $res && $res->num_rows > 0;
    }

    /** Inscritos en una oferta con su estado de nota (si existe). */
    public static function deOferta(int $ofertaId): array
    {
        $id = (int) $ofertaId;
        $sql = "SELECT i.id AS inscripcion_id, i.oferta_id, i.estudiante_id, i.creado_en,
                       u.nombre AS estudiante_nombre, u.codigo AS estudiante_codigo,
                       u.email AS estudiante_email, u.semestre AS estudiante_semestre,
                       u.foto AS estudiante_foto, u.activo AS estudiante_activo,
                       n.id AS nota_id, n.parcial_1, n.parcial_2, n.examen_final,
                       n.valor, n.valor_original, n.estado AS nota_estado,
                       n.observacion, n.enviada_en, n.publicada_en, n.primera_vista_en
                FROM inscripciones i
                JOIN usuarios u ON u.id = i.estudiante_id
                LEFT JOIN notas n ON n.inscripcion_id = i.id
                WHERE i.oferta_id = {$id}
                ORDER BY u.nombre ASC";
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

    /** Materias inscritas de un estudiante para mostrar en el menú desplegable lateral. */
    public static function deEstudianteParaNav(int $estudianteId): array
    {
        $id = (int) $estudianteId;
        $sql = "SELECT i.id AS inscripcion_id, o.id AS oferta_id, o.docente_id,
                       mo.id AS modulo_id, mo.gestion, mo.numero AS modulo_numero,
                       m.nombre AS materia_nombre, m.color AS materia_color,
                       n.estado AS nota_estado, n.parcial_1, n.parcial_2, n.examen_final,
                       n.valor, n.observacion
                FROM inscripciones i
                JOIN ofertas o ON o.id = i.oferta_id
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                LEFT JOIN notas n ON n.inscripcion_id = i.id
                WHERE i.estudiante_id = {$id}
                ORDER BY mo.gestion DESC, mo.numero ASC, m.nombre ASC";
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

    /** Metadatos de una inscripción específica verificando que pertenezca al estudiante. */
    public static function deEstudiantePorId(int $estudianteId, int $inscripcionId): ?array
    {
        $estId = (int) $estudianteId;
        $insId = (int) $inscripcionId;
        if ($estId <= 0 || $insId <= 0) {
            return null;
        }
        $sql = "SELECT i.id AS inscripcion_id, o.id AS oferta_id, o.docente_id,
                       o.turno, o.hora_inicio, o.hora_fin, o.aula,
                       mo.id AS modulo_id, mo.gestion, mo.numero AS modulo_numero,
                       m.nombre AS materia_nombre, m.semestre, m.color AS materia_color,
                       doc.nombre AS docente_nombre,
                       n.estado AS nota_estado
                FROM inscripciones i
                JOIN ofertas o ON o.id = i.oferta_id
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                LEFT JOIN usuarios doc ON doc.id = o.docente_id
                LEFT JOIN notas n ON n.inscripcion_id = i.id
                WHERE i.id = {$insId} AND i.estudiante_id = {$estId}
                LIMIT 1";
        $res = self::$db->query($sql);
        if (!$res) {
            return null;
        }
        $fila = $res->fetch_assoc();
        $res->free();
        return $fila ?: null;
    }

    /** Inscribe manualmente a un estudiante validando rol activo y sin duplicados. */
    public static function inscribir(int $ofertaId, int $estudianteId): array
    {
        if (!Oferta::find($ofertaId)) {
            return ['ok' => false, 'mensaje' => 'La oferta seleccionada no existe.'];
        }
        $est = Usuario::find($estudianteId);
        if (!$est || $est->rol !== 'estudiante' || !(int) $est->activo) {
            return ['ok' => false, 'mensaje' => 'Solo se puede inscribir a estudiantes activos.'];
        }
        if (self::existe($ofertaId, $estudianteId)) {
            return ['ok' => false, 'mensaje' => 'El estudiante ya está inscrito en esta oferta.'];
        }

        $ins = new self([
            'oferta_id' => $ofertaId,
            'estudiante_id' => $estudianteId,
        ]);
        $r = $ins->guardar();
        if (empty($r['resultado'])) {
            return ['ok' => false, 'mensaje' => 'No se pudo registrar la inscripción.'];
        }
        return ['ok' => true, 'mensaje' => 'Estudiante inscrito.', 'id' => (int) $r['id']];
    }

    /**
     * Importa inscripciones desde contenido CSV/texto (una columna codigo/email o primera columna del CSV).
     * Devuelve resumen ['inscritos' => int, 'omitidos' => int, 'errores' => string[]].
     */
    public static function importarCsv(int $ofertaId, string $contenido): array
    {
        if (!Oferta::find($ofertaId)) {
            return ['ok' => false, 'mensaje' => 'La oferta no existe.', 'inscritos' => 0, 'omitidos' => 0, 'errores' => []];
        }

        $lineas = preg_split('/\r\n|\r|\n/', trim($contenido)) ?: [];
        $inscritos = 0;
        $omitidos = 0;
        $errores = [];

        self::beginTransaction();
        try {
            foreach ($lineas as $idx => $linea) {
                $linea = trim($linea);
                if ($linea === '') {
                    continue;
                }
                // Soporta CSV separado por coma o punto y coma; toma el primer campo
                $sep = str_contains($linea, ';') ? ';' : ',';
                $cols = str_getcsv($linea, $sep, '"', '\\');
                $ident = trim((string) ($cols[0] ?? ''));
                // Quita BOM UTF-8 si viene en la primera línea
                $ident = preg_replace('/^\xEF\xBB\xBF/', '', $ident);
                if ($ident === '') {
                    continue;
                }
                // Salta cabecera típica
                if ($idx === 0 && in_array(mb_strtolower($ident), ['codigo', 'código', 'email', 'correo', 'estudiante', 'identificador'], true)) {
                    continue;
                }

                $u = Usuario::buscarPorIdentificador($ident);
                if (!$u || $u->rol !== 'estudiante' || !(int) $u->activo) {
                    $errores[] = "Línea " . ($idx + 1) . " ({$ident}): estudiante activo no encontrado.";
                    continue;
                }
                if (self::existe($ofertaId, (int) $u->id)) {
                    $omitidos++;
                    continue;
                }
                $ins = new self([
                    'oferta_id' => $ofertaId,
                    'estudiante_id' => (int) $u->id,
                ]);
                $r = $ins->guardar();
                if (!empty($r['resultado'])) {
                    $inscritos++;
                } else {
                    $errores[] = "Línea " . ($idx + 1) . " ({$ident}): no se pudo guardar.";
                }
            }
            self::commit();
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'mensaje' => 'Error al procesar el archivo CSV.', 'inscritos' => 0, 'omitidos' => 0, 'errores' => [$e->getMessage()]];
        }

        return [
            'ok' => true,
            'mensaje' => "Importación completa: {$inscritos} inscritos, {$omitidos} ya inscritos.",
            'inscritos' => $inscritos,
            'omitidos' => $omitidos,
            'errores' => $errores,
        ];
    }
}
