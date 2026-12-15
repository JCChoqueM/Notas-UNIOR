<?php

namespace Database\Seeders;

use Model\ActiveRecord;
use Model\AuditoriaNota;
use Model\Inscripcion;
use Model\Materia;
use Model\Modulo;
use Model\Nota;
use Model\Oferta;
use Model\Usuario;

class SeederUNIOR
{
    public const PASSWORD_DEMO = 'unior2026';

    private const DOCENTES = [
        ['Marcelo Vargas', 'marcelo.vargas@demo.test', 'DOC-01', 'docente-01.webp'],
        ['Álvaro Quispe', 'alvaro.quispe@demo.test', 'DOC-02', 'docente-02.webp'],
        ['Sergio Rojas', 'sergio.rojas@demo.test', 'DOC-03', 'docente-03.webp'],
        ['Daniel Ticona', 'daniel.ticona@demo.test', 'DOC-04', 'docente-04.webp'],
        ['Patricia Colque', 'patricia.colque@demo.test', 'DOC-05', 'docente-05.webp'],
        ['Verónica Salinas', 'veronica.salinas@demo.test', 'DOC-06', 'docente-06.webp'],
        ['Lucía Arancibia', 'lucia.arancibia@demo.test', 'DOC-07', 'docente-07.webp'],
        ['Carla Montaño', 'carla.montano@demo.test', 'DOC-08', 'docente-08.webp'],
    ];

    private const ESTUDIANTES_CON_FOTO = [
        ['Diego Mamani', 'diego.mamani@demo.test', 'EST-001', 2, 'estudiante-01.webp'],
        ['Kevin Choque', 'kevin.choque@demo.test', 'EST-002', 2, 'estudiante-02.webp'],
        ['Rodrigo Apaza', 'rodrigo.apaza@demo.test', 'EST-003', 3, 'estudiante-03.webp'],
        ['Camila Flores', 'camila.flores@demo.test', 'EST-004', 4, 'estudiante-04.webp'],
        ['Noelia Huanca', 'noelia.huanca@demo.test', 'EST-005', 5, 'estudiante-05.webp'],
        ['Daniela Cruz', 'daniela.cruz@demo.test', 'EST-006', 6, 'estudiante-06.webp'],
        ['Valeria Nina', 'valeria.nina@demo.test', 'EST-007', 7, 'estudiante-07.webp'],
        ['Andrea Poma', 'andrea.poma@demo.test', 'EST-008', 8, 'estudiante-08.webp'],
        ['Fabiola Zurita', 'fabiola.zurita@demo.test', 'EST-009', 9, 'estudiante-09.webp'],
        ['Mariana Condori', 'mariana.condori@demo.test', 'EST-010', 1, 'estudiante-10.webp'],
    ];

    private const ESTUDIANTES_EXTRA = [
        ['Mateo Gutiérrez', 1], ['Luciano Morales', 1], ['Sofía Herrera', 1], ['Bruno Llanos', 1],
        ['Gabriel Torrico', 2], ['Paola Mendoza', 2], ['Sebastián Chávez', 2], ['Natalia Velasco', 2],
        ['Alejandro Cáceres', 3], ['Renata Álvarez', 3], ['Joaquín Paredes', 3], ['Elena Aguilar', 3],
        ['Nicolás Mercado', 4], ['Valentina Soto', 4], ['Adrián Zeballos', 4], ['Ximena Rocha', 4],
        ['Emilio Arce', 5], ['Isabela Terán', 5], ['Mauricio Rivera', 5], ['Fernanda Siles', 5],
        ['Cristian Bellido', 6], ['Jimena Camacho', 6], ['Esteban Peña', 6], ['Raquel Ayala', 6],
        ['Óscar Villarroel', 7], ['Mónica Delgado', 7], ['Hugo Céspedes', 7],
        ['Pilar Saavedra', 8], ['Iván Zambrana', 8], ['Lorena Bustamante', 9],
    ];

