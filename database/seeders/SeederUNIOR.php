<?php

namespace Database\Seeders;

use Model\ActiveRecord;
use Model\Inscripcion;
use Model\Materia;
use Model\Modulo;
use Model\Nota;
use Model\Oferta;
use Model\SolicitudRectificacion;
use Model\Usuario;

class SeederUNIOR
{
    public const PASSWORD_DEMO = 'unior2026';
    public const SEMESTRE_DEMO = 8;

    private const DOCENTES = [
        ['Marcelo Vargas', 'marcelo.vargas@demo.test', 'DOC-01', 'docente-01.webp'],
        ['Patricia Colque', 'patricia.colque@demo.test', 'DOC-02', 'docente-05.webp'],
    ];

    private const ESTUDIANTES_DEMO = [
        ['Diego Mamani', 'diego.mamani@demo.test', 'EST-001', 8, 'estudiante-01.webp'],
        ['Kevin Choque', 'kevin.choque@demo.test', 'EST-002', 8, 'estudiante-02.webp'],
        ['Andrea Poma', 'andrea.poma@demo.test', 'EST-003', 8, 'estudiante-08.webp'],
        ['Camila Flores', 'camila.flores@demo.test', 'EST-004', 8, 'estudiante-04.webp'],
        ['Noelia Huanca', 'noelia.huanca@demo.test', 'EST-005', 8, 'estudiante-05.webp'],
        ['Pilar Saavedra', 'est-006@demo.test', 'EST-006', 8, null],
    ];

