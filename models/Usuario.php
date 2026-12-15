<?php

namespace Model;

class Usuario extends ActiveRecord
{
    use ConPassword;

    protected static $tabla = 'usuarios';
    protected static $columnasDB = [
        'id', 'nombre', 'email', 'codigo', 'password',
        'rol', 'semestre', 'foto', 'activo', 'debe_cambiar_password', 'creado_en'
    ];

    public $id = null;
    public $nombre = '';
    public $email = null;
    public $codigo = null;
    public $rol = 'estudiante';
    public $semestre = null;
    public $foto = null;
    public $activo = 1;
    public $debe_cambiar_password = 0;
    public $creado_en = null;

    public function __construct($args = [])
    {
        $this->id = isset($args['id']) ? (int) $args['id'] : null;
        $this->nombre = trim((string) ($args['nombre'] ?? ''));
        $email = isset($args['email']) ? trim((string) $args['email']) : '';
        $this->email = $email !== '' ? strtolower($email) : null;
        $codigo = isset($args['codigo']) ? trim((string) $args['codigo']) : '';
        $this->codigo = $codigo !== '' ? strtoupper($codigo) : null;
        $this->rol = $args['rol'] ?? 'estudiante';
        $this->semestre = isset($args['semestre']) && $args['semestre'] !== '' ? (int) $args['semestre'] : null;
        $this->foto = $args['foto'] ?? null;
        $this->activo = isset($args['activo']) ? (int) (bool) $args['activo'] : 1;
        $this->debe_cambiar_password = isset($args['debe_cambiar_password']) ? (int) (bool) $args['debe_cambiar_password'] : 0;
        $this->creado_en = $args['creado_en'] ?? date('Y-m-d H:i:s');
        $this->cargarPasswords($args);
    }

    public static function buscarPorIdentificador(string $ident): ?self
    {
        $limpio = trim($ident);
        if ($limpio === '') {
            return null;
        }
        $esc = self::$db->escape_string($limpio);
        $filas = self::SQL(
            "SELECT * FROM usuarios
             WHERE LOWER(email) = LOWER('{$esc}') OR UPPER(codigo) = UPPER('{$esc}')
             LIMIT 1"
        );
        return $filas[0] ?? null;
    }

    public function validarCreacion(): array
    {
        self::$alertas = [];
        $this->validarCamposComunes();
        if ($this->password === '') {
            self::$alertas['error'][] = 'La contraseña no puede ir vacía.';
        } elseif (strlen($this->password) < 6) {
            self::$alertas['error'][] = 'La contraseña debe tener al menos 6 caracteres.';
        } elseif (strlen($this->password) > 72) {
            self::$alertas['error'][] = 'La contraseña no puede superar los 72 caracteres.';
        }
        return self::$alertas;
    }

    public function validarEdicion(): array
    {
        self::$alertas = [];
        $this->validarCamposComunes();
        return self::$alertas;
    }

    private function validarCamposComunes(): void
    {
        if ($this->nombre === '') {
            self::$alertas['error'][] = 'El nombre es obligatorio.';
        } elseif (mb_strlen($this->nombre) > 100) {
            self::$alertas['error'][] = 'El nombre no puede superar los 100 caracteres.';
        }

        if (!in_array($this->rol, ROLES_VALIDOS, true)) {
            self::$alertas['error'][] = 'Rol no válido.';
        }

        if ($this->email === null && $this->codigo === null) {
            self::$alertas['error'][] = 'Indica al menos un correo electrónico o un código.';
        }

        if ($this->email !== null) {
            if (!filter_var($this->email, FILTER_VALIDATE_EMAIL) || mb_strlen($this->email) > 255) {
                self::$alertas['error'][] = 'Correo electrónico no válido.';
            } elseif (self::existeValorEnOtro('email', $this->email, $this->id)) {
                self::$alertas['error'][] = 'Ya existe una cuenta con ese correo.';
            }
        }

        if ($this->codigo !== null) {
            if (!preg_match('/^[A-Za-z0-9._-]{2,30}$/', $this->codigo)) {
                self::$alertas['error'][] = 'El código debe tener entre 2 y 30 caracteres (letras, números, punto o guion).';
            } elseif (self::existeValorEnOtro('codigo', $this->codigo, $this->id)) {
                self::$alertas['error'][] = 'Ya existe una cuenta con ese código.';
            }
        }

        if ($this->rol === 'estudiante') {
            if ($this->semestre !== null && ($this->semestre < 1 || $this->semestre > 9)) {
                self::$alertas['error'][] = 'El semestre debe estar entre 1 y 9.';
            }
        } else {
            $this->semestre = null;
        }
    }