    public static function ejecutar(bool $limpiar = true): array
    {
        $db = ActiveRecord::db();
        $passwordHash = password_hash(self::PASSWORD_DEMO, PASSWORD_BCRYPT);

        if ($limpiar) {
            foreach (['auditoria_notas', 'notas', 'inscripciones', 'ofertas', 'modulos', 'materias', 'usuarios', 'intentos_login'] as $tabla) {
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

        // 2. 8 docentes con foto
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

        // 3. 40 estudiantes (10 con foto + 30 sin foto)
        $estudiantes = [];
        foreach (self::ESTUDIANTES_CON_FOTO as [$nombre, $email, $codigo, $sem, $foto]) {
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
        foreach (self::ESTUDIANTES_EXTRA as $idx => [$nombre, $sem]) {
            $num = $idx + 11;
            $codigo = sprintf('EST-%03d', $num);
            $email = strtolower($codigo) . '@demo.test';
            $estudiantes[] = self::crearUsuario([
                'nombre' => $nombre,
                'email' => $email,
                'codigo' => $codigo,
                'rol' => 'estudiante',
                'semestre' => $sem,
                'foto' => null,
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

        // 5. Materias y 48 ofertas desde docs/referencia/horarios.csv
        $csvPath = __DIR__ . '/../../docs/referencia/horarios.csv';
        if (!is_file($csvPath)) {
            throw new \RuntimeException('No se encontró docs/referencia/horarios.csv');
        }
        $fp = fopen($csvPath, 'r');
        $cabecera = fgetcsv($fp, 0, ',', '"', '\\'); // skip header
        $colores = Materia::COLORES_SUGERIDOS;
        $materiasCache = [];
        $ofertas = [];
        $cargaDocente = array_fill(0, count($docentes), 0);
        $indiceColor = 0;

        while (($fila = fgetcsv($fp, 0, ',', '"', '\\')) !== false) {
            if (count($fila) < 10) {
                continue;
            }
            [$numMod, $semestre, $turno, $hi, $hf, $nombreMat, $docOriginal, $aula, $fInicio, $fCierre] = array_map('trim', $fila);
            $numMod = (int) $numMod;
            $semestre = (int) $semestre;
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

            $docenteId = null;
            // Auditoría de Sistemas queda sin docente asignado según PLAN.md
            if (mb_strtoupper($nombreMat) !== 'AUDITORIA DE SISTEMAS' && $docOriginal !== '') {
                // Ordenar candidatos por menor carga para balancear y evitar choques
                $indices = array_keys($docentes);
                usort($indices, fn($a, $b) => $cargaDocente[$a] <=> $cargaDocente[$b]);

                foreach ($indices as $iDoc) {
                    $candidatoId = (int) $docentes[$iDoc]->id;
                    if (Oferta::docenteTieneChoque($candidatoId, (int) $modulo->id, $hi . ':00', $hf . ':00') === null) {
                        $docenteId = $candidatoId;
                        $cargaDocente[$iDoc]++;
                        break;
                    }
                }
                if ($docenteId === null) {
                    throw new \RuntimeException("Choque inevitable al asignar docente para {$nombreMat} (Módulo {$numMod}).");
                }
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

        // 6. Inscribir estudiantes en ofertas afines a su semestre (y asegurar inscritos en los 3 módulos)
        $estPorSem = [];
        foreach ($estudiantes as $e) {
            $estPorSem[(int) $e->semestre][] = $e;
        }

        $inscripcionesCreadas = [];
        foreach ($ofertas as $infoOf) {
            /** @var Oferta $of */
            $of = $infoOf['oferta'];
            $sem = (int) $infoOf['materia']->semestre;
            $candidatos = $estPorSem[$sem] ?? array_slice($estudiantes, 0, 5);
            foreach ($candidatos as $est) {
                $ins = new Inscripcion([
                    'oferta_id' => (int) $of->id,
                    'estudiante_id' => (int) $est->id,
                ]);
                $rIns = $ins->guardar();
                $ins->id = (int) $rIns['id'];
                $inscripcionesCreadas[] = [
                    'inscripcion' => $ins,
                    'oferta' => $of,
                    'modulo_num' => $infoOf['modulo_num'],
                    'semestre' => $sem,
                ];
            }
        }

        // 7. Generar notas en los 4 estados (borrador, enviada, observada, publicada) y al menos una rectificación
        $adminId = (int) $admin->id;
        $notasMod1 = [];
        $notasMod2 = [];
        $sinNotaPorDocente = [];

        foreach ($inscripcionesCreadas as $idx => $item) {
            /** @var Inscripcion $ins */
            $ins = $item['inscripcion'];
            /** @var Oferta $of */
            $of = $item['oferta'];
            if ($of->docente_id === null) {
                continue;
            }
            $docId = (int) $of->docente_id;
            $modNum = $item['modulo_num'];
            $semMat = (int) $item['semestre'];
            $valor = 45 + (($idx * 11) % 52); // rango realista 45..96

            if ($modNum === 1) {
                $res = Nota::guardarBorrador((int) $ins->id, $valor, $docId);
                $notasMod1[] = [
                    'nota_id' => (int) $res['nota']['id'],
                    'oferta_id' => (int) $of->id,
                    'docente_id' => $docId,
                    'valor' => $valor,
                ];
            } elseif ($modNum === 2) {
                $res = Nota::guardarBorrador((int) $ins->id, $valor, $docId);
                $notasMod2[] = [
                    'nota_id' => (int) $res['nota']['id'],
                    'oferta_id' => (int) $of->id,
                    'docente_id' => $docId,
                    'valor' => $valor,
                    'semestre' => $semMat,
                ];
            } else {
                // Módulo 3: garantizar al menos 2 inscripciones sin nota por docente para pruebas/carga
                $sinNotaPorDocente[$docId] = $sinNotaPorDocente[$docId] ?? 0;
                if ($sinNotaPorDocente[$docId] < 2 || $idx % 4 !== 0) {
                    $sinNotaPorDocente[$docId]++;
                } else {
                    Nota::guardarBorrador((int) $ins->id, $valor, $docId);
                }
            }
        }

        // Enviar módulo 1 completo a validación (una vez por oferta)
        $ofertasMod1Enviadas = [];
        foreach ($notasMod1 as $nm) {
            if (!isset($ofertasMod1Enviadas[$nm['oferta_id']])) {
                Nota::enviarAValidacion($nm['oferta_id'], $nm['docente_id']);
                $ofertasMod1Enviadas[$nm['oferta_id']] = true;
            }
        }

        // Validar/publicar la mayoría del módulo 1, dejar algunas observadas y al menos una rectificación
        $rectificaciones = 0;
        foreach ($notasMod1 as $idx => $nm) {
            if ($idx % 17 === 0) {
                Nota::observar($nm['nota_id'], 'Verificar puntaje de trabajo final antes de publicar.', $adminId);
            } else {
                Nota::validarPublicar($nm['nota_id'], $adminId);
                if ($rectificaciones === 0) {
                    $nuevo = min(100, $nm['valor'] + 6);
                    Nota::rectificar($nm['nota_id'], $nuevo, 'Corrección de transcripción según acta física firmada.', $adminId);
                    $rectificaciones++;
                }
            }
        }

        // En módulo 2: asegurar que Semestre 1 tenga una oferta publicada (para que EST-010..014 tengan historial publicado),
        // que cada docente tenga al menos una oferta enviada a validación, y el resto quede en borrador.
        $ofertasMod2 = [];
        foreach ($notasMod2 as $nm) {
            $ofertasMod2[$nm['oferta_id']] = [
                'docente_id' => $nm['docente_id'],
                'semestre' => $nm['semestre'],
            ];
        }

        $docenteTieneEnviada = [];
        $sem1Publicado = false;
        $ofertasMod2Publicar = [];
        $ofertasMod2Enviar = [];

        foreach ($ofertasMod2 as $ofId => $meta) {
            $ofId = (int) $ofId;
            $docId = (int) $meta['docente_id'];
            if (!$sem1Publicado && $meta['semestre'] === 1) {
                $ofertasMod2Publicar[$ofId] = $docId;
                $sem1Publicado = true;
            } elseif (!isset($docenteTieneEnviada[$docId])) {
                $ofertasMod2Enviar[$ofId] = $docId;
                $docenteTieneEnviada[$docId] = true;
            }
        }

        foreach ($ofertasMod2Publicar as $ofId => $docId) {
            Nota::enviarAValidacion($ofId, $docId);
            foreach ($notasMod2 as $nm) {
                if ($nm['oferta_id'] === $ofId) {
                    Nota::validarPublicar($nm['nota_id'], $adminId);
                }
            }
        }
        foreach ($ofertasMod2Enviar as $ofId => $docId) {
            Nota::enviarAValidacion($ofId, $docId);
        }

        // Recalcular conteos reales desde BD para exactitud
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
            'inscripciones' => count($inscripcionesCreadas),
            'notas' => $reales,
            'rectificaciones' => $rectificaciones,
        ];
    }

    private static function crearUsuario(array $datos): Usuario
    {
        $u = new Usuario($datos);
        // La contraseña ya viene con hash bcrypt listo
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
