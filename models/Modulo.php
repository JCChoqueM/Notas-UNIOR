<?php

namespace Model;

class Modulo extends ActiveRecord
{
    protected static $tabla = 'modulos';
    protected static $columnasDB = ['id', 'gestion', 'numero', 'fecha_inicio', 'fecha_fin'];

    public $id = null;
    public $gestion = '';
    public $numero = 1;
    public $fecha_inicio = '';
    public $fecha_fin = '';

    public function __construct($args = [])
    {
        $this->id = isset($args['id']) ? (int) $args['id'] : null;
        $this->gestion = trim((string) ($args['gestion'] ?? ''));
        $this->numero = isset($args['numero']) ? (int) $args['numero'] : 1;
        $this->fecha_inicio = trim((string) ($args['fecha_inicio'] ?? ''));
        $this->fecha_fin = trim((string) ($args['fecha_fin'] ?? ''));
    }

    public function validar(): array
    {
        self::$alertas = [];
        if ($this->gestion === '' || mb_strlen($this->gestion) > 20) {
            self::$alertas['error'][] = 'Indica la gestión (máximo 20 caracteres, ej. II/2026).';
        }
        if ($this->numero < 1 || $this->numero > 12) {
            self::$alertas['error'][] = 'El número de módulo debe estar entre 1 y 12.';
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->fecha_inicio) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->fecha_fin)) {
            self::$alertas['error'][] = 'Indica fechas válidas de inicio y fin (AAAA-MM-DD).';
        } elseif ($this->fecha_inicio > $this->fecha_fin) {
            self::$alertas['error'][] = 'La fecha de inicio no puede ser posterior a la fecha de fin.';
        }
        return self::$alertas;
    }

    public static function existeGestionNumero(string $gestion, int $numero, ?int $excluirId = null): bool
    {
        $esc = self::$db->escape_string($gestion);
        $extra = $excluirId ? ' AND id != ' . (int) $excluirId : '';
        $res = self::SQL("SELECT id FROM modulos WHERE gestion = '{$esc}' AND numero = {$numero}{$extra} LIMIT 1");
        return !empty($res);
    }

    public static function todosOrdenados(): array
    {
        return self::SQL("SELECT * FROM modulos ORDER BY gestion DESC, numero ASC");
    }

    public static function gestionesDisponibles(): array
    {
        $res = self::$db->query("SELECT DISTINCT gestion FROM modulos ORDER BY gestion DESC");
        $lista = [];
        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $lista[] = $fila['gestion'];
            }
            $res->free();
        }
        return $lista;
    }

    public function tieneOfertas(): bool
    {
        $id = (int) $this->id;
        $res = self::$db->query("SELECT id FROM ofertas WHERE modulo_id = {$id} LIMIT 1");
        return $res && $res->num_rows > 0;
    }

    public function aArreglo(): array
    {
        return [
            'id' => (int) $this->id,
            'gestion' => $this->gestion,
            'numero' => (int) $this->numero,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
        ];
    }
}