    private static function existeValorEnOtro(string $columna, string $valor, ?int $excluirId): bool
    {
        $col = static::columnaSegura($columna);
        $esc = self::$db->escape_string($valor);
        $extra = $excluirId ? ' AND id != ' . (int) $excluirId : '';
        $res = self::SQL("SELECT id FROM usuarios WHERE {$col} = '{$esc}'{$extra} LIMIT 1");
        return !empty($res);
    }

    public function validar_perfil(): array
    {
        self::$alertas = [];
        if ($this->nombre === '') {
            self::$alertas['error'][] = 'El nombre es obligatorio.';
        } elseif (mb_strlen($this->nombre) > 100) {
            self::$alertas['error'][] = 'El nombre no puede superar los 100 caracteres.';
        }
        if ($this->email !== null) {
            if (!filter_var($this->email, FILTER_VALIDATE_EMAIL) || mb_strlen($this->email) > 255) {
                self::$alertas['error'][] = 'Correo electrónico no válido.';
            } elseif (self::existeValorEnOtro('email', $this->email, $this->id)) {
                self::$alertas['error'][] = 'Ese correo pertenece a otra cuenta.';
            }
        } elseif ($this->codigo === null) {
            self::$alertas['error'][] = 'Debes conservar un correo o código de acceso.';
        }
        return self::$alertas;
    }

    public static function calcularIniciales(string $nombre): string
    {
        $iniciales = '';
        foreach (preg_split('/\s+/u', trim($nombre), -1, PREG_SPLIT_NO_EMPTY) as $parte) {
            $iniciales .= mb_strtoupper(mb_substr($parte, 0, 1));
            if (mb_strlen($iniciales) >= 2) {
                break;
            }
        }
        return $iniciales !== '' ? $iniciales : 'U';
    }

    public function iniciales(): string
    {
        return self::calcularIniciales((string) $this->nombre);
    }

    public static function resolverRutaFoto(?string $foto): ?string
    {
        if (!$foto) {
            return null;
        }
        $base = basename($foto);
        if ($base === '' || $base === '.' || $base === '..') {
            return null;
        }
        foreach ([DIR_FOTOS_SUBIDAS, DIR_FOTOS_SEED] as $dir) {
            $ruta = $dir . '/' . $base;
            if (is_file($ruta)) {
                return $ruta;
            }
        }
        return null;
    }

    /**
     * Valida y guarda una foto subida (JPG, PNG o WebP hasta 2 MB).
     * Devuelve null si tiene éxito o un mensaje de error.
     */
    public function guardarFotoSubida(array $archivo): ?string
    {
        $error = $archivo['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($error !== UPLOAD_ERR_OK) {
            return 'Error al subir la fotografía.';
        }
        $size = (int) ($archivo['size'] ?? 0);
        if ($size <= 0 || $size > FOTO_MAX_BYTES) {
            return 'La foto debe pesar menos de 2 MB.';
        }
        $tmp = (string) ($archivo['tmp_name'] ?? '');
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            return 'Archivo de imagen no válido.';
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmp);
        $ext = FOTO_MIME_EXT[$mime] ?? null;
        if ($ext === null || @getimagesize($tmp) === false) {
            return 'Solo se permiten fotos JPG, PNG o WebP válidas.';
        }

        if (!is_dir(DIR_FOTOS_SUBIDAS)) {
            mkdir(DIR_FOTOS_SUBIDAS, 0775, true);
        }

        $nombreArchivo = 'usr_' . bin2hex(random_bytes(12)) . '.' . $ext;
        $destino = DIR_FOTOS_SUBIDAS . '/' . $nombreArchivo;
        if (!move_uploaded_file($tmp, $destino)) {
            return 'No se pudo guardar la fotografía.';
        }

        // Borra la foto anterior si era una foto subida
        if ($this->foto) {
            $anterior = DIR_FOTOS_SUBIDAS . '/' . basename($this->foto);
            if (is_file($anterior)) {
                @unlink($anterior);
            }
        }

        $this->foto = $nombreArchivo;
        return null;
    }

    public function rutaInicio(): string
    {
        return match ($this->rol) {
            'administrativo' => '/admin',
            'docente' => '/docente',
            default => '/mis-calificaciones',
        };
    }

    public function aArreglo(): array
    {
        return [
            'id' => (int) $this->id,
            'nombre' => $this->nombre,
            'email' => $this->email,
            'codigo' => $this->codigo,
            'rol' => $this->rol,
            'semestre' => $this->semestre !== null ? (int) $this->semestre : null,
            'activo' => (bool) $this->activo,
            'debe_cambiar_password' => (bool) $this->debe_cambiar_password,
            'tiene_foto' => self::resolverRutaFoto($this->foto) !== null,
            'iniciales' => $this->iniciales(),
        ];
    }
}
