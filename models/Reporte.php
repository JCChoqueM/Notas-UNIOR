<?php

namespace Model;

class Reporte
{
    private static function consultar(string $sql): array
    {
        $res = ActiveRecord::db()->query($sql);
        $lista = [];
        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $lista[] = $fila;
            }
            $res->free();
        }
        return $lista;
    }

    /** 1. Acta por materia y módulo (oferta). */
    public static function actaPorOferta(int $ofertaId): array
    {
        $id = (int) $ofertaId;
        $sql = "SELECT est.codigo AS estudiante_codigo, est.nombre AS estudiante_nombre,
                       est.email AS estudiante_email,
                       n.parcial_1, n.parcial_2, n.examen_final,
                       n.valor, n.valor_original, n.estado, n.observacion, n.publicada_en,
                       val.nombre AS validada_por_nombre
                FROM inscripciones i
                JOIN usuarios est ON est.id = i.estudiante_id
                LEFT JOIN notas n ON n.inscripcion_id = i.id
                LEFT JOIN usuarios val ON val.id = n.validada_por
                WHERE i.oferta_id = {$id}
                ORDER BY est.nombre ASC";
        return self::consultar($sql);
    }

    /** 2. Historial por estudiante (todas sus inscripciones y notas). */
    public static function historialEstudiante(int $estudianteId): array
    {
        $id = (int) $estudianteId;
        $sql = "SELECT mo.gestion, mo.numero AS modulo_numero,
                       m.nombre AS materia_nombre, m.semestre,
                       o.turno, o.aula,
                       doc.nombre AS docente_nombre,
                       n.parcial_1, n.parcial_2, n.examen_final,
                       n.valor, n.valor_original, n.estado, n.observacion, n.publicada_en, n.primera_vista_en
                FROM inscripciones i
                JOIN ofertas o ON o.id = i.oferta_id
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                LEFT JOIN usuarios doc ON doc.id = o.docente_id
                LEFT JOIN notas n ON n.inscripcion_id = i.id
                WHERE i.estudiante_id = {$id}
                ORDER BY mo.gestion DESC, mo.numero ASC, m.semestre ASC, m.nombre ASC";
        return self::consultar($sql);
    }

    /** 3. Estado de publicación por módulo (con días hábiles entre cierre y publicación). */
    public static function estadoPublicacion(?int $moduloId = null): array
    {
        $extra = $moduloId ? 'WHERE o.modulo_id = ' . (int) $moduloId : '';
        $sql = "SELECT o.id AS oferta_id, mo.gestion, mo.numero AS modulo_numero,
                       m.nombre AS materia_nombre, m.semestre,
                       doc.nombre AS docente_nombre,
                       o.turno, o.fecha_cierre,
                       COUNT(DISTINCT i.id) AS total_inscritos,
                       SUM(CASE WHEN n.id IS NULL THEN 1 ELSE 0 END) AS sin_nota,
                       SUM(CASE WHEN n.estado = 'borrador' THEN 1 ELSE 0 END) AS borrador,
                       SUM(CASE WHEN n.estado = 'enviada' THEN 1 ELSE 0 END) AS enviada,
                       SUM(CASE WHEN n.estado = 'observada' THEN 1 ELSE 0 END) AS observada,
                       SUM(CASE WHEN n.estado = 'publicada' THEN 1 ELSE 0 END) AS publicada,
                       MAX(CASE WHEN n.estado = 'publicada' THEN n.publicada_en ELSE NULL END) AS ultima_publicacion
                FROM ofertas o
                JOIN modulos mo ON mo.id = o.modulo_id
                JOIN materias m ON m.id = o.materia_id
                LEFT JOIN usuarios doc ON doc.id = o.docente_id
                LEFT JOIN inscripciones i ON i.oferta_id = o.id
                LEFT JOIN notas n ON n.inscripcion_id = i.id
                {$extra}
                GROUP BY o.id
                ORDER BY mo.gestion DESC, mo.numero ASC, m.semestre ASC, m.nombre ASC";
        $filas = self::consultar($sql);
        foreach ($filas as &$f) {
            $f['dias_habiles'] = diasHabilesEntre($f['fecha_cierre'], $f['ultima_publicacion']);
        }
        unset($f);
        return $filas;
    }

    /** 4. Auditoría de cambios en calificaciones. */
    public static function auditoria(?int $moduloId = null, ?string $accion = null, ?int $ofertaId = null): array
    {
        $filtros = [];
        if ($moduloId !== null && $moduloId > 0) {
            $filtros[] = 'o.modulo_id = ' . (int) $moduloId;
        }
        if ($ofertaId !== null && $ofertaId > 0) {
            $filtros[] = 'o.id = ' . (int) $ofertaId;
        }
        if ($accion !== null && $accion !== '') {
            $aEsc = ActiveRecord::db()->escape_string($accion);
            $filtros[] = "a.accion = '{$aEsc}'";
        }
        $where = $filtros ? 'WHERE ' . implode(' AND ', $filtros) : '';

        $sql = "SELECT a.id, a.accion, a.valor_anterior, a.valor_nuevo, a.motivo, a.created_at,
                       act.nombre AS actor_nombre, act.rol AS actor_rol,
                       est.nombre AS estudiante_nombre, est.codigo AS estudiante_codigo,
                       m.nombre AS materia_nombre, mo.gestion, mo.numero AS modulo_numero
                FROM auditoria_notas a
                JOIN usuarios act ON act.id = a.usuario_id
                JOIN notas n ON n.id = a.nota_id
                JOIN inscripciones i ON i.id = n.inscripcion_id
                JOIN usuarios est ON est.id = i.estudiante_id
                JOIN ofertas o ON o.id = i.oferta_id
                JOIN materias m ON m.id = o.materia_id
                JOIN modulos mo ON mo.id = o.modulo_id
                {$where}
                ORDER BY a.created_at DESC, a.id DESC
                LIMIT 500";
        return self::consultar($sql);
    }
}
