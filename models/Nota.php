<?php

namespace Model;

class Nota extends ActiveRecord
{
    protected static $tabla = 'notas';
    protected static $columnasDB = [
        'id', 'inscripcion_id', 'parcial_1', 'parcial_2', 'examen_final',
        'valor', 'valor_original', 'estado',
        'observacion', 'cargada_por', 'enviada_en', 'validada_por',
        'publicada_en', 'primera_vista_en', 'actualizada_en'
    ];

    public $id = null;
    public $inscripcion_id = 0;
    public $parcial_1 = null;
    public $parcial_2 = null;
    public $examen_final = null;
    public $valor = null;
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
        $this->parcial_1 = isset($args['parcial_1']) && $args['parcial_1'] !== '' ? (int) $args['parcial_1'] : null;
        $this->parcial_2 = isset($args['parcial_2']) && $args['parcial_2'] !== '' ? (int) $args['parcial_2'] : null;
        $this->examen_final = isset($args['examen_final']) && $args['examen_final'] !== '' ? (int) $args['examen_final'] : null;
        if (isset($args['valor']) && $args['valor'] !== '') {
            $this->valor = (int) $args['valor'];
        } elseif ($this->parcial_1 !== null && $this->parcial_2 !== null && $this->examen_final !== null) {
            $this->valor = self::calcularFinal($this->parcial_1, $this->parcial_2, $this->examen_final);
        } else {
            $this->valor = null;
        }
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

    /** Calcula la nota final ponderada: 1P 35%, 2P 35%, Final 30%. */
    public static function calcularFinal(int $p1, int $p2, int $ef): int
    {
        return (int) round(($p1 * PESO_PARCIAL_1 + $p2 * PESO_PARCIAL_2 + $ef * PESO_EXAMEN_FINAL) / 100);
    }

