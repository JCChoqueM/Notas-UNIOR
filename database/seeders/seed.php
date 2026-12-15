<?php

require_once __DIR__ . '/../../includes/app.php';
require_once __DIR__ . '/SeederUNIOR.php';

use Database\Seeders\SeederUNIOR;

$resumen = SeederUNIOR::ejecutar(true);

echo "Seeder UNIOR ejecutado correctamente:\n";
echo " - Usuarios: {$resumen['usuarios']}\n";
echo " - Materias: {$resumen['materias']}\n";
echo " - Módulos: {$resumen['modulos']}\n";
echo " - Ofertas: {$resumen['ofertas']}\n";
echo " - Inscripciones: {$resumen['inscripciones']}\n";
echo " - Notas por estado: " . json_encode($resumen['notas']) . "\n";
echo " - Rectificaciones: {$resumen['rectificaciones']}\n";
echo " - Contraseña de demostración: " . SeederUNIOR::PASSWORD_DEMO . "\n";
