<?php

declare(strict_types=1);

use Database\Seeders\SeederUNIOR;
use Model\ActiveRecord;
use Model\AuditoriaNota;
use Model\Inscripcion;
use Model\Nota;
use Model\Oferta;
use Model\Reporte;
use Model\Usuario;
use PHPUnit\Framework\TestCase;

final class NotasUniorTest extends TestCase
{
    private const BASE_URL = 'http://127.0.0.1';
    private static bool $seeded = false;

    public static function setUpBeforeClass(): void
    {
        if (!self::$seeded) {
            SeederUNIOR::ejecutar(true);
            self::$seeded = true;
        }
    }

    public static function tearDownAfterClass(): void
    {
        // Dejar la BD limpia con el seeder oficial UNIOR tras ejecutar la suite
        SeederUNIOR::ejecutar(true);
    }

    private function nuevoCookieJar(): string
    {
        $jar = tempnam(sys_get_temp_dir(), 'unior_cookie_');
        register_shutdown_function(static function () use ($jar): void {
            if (is_file($jar)) {
                @unlink($jar);
            }
        });
        return $jar;
    }

    /**
     * Ejecuta una petición HTTP real contra Apache dentro del contenedor.
     * @return array{status:int, location:string, body:string}
     */
    private function http(string $method, string $path, array $data = [], ?string $cookieJar = null, array $headers = []): array
    {
        $ch = curl_init(self::BASE_URL . $path);
        $respHeaders = [];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HEADERFUNCTION => static function ($curl, string $headerLine) use (&$respHeaders): int {
                $len = strlen($headerLine);
                $parts = explode(':', $headerLine, 2);
                if (count($parts) === 2) {
                    $respHeaders[strtolower(trim($parts[0]))] = trim($parts[1]);
                }
                return $len;
            },
        ]);

        if ($cookieJar !== null) {
            curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieJar);
            curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieJar);
        }

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        }

        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }

        $body = (string) curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

        return [
            'status' => $status,
            'location' => $respHeaders['location'] ?? '',
            'body' => $body,
        ];
    }

    private function extraerCsrf(string $html): string
    {
        if (preg_match('/name="csrf"\s+value="([a-f0-9]+)"/i', $html, $m)) {
            return $m[1];
        }
        if (preg_match('/window\.CSRF\s*=\s*"([a-f0-9]+)"/i', $html, $m)) {
            return $m[1];
        }
        $this->fail('No se encontró token CSRF en la respuesta HTML.');
    }

    /** Inicia sesión por HTTP y devuelve [cookieJar, csrfToken, loginResponse]. */
    private function loginHttp(string $identificador, string $password): array
    {
        $jar = $this->nuevoCookieJar();
        $getLogin = $this->http('GET', '/', [], $jar);
        $csrf = $this->extraerCsrf($getLogin['body']);

        $postLogin = $this->http('POST', '/', [
            'csrf' => $csrf,
            'identificador' => $identificador,
            'password' => $password,
        ], $jar);

        return [$jar, $csrf, $postLogin];
    }

    private function obtenerCsrfDePanel(string $jar, string $ruta): string
    {
        $res = $this->http('GET', $ruta, [], $jar);
        $this->assertSame(200, $res['status'], "Se esperaba 200 al abrir {$ruta}");
        return $this->extraerCsrf($res['body']);
    }

    public function test_pf01_inicio_sesion_credenciales_validas(): void
    {
        // Administrativo (por correo y código)
        foreach (['admin@demo.test', 'ADM-01'] as $identAdmin) {
            [$jarAdmin, , $resAdmin] = $this->loginHttp($identAdmin, SeederUNIOR::PASSWORD_DEMO);
            $this->assertSame(302, $resAdmin['status']);
            $this->assertSame('/admin', $resAdmin['location']);
            $this->assertSame(200, $this->http('GET', '/admin', [], $jarAdmin)['status']);
        }

        // Los 2 docentes de 8.º semestre del seeder (DOC-01..DOC-02)
        $docentes = ActiveRecord::db()->query("SELECT codigo, email FROM usuarios WHERE rol = 'docente' ORDER BY codigo")->fetch_all(MYSQLI_ASSOC);
        $this->assertCount(2, $docentes);
        foreach ($docentes as $doc) {
            [$jarDoc, , $resDoc] = $this->loginHttp($doc['email'], SeederUNIOR::PASSWORD_DEMO);
            $this->assertSame(302, $resDoc['status'], "Docente {$doc['codigo']} debería iniciar sesión");
            $this->assertSame('/docente', $resDoc['location']);
            $this->assertSame(200, $this->http('GET', '/docente', [], $jarDoc)['status']);
        }

        // Estudiantes de 8.º semestre (por código y correo, con foto y con iniciales)
        foreach (['EST-001', 'diego.mamani@demo.test', 'EST-003', 'EST-004', 'EST-006'] as $identEst) {
            [$jarEst, , $resEst] = $this->loginHttp($identEst, SeederUNIOR::PASSWORD_DEMO);
            $this->assertSame(302, $resEst['status'], "Estudiante {$identEst} debería iniciar sesión");
            $this->assertSame('/mis-calificaciones', $resEst['location']);
            $this->assertSame(200, $this->http('GET', '/mis-calificaciones', [], $jarEst)['status']);
        }
    }

    public function test_pf02_autenticacion_contrasena_incorrecta(): void
    {
        // Cuenta existente con contraseña mala
        [, , $res1] = $this->loginHttp('admin@demo.test', 'clave-mala-1');
        $this->assertSame(200, $res1['status']);
        $this->assertStringContainsString('Usuario o contraseña incorrectos.', $res1['body']);

        // Cuenta inexistente: debe devolver exactamente el mismo mensaje genérico
        [, , $res2] = $this->loginHttp('noexiste@demo.test', 'clave-mala-1');
        $this->assertSame(200, $res2['status']);
        $this->assertStringContainsString('Usuario o contraseña incorrectos.', $res2['body']);

        // Limpiar intentos de prueba para no afectar otras pruebas
        ActiveRecord::db()->query("DELETE FROM intentos_login WHERE clave IN ('admin@demo.test', 'noexiste@demo.test')");
    }

    public function test_pf03_control_de_roles_estudiante_no_accede_admin(): void
    {
        [$jarEst] = $this->loginHttp('EST-001', SeederUNIOR::PASSWORD_DEMO);

        $r1 = $this->http('GET', '/admin', [], $jarEst);
        $this->assertSame(302, $r1['status']);
        $this->assertSame('/', $r1['location']);

        $r2 = $this->http('GET', '/admin/usuarios', [], $jarEst);
        $this->assertSame(302, $r2['status']);

        $csrf = $this->obtenerCsrfDePanel($jarEst, '/mis-calificaciones');
        $r3 = $this->http('POST', '/api/admin/usuario', ['csrf' => $csrf, 'nombre' => 'Intruso'], $jarEst);
        $this->assertSame(403, $r3['status']);
    }

    public function test_pf04_gestion_de_usuarios_creacion_por_administrativo(): void
    {
        [$jarAdmin] = $this->loginHttp('admin@demo.test', SeederUNIOR::PASSWORD_DEMO);
        $csrf = $this->obtenerCsrfDePanel($jarAdmin, '/admin/usuarios');

        $codigo = 'EST-TEST-' . random_int(100, 999);
        $email = strtolower($codigo) . '@demo.test';

        $res = $this->http('POST', '/api/admin/usuario', [
            'csrf' => $csrf,
            'nombre' => 'Estudiante Prueba PF04',
            'rol' => 'estudiante',
            'codigo' => $codigo,
            'email' => $email,
            'semestre' => '3',
            'password' => 'temporal123',
        ], $jarAdmin);

        $this->assertSame(200, $res['status']);
        $json = json_decode($res['body'], true);
        $this->assertSame('exito', $json['tipo'] ?? '');
        $this->assertSame('estudiante', $json['usuario']['rol'] ?? '');
        $this->assertTrue($json['usuario']['debe_cambiar_password'] ?? false);

        // El nuevo usuario debe ser obligado a cambiar contraseña al iniciar sesión (D6)
        [$jarNuevo, , $loginNuevo] = $this->loginHttp($codigo, 'temporal123');
        $this->assertSame(302, $loginNuevo['status']);
        $this->assertSame('/cambiar-password', $loginNuevo['location']);

        // Si intenta ir directo a /mis-calificaciones antes de cambiarla, lo redirige a /cambiar-password
        $bloqueado = $this->http('GET', '/mis-calificaciones', [], $jarNuevo);
        $this->assertSame(302, $bloqueado['status']);
        $this->assertSame('/cambiar-password', $bloqueado['location']);
    }

    public function test_pf05_registro_de_notas_docente_autorizado(): void
    {
        // Buscar un docente con inscripción sin nota en Módulo 3
        $db = ActiveRecord::db();
        $row = $db->query(
            "SELECT i.id AS inscripcion_id, o.id AS oferta_id, u.email AS docente_email
             FROM inscripciones i
             JOIN ofertas o ON o.id = i.oferta_id
             JOIN usuarios u ON u.id = o.docente_id
             LEFT JOIN notas n ON n.inscripcion_id = i.id
             WHERE o.docente_id IS NOT NULL AND n.id IS NULL
             LIMIT 1"
        )->fetch_assoc();
        $this->assertNotNull($row);

        [$jarDoc] = $this->loginHttp($row['docente_email'], SeederUNIOR::PASSWORD_DEMO);
        $csrf = $this->obtenerCsrfDePanel($jarDoc, '/docente/oferta?id=' . $row['oferta_id']);

        // 80*0.35 + 90*0.35 + 80*0.30 = 28 + 31.5 + 24 = 83.5 -> 84
        $res = $this->http('POST', '/api/docente/nota', [
            'csrf' => $csrf,
            'inscripcion_id' => $row['inscripcion_id'],
            'parcial_1' => '80',
            'parcial_2' => '90',
            'examen_final' => '80',
        ], $jarDoc);

        $this->assertSame(200, $res['status']);
        $json = json_decode($res['body'], true);
        $this->assertSame('exito', $json['tipo'] ?? '');
        $this->assertSame(80, $json['nota']['parcial_1'] ?? null);
        $this->assertSame(90, $json['nota']['parcial_2'] ?? null);
        $this->assertSame(80, $json['nota']['examen_final'] ?? null);
        $this->assertSame(84, $json['nota']['valor'] ?? null);
        $this->assertSame('borrador', $json['nota']['estado'] ?? null);

        $guardada = Nota::where('inscripcion_id', (int) $row['inscripcion_id']);
        $this->assertNotFalse($guardada);
        $this->assertSame(80, (int) $guardada->parcial_1);
        $this->assertSame(90, (int) $guardada->parcial_2);
        $this->assertSame(80, (int) $guardada->examen_final);
        $this->assertSame(84, (int) $guardada->valor);
    }

    public function test_pf06_validacion_de_rango_notas(): void
    {
        $db = ActiveRecord::db();
        $row = $db->query(
            "SELECT i.id AS inscripcion_id, o.id AS oferta_id, u.email AS docente_email
             FROM inscripciones i
             JOIN ofertas o ON o.id = i.oferta_id
             JOIN usuarios u ON u.id = o.docente_id
             LEFT JOIN notas n ON n.inscripcion_id = i.id
             WHERE o.docente_id IS NOT NULL AND n.id IS NULL
             LIMIT 1"
        )->fetch_assoc();
        $this->assertNotNull($row);

        [$jarDoc] = $this->loginHttp($row['docente_email'], SeederUNIOR::PASSWORD_DEMO);
        $csrf = $this->obtenerCsrfDePanel($jarDoc, '/docente/oferta?id=' . $row['oferta_id']);

        foreach (['-5', '101', '85.5', 'abc'] as $invalido) {
            $res = $this->http('POST', '/api/docente/nota', [
                'csrf' => $csrf,
                'inscripcion_id' => $row['inscripcion_id'],
                'parcial_1' => $invalido,
                'parcial_2' => '70',
                'examen_final' => '75',
            ], $jarDoc);
            $this->assertSame(400, $res['status'], "Valor inválido {$invalido} debió rechazarse");
            $json = json_decode($res['body'], true);
            $this->assertSame('error', $json['tipo'] ?? '');
        }
    }

    public function test_pf07_consulta_individual_estudiante(): void
    {
        foreach (['EST-001', 'EST-002', 'EST-003', 'EST-004', 'EST-005', 'EST-006'] as $codigo) {
            [$jarEst] = $this->loginHttp($codigo, SeederUNIOR::PASSWORD_DEMO);
            $res = $this->http('GET', '/mis-calificaciones', [], $jarEst);
            $this->assertSame(200, $res['status']);

            $est = Usuario::buscarPorIdentificador($codigo);
            $this->assertNotFalse($est);
            $publicadas = Nota::publicadasDeEstudiante((int) $est->id);
            $this->assertNotEmpty($publicadas, "{$codigo} debería tener al menos una nota publicada");

            foreach ($publicadas as $p) {
                $this->assertStringContainsString($p['materia_nombre'], $res['body']);
                $this->assertNotNull($p['primera_vista_en'], "Debe registrarse primera_vista_en al consultar ({$codigo})");
            }
        }
    }

    public function test_pf08_privacidad_estudiante_no_accede_a_nota_ajena(): void
    {
        $est1 = Usuario::buscarPorIdentificador('EST-001');
        $est2 = Usuario::buscarPorIdentificador('EST-004');
        $pubEst2 = Nota::publicadasDeEstudiante((int) $est2->id);
        $this->assertNotEmpty($pubEst2);
        $insAjena = (int) $pubEst2[0]['inscripcion_id'];

        [$jarEst1] = $this->loginHttp($est1->codigo, SeederUNIOR::PASSWORD_DEMO);
        $res = $this->http('GET', '/api/estudiante/nota?inscripcion_id=' . $insAjena, [], $jarEst1);
        $this->assertSame(403, $res['status']);
    }

    public function test_pf09_reportes_administrativos_consistentes(): void
    {
        [$jarAdmin] = $this->loginHttp('admin@demo.test', SeederUNIOR::PASSWORD_DEMO);

        foreach (['acta', 'historial', 'publicacion', 'auditoria'] as $tipo) {
            $html = $this->http('GET', '/admin/reportes?tipo=' . $tipo, [], $jarAdmin);
            $this->assertSame(200, $html['status']);
            $csv = $this->http('GET', '/admin/reportes/csv?tipo=' . $tipo, [], $jarAdmin);
            $this->assertSame(200, $csv['status']);
            $this->assertNotEmpty(trim($csv['body']));
        }

        // Comprobar cálculo de días hábiles (viernes 2026-09-11 -> lunes 2026-09-14 = 1 día hábil)
        $this->assertSame(1, diasHabilesEntre('2026-09-11', '2026-09-14 10:00:00'));
        $this->assertSame(0, diasHabilesEntre('2026-09-12', '2026-09-12 18:00:00'));
    }

    public function test_pf10_trazabilidad_rectificacion_conserva_original(): void
    {
        $db = ActiveRecord::db();
        $notaPub = $db->query(
            "SELECT id, parcial_1, parcial_2, examen_final, valor, valor_original
             FROM notas
             WHERE estado = 'publicada' AND examen_final <= 85
             LIMIT 1"
        )->fetch_assoc();
        $this->assertNotNull($notaPub);

        $notaId = (int) $notaPub['id'];
        $anterior = (int) $notaPub['valor'];
        $originalEsperado = $notaPub['valor_original'] !== null ? (int) $notaPub['valor_original'] : $anterior;
        $p1 = (int) $notaPub['parcial_1'];
        $p2 = (int) $notaPub['parcial_2'];
        $efNuevo = min(100, (int) $notaPub['examen_final'] + 15);
        $nuevo = Nota::calcularFinal($p1, $p2, $efNuevo);

        [$jarAdmin] = $this->loginHttp('admin@demo.test', SeederUNIOR::PASSWORD_DEMO);
        $csrf = $this->obtenerCsrfDePanel($jarAdmin, '/admin/validacion');

        // Sin motivo debe fallar
        $sinMotivo = $this->http('POST', '/api/admin/nota/rectificar', [
            'csrf' => $csrf,
            'nota_id' => $notaId,
            'parcial_1' => $p1,
            'parcial_2' => $p2,
            'examen_final' => $efNuevo,
            'motivo' => '',
        ], $jarAdmin);
        $this->assertSame(400, $sinMotivo['status']);

        // Con motivo debe rectificar y conservar valor_original + crear auditoría
        $conMotivo = $this->http('POST', '/api/admin/nota/rectificar', [
            'csrf' => $csrf,
            'nota_id' => $notaId,
            'parcial_1' => $p1,
            'parcial_2' => $p2,
            'examen_final' => $efNuevo,
            'motivo' => 'Recalificación de examen final aprobada por Dirección',
        ], $jarAdmin);
        $this->assertSame(200, $conMotivo['status']);

        $actualizada = Nota::find($notaId);
        $this->assertSame($efNuevo, (int) $actualizada->examen_final);
        $this->assertSame($nuevo, (int) $actualizada->valor);
        $this->assertSame($originalEsperado, (int) $actualizada->valor_original);

        $hist = AuditoriaNota::porNota($notaId);
        $this->assertSame('rectificar', $hist[0]['accion']);
        $this->assertSame($anterior, (int) $hist[0]['valor_anterior']);
        $this->assertSame($nuevo, (int) $hist[0]['valor_nuevo']);
        $this->assertSame('Recalificación de examen final aprobada por Dirección', $hist[0]['motivo']);
    }

    public function test_pf11_cierre_de_sesion_protege_rutas(): void
    {
        [$jarAdmin] = $this->loginHttp('admin@demo.test', SeederUNIOR::PASSWORD_DEMO);
        $this->assertSame(200, $this->http('GET', '/admin', [], $jarAdmin)['status']);

        $logout = $this->http('GET', '/logout', [], $jarAdmin);
        $this->assertSame(302, $logout['status']);
        $this->assertSame('/', $logout['location']);

        $protegida = $this->http('GET', '/admin', [], $jarAdmin);
        $this->assertSame(302, $protegida['status']);
        $this->assertSame('/', $protegida['location']);
    }

    public function test_pf12_interfaz_adaptable_viewport_y_css_movil(): void
    {
        $loginHtml = $this->http('GET', '/')['body'];
        $this->assertStringContainsString('<meta name="viewport" content="width=device-width, initial-scale=1.0">', $loginHtml);

        [$jarEst] = $this->loginHttp('EST-001', SeederUNIOR::PASSWORD_DEMO);
        $estHtml = $this->http('GET', '/mis-calificaciones', [], $jarEst)['body'];
        $this->assertStringContainsString('barra-mobile', $estHtml);

        $manifest = json_decode((string) file_get_contents(__DIR__ . '/../public/build/.vite/manifest.json'), true);
        $cssFile = $manifest['src/scss/app.scss']['file'] ?? '';
        $this->assertNotEmpty($cssFile);
        $css = (string) file_get_contents(__DIR__ . '/../public/build/' . $cssFile);
        $this->assertStringContainsString('@media (max-width: 767px)', $css);
    }

    public function test_pf13_validacion_y_publicacion_oculta_borradores_al_estudiante(): void
    {
        $db = ActiveRecord::db();
        $row = $db->query(
            "SELECT i.id AS inscripcion_id, i.oferta_id, i.estudiante_id,
                    est.codigo AS est_codigo, doc.email AS doc_email
             FROM inscripciones i
             JOIN ofertas o ON o.id = i.oferta_id
             JOIN usuarios est ON est.id = i.estudiante_id
             JOIN usuarios doc ON doc.id = o.docente_id
             LEFT JOIN notas n ON n.inscripcion_id = i.id
             WHERE n.id IS NULL
             LIMIT 1"
        )->fetch_assoc();
        $this->assertNotNull($row);

        $insId = (int) $row['inscripcion_id'];

        // Docente carga nota (borrador: 70*0.35 + 80*0.35 + 80*0.30 = 24.5 + 28 + 24 = 76.5 -> 77) sin publicar aún
        [$jarDoc] = $this->loginHttp($row['doc_email'], SeederUNIOR::PASSWORD_DEMO);
        $csrfDoc = $this->obtenerCsrfDePanel($jarDoc, '/docente/oferta?id=' . $row['oferta_id']);
        $rCarga = $this->http('POST', '/api/docente/nota', [
            'csrf' => $csrfDoc,
            'inscripcion_id' => $insId,
            'parcial_1' => '70',
            'parcial_2' => '80',
            'examen_final' => '80',
        ], $jarDoc);
        $this->assertSame(200, $rCarga['status']);

        // Estudiante aún NO debe ver la nota mientras esté en borrador (sin publicar)
        [$jarEst] = $this->loginHttp($row['est_codigo'], SeederUNIOR::PASSWORD_DEMO);
        $consultaAntes = $this->http('GET', '/api/estudiante/nota?inscripcion_id=' . $insId, [], $jarEst);
        $this->assertSame(403, $consultaAntes['status']);

        // Verificar también una inscripción vacía en la misma oferta para probar abandono automático al publicar
        $otraVacia = $db->query(
            "SELECT i.id AS inscripcion_id, est.codigo AS est_codigo
             FROM inscripciones i
             JOIN usuarios est ON est.id = i.estudiante_id
             LEFT JOIN notas n ON n.inscripcion_id = i.id
             WHERE i.oferta_id = " . (int) $row['oferta_id'] . "
               AND i.id != {$insId}
               AND n.id IS NULL
             LIMIT 1"
        )->fetch_assoc();

        $postPub = [
            'csrf' => $csrfDoc,
            'oferta_id' => $row['oferta_id'],
            "notas[{$insId}][parcial_1]" => '70',
            "notas[{$insId}][parcial_2]" => '80',
            "notas[{$insId}][examen_final]" => '80',
        ];
        if ($otraVacia) {
            $postPub["notas[{$otraVacia['inscripcion_id']}][parcial_1]"] = '';
            $postPub["notas[{$otraVacia['inscripcion_id']}][parcial_2]"] = '';
            $postPub["notas[{$otraVacia['inscripcion_id']}][examen_final]"] = '';
        }

        // Docente publica directamente
        $rPub = $this->http('POST', '/api/docente/publicar', $postPub, $jarDoc);
        $this->assertSame(200, $rPub['status']);

        // Ahora sí es visible para el estudiante con valor exacto 77
        $consultaDespues = $this->http('GET', '/api/estudiante/nota?inscripcion_id=' . $insId, [], $jarEst);
        $this->assertSame(200, $consultaDespues['status']);
        $json = json_decode($consultaDespues['body'], true);
        $this->assertSame(77, (int) ($json['nota']['valor'] ?? -1));

        // La fila sin notas llenadas al publicar debe quedar registrada como Abandono (0)
        if ($otraVacia) {
            [$jarOtroEst] = $this->loginHttp($otraVacia['est_codigo'], SeederUNIOR::PASSWORD_DEMO);
            $consultaAbandono = $this->http('GET', '/api/estudiante/nota?inscripcion_id=' . $otraVacia['inscripcion_id'], [], $jarOtroEst);
            $this->assertSame(200, $consultaAbandono['status']);
            $jsonAb = json_decode($consultaAbandono['body'], true);
            $this->assertSame(0, (int) ($jsonAb['nota']['valor'] ?? -1));
            $this->assertSame('Abandono', $jsonAb['nota']['observacion'] ?? '');

            $htmlOtro = $this->http('GET', '/mis-calificaciones', [], $jarOtroEst);
            $this->assertSame(200, $htmlOtro['status']);
            $this->assertStringContainsString('Abandono', $htmlOtro['body']);
        }
    }

    public function test_pf14_integridad_valores_estudiante_coinciden_con_bd(): void
    {
        $est = Usuario::buscarPorIdentificador('EST-001');
        $oficiales = Nota::publicadasDeEstudiante((int) $est->id);
        $this->assertNotEmpty($oficiales);

        [$jarEst] = $this->loginHttp('EST-001', SeederUNIOR::PASSWORD_DEMO);
        $impresion = $this->http('GET', '/mis-calificaciones/imprimir', [], $jarEst);
        $this->assertSame(200, $impresion['status']);

        foreach ($oficiales as $n) {
            $res = $this->http('GET', '/api/estudiante/nota?inscripcion_id=' . $n['inscripcion_id'], [], $jarEst);
            $this->assertSame(200, $res['status']);
            $json = json_decode($res['body'], true);
            $this->assertSame((int) $n['valor'], (int) $json['nota']['valor']);
            $this->assertStringContainsString($n['materia_nombre'], $impresion['body']);
        }
    }

    public function test_extra_docente_no_edita_oferta_ajena(): void
    {
        $doc1 = Usuario::buscarPorIdentificador('marcelo.vargas@demo.test');
        $db = ActiveRecord::db();
        $ajena = $db->query(
            "SELECT i.id AS inscripcion_id, o.id AS oferta_id
             FROM inscripciones i
             JOIN ofertas o ON o.id = i.oferta_id
             WHERE o.docente_id IS NOT NULL AND o.docente_id != " . (int) $doc1->id . "
             LIMIT 1"
        )->fetch_assoc();
        $this->assertNotNull($ajena);

        [$jarDoc] = $this->loginHttp($doc1->email, SeederUNIOR::PASSWORD_DEMO);
        $csrf = $this->obtenerCsrfDePanel($jarDoc, '/docente');

        $res = $this->http('POST', '/api/docente/nota', [
            'csrf' => $csrf,
            'inscripcion_id' => $ajena['inscripcion_id'],
            'parcial_1' => '90',
            'parcial_2' => '90',
            'examen_final' => '90',
        ], $jarDoc);
        $this->assertSame(403, $res['status']);
    }

    public function test_extra_docente_no_puede_publicar_ni_rectificar(): void
    {
        $db = ActiveRecord::db();
        $doc1 = Usuario::buscarPorIdentificador('marcelo.vargas@demo.test');
        $ofertaAjena = $db->query(
            "SELECT id FROM ofertas WHERE docente_id IS NOT NULL AND docente_id != " . (int) $doc1->id . " LIMIT 1"
        )->fetch_assoc();
        $publicada = $db->query("SELECT id FROM notas WHERE estado = 'publicada' LIMIT 1")->fetch_assoc();
        $this->assertNotNull($ofertaAjena);
        $this->assertNotNull($publicada);

        [$jarDoc] = $this->loginHttp($doc1->email, SeederUNIOR::PASSWORD_DEMO);
        $csrf = $this->obtenerCsrfDePanel($jarDoc, '/docente');

        // Un docente no puede publicar una oferta de otro docente
        $rPubAjena = $this->http('POST', '/api/docente/publicar', [
            'csrf' => $csrf,
            'oferta_id' => $ofertaAjena['id'],
        ], $jarDoc);
        $this->assertSame(403, $rPubAjena['status']);

        // Un docente no puede usar endpoints administrativos de validación ni rectificación
        $rValAdmin = $this->http('POST', '/api/admin/nota/validar', [
            'csrf' => $csrf,
            'nota_id' => $publicada['id'],
        ], $jarDoc);
        $this->assertSame(403, $rValAdmin['status']);

        $rRec = $this->http('POST', '/api/admin/nota/rectificar', [
            'csrf' => $csrf,
            'nota_id' => $publicada['id'],
            'valor' => '50',
            'motivo' => 'Intento sin permiso',
        ], $jarDoc);
        $this->assertSame(403, $rRec['status']);
    }

    public function test_extra_estudiante_no_abre_reportes(): void
    {
        [$jarEst] = $this->loginHttp('EST-001', SeederUNIOR::PASSWORD_DEMO);
        $r = $this->http('GET', '/admin/reportes', [], $jarEst);
        $this->assertSame(302, $r['status']);
        $this->assertSame('/', $r['location']);
    }

    public function test_extra_usuario_inactivo_sin_acceso(): void
    {
        [$jarAdmin] = $this->loginHttp('admin@demo.test', SeederUNIOR::PASSWORD_DEMO);
        $csrf = $this->obtenerCsrfDePanel($jarAdmin, '/admin/usuarios');

        $codigo = 'EST-INACT-' . random_int(100, 999);
        $this->http('POST', '/api/admin/usuario', [
            'csrf' => $csrf,
            'nombre' => 'Usuario Inactivo',
            'rol' => 'estudiante',
            'codigo' => $codigo,
            'email' => strtolower($codigo) . '@demo.test',
            'password' => 'secreto123',
        ], $jarAdmin);

        $u = Usuario::buscarPorIdentificador($codigo);
        $this->assertNotNull($u);
        $u->activo = 0;
        $u->guardar();

        [, , $loginInactivo] = $this->loginHttp($codigo, 'secreto123');
        $this->assertSame(200, $loginInactivo['status']);
        $this->assertStringContainsString('Usuario o contraseña incorrectos.', $loginInactivo['body']);
        ActiveRecord::db()->query("DELETE FROM intentos_login WHERE clave = '" . strtolower($codigo) . "'");
    }

    public function test_extra_seeder_octavo_semestre_sin_choques_y_estados(): void
    {
        $db = ActiveRecord::db();
        $totalOfertas = (int) $db->query("SELECT COUNT(*) AS n FROM ofertas")->fetch_assoc()['n'];
        $this->assertSame(6, $totalOfertas);

        $semestresDistintos = (int) $db->query("SELECT COUNT(*) AS n FROM materias WHERE semestre != 8")->fetch_assoc()['n'];
        $this->assertSame(0, $semestresDistintos, 'Todas las materias demo deben ser de 8.º semestre');

        $auditoria = $db->query(
            "SELECT o.docente_id FROM ofertas o JOIN materias m ON m.id = o.materia_id WHERE m.nombre = 'AUDITORIA DE SISTEMAS'"
        )->fetch_assoc();
        $this->assertNull($auditoria['docente_id']);

        $borradores = (int) $db->query("SELECT COUNT(*) AS n FROM notas WHERE estado = 'borrador'")->fetch_assoc()['n'];
        $publicadas = (int) $db->query("SELECT COUNT(*) AS n FROM notas WHERE estado = 'publicada'")->fetch_assoc()['n'];
        $this->assertGreaterThanOrEqual(6, $borradores, 'Debe haber notas en borrador listas para publicar en 1 clic');
        $this->assertGreaterThanOrEqual(12, $publicadas, 'Debe haber al menos 2 ofertas publicadas para el estudiante');

        // Verificar que ningún docente tiene choques de horario en ningún módulo
        $choques = (int) $db->query(
            "SELECT COUNT(*) AS n
             FROM ofertas a
             JOIN ofertas b ON a.id < b.id
              AND a.docente_id IS NOT NULL
              AND a.docente_id = b.docente_id
              AND a.modulo_id = b.modulo_id
              AND a.hora_inicio < b.hora_fin
              AND a.hora_fin > b.hora_inicio"
        )->fetch_assoc()['n'];
        $this->assertSame(0, $choques);
    }

    public function test_extra_todos_docentes_y_alumnos_consistentes(): void
    {
        $db = ActiveRecord::db();

        // 1. Verificar los 2 docentes de 8.º semestre (DOC-01..DOC-02), fotos, ofertas y menú desplegable lateral
        $docentes = $db->query(
            "SELECT id, codigo, nombre, email, foto
             FROM usuarios
             WHERE rol = 'docente' AND codigo LIKE 'DOC-%'
             ORDER BY codigo"
        )->fetch_all(MYSQLI_ASSOC);
        $this->assertCount(2, $docentes);

        foreach ($docentes as $doc) {
            $this->assertNotNull(Usuario::resolverRutaFoto($doc['foto']), "Falta foto de {$doc['codigo']}");
            $ofertasDoc = $db->query(
                "SELECT id FROM ofertas WHERE docente_id = " . (int) $doc['id'] . " ORDER BY id"
            )->fetch_all(MYSQLI_ASSOC);
            $this->assertGreaterThanOrEqual(2, count($ofertasDoc), "{$doc['codigo']} debe tener al menos 2 ofertas");

            $otraOferta = $db->query(
                "SELECT id FROM ofertas WHERE docente_id IS NOT NULL AND docente_id != " . (int) $doc['id'] . " LIMIT 1"
            )->fetch_assoc();
            $this->assertNotNull($otraOferta);

            [$jarDoc] = $this->loginHttp($doc['email'], SeederUNIOR::PASSWORD_DEMO);
            $panelDoc = $this->http('GET', '/docente', [], $jarDoc);
            $this->assertSame(200, $panelDoc['status']);
            $this->assertStringContainsString('sidebar-sublista', $panelDoc['body']);
            $this->assertStringContainsString('nav-pill', $panelDoc['body']);

            $propia = $this->http('GET', '/docente/oferta?id=' . $ofertasDoc[0]['id'], [], $jarDoc);
            $this->assertSame(200, $propia['status'], "{$doc['codigo']} debe poder abrir su oferta");

            $ajena = $this->http('GET', '/docente/oferta?id=' . $otraOferta['id'], [], $jarDoc);
            $this->assertSame(302, $ajena['status'], "{$doc['codigo']} no debe abrir oferta de otro docente");
        }

        // 2. Verificar los 6 estudiantes de 8.º semestre (EST-001..EST-006), fotos/iniciales, menú lateral y notas publicadas
        $estudiantes = $db->query(
            "SELECT id, codigo, nombre, email, semestre, foto
             FROM usuarios
             WHERE rol = 'estudiante' AND codigo REGEXP '^EST-[0-9]{3}$'
             ORDER BY codigo"
        )->fetch_all(MYSQLI_ASSOC);
        $this->assertCount(6, $estudiantes);

        foreach ($estudiantes as $idx => $est) {
            $num = $idx + 1;
            $this->assertSame(sprintf('EST-%03d', $num), $est['codigo']);
            $this->assertSame(8, (int) $est['semestre'], "{$est['codigo']} debe pertenecer al 8.º semestre");

            if ($num <= 5) {
                $this->assertNotNull(Usuario::resolverRutaFoto($est['foto']), "Falta foto de {$est['codigo']}");
            } else {
                $this->assertNull($est['foto'], "{$est['codigo']} debe usar iniciales");
            }

            $desfase = (int) $db->query(
                "SELECT COUNT(*) AS n
                 FROM inscripciones i
                 JOIN ofertas o ON o.id = i.oferta_id
                 JOIN materias m ON m.id = o.materia_id
                 WHERE i.estudiante_id = " . (int) $est['id'] . " AND m.semestre != 8"
            )->fetch_assoc()['n'];
            $this->assertSame(0, $desfase, "{$est['codigo']} tiene inscripciones de otro semestre");

            $pub = Nota::publicadasDeEstudiante((int) $est['id']);
            $this->assertNotEmpty($pub, "{$est['codigo']} debe tener al menos una nota publicada");

            [$jarEst] = $this->loginHttp($est['codigo'], SeederUNIOR::PASSWORD_DEMO);
            $panelEst = $this->http('GET', '/mis-calificaciones', [], $jarEst);
            $this->assertSame(200, $panelEst['status']);
            $this->assertStringContainsString('sidebar-sublista', $panelEst['body']);
            $this->assertStringContainsString('Final:', $panelEst['body']);
        }
    }

    public function test_extra_reinicio_bd_por_administrativo(): void
    {
        // Estudiante no puede reiniciar la BD
        [$jarEst] = $this->loginHttp('EST-001', SeederUNIOR::PASSWORD_DEMO);
        $csrfEst = $this->obtenerCsrfDePanel($jarEst, '/mis-calificaciones');
        $denegado = $this->http('POST', '/api/admin/reiniciar-bd', ['csrf' => $csrfEst], $jarEst);
        $this->assertSame(403, $denegado['status']);

        // Administrativo reinicia la BD y conserva sesión activa
        [$jarAdmin] = $this->loginHttp('admin@demo.test', SeederUNIOR::PASSWORD_DEMO);
        $csrfAdmin = $this->obtenerCsrfDePanel($jarAdmin, '/admin');

        $res = $this->http('POST', '/api/admin/reiniciar-bd', ['csrf' => $csrfAdmin], $jarAdmin);
        $this->assertSame(200, $res['status']);
        $json = json_decode($res['body'], true);
        $this->assertSame('exito', $json['tipo'] ?? '');
        $this->assertSame(6, (int) ($json['resumen']['ofertas'] ?? 0));

        // La sesión del administrativo debe seguir válida tras el reinicio
        $panel = $this->http('GET', '/admin', [], $jarAdmin);
        $this->assertSame(200, $panel['status']);
        $this->assertStringContainsString('Reiniciar BD a datos por defecto', $panel['body']);
    }

    public function test_extra_acceso_rapido_login_coincide_con_bd(): void
    {
        $loginHtml = $this->http('GET', '/')['body'];
        preg_match_all(
            '/data-demo-user="([^"]+)"\s+data-demo-pass="([^"]+)"/i',
            $loginHtml,
            $matches,
            PREG_SET_ORDER
        );
        $this->assertGreaterThanOrEqual(3, count($matches), 'Debe haber accesos rápidos para los roles principales');

        $rolesVistos = [];
        foreach ($matches as $m) {
            $ident = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
            $pass = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
            $u = Usuario::buscarPorIdentificador($ident);
            $this->assertNotFalse($u, "Usuario demo {$ident} no existe en BD");
            $this->assertSame(1, (int) $u->activo, "Usuario demo {$ident} debe estar activo");
            $rolesVistos[$u->rol] = true;

            [$jar, , $res] = $this->loginHttp($ident, $pass);
            $this->assertSame(302, $res['status'], "Acceso rápido {$ident} debe iniciar sesión");
            $this->assertSame($u->rutaInicio(), $res['location']);
            $this->assertSame(200, $this->http('GET', $u->rutaInicio(), [], $jar)['status']);
        }

        $this->assertArrayHasKey('administrativo', $rolesVistos);
        $this->assertArrayHasKey('docente', $rolesVistos);
        $this->assertArrayHasKey('estudiante', $rolesVistos);
    }

    public function test_extra_flujo_completo_solicitud_rectificacion_docente_y_aprobacion(): void
    {
        $db = ActiveRecord::db();
        // Buscar una nota publicada cuya oferta tenga entregada_en > 7 días y sin solicitud pendiente
        $row = $db->query(
            "SELECT n.id AS nota_id, n.parcial_1, n.parcial_2, n.examen_final, n.valor, n.valor_original,
                    o.id AS oferta_id, doc.email AS doc_email, est.nombre AS est_nombre
             FROM notas n
             JOIN inscripciones i ON i.id = n.inscripcion_id
             JOIN ofertas o ON o.id = i.oferta_id
             JOIN usuarios doc ON doc.id = o.docente_id
             JOIN usuarios est ON est.id = i.estudiante_id
             LEFT JOIN solicitudes_rectificacion s ON s.nota_id = n.id AND s.estado = 'pendiente'
             WHERE n.estado = 'publicada'
               AND o.entregada_en IS NOT NULL
               AND o.entregada_en < DATE_SUB(NOW(), INTERVAL 8 DAY)
               AND s.id IS NULL
             LIMIT 1"
        )->fetch_assoc();
        $this->assertNotNull($row, 'Debe existir una nota publicada con plazo vencido para solicitar rectificación');

        $notaId = (int) $row['nota_id'];
        $p1 = (int) $row['parcial_1'];
        $p2 = (int) $row['parcial_2'];
        $efOriginal = (int) $row['examen_final'];
        $efPropuesto = $efOriginal <= 85 ? $efOriginal + 10 : $efOriginal - 10;
        $valorAnterior = (int) $row['valor'];
        $valorEsperado = Nota::calcularFinal($p1, $p2, $efPropuesto);
        $originalEsperado = $row['valor_original'] !== null ? (int) $row['valor_original'] : $valorAnterior;

        // 1. Docente solicita rectificación
        [$jarDoc] = $this->loginHttp($row['doc_email'], SeederUNIOR::PASSWORD_DEMO);
        $csrfDoc = $this->obtenerCsrfDePanel($jarDoc, '/docente/oferta?id=' . $row['oferta_id']);
        $rSol1 = $this->http('POST', '/api/docente/solicitar-rectificacion', [
            'csrf' => $csrfDoc,
            'nota_id' => $notaId,
            'parcial_1' => $p1,
            'parcial_2' => $p2,
            'examen_final' => $efPropuesto,
            'motivo' => 'Primera solicitud de prueba para rechazar',
        ], $jarDoc);
        $this->assertSame(200, $rSol1['status']);
        $solId1 = (int) (json_decode($rSol1['body'], true)['solicitud_id'] ?? 0);
        $this->assertGreaterThan(0, $solId1);

        // Docente no puede aprobar ni rechazar solicitudes
        $forbDoc = $this->http('POST', '/api/admin/solicitud/aprobar', [
            'csrf' => $csrfDoc,
            'solicitud_id' => $solId1,
        ], $jarDoc);
        $this->assertSame(403, $forbDoc['status']);

        // 2. Administrativo ve la solicitud en /admin y /admin/validacion con acciones de aprobar/rechazar
        [$jarAdmin] = $this->loginHttp('admin@demo.test', SeederUNIOR::PASSWORD_DEMO);
        $panelAdmin = $this->http('GET', '/admin', [], $jarAdmin);
        $this->assertSame(200, $panelAdmin['status']);
        $this->assertStringContainsString('solicitud(es) de rectificación pendiente(s)', $panelAdmin['body']);

        $validacionHtml = $this->http('GET', '/admin/validacion', [], $jarAdmin);
        $this->assertSame(200, $validacionHtml['status']);
        $this->assertStringContainsString('js-aprobar-solicitud', $validacionHtml['body']);
        $this->assertStringContainsString('js-rechazar-solicitud', $validacionHtml['body']);
        $this->assertStringContainsString('Primera solicitud de prueba para rechazar', $validacionHtml['body']);
        $csrfAdmin = $this->extraerCsrf($validacionHtml['body']);

        // Rechazar sin motivo falla con 400
        $rechSinMotivo = $this->http('POST', '/api/admin/solicitud/rechazar', [
            'csrf' => $csrfAdmin,
            'solicitud_id' => $solId1,
            'respuesta' => '',
        ], $jarAdmin);
        $this->assertSame(400, $rechSinMotivo['status']);

        // Rechazar con motivo mantiene la nota original
        $rechOk = $this->http('POST', '/api/admin/solicitud/rechazar', [
            'csrf' => $csrfAdmin,
            'solicitud_id' => $solId1,
            'respuesta' => 'Falta adjuntar respaldo físico en secretaría.',
        ], $jarAdmin);
        $this->assertSame(200, $rechOk['status']);
        $this->assertSame($valorAnterior, (int) Nota::find($notaId)->valor);

        // El docente ve el estado Rechazada y la respuesta en su vista
        $ofertaHtmlRech = $this->http('GET', '/docente/oferta?id=' . $row['oferta_id'], [], $jarDoc);
        $this->assertSame(200, $ofertaHtmlRech['status']);
        $this->assertStringContainsString('Falta adjuntar respaldo físico en secretaría.', $ofertaHtmlRech['body']);

        // 3. Docente envía nueva solicitud y Coordinación la aprueba
        $rSol2 = $this->http('POST', '/api/docente/solicitar-rectificacion', [
            'csrf' => $csrfDoc,
            'nota_id' => $notaId,
            'parcial_1' => $p1,
            'parcial_2' => $p2,
            'examen_final' => $efPropuesto,
            'motivo' => 'Respaldo físico entregado en Coordinación',
        ], $jarDoc);
        $this->assertSame(200, $rSol2['status']);
        $solId2 = (int) (json_decode($rSol2['body'], true)['solicitud_id'] ?? 0);
        $this->assertGreaterThan(0, $solId2);

        $aprOk = $this->http('POST', '/api/admin/solicitud/aprobar', [
            'csrf' => $csrfAdmin,
            'solicitud_id' => $solId2,
            'respuesta' => 'Acta verificada y aprobada.',
        ], $jarAdmin);
        $this->assertSame(200, $aprOk['status']);

        $notaFinal = Nota::find($notaId);
        $this->assertSame($valorEsperado, (int) $notaFinal->valor);
        $this->assertSame($efPropuesto, (int) $notaFinal->examen_final);
        $this->assertSame($originalEsperado, (int) $notaFinal->valor_original);

        $hist = AuditoriaNota::porNota($notaId);
        $this->assertSame('rectificar', $hist[0]['accion']);
        $this->assertStringContainsString('Acta verificada y aprobada.', (string) $hist[0]['motivo']);
    }

    public function test_extra_estudiante_filtro_por_materia_y_resaltado(): void
    {
        $est1 = Usuario::buscarPorIdentificador('EST-001');
        $est2 = Usuario::buscarPorIdentificador('EST-002');
        $this->assertNotFalse($est1);
        $this->assertNotFalse($est2);

        $nav = Inscripcion::deEstudianteParaNav((int) $est1->id);
        $this->assertNotEmpty($nav);

        $insPub = null;
        $insSinDocente = null;
        $insBorrador = null;
        foreach ($nav as $item) {
            if (($item['nota_estado'] ?? '') === 'publicada' && $insPub === null) {
                $insPub = $item;
            } elseif (empty($item['docente_id']) && $insSinDocente === null) {
                $insSinDocente = $item;
            } elseif (in_array($item['nota_estado'] ?? '', ['borrador', 'observada', 'enviada'], true) && $insBorrador === null) {
                $insBorrador = $item;
            }
        }
        $this->assertNotNull($insPub, 'EST-001 debe tener al menos una materia publicada');
        $this->assertNotNull($insSinDocente, 'EST-001 debe tener una materia sin docente (Auditoria)');

        [$jarEst1] = $this->loginHttp('EST-001', SeederUNIOR::PASSWORD_DEMO);

        // 1. Vista general (/mis-calificaciones): resalta "Mis Calificaciones" y muestra KPIs descriptivos
        $general = $this->http('GET', '/mis-calificaciones', [], $jarEst1);
        $this->assertSame(200, $general['status']);
        $this->assertMatchesRegularExpression('/class="activo"\s+href="\/mis-calificaciones"/', $general['body']);
        $this->assertStringContainsString('Materias publicadas', $general['body']);
        $this->assertStringContainsString('Promedio general', $general['body']);
        $this->assertStringContainsString('/mis-calificaciones?inscripcion=' . (int) $insPub['inscripcion_id'], $general['body']);

        // 2. Selección de materia publicada específica: muestra solo esa materia y la resalta en el menú lateral
        $soloPub = $this->http('GET', '/mis-calificaciones?inscripcion=' . (int) $insPub['inscripcion_id'], [], $jarEst1);
        $this->assertSame(200, $soloPub['status']);
        $this->assertDoesNotMatchRegularExpression('/class="activo"\s+href="\/mis-calificaciones"/', $soloPub['body']);
        $this->assertStringContainsString('href="/mis-calificaciones?inscripcion=' . (int) $insPub['inscripcion_id'] . '" class="activo"', $soloPub['body']);
        $this->assertStringContainsString($insPub['materia_nombre'], $soloPub['body']);
        $this->assertStringNotContainsString($insSinDocente['materia_nombre'] . '</span>', str_replace('class="sub-texto"', '', $soloPub['body']));
        $this->assertStringContainsString('Volver a Mis Calificaciones', $soloPub['body']);

        // 3. Selección de materia sin docente: NO muestra otras materias en calificaciones oficiales y resalta falta de docente
        $soloSinDoc = $this->http('GET', '/mis-calificaciones?inscripcion=' . (int) $insSinDocente['inscripcion_id'], [], $jarEst1);
        $this->assertSame(200, $soloSinDoc['status']);
        $this->assertStringContainsString('href="/mis-calificaciones?inscripcion=' . (int) $insSinDocente['inscripcion_id'] . '" class="activo"', $soloSinDoc['body']);
        $this->assertStringContainsString('Materia aún sin docente asignado', $soloSinDoc['body']);
        $this->assertStringNotContainsString('Calificaciones oficiales publicadas', $soloSinDoc['body']);
        $this->assertStringNotContainsString('id="materia-' . (int) $insPub['inscripcion_id'] . '"', $soloSinDoc['body']);

        // 4. Selección de materia en borrador (si existe): no muestra otras materias ni revela valores
        if ($insBorrador !== null) {
            $soloBorr = $this->http('GET', '/mis-calificaciones?inscripcion=' . (int) $insBorrador['inscripcion_id'], [], $jarEst1);
            $this->assertSame(200, $soloBorr['status']);
            $this->assertStringContainsString('Calificaciones en borrador (sin publicar)', $soloBorr['body']);
            $this->assertStringNotContainsString('id="materia-' . (int) $insPub['inscripcion_id'] . '"', $soloBorr['body']);
        }

        // 5. Inscripción ajena redirige a /mis-calificaciones sin exponer datos
        $navEst2 = Inscripcion::deEstudianteParaNav((int) $est2->id);
        $this->assertNotEmpty($navEst2);
        $ajena = $this->http('GET', '/mis-calificaciones?inscripcion=' . (int) $navEst2[0]['inscripcion_id'], [], $jarEst1);
        $this->assertSame(302, $ajena['status']);
        $this->assertSame('/mis-calificaciones', $ajena['location']);
    }
}