    /** Devuelve la etiqueta de resultado considerando abandono (nota 0 sin registrar al enviar). */
    public static function etiquetaResultado(?int $valor, ?string $observacion = null, string $siNull = 'Pendiente'): string
    {
        if ($valor === null) {
            return $siNull;
        }
        if (trim((string) $observacion) === 'Abandono') {
            return 'Abandono';
        }
        return $valor >= NOTA_APROBACION ? 'Aprobado' : 'Reprobado';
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

    /** Parsea un componente opcional (vacío => null; con dato => entero 0..100). */
    public static function parsearComponenteOpcional(mixed $crudo): array
    {
        if ($crudo === null) {
            return ['ok' => true, 'valor' => null];
        }
        if (!is_int($crudo) && trim((string) $crudo) === '') {
            return ['ok' => true, 'valor' => null];
        }
        $v = self::parsearValor($crudo);
        return $v === null ? ['ok' => false, 'valor' => null] : ['ok' => true, 'valor' => $v];
    }

    /** Cuenta cuántos de los 3 componentes están llenados (0..3). */
    public static function contarComponentes(?int $p1, ?int $p2, ?int $ef): int
    {
        return ($p1 !== null ? 1 : 0) + ($p2 !== null ? 1 : 0) + ($ef !== null ? 1 : 0);
    }

    /** Calcula el avance ponderado acumulado con los parciales cargados hasta el momento. */
    public static function acumuladoParcial(?int $p1, ?int $p2, ?int $ef): array
    {
        $llenos = self::contarComponentes($p1, $p2, $ef);
        $puntos = 0.0;
        $peso = 0;
        if ($p1 !== null) {
            $puntos += ($p1 * PESO_PARCIAL_1) / 100;
            $peso += PESO_PARCIAL_1;
        }
        if ($p2 !== null) {
            $puntos += ($p2 * PESO_PARCIAL_2) / 100;
            $peso += PESO_PARCIAL_2;
        }
        if ($ef !== null) {
            $puntos += ($ef * PESO_EXAMEN_FINAL) / 100;
            $peso += PESO_EXAMEN_FINAL;
        }
        return [
            'llenos' => $llenos,
            'puntos' => round($puntos, 1),
            'peso_evaluado' => $peso,
        ];
    }

    /**
     * Guarda o actualiza una calificación (permite cargar 1, 2 o 3 parciales; calcula Final solo al tener los 3).
     * También permite edición directa por el docente si aún no entregó el acta o está dentro de 1 semana.
     */
    public static function guardarBorrador(
        int $inscripcionId,
        mixed $p1Crudo,
        mixed $p2Crudo,
        mixed $efCrudo,
        int $docenteId
    ): array {
        $rp1 = self::parsearComponenteOpcional($p1Crudo);
        $rp2 = self::parsearComponenteOpcional($p2Crudo);
        $ref = self::parsearComponenteOpcional($efCrudo);
        if (!$rp1['ok'] || !$rp2['ok'] || !$ref['ok']) {
            return [
                'ok' => false,
                'codigo' => 400,
                'mensaje' => 'Cada calificación ingresada debe ser un entero entre ' . NOTA_MIN . ' y ' . NOTA_MAX . '.',
            ];
        }
        $p1 = $rp1['valor'];
        $p2 = $rp2['valor'];
        $ef = $ref['valor'];
        $llenos = self::contarComponentes($p1, $p2, $ef);
        if ($llenos === 0) {
            return [
                'ok' => false,
                'codigo' => 400,
                'mensaje' => 'Ingresa al menos una calificación (1.er parcial, 2.do parcial o examen final).',
            ];
        }
        $valor = $llenos === 3 ? self::calcularFinal($p1, $p2, $ef) : null;

        $sql = "SELECT i.id AS inscripcion_id, o.id AS oferta_id, o.docente_id, o.entregada_en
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

        $edicion = Oferta::estadoEdicionDocente($info['entregada_en'] ?? null);
        if (!$edicion['puede_editar']) {
            return [
                'ok' => false,
                'codigo' => 403,
                'mensaje' => 'El plazo de 1 semana posterior a la entrega ha vencido. Solicita el cambio a Coordinación.',
            ];
        }
        if ($edicion['entregada'] && $llenos < 3) {
            return [
                'ok' => false,
                'codigo' => 400,
                'mensaje' => 'El acta ya fue entregada: los tres componentes deben quedar completos (usa 0 si no asistió).',
            ];
        }

        self::beginTransaction();
        try {
            $existente = self::where('inscripcion_id', $inscripcionId);
            if ($existente) {
                $yaPublicada = $existente->estado === 'publicada';
                if (!in_array($existente->estado, ['borrador', 'observada', 'publicada'], true)) {
                    self::rollback();
                    return [
                        'ok' => false,
                        'codigo' => 409,
                        'mensaje' => 'Estado de calificación no editable.',
                    ];
                }
                $anterior = $existente->valor !== null ? (int) $existente->valor : null;
                $existente->parcial_1 = $p1;
                $existente->parcial_2 = $p2;
                $existente->examen_final = $ef;
                $existente->valor = $valor;
                $existente->cargada_por = $docenteId;
                if ($yaPublicada && $existente->observacion === 'Abandono' && (($p1 ?? 0) > 0 || ($p2 ?? 0) > 0 || ($ef ?? 0) > 0)) {
                    $existente->observacion = null;
                }
                $existente->actualizada_en = date('Y-m-d H:i:s');
                if (!$existente->actualizar()) {
                    throw new \RuntimeException('No se pudo actualizar la nota.');
                }
                $accionAud = $yaPublicada ? 'editar_en_plazo' : 'cargar';
                $motivoAud = $yaPublicada
                    ? ($edicion['entregada'] ? 'Edición docente dentro de la semana de entrega' : 'Actualización de nota parcial publicada')
                    : null;
                AuditoriaNota::registrar((int) $existente->id, $docenteId, $accionAud, $anterior, $valor, $motivoAud);
                $nota = $existente;
            } else {
                $nota = new self([
                    'inscripcion_id' => $inscripcionId,
                    'parcial_1' => $p1,
                    'parcial_2' => $p2,
                    'examen_final' => $ef,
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
            $msg = $valor !== null
                ? "Calificación guardada (Final: {$valor})."
                : "Nota parcial guardada ({$llenos}/3 evaluaciones cargadas).";
            return [
                'ok' => true,
                'codigo' => 200,
                'mensaje' => $msg,
                'nota' => [
                    'id' => (int) $nota->id,
                    'inscripcion_id' => (int) $nota->inscripcion_id,
                    'parcial_1' => $nota->parcial_1,
                    'parcial_2' => $nota->parcial_2,
                    'examen_final' => $nota->examen_final,
                    'valor' => $nota->valor,
                    'componentes_llenos' => $llenos,
                    'estado' => $nota->estado,
                ],
            ];
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'codigo' => 500, 'mensaje' => 'No se pudo guardar la nota.'];
        }
    }

    /**
     * Publica progresivamente las notas cargadas (1/3, 2/3 o 3/3) sin exigir que todas estén llenas ni cerrar el acta.
     */
    public static function publicarParcialesPorDocente(int $ofertaId, int $docenteId): array
    {
        $oferta = Oferta::find($ofertaId);
        if (!$oferta) {
            return ['ok' => false, 'codigo' => 404, 'mensaje' => 'Oferta no encontrada.'];
        }
        if ((int) ($oferta->docente_id ?? 0) !== $docenteId) {
            return ['ok' => false, 'codigo' => 403, 'mensaje' => 'No tienes permiso sobre esta oferta.'];
        }
        $edicion = Oferta::estadoEdicionDocente($oferta->entregada_en ?? null);
        if (!$edicion['puede_editar']) {
            return [
                'ok' => false,
                'codigo' => 403,
                'mensaje' => 'El plazo de 1 semana posterior a la entrega ha vencido. Solicita los cambios a Coordinación.',
            ];
        }

        $notas = self::SQL(
            "SELECT n.*
             FROM notas n
             JOIN inscripciones i ON i.id = n.inscripcion_id
             WHERE i.oferta_id = {$ofertaId}
               AND n.estado IN ('borrador', 'observada', 'enviada')
               AND (n.parcial_1 IS NOT NULL OR n.parcial_2 IS NOT NULL OR n.examen_final IS NOT NULL)"
        );
        if (empty($notas)) {
            return ['ok' => false, 'codigo' => 400, 'mensaje' => 'No hay notas nuevas en borrador para publicar.'];
        }

        $ahora = date('Y-m-d H:i:s');
        $parciales = 0;
        $completas = 0;
        self::beginTransaction();
        try {
            foreach ($notas as $n) {
                $llenos = self::contarComponentes($n->parcial_1, $n->parcial_2, $n->examen_final);
                $n->valor = $llenos === 3 ? self::calcularFinal((int) $n->parcial_1, (int) $n->parcial_2, (int) $n->examen_final) : null;
                if ($n->valor !== null && $n->valor_original === null) {
                    $n->valor_original = (int) $n->valor;
                }
                if ($n->enviada_en === null) {
                    $n->enviada_en = $ahora;
                }
                $n->estado = 'publicada';
                $n->observacion = null;
                $n->validada_por = $docenteId;
                if ($n->publicada_en === null) {
                    $n->publicada_en = $ahora;
                }
                $n->actualizada_en = $ahora;
                if (!$n->actualizar()) {
                    throw new \RuntimeException('Error al publicar nota.');
                }
                $motivo = $llenos < 3 ? "Publicación parcial ({$llenos}/3)" : null;
                AuditoriaNota::registrar((int) $n->id, $docenteId, 'validar_publicar', $n->valor, $n->valor, $motivo);
                if ($llenos === 3) {
                    $completas++;
                } else {
                    $parciales++;
                }
            }
            self::commit();
            $total = count($notas);
            $detalle = [];
            if ($completas > 0) {
                $detalle[] = "{$completas} con Nota Final";
            }
            if ($parciales > 0) {
                $detalle[] = "{$parciales} como nota parcial";
            }
            return [
                'ok' => true,
                'codigo' => 200,
                'mensaje' => "{$total} calificación(es) publicada(s) (" . implode(', ', $detalle) . ').',
                'cantidad' => $total,
            ];
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'codigo' => 500, 'mensaje' => 'No se pudieron publicar las calificaciones.'];
        }
    }

    /**
     * Entrega el acta final de la oferta:
     * - Si las 3 notas están vacías => Abandono (0/0/0 -> Final 0).
     * - Si dio 1 o 2 evaluaciones y faltan las otras => completa las faltantes con 0 y calcula Nota Final.
     * - Inicia la ventana de 1 semana (7 días) para edición directa del docente.
     */
    public static function entregarActaPorDocente(int $ofertaId, int $docenteId, array $abandonoInscripcionIds = []): array
    {
        $oferta = Oferta::find($ofertaId);
        if (!$oferta) {
            return ['ok' => false, 'codigo' => 404, 'mensaje' => 'Oferta no encontrada.'];
        }
        if ((int) ($oferta->docente_id ?? 0) !== $docenteId) {
            return ['ok' => false, 'codigo' => 403, 'mensaje' => 'No tienes permiso sobre esta oferta.'];
        }
        $edicion = Oferta::estadoEdicionDocente($oferta->entregada_en ?? null);
        if (!$edicion['puede_editar']) {
            return [
                'ok' => false,
                'codigo' => 403,
                'mensaje' => 'El plazo de 1 semana posterior a la entrega ha vencido. Solicita los cambios a Coordinación.',
            ];
        }

        $resIns = self::$db->query(
            "SELECT i.id AS inscripcion_id, n.id AS nota_id
             FROM inscripciones i
             LEFT JOIN notas n ON n.inscripcion_id = i.id
             WHERE i.oferta_id = {$ofertaId}
             ORDER BY i.id ASC"
        );
        $filas = [];
        if ($resIns) {
            while ($f = $resIns->fetch_assoc()) {
                $filas[] = $f;
            }
            $resIns->free();
        }
        if (empty($filas)) {
            return ['ok' => false, 'codigo' => 400, 'mensaje' => 'No hay estudiantes inscritos en esta oferta.'];
        }

        $abandonoSet = array_flip(array_map('intval', $abandonoInscripcionIds));
        $ahora = date('Y-m-d H:i:s');
        $finalizadas = 0;
        $abandonos = 0;
        $completadasConCero = 0;

        self::beginTransaction();
        try {
            foreach ($filas as $f) {
                $insId = (int) $f['inscripcion_id'];
                $notaId = $f['nota_id'] !== null ? (int) $f['nota_id'] : null;

                if ($notaId !== null) {
                    $n = self::find($notaId);
                    if (!$n) {
                        continue;
                    }
                    $sinDatos = isset($abandonoSet[$insId])
                        || ($n->parcial_1 === null && $n->parcial_2 === null && $n->examen_final === null);

                    if ($sinDatos) {
                        $anterior = $n->valor !== null ? (int) $n->valor : null;
                        $n->parcial_1 = 0;
                        $n->parcial_2 = 0;
                        $n->examen_final = 0;
                        $n->valor = 0;
                        if ($n->valor_original === null) {
                            $n->valor_original = 0;
                        }
                        if ($n->enviada_en === null) {
                            $n->enviada_en = $ahora;
                        }
                        $n->estado = 'publicada';
                        $n->observacion = 'Abandono';
                        $n->validada_por = $docenteId;
                        if ($n->publicada_en === null) {
                            $n->publicada_en = $ahora;
                        }
                        $n->actualizada_en = $ahora;
                        if (!$n->actualizar()) {
                            throw new \RuntimeException('Error al registrar abandono.');
                        }
                        AuditoriaNota::registrar((int) $n->id, $docenteId, 'validar_publicar', $anterior, 0, 'Abandono (sin notas al entregar acta)');
                        $abandonos++;
                        $finalizadas++;
                    } else {
                        $incompleta = $n->parcial_1 === null || $n->parcial_2 === null || $n->examen_final === null;
                        $anterior = $n->valor !== null ? (int) $n->valor : null;
                        $necesitaUpdate = $incompleta || $n->estado !== 'publicada' || $n->valor === null;
                        if ($incompleta) {
                            $n->parcial_1 = $n->parcial_1 ?? 0;
                            $n->parcial_2 = $n->parcial_2 ?? 0;
                            $n->examen_final = $n->examen_final ?? 0;
                            $completadasConCero++;
                        }
                        $n->valor = self::calcularFinal((int) $n->parcial_1, (int) $n->parcial_2, (int) $n->examen_final);
                        if ($n->valor_original === null) {
                            $n->valor_original = (int) $n->valor;
                        }
                        if ($n->enviada_en === null) {
                            $n->enviada_en = $ahora;
                        }
                        $n->estado = 'publicada';
                        if ($n->observacion !== 'Abandono') {
                            $n->observacion = null;
                        }
                        $n->validada_por = $docenteId;
                        if ($n->publicada_en === null) {
                            $n->publicada_en = $ahora;
                        }
                        $n->actualizada_en = $ahora;
                        if ($necesitaUpdate) {
                            if (!$n->actualizar()) {
                                throw new \RuntimeException('Error al finalizar acta.');
                            }
                            $motivo = $incompleta ? 'Cierre de acta (0 en evaluaciones sin asistir)' : null;
                            AuditoriaNota::registrar((int) $n->id, $docenteId, 'validar_publicar', $anterior, (int) $n->valor, $motivo);
                        }
                        $finalizadas++;
                    }
                } else {
                    $n = new self([
                        'inscripcion_id' => $insId,
                        'parcial_1' => 0,
                        'parcial_2' => 0,
                        'examen_final' => 0,
                        'valor' => 0,
                        'valor_original' => 0,
                        'estado' => 'publicada',
                        'observacion' => 'Abandono',
                        'cargada_por' => $docenteId,
                        'enviada_en' => $ahora,
                        'validada_por' => $docenteId,
                        'publicada_en' => $ahora,
                        'actualizada_en' => $ahora,
                    ]);
                    $r = $n->crear();
                    if (empty($r['resultado'])) {
                        throw new \RuntimeException('Error al registrar abandono.');
                    }
                    $n->id = (int) $r['id'];
                    AuditoriaNota::registrar((int) $n->id, $docenteId, 'validar_publicar', null, 0, 'Abandono (sin notas al entregar acta)');
                    $abandonos++;
                    $finalizadas++;
                }
            }

            if ($oferta->entregada_en === null) {
                self::$db->query("UPDATE ofertas SET entregada_en = '{$ahora}' WHERE id = {$ofertaId}");
            }

            self::commit();
            $extras = [];
            if ($abandonos > 0) {
                $extras[] = "{$abandonos} por abandono (0)";
            }
            if ($completadasConCero > 0) {
                $extras[] = "{$completadasConCero} completada(s) con 0 en evaluaciones sin asistir";
            }
            $sufijo = $extras ? ' (' . implode(', ', $extras) . ')' : '';
            return [
                'ok' => true,
                'codigo' => 200,
                'mensaje' => "Acta entregada: {$finalizadas} calificación(es) finalizada(s){$sufijo}. Tienes " . DIAS_EDICION_DOCENTE . ' días para editar directamente.',
                'cantidad' => $finalizadas,
                'abandonos' => $abandonos,
                'completadas_cero' => $completadasConCero,
            ];
        } catch (\Throwable $e) {
            self::rollback();
            return ['ok' => false, 'codigo' => 500, 'mensaje' => 'No se pudo entregar el acta.'];
        }
    }

    /** Compatibilidad: entrega y finaliza el acta completa de una oferta. */
    public static function publicarPorDocente(int $ofertaId, int $docenteId, array $abandonoInscripcionIds = []): array
    {
        return self::entregarActaPorDocente($ofertaId, $docenteId, $abandonoInscripcionIds);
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
     * Rectifica una nota ya publicada (por parciales 35/35/30 o valor directo), con motivo obligatorio.
     * Conserva el valor original en valor_original y deja traza en auditoria_notas.
     */
    public static function rectificar(
        int $notaId,
        mixed $p1Crudo,
        mixed $p2Crudo,
        mixed $efCrudo,
        string $motivo,
        int $adminId,
        mixed $valorDirectoCrudo = null
    ): array {
        $usaParciales = $p1Crudo !== null && $p2Crudo !== null && $efCrudo !== null
            && $p1Crudo !== '' && $p2Crudo !== '' && $efCrudo !== '';

        $p1 = $p2 = $ef = null;
        if ($usaParciales) {
            $p1 = self::parsearValor($p1Crudo);
            $p2 = self::parsearValor($p2Crudo);
            $ef = self::parsearValor($efCrudo);
            if ($p1 === null || $p2 === null || $ef === null) {
                return [
                    'ok' => false,
                    'codigo' => 400,
                    'mensaje' => '1.er parcial, 2.do parcial y examen final deben ser enteros entre ' . NOTA_MIN . ' y ' . NOTA_MAX . '.',
                ];
            }
            $nuevoValor = self::calcularFinal($p1, $p2, $ef);
        } else {
            $nuevoValor = self::parsearValor($valorDirectoCrudo);
            if ($nuevoValor === null) {
                return [
                    'ok' => false,
                    'codigo' => 400,
                    'mensaje' => 'La nueva nota debe ser un entero entre ' . NOTA_MIN . ' y ' . NOTA_MAX . '.',
                ];
            }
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

            $valorAnterior = $nota->valor !== null ? (int) $nota->valor : null;
            $cambioParcial = $usaParciales && (
                $nota->parcial_1 === null || (int) $nota->parcial_1 !== $p1 ||
                $nota->parcial_2 === null || (int) $nota->parcial_2 !== $p2 ||
                $nota->examen_final === null || (int) $nota->examen_final !== $ef
            );
            if ($valorAnterior !== null && $valorAnterior === $nuevoValor && !$cambioParcial) {
                self::rollback();
                return ['ok' => false, 'codigo' => 400, 'mensaje' => 'El nuevo valor coincide con la calificación actual.'];
            }

            if ($nota->valor_original === null) {
                $nota->valor_original = $valorAnterior ?? $nuevoValor;
            }
            if ($usaParciales) {
                $nota->parcial_1 = $p1;
                $nota->parcial_2 = $p2;
                $nota->examen_final = $ef;
            }
            $nota->valor = $nuevoValor;
            if ($nota->observacion === 'Abandono') {
                $nota->observacion = null;
            }
            $nota->actualizada_en = date('Y-m-d H:i:s');
            if (!$nota->actualizar()) {
                throw new \RuntimeException('No se pudo actualizar la nota.');
            }
            if (!AuditoriaNota::registrar((int) $nota->id, $adminId, 'rectificar', $valorAnterior, $nuevoValor, $motivo)) {
                throw new \RuntimeException('No se pudo registrar la auditoría.');
            }

            self::commit();
            $msgAnterior = $valorAnterior !== null ? (string) $valorAnterior : 'Parcial';
            return [
                'ok' => true,
                'codigo' => 200,
                'mensaje' => "Calificación rectificada de {$msgAnterior} a {$nuevoValor}.",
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
    public static function publicadasDeEstudiante(int $estudianteId, ?string $gestion = null, ?int $moduloId = null, ?int $inscripcionId = null): array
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
        if ($inscripcionId !== null && $inscripcionId > 0) {
            $filtros[] = 'i.id = ' . (int) $inscripcionId;
        }
        $where = implode(' AND ', $filtros);

        $sql = "SELECT n.id AS nota_id, n.inscripcion_id, n.parcial_1, n.parcial_2, n.examen_final,
                       n.valor, n.valor_original, n.estado, n.observacion,
                       n.publicada_en, n.primera_vista_en,
                       m.nombre AS materia_nombre, m.semestre, m.color AS materia_color,
                       mo.id AS modulo_id, mo.gestion, mo.numero AS modulo_numero,
                       o.docente_id, o.turno, o.hora_inicio, o.hora_fin, o.aula,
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
    public static function materiasEnCursoEstudiante(int $estudianteId, ?string $gestion = null, ?int $moduloId = null, ?int $inscripcionId = null): array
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
        if ($inscripcionId !== null && $inscripcionId > 0) {
            $filtros[] = 'i.id = ' . (int) $inscripcionId;
        }
        $where = implode(' AND ', $filtros);

        $sql = "SELECT i.id AS inscripcion_id,
                       m.nombre AS materia_nombre, m.semestre, m.color AS materia_color,
                       mo.id AS modulo_id, mo.gestion, mo.numero AS modulo_numero,
                       o.docente_id, o.turno, o.hora_inicio, o.hora_fin, o.aula,
                       doc.nombre AS docente_nombre,
                       (CASE WHEN n.id IS NULL THEN 'sin_cargar' ELSE 'en_borrador' END) AS estado_publicacion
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
        $sql = "SELECT n.id AS nota_id, n.inscripcion_id, n.parcial_1, n.parcial_2, n.examen_final,
                       n.valor, n.estado, n.observacion, n.publicada_en,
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
        $sql = "SELECT n.id AS nota_id, n.parcial_1, n.parcial_2, n.examen_final,
                       n.valor, n.valor_original, n.estado, n.enviada_en,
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

        $sql = "SELECT n.id AS nota_id, n.parcial_1, n.parcial_2, n.examen_final,
                       n.valor, n.valor_original, n.observacion, n.publicada_en,
                       est.nombre AS estudiante_nombre, est.codigo AS estudiante_codigo,
                       m.nombre AS materia_nombre, m.semestre,
                       mo.gestion, mo.numero AS modulo_numero,
                       o.id AS oferta_id, o.entregada_en,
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
