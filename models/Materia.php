<?php

namespace Model;

class Materia extends ActiveRecord
{
    protected static $tabla = 'materias';
    protected static $columnasDB = ['id', 'nombre', 'semestre', 'color'];

    public $id = null;
    public $nombre = '';
    public $semestre = 1;
    public $color = '#9e0b0f';

    public const COLORES_SUGERIDOS = [
        '#9e0b0f',
        '#ee8c00',
        '#b91c1c',
        '#2563eb',
        '#0891b2',
        '#0d9488',
        '#16a34a',
        '#ca8a04',
        '#ea580c',
        '#db2777',
        '#7c3aed',
        '#334155',
    ];

    public function __construct($args = [])
    {
        $this->id = isset($args['id']) ? (int) $args['id'] : null;
        $this->nombre = trim((string) ($args['nombre'] ?? ''));
        $this->semestre = isset($args['semestre']) ? (int) $args['semestre'] : 1;
        $this->color = strtolower(trim((string) ($args['color'] ?? '#9e0b0f')));
    }

    public static function colorValido(string $color): bool
    {
        return (bool) preg_match('/^#[0-9a-f]{6}$/i', $color);
    }

    public function validar(): array
    {
        self::$alertas = [];
        if ($this->nombre === '') {
            self::$alertas['error'][] = 'Escribe el nombre de la materia.';
        } elseif (mb_strlen($this->nombre) > 120) {
            self::$alertas['error'][] = 'El nombre no puede superar los 120 caracteres.';
        }
        if ($this->semestre < 1 || $this->semestre > 9) {
            self::$alertas['error'][] = 'El semestre debe estar entre 1 y 9.';
        }
        if (!self::colorValido($this->color)) {
            self::$alertas['error'][] = 'Elige un color válido en formato hexadecimal (#RRGGBB).';
        }
        return self::$alertas;
    }

    public static function existeEnSemestre(string $nombre, int $semestre, ?int $excluirId = null): bool
    {
        $esc = self::$db->escape_string(mb_strtolower(trim($nombre)));
        $extra = $excluirId ? ' AND id != ' . (int) $excluirId : '';
        $res = self::SQL(
            "SELECT id FROM materias WHERE LOWER(nombre) = '{$esc}' AND semestre = {$semestre}{$extra} LIMIT 1"
        );
        return !empty($res);
    }

    public static function todasOrdenadas(): array
    {
        return self::SQL("SELECT * FROM materias ORDER BY semestre ASC, nombre ASC");
    }

    public function tieneOfertas(): bool
    {
        $id = (int) $this->id;
        $res = self::$db->query("SELECT id FROM ofertas WHERE materia_id = {$id} LIMIT 1");
        return $res && $res->num_rows > 0;
    }

    public function aArreglo(): array
    {
        return [
            'id' => (int) $this->id,
            'nombre' => $this->nombre,
            'semestre' => (int) $this->semestre,
            'color' => $this->color,
        ];
    }
}
