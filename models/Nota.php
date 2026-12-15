<?php

namespace Model;

class Nota extends ActiveRecord
{
    protected static $tabla = 'notas';
    protected static $columnasDB = [
        'id', 'inscripcion_id', 'valor', 'valor_original', 'estado',
        'observacion', 'cargada_por', 'enviada_en', 'validada_por',
        'publicada_en', 'primera_vista_en', 'actualizada_en'
    ];

    public $id = null;
    public $inscripcion_id = 0;
    public $valor = 0;
    public $valor_original = null;
    public $estado = 'borrador';
    public $observacion = null;
    public $cargada_por = null;
    public $enviada_en = null;
    public $validada_por = null;
    public $publicada_en = null;
    public $primera_vista_en = null;
    public $actualizada_en = null;

    public function __construct($args = [])
    {
        $this->id = isset($args['id']) ? (int) $args['id'] : null;
        $this->inscripcion_id = isset($args['inscripcion_id']) ? (int) $args['inscripcion_id'] : 0;
        $this->valor = isset($args['valor']) ? (int) $args['valor'] : 0;
        $this->valor_original = isset($args['valor_original']) && $args['valor_original'] !== '' ? (int) $args['valor_original'] : null;
        $this->estado = $args['estado'] ?? 'borrador';
        $this->observacion = isset($args['observacion']) && trim((string) $args['observacion']) !== '' ? trim((string) $args['observacion']) : null;
        $this->cargada_por = isset($args['cargada_por']) && $args['cargada_por'] !== '' ? (int) $args['cargada_por'] : null;
        $this->enviada_en = $args['enviada_en'] ?? null;
        $this->validada_por = isset($args['validada_por']) && $args['validada_por'] !== '' ? (int) $args['validada_por'] : null;
        $this->publicada_en = $args['publicada_en'] ?? null;
        $this->primera_vista_en = $args['primera_vista_en'] ?? null;
        $this->actualizada_en = $args['actualizada_en'] ?? date('Y-m-d H:i:s');
    }

    /** Valida que el valor sea un entero entre NOTA_MIN (0) y NOTA_MAX (100). */
    public static function parsearValor(mixed $crudo): ?int
    {
        if (is_int($crudo)) {
            return ($crudo >= NOTA_MIN && $crudo <= NOTA_MAX) ? $crudo : null;
        }
        if (!is_string($crudo) && !is_numeric($crudo)) {
            return null;
        }
        $texto = trim((string) $crudo);
        if (!preg_match('/^\d+$/', $texto)) {
            return null;
        }
        $valor = (int) $texto;
        return ($valor >= NOTA_MIN && $valor <= NOTA_MAX) ? $valor : null;
    }

