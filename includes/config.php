<?php

// Configuración general del sistema UNIOR Notas (decisiones D2-D6)
define('APP_NOMBRE', 'UNIOR Notas');
define('APP_CARRERA', 'Ingeniería de Sistemas');

// Escala de calificaciones (D2) y ponderación modular
define('NOTA_MIN', 0);
define('NOTA_MAX', 100);
define('NOTA_APROBACION', 51);
define('PESO_PARCIAL_1', 35);
define('PESO_PARCIAL_2', 35);
define('PESO_EXAMEN_FINAL', 30);
define('DIAS_EDICION_DOCENTE', 7); // 1 semana tras entrega de acta para edición directa del docente

// Roles y estados válidos
define('ROLES_VALIDOS', ['estudiante', 'docente', 'administrativo']);
define('ESTADOS_NOTA', ['borrador', 'enviada', 'observada', 'publicada']);
define('TURNOS_VALIDOS', ['MAÑANA', 'TARDE', 'NOCHE']);

// Fotos de perfil
define('FOTO_MAX_BYTES', 2 * 1024 * 1024); // 2 MB
define('FOTO_MIME_EXT', [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
]);
define('DIR_FOTOS_SUBIDAS', __DIR__ . '/../storage/fotos');
define('DIR_FOTOS_SEED', __DIR__ . '/../database/seeders/fotos');
