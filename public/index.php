<?php

require_once __DIR__ . '/../includes/app.php';

use Controllers\AdminController;
use Controllers\DocenteController;
use Controllers\EstudianteController;
use Controllers\LoginController;
use Controllers\MateriaController;
use Controllers\ModuloOfertaController;
use Controllers\PerfilController;
use Controllers\ReporteController;
use MVC\Router;
//prueba2
$router = new Router();

// Autenticación (sin registro público ni recuperación SMTP)
$router->get('/', [LoginController::class, 'login']);
$router->post('/', [LoginController::class, 'login']);
$router->get('/logout', [LoginController::class, 'logout']);

// Perfil y contraseña (todos los roles)
$router->get('/perfil', [PerfilController::class, 'perfil']);
$router->post('/perfil', [PerfilController::class, 'perfil']);
$router->get('/cambiar-password', [PerfilController::class, 'cambiar_password']);
$router->post('/cambiar-password', [PerfilController::class, 'cambiar_password']);
$router->get('/foto', [PerfilController::class, 'foto']);

// Estudiante
$router->get('/mis-calificaciones', [EstudianteController::class, 'index']);
$router->get('/mis-calificaciones/imprimir', [EstudianteController::class, 'imprimir']);
$router->get('/api/estudiante/nota', [EstudianteController::class, 'notaIndividual']);

// Docente
$router->get('/docente', [DocenteController::class, 'index']);
$router->get('/docente/oferta', [DocenteController::class, 'oferta']);
$router->post('/api/docente/nota', [DocenteController::class, 'guardarNota']);
$router->post('/api/docente/notas-lote', [DocenteController::class, 'guardarLote']);
$router->post('/api/docente/publicar-parciales', [DocenteController::class, 'publicarParciales']);
$router->post('/api/docente/publicar', [DocenteController::class, 'publicar']);
$router->post('/api/docente/enviar', [DocenteController::class, 'enviarAValidacion']);
$router->post('/api/docente/solicitar-rectificacion', [DocenteController::class, 'solicitarRectificacion']);

// Administrativo: panel, usuarios y validación/rectificación
$router->get('/admin', [AdminController::class, 'index']);
$router->post('/api/admin/reiniciar-bd', [AdminController::class, 'reiniciarBd']);
$router->get('/admin/usuarios', [AdminController::class, 'usuarios']);
$router->post('/api/admin/usuario', [AdminController::class, 'crearUsuario']);
$router->post('/api/admin/usuario/actualizar', [AdminController::class, 'actualizarUsuario']);
$router->post('/api/admin/usuario/password', [AdminController::class, 'resetPassword']);

$router->get('/admin/validacion', [AdminController::class, 'validacion']);
$router->post('/api/admin/nota/validar', [AdminController::class, 'validarNota']);
$router->post('/api/admin/oferta/validar', [AdminController::class, 'validarOferta']);
$router->post('/api/admin/nota/observar', [AdminController::class, 'observarNota']);
$router->post('/api/admin/nota/rectificar', [AdminController::class, 'rectificarNota']);
$router->get('/api/admin/nota/historial', [AdminController::class, 'historialNota']);
$router->post('/api/admin/solicitud/aprobar', [AdminController::class, 'aprobarSolicitud']);
$router->post('/api/admin/solicitud/rechazar', [AdminController::class, 'rechazarSolicitud']);

// Administrativo: materias
$router->get('/admin/materias', [MateriaController::class, 'index']);
$router->post('/api/admin/materia', [MateriaController::class, 'crear']);
$router->post('/api/admin/materia/actualizar', [MateriaController::class, 'actualizar']);
$router->post('/api/admin/materia/eliminar', [MateriaController::class, 'eliminar']);

// Administrativo: módulos, ofertas e inscripciones
$router->get('/admin/modulos', [ModuloOfertaController::class, 'index']);
$router->post('/api/admin/modulo', [ModuloOfertaController::class, 'crearModulo']);
$router->post('/api/admin/modulo/eliminar', [ModuloOfertaController::class, 'eliminarModulo']);
$router->post('/api/admin/oferta', [ModuloOfertaController::class, 'crearOferta']);
$router->post('/api/admin/oferta/actualizar', [ModuloOfertaController::class, 'actualizarOferta']);
$router->post('/api/admin/oferta/eliminar', [ModuloOfertaController::class, 'eliminarOferta']);

$router->get('/admin/inscripciones', [ModuloOfertaController::class, 'inscripciones']);
$router->post('/api/admin/inscripcion', [ModuloOfertaController::class, 'crearInscripcion']);
$router->post('/api/admin/inscripcion/eliminar', [ModuloOfertaController::class, 'eliminarInscripcion']);
$router->post('/api/admin/inscripcion/csv', [ModuloOfertaController::class, 'importarInscripcionesCsv']);

// Administrativo: reportes
$router->get('/admin/reportes', [ReporteController::class, 'index']);
$router->get('/admin/reportes/imprimir', [ReporteController::class, 'imprimir']);
$router->get('/admin/reportes/csv', [ReporteController::class, 'csv']);

$router->comprobarRutas();