    public static function ejecutar(bool $limpiar = true): array
    {
        $db = ActiveRecord::db();
        $passwordHash = password_hash(self::PASSWORD_DEMO, PASSWORD_BCRYPT);

        if ($limpiar) {
            foreach (['solicitudes_rectificacion', 'auditoria_notas', 'notas', 'inscripciones', 'ofertas', 'modulos', 'materias', 'usuarios', 'intentos_login'] as $tabla) {
                $db->query("DELETE FROM {$tabla}");
            }
        }

        // 1. Administrativo
        $admin = self::crearUsuario([
            'nombre' => 'Coordinación Académica UNIOR',
            'email' => 'admin@demo.test',
            'codigo' => 'ADM-01',
            'rol' => 'administrativo',
            'password' => $passwordHash,
            'activo' => 1,
            'debe_cambiar_password' => 0,
        ]);

        // 2. 2 docentes de 8.º semestre
        $docentes = [];
        foreach (self::DOCENTES as [$nombre, $email, $codigo, $foto]) {
            $docentes[] = self::crearUsuario([
                'nombre' => $nombre,
                'email' => $email,
                'codigo' => $codigo,
                'rol' => 'docente',
                'foto' => $foto,
                'password' => $passwordHash,
                'activo' => 1,
                'debe_cambiar_password' => 0,
            ]);
        }

        // 3. 6 estudiantes de 8.º semestre (5 con foto + 1 con iniciales)
        $estudiantes = [];
        foreach (self::ESTUDIANTES_DEMO as [$nombre, $email, $codigo, $sem, $foto]) {
            $estudiantes[] = self::crearUsuario([
                'nombre' => $nombre,
                'email' => $email,
                'codigo' => $codigo,
                'rol' => 'estudiante',
                'semestre' => $sem,
                'foto' => $foto,
                'password' => $passwordHash,
                'activo' => 1,
                'debe_cambiar_password' => 0,
            ]);
        }

        // 4. Módulos II/2026 (del Anexo G)
        $modulos = [
            1 => self::crearModulo('II/2026', 1, '2026-07-27', '2026-09-12'),
            2 => self::crearModulo('II/2026', 2, '2026-09-14', '2026-10-31'),
            3 => self::crearModulo('II/2026', 3, '2026-11-03', '2026-12-21'),
        ];

        // 5. Materias y ofertas del 8.º semestre desde docs/referencia/horarios.csv
        $csvPath = __DIR__ . '/../../docs/referencia/horarios.csv';
        if (!is_file($csvPath)) {
            throw new \RuntimeException('No se encontró docs/referencia/horarios.csv');
        }
        $fp = fopen($csvPath, 'r');
        fgetcsv($fp, 0, ',', '"', '\\'); // cabecera
        $colores = Materia::COLORES_SUGERIDOS;
        $materiasCache = [];
        $ofertas = [];
        $indiceColor = 0;

        // Asignación limpia sin choques de horario entre los 2 docentes de 8.º semestre
        $mapaDocentes = [
            'INTELIGENCIA ARTIFICIAL' => 0,
            'REDES DE COMPUTADORAS II' => 1,
            'ADMINISTRACION DE SISTEMAS DE INFORMACION' => 0,
            'AUDITORIA DE SISTEMAS' => null, // queda sin docente para demostrar asignación
            'OPTATIVA III' => 0,
            'METODOLOGIA DE LA INVESTIGACION' => 1,
        ];

        while (($fila = fgetcsv($fp, 0, ',', '"', '\\')) !== false) {
            if (count($fila) < 10) {
                continue;
            }
            [$numMod, $semestre, $turno, $hi, $hf, $nombreMat, $docOriginal, $aula, $fInicio, $fCierre] = array_map('trim', $fila);
            $numMod = (int) $numMod;
            $semestre = (int) $semestre;
            if ($semestre !== self::SEMESTRE_DEMO) {
                continue;
            }

            $claveMat = $semestre . '|' . mb_strtoupper($nombreMat);
            if (!isset($materiasCache[$claveMat])) {
                $mat = new Materia([
                    'nombre' => $nombreMat,
                    'semestre' => $semestre,
                    'color' => $colores[$indiceColor % count($colores)],
                ]);
                $rMat = $mat->guardar();
                $mat->id = (int) $rMat['id'];
                $materiasCache[$claveMat] = $mat;
                $indiceColor++;
            }
            $materia = $materiasCache[$claveMat];
            $modulo = $modulos[$numMod];

            $claveUpper = mb_strtoupper($nombreMat);
            $docIdx = $mapaDocentes[$claveUpper] ?? null;
            $docenteId = null;
            if ($docIdx !== null && isset($docentes[$docIdx])) {
                $candidatoId = (int) $docentes[$docIdx]->id;
                if (Oferta::docenteTieneChoque($candidatoId, (int) $modulo->id, $hi . ':00', $hf . ':00') !== null) {
                    throw new \RuntimeException("Choque inevitable al asignar docente para {$nombreMat} (Módulo {$numMod}).");
                }
                $docenteId = $candidatoId;
            }

            $oferta = new Oferta([
                'materia_id' => (int) $materia->id,
                'modulo_id' => (int) $modulo->id,
                'docente_id' => $docenteId,
                'turno' => $turno,
                'hora_inicio' => $hi,
                'hora_fin' => $hf,
                'aula' => $aula,
                'fecha_cierre' => $fCierre,
            ]);
            $rOf = $oferta->guardar();
            $oferta->id = (int) $rOf['id'];
            $ofertas[] = [
                'oferta' => $oferta,
                'materia' => $materia,
                'modulo_num' => $numMod,
            ];
        }
        fclose($fp);

        // 6. Inscribir los 6 estudiantes de 8.º semestre en las 6 ofertas
        $inscripcionesPorOferta = [];
        $totalInscripciones = 0;
        foreach ($ofertas as $infoOf) {
            /** @var Oferta $of */
            $of = $infoOf['oferta'];
            $nombreUpper = mb_strtoupper($infoOf['materia']->nombre);
            $inscripcionesPorOferta[$nombreUpper] = [];
            foreach ($estudiantes as $est) {
                $ins = new Inscripcion([
                    'oferta_id' => (int) $of->id,
                    'estudiante_id' => (int) $est->id,
                ]);
                $rIns = $ins->guardar();
                $ins->id = (int) $rIns['id'];
                $inscripcionesPorOferta[$nombreUpper][] = [
                    'inscripcion' => $ins,
                    'oferta' => $of,
                ];
                $totalInscripciones++;
            }
        }

        // 7. Generar notas con 1.er parcial (35%), 2.do parcial (35%) y examen final (30%)
        // Publicación directa por el docente; Coordinación conserva rectificación con motivo y auditoría
        $adminId = (int) $admin->id;
        $rectificaciones = 0;

        // Mód 1 - INTELIGENCIA ARTIFICIAL (DOC-01): acta entregada hace 12 días (plazo de 7 días vencido),
        // con 1 rectificación de Coordinación y 1 solicitud pendiente del docente para demostrar el flujo
        if (!empty($inscripcionesPorOferta['INTELIGENCIA ARTIFICIAL'])) {
            $lista = $inscripcionesPorOferta['INTELIGENCIA ARTIFICIAL'];
            $ofertaId = (int) $lista[0]['oferta']->id;
            $docId = (int) $lista[0]['oferta']->docente_id;
            $notasIds = [];
            foreach ($lista as $idx => $item) {
                $p1 = 55 + (($idx * 7) % 35);
                $p2 = 58 + (($idx * 9) % 35);
                $ef = 52 + (($idx * 11) % 38);
                $res = Nota::guardarBorrador((int) $item['inscripcion']->id, $p1, $p2, $ef, $docId);
                $notasIds[$idx] = ['id' => (int) $res['nota']['id'], 'p1' => $p1, 'p2' => $p2, 'ef' => $ef];
            }
            Nota::publicarPorDocente($ofertaId, $docId);

            // Simular entrega hace 12 días para demostrar plazo vencido y solicitud a Coordinación
            $hace12Dias = date('Y-m-d H:i:s', strtotime('-12 days'));
            $db->query("UPDATE ofertas SET entregada_en = '{$hace12Dias}' WHERE id = {$ofertaId}");

            // Rectificación de demostración por Coordinación (conserva valor_original)
            $meta = $notasIds[0];
            $nuevoEf = min(100, $meta['ef'] + 12);
            Nota::rectificar(
                $meta['id'],
                $meta['p1'],
                $meta['p2'],
                $nuevoEf,
                'Corrección de examen final según acta física firmada.',
                $adminId
            );
            $rectificaciones++;

            // Solicitud de rectificación pendiente enviada por DOC-01 tras vencer la semana
            $metaSol = $notasIds[1];
            SolicitudRectificacion::crearSolicitud(
                $metaSol['id'],
                $docId,
                $metaSol['p1'],
                min(100, $metaSol['p2'] + 10),
                $metaSol['ef'],
                'Revisión de 2.do parcial solicitada por el estudiante con respaldo de evaluación.'
            );
        }

        // Mód 1 - REDES DE COMPUTADORAS II (DOC-02): acta entregada hoy (dentro de los 7 días de edición directa)
        if (!empty($inscripcionesPorOferta['REDES DE COMPUTADORAS II'])) {
            $lista = $inscripcionesPorOferta['REDES DE COMPUTADORAS II'];
            $ofertaId = (int) $lista[0]['oferta']->id;
            $docId = (int) $lista[0]['oferta']->docente_id;
            foreach ($lista as $idx => $item) {
                $p1 = 62 + (($idx * 5) % 30);
                $p2 = 64 + (($idx * 6) % 30);
                $ef = 60 + (($idx * 8) % 32);
                Nota::guardarBorrador((int) $item['inscripcion']->id, $p1, $p2, $ef, $docId);
            }
            Nota::publicarPorDocente($ofertaId, $docId);
        }

        // Mód 2 - ADMINISTRACION DE SISTEMAS DE INFORMACION (DOC-01):
        // Notas parciales publicadas progresivamente (1P y/o 2P visibles al estudiante antes del Examen Final)
        if (!empty($inscripcionesPorOferta['ADMINISTRACION DE SISTEMAS DE INFORMACION'])) {
            $lista = $inscripcionesPorOferta['ADMINISTRACION DE SISTEMAS DE INFORMACION'];
            $ofertaId = (int) $lista[0]['oferta']->id;
            $docId = (int) $lista[0]['oferta']->docente_id;
            foreach ($lista as $idx => $item) {
                $p1 = 54 + (($idx * 8) % 36);
                $p2 = $idx < 3 ? (58 + (($idx * 7) % 34)) : '';
                Nota::guardarBorrador((int) $item['inscripcion']->id, $p1, $p2, '', $docId);
            }
            Nota::publicarParcialesPorDocente($ofertaId, $docId);
        }

        // Mód 3 - OPTATIVA III (DOC-01) y METODOLOGIA DE LA INVESTIGACION (DOC-02): mitad en borrador (parciales y completas), mitad sin cargar
        foreach (['OPTATIVA III', 'METODOLOGIA DE LA INVESTIGACION'] as $nombreMat) {
            if (empty($inscripcionesPorOferta[$nombreMat])) {
                continue;
            }
            $lista = $inscripcionesPorOferta[$nombreMat];
            $docId = (int) $lista[0]['oferta']->docente_id;
            foreach ($lista as $idx => $item) {
                if ($idx < 3) {
                    $p1 = 60 + (($idx * 9) % 30);
                    $p2 = $idx < 2 ? (65 + (($idx * 7) % 28)) : '';
                    $ef = $idx === 0 ? (58 + (($idx * 10) % 32)) : '';
                    Nota::guardarBorrador((int) $item['inscripcion']->id, $p1, $p2, $ef, $docId);
                }
            }
        }

        $resEst = $db->query("SELECT estado, COUNT(*) AS n FROM notas GROUP BY estado");
        $reales = ['borrador' => 0, 'enviada' => 0, 'observada' => 0, 'publicada' => 0];
        if ($resEst) {
            while ($f = $resEst->fetch_assoc()) {
                $reales[$f['estado']] = (int) $f['n'];
            }
            $resEst->free();
        }

        return [
            'usuarios' => 1 + count($docentes) + count($estudiantes),
            'materias' => count($materiasCache),
            'modulos' => count($modulos),
            'ofertas' => count($ofertas),
            'inscripciones' => $totalInscripciones,
            'notas' => $reales,
            'rectificaciones' => $rectificaciones,
        ];
    }

    private static function crearUsuario(array $datos): Usuario
    {
        $u = new Usuario($datos);
        $u->password = $datos['password'];
        $r = $u->guardar();
        $u->id = (int) $r['id'];
        return $u;
    }

    private static function crearModulo(string $gestion, int $numero, string $inicio, string $fin): Modulo
    {
        $m = new Modulo([
            'gestion' => $gestion,
            'numero' => $numero,
            'fecha_inicio' => $inicio,
            'fecha_fin' => $fin,
        ]);
        $r = $m->guardar();
        $m->id = (int) $r['id'];
        return $m;
    }
}