    /**
     * Guarda o actualiza una calificación en estado borrador u observada por el docente titular.
     */
    public static function guardarBorrador(int $inscripcionId, mixed $valorCrudo, int $docenteId): array
    {
        $valor = self::parsearValor($valorCrudo);
        if ($valor === null) {
            return [
                'ok' => false,
                'codigo' => 400,
                'mensaje' => 'La nota debe ser un número entero entre ' . NOTA_MIN . ' y ' . NOTA_MAX . '.',
            ];
        }

        $sql = "SELECT i.id AS inscripcion_id, o.id AS oferta_id, o.docente_id
                FROM inscripciones i
                JOIN ofertas o ON o.id = i.oferta_id
                WHERE i.id = " . (int) $inscripcionId . " LIMIT 1";
        $res = self::$db->query($sql);
        $info = $res ? $res->fetch_assoc() : null;
        if ($res) {
            $res->free();
        }
        if (!$info) {
            return ['ok' => false, 'codigo' => 404, 'mensaje' => 'Inscripción no encontrada.'];
        }
        if ((int) ($info['docente_id'] ?? 0) !== $docenteId) {
            return ['ok' => false, 'codigo' => 403, 'mensaje' => 'No estás asignado a esta materia.'];
        }

        self::beginTransaction();
        try {
            $existente = self::where('inscripcion_id', $inscripcionId);
            if ($existente) {
                if (!in_array($existente->estado, ['borrador', 'observada'], true)) {
                    self::rollback();
                    return [
                        'ok' => false,
                        'codigo' => 409,
                        'mensaje' => 'Solo se pueden editar notas en borrador u observadas.',
                    ];
                }
                $anterior = (int) $existente->valor;
                $existente->valor = $valor;
                $existente->cargada_por = $docenteId;
                $existente->actualizada_en = date('Y-m-d H:i:s');
                if (!$existente->actualizar()) {
                    throw new \RuntimeException('No se pudo actualizar la nota.');
                }
                AuditoriaNota::registrar((int) $existente->id, $docenteId, 'cargar', $anterior, $valor);
                $nota = $existente;
            } else {
                $nota = new self([
                    'inscripcion_id' => $inscripcionId,
                    'valor' => $valor,
                    'estado' => 'borrador',
                    'cargada_por' => $docenteId,
                ]);
                $r = $nota->crear();
                if (empty($r['resultado'])) {
                    throw new \RuntimeException('No se pudo guardar la nota.');
                }
                $nota->id = (int) $r['id'];
                AuditoriaNota::registrar((int) $nota->id, $docenteId, 'cargar', null, $valor);
            }

            self::commit();
            return [
                'ok' => true,
                'codigo' => 200,
                'mensaje' => 'Nota guardada.',
                'nota' => [
                    'id' => (int) $nota->id,
                    'inscripcion_id' => (int) $nota->inscripcion_id,
                    'valor' => (int) $nota->valor,
                    'estado' => $nota->estado,
                ],
            ];
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'codigo' => 500, 'mensaje' => 'No se pudo guardar la nota.'];
        }
    }

    /**
     * Envía todas las notas en borrador u observadas de una oferta a validación administrativa.
     */
    public static function enviarAValidacion(int $ofertaId, int $docenteId): array
    {
        $oferta = Oferta::find($ofertaId);
        if (!$oferta) {
            return ['ok' => false, 'codigo' => 404, 'mensaje' => 'Oferta no encontrada.'];
        }
        if ((int) ($oferta->docente_id ?? 0) !== $docenteId) {
            return ['ok' => false, 'codigo' => 403, 'mensaje' => 'No tienes permiso sobre esta oferta.'];
        }

        $notas = self::SQL(
            "SELECT n.*
             FROM notas n
             JOIN inscripciones i ON i.id = n.inscripcion_id
             WHERE i.oferta_id = {$ofertaId} AND n.estado IN ('borrador', 'observada')"
        );
        if (empty($notas)) {
            return ['ok' => false, 'codigo' => 400, 'mensaje' => 'No hay notas en borrador u observadas para enviar.'];
        }

        $ahora = date('Y-m-d H:i:s');
        self::beginTransaction();
        try {
            foreach ($notas as $n) {
                $n->estado = 'enviada';
                $n->enviada_en = $ahora;
                $n->observacion = null;
                $n->actualizada_en = $ahora;
                if (!$n->actualizar()) {
                    throw new \RuntimeException('Error al enviar nota.');
                }
                AuditoriaNota::registrar((int) $n->id, $docenteId, 'enviar', (int) $n->valor, (int) $n->valor);
            }
            self::commit();
            return [
                'ok' => true,
                'codigo' => 200,
                'mensaje' => count($notas) . ' calificación(es) enviada(s) a validación.',
                'cantidad' => count($notas),
            ];
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'codigo' => 500, 'mensaje' => 'No se pudieron enviar las notas.'];
        }
    }

    /** Devuelve una nota enviada al docente con observación obligatoria. */
    public static function observar(int $notaId, string $motivo, int $adminId): array
    {
        $motivo = trim($motivo);
        if ($motivo === '' || mb_strlen($motivo) > 500) {
            return ['ok' => false, 'codigo' => 400, 'mensaje' => 'Indica el motivo de la observación (máximo 500 caracteres).'];
        }

        $nota = self::find($notaId);
        if (!$nota) {
            return ['ok' => false, 'codigo' => 404, 'mensaje' => 'Nota no encontrada.'];
        }
        if ($nota->estado !== 'enviada') {
            return ['ok' => false, 'codigo' => 409, 'mensaje' => 'Solo se pueden observar notas en estado enviada.'];
        }

        self::beginTransaction();
        try {
            $nota->estado = 'observada';
            $nota->observacion = $motivo;
            $nota->actualizada_en = date('Y-m-d H:i:s');
            if (!$nota->actualizar()) {
                throw new \RuntimeException('No se pudo observar.');
            }
            AuditoriaNota::registrar((int) $nota->id, $adminId, 'observar', (int) $nota->valor, (int) $nota->valor, $motivo);
            self::commit();
            return ['ok' => true, 'codigo' => 200, 'mensaje' => 'Nota observada y devuelta al docente.'];
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'codigo' => 500, 'mensaje' => 'No se pudo observar la nota.'];
        }
    }

    /** Valida y publica una nota individual en estado enviada. */
    public static function validarPublicar(int $notaId, int $adminId): array
    {
        $nota = self::find($notaId);
        if (!$nota) {
            return ['ok' => false, 'codigo' => 404, 'mensaje' => 'Nota no encontrada.'];
        }
        if ($nota->estado !== 'enviada') {
            return ['ok' => false, 'codigo' => 409, 'mensaje' => 'Solo se pueden validar notas en estado enviada.'];
        }

        $ahora = date('Y-m-d H:i:s');
        self::beginTransaction();
        try {
            if ($nota->valor_original === null) {
                $nota->valor_original = (int) $nota->valor;
            }
            $nota->estado = 'publicada';
            $nota->observacion = null;
            $nota->validada_por = $adminId;
            $nota->publicada_en = $ahora;
            $nota->actualizada_en = $ahora;
            if (!$nota->actualizar()) {
                throw new \RuntimeException('No se pudo validar.');
            }
            AuditoriaNota::registrar((int) $nota->id, $adminId, 'validar_publicar', (int) $nota->valor, (int) $nota->valor);
            self::commit();
            return ['ok' => true, 'codigo' => 200, 'mensaje' => 'Nota validada y publicada.'];
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'codigo' => 500, 'mensaje' => 'No se pudo validar la nota.'];
        }
    }

    /** Valida y publica todas las notas enviadas de una oferta en una sola transacción. */
    public static function validarPublicarOferta(int $ofertaId, int $adminId): array
    {
        if (!Oferta::find($ofertaId)) {
            return ['ok' => false, 'codigo' => 404, 'mensaje' => 'Oferta no encontrada.'];
        }
        $notas = self::SQL(
            "SELECT n.*
             FROM notas n
             JOIN inscripciones i ON i.id = n.inscripcion_id
             WHERE i.oferta_id = {$ofertaId} AND n.estado = 'enviada'"
        );
        if (empty($notas)) {
            return ['ok' => false, 'codigo' => 400, 'mensaje' => 'No hay notas enviadas pendientes de validación en esta oferta.'];
        }

        $ahora = date('Y-m-d H:i:s');
        self::beginTransaction();
        try {
            foreach ($notas as $n) {
                if ($n->valor_original === null) {
                    $n->valor_original = (int) $n->valor;
                }
                $n->estado = 'publicada';
                $n->observacion = null;
                $n->validada_por = $adminId;
                $n->publicada_en = $ahora;
                $n->actualizada_en = $ahora;
                if (!$n->actualizar()) {
                    throw new \RuntimeException('Error al publicar.');
                }
                AuditoriaNota::registrar((int) $n->id, $adminId, 'validar_publicar', (int) $n->valor, (int) $n->valor);
            }
            self::commit();
            return [
                'ok' => true,
                'codigo' => 200,
                'mensaje' => count($notas) . ' nota(s) validada(s) y publicada(s).',
                'cantidad' => count($notas),
            ];
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'codigo' => 500, 'mensaje' => 'No se pudieron publicar las notas.'];
        }
    }

    /**
     * Rectifica una nota ya publicada, con motivo obligatorio y dentro de una transacción.
     * Conserva el valor original en valor_original y deja traza en auditoria_notas.
     */
    public static function rectificar(int $notaId, mixed $nuevoValorCrudo, string $motivo, int $adminId): array
    {
        $nuevoValor = self::parsearValor($nuevoValorCrudo);
        if ($nuevoValor === null) {
            return [
                'ok' => false,
                'codigo' => 400,
                'mensaje' => 'La nueva nota debe ser un entero entre ' . NOTA_MIN . ' y ' . NOTA_MAX . '.',
            ];
        }
        $motivo = trim($motivo);
        if ($motivo === '' || mb_strlen($motivo) > 500) {
            return ['ok' => false, 'codigo' => 400, 'mensaje' => 'El motivo de la rectificación es obligatorio (máximo 500 caracteres).'];
        }

        self::beginTransaction();
        try {
            $id = (int) $notaId;
            $res = self::$db->query("SELECT * FROM notas WHERE id = {$id} FOR UPDATE");
            $fila = $res ? $res->fetch_assoc() : null;
            if ($res) {
                $res->free();
            }
            if (!$fila) {
                self::rollback();
                return ['ok' => false, 'codigo' => 404, 'mensaje' => 'Nota no encontrada.'];
            }
            $nota = self::crearObjeto($fila);
            if ($nota->estado !== 'publicada') {
                self::rollback();
                return ['ok' => false, 'codigo' => 409, 'mensaje' => 'Solo se rectifican notas ya publicadas.'];
            }

            $valorAnterior = (int) $nota->valor;
            if ($valorAnterior === $nuevoValor) {
                self::rollback();
                return ['ok' => false, 'codigo' => 400, 'mensaje' => 'El nuevo valor coincide con la calificación actual.'];
            }

            if ($nota->valor_original === null) {
                $nota->valor_original = $valorAnterior;
            }
            $nota->valor = $nuevoValor;
            $nota->actualizada_en = date('Y-m-d H:i:s');
            if (!$nota->actualizar()) {
                throw new \RuntimeException('No se pudo actualizar la nota.');
            }
            if (!AuditoriaNota::registrar((int) $nota->id, $adminId, 'rectificar', $valorAnterior, $nuevoValor, $motivo)) {
                throw new \RuntimeException('No se pudo registrar la auditoría.');
            }

            self::commit();
            return [
                'ok' => true,
                'codigo' => 200,
                'mensaje' => "Calificación rectificada de {$valorAnterior} a {$nuevoValor}.",
                'valor_anterior' => $valorAnterior,
                'valor_nuevo' => $nuevoValor,
                'valor_original' => (int) $nota->valor_original,
            ];
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'codigo' => 500, 'mensaje' => 'No se pudo completar la rectificación.'];
        }
    }

    /** Calificaciones publicadas para un estudiante concreto (nunca expone otros estados ni otros estudiantes). */
    public static function publicadasDeEstudiante(int $estudianteId, ?string $gestion = null, ?int $moduloId = null): array
    {
        $id = (int) $estudianteId;
        $filtros = [
            "i.estudiante_id = {$id}",
            "n.estado = 'publicada'",
        ];
        if ($gestion !== null && $gestion !== '') {
            $gEsc = self::$db->escape_string($gestion);
            $filtros[] = "mo.gestion = '{$gEsc}'";
        }
        if ($moduloId !== null && $moduloId > 0) {
            $filtros[] = 'mo.id = ' . (int) $moduloId;
        }
        $where = implode(' AND ', $filtros);

        $sql = "SELECT n.id AS nota_id, n.inscripcion_id, n.valor, n.valor_original, n.estado,
                       n.publicada_en, n.primera_vista_en,
                       m.nombre AS materia_nombre, m.semestre, m.color AS materia_color,
                       mo.id AS modulo_id, mo.gestion, mo.numero AS modulo_numero,
                       o.turno, o.hora_inicio, o.hora_fin, o.aula,
                       doc.nombre AS docente_nombre
                FROM inscripciones i
                JOIN notas n ON n.inscripcion_id = i.id
                JOIN ofertas o ON o.id = i.oferta_id
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                LEFT JOIN usuarios doc ON doc.id = o.docente_id
                WHERE {$where}
                ORDER BY mo.gestion DESC, mo.numero ASC, m.semestre ASC, m.nombre ASC";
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

    /** Materias inscritas del estudiante cuya nota aún no está publicada (para mostrar estado sin revelar valor). */
    public static function materiasEnCursoEstudiante(int $estudianteId, ?string $gestion = null, ?int $moduloId = null): array
    {
        $id = (int) $estudianteId;
        $filtros = [
            "i.estudiante_id = {$id}",
            "(n.id IS NULL OR n.estado != 'publicada')",
        ];
        if ($gestion !== null && $gestion !== '') {
            $gEsc = self::$db->escape_string($gestion);
            $filtros[] = "mo.gestion = '{$gEsc}'";
        }
        if ($moduloId !== null && $moduloId > 0) {
            $filtros[] = 'mo.id = ' . (int) $moduloId;
        }
        $where = implode(' AND ', $filtros);

        $sql = "SELECT i.id AS inscripcion_id,
                       m.nombre AS materia_nombre, m.semestre, m.color AS materia_color,
                       mo.gestion, mo.numero AS modulo_numero,
                       o.turno, o.aula,
                       doc.nombre AS docente_nombre
                FROM inscripciones i
                LEFT JOIN notas n ON n.inscripcion_id = i.id
                JOIN ofertas o ON o.id = i.oferta_id
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                LEFT JOIN usuarios doc ON doc.id = o.docente_id
                WHERE {$where}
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

    /** Registra la fecha/hora de primera consulta del estudiante sobre sus notas publicadas. */
    public static function marcarPrimeraVistaEstudiante(int $estudianteId): void
    {
        $id = (int) $estudianteId;
        $ahora = date('Y-m-d H:i:s');
        self::$db->query(
            "UPDATE notas n
             JOIN inscripciones i ON i.id = n.inscripcion_id
             SET n.primera_vista_en = '{$ahora}'
             WHERE i.estudiante_id = {$id}
               AND n.estado = 'publicada'
               AND n.primera_vista_en IS NULL"
        );
    }

    /** Consulta puntual de una inscripción solo si pertenece al estudiante y está publicada (PF-08 / PF-13). */
    public static function publicadaIndividual(int $inscripcionId, int $estudianteId): ?array
    {
        $insId = (int) $inscripcionId;
        $estId = (int) $estudianteId;
        $sql = "SELECT n.id AS nota_id, n.inscripcion_id, n.valor, n.estado, n.publicada_en,
                       m.nombre AS materia_nombre, mo.gestion, mo.numero AS modulo_numero
                FROM inscripciones i
                JOIN notas n ON n.inscripcion_id = i.id
                JOIN ofertas o ON o.id = i.oferta_id
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                WHERE i.id = {$insId}
                  AND i.estudiante_id = {$estId}
                  AND n.estado = 'publicada'
                LIMIT 1";
        $res = self::$db->query($sql);
        if (!$res) {
            return null;
        }
        $fila = $res->fetch_assoc();
        $res->free();
        return $fila ?: null;
    }

    /** Notas enviadas pendientes de validación para la bandeja administrativa. */
    public static function bandejaEnviadas(?int $moduloId = null): array
    {
        $extra = $moduloId ? ' AND o.modulo_id = ' . (int) $moduloId : '';
        $sql = "SELECT n.id AS nota_id, n.valor, n.valor_original, n.estado, n.enviada_en,
                       i.id AS inscripcion_id, i.oferta_id,
                       est.nombre AS estudiante_nombre, est.codigo AS estudiante_codigo,
                       m.nombre AS materia_nombre, m.semestre, m.color AS materia_color,
                       mo.gestion, mo.numero AS modulo_numero,
                       doc.nombre AS docente_nombre
                FROM notas n
                JOIN inscripciones i ON i.id = n.inscripcion_id
                JOIN usuarios est ON est.id = i.estudiante_id
                JOIN ofertas o ON o.id = i.oferta_id
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                LEFT JOIN usuarios doc ON doc.id = o.docente_id
                WHERE n.estado = 'enviada'{$extra}
                ORDER BY mo.numero ASC, m.nombre ASC, est.nombre ASC";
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

    /** Notas publicadas disponibles para rectificación administrativa. */
    public static function publicadasParaRectificar(?int $ofertaId = null, string $busqueda = ''): array
    {
        $filtros = ["n.estado = 'publicada'"];
        if ($ofertaId !== null && $ofertaId > 0) {
            $filtros[] = 'o.id = ' . (int) $ofertaId;
        }
        if (trim($busqueda) !== '') {
            $esc = self::$db->escape_string(trim($busqueda));
            $filtros[] = "(est.nombre LIKE '%{$esc}%' OR est.codigo LIKE '%{$esc}%' OR m.nombre LIKE '%{$esc}%')";
        }
        $where = implode(' AND ', $filtros);

        $sql = "SELECT n.id AS nota_id, n.valor, n.valor_original, n.publicada_en,
                       est.nombre AS estudiante_nombre, est.codigo AS estudiante_codigo,
                       m.nombre AS materia_nombre, m.semestre,
                       mo.gestion, mo.numero AS modulo_numero,
                       o.id AS oferta_id,
                       val.nombre AS validada_por_nombre
                FROM notas n
                JOIN inscripciones i ON i.id = n.inscripcion_id
                JOIN usuarios est ON est.id = i.estudiante_id
                JOIN ofertas o ON o.id = i.oferta_id
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                LEFT JOIN usuarios val ON val.id = n.validada_por
                WHERE {$where}
                ORDER BY mo.numero ASC, m.nombre ASC, est.nombre ASC";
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
