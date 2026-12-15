<?php

namespace Controllers;

use Model\Usuario;
use MVC\Router;

class PerfilController
{
    private static function texto(string $clave): string
    {
        $v = $_POST[$clave] ?? '';
        return is_string($v) ? $v : '';
    }

    private static function cuentaActual(): Usuario
    {
        $cuenta = Usuario::find((int) $_SESSION['id']);
        if (!$cuenta || !(int) $cuenta->activo) {
            $_SESSION = [];
            header('Location: /');
            exit;
        }
        return $cuenta;
    }

    public static function perfil(Router $router)
    {
        isAuth();
        Usuario::limpiarAlertas();
        $usuario = self::cuentaActual();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verificarCsrf();
            $usuario->nombre = trim(self::texto('nombre'));
            $email = trim(self::texto('email'));
            $usuario->email = $email !== '' ? strtolower($email) : null;

            $alertas = $usuario->validar_perfil();

            if (empty($alertas['error']) && isset($_FILES['foto'])) {
                $errorFoto = $usuario->guardarFotoSubida($_FILES['foto']);
                if ($errorFoto !== null) {
                    Usuario::setAlerta('error', $errorFoto);
                }
            }

            if (empty(Usuario::getAlertas()['error'])) {
                if ($usuario->guardar()) {
                    $_SESSION['nombre'] = $usuario->nombre;
                    Usuario::setAlerta('exito', 'Perfil actualizado correctamente.');
                } else {
                    Usuario::setAlerta('error', 'No se pudieron guardar los cambios.');
                }
            }
        }

        $router->render('perfil/perfil', [
            'titulo' => 'Perfil',
            'usuario' => $usuario,
            'alertas' => Usuario::getAlertas(),
        ]);
    }

    public static function cambiar_password(Router $router)
    {
        isAuth(false, true);
        Usuario::limpiarAlertas();
        $usuario = self::cuentaActual();
        $obligatorio = (int) $usuario->debe_cambiar_password === 1;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verificarCsrf();
            $usuario->password_actual = self::texto('password_actual');
            $usuario->password_nuevo = self::texto('password_nuevo');
            $confirmar = self::texto('password_confirmar');

            $alertas = $usuario->nuevo_password();
            if ($confirmar !== '' && $usuario->password_nuevo !== $confirmar) {
                Usuario::setAlerta('error', 'La confirmación no coincide con la nueva contraseña.');
            }

            if (empty(Usuario::getAlertas()['error'])) {
                if (!$usuario->comprobar_password()) {
                    Usuario::setAlerta('error', 'La contraseña actual es incorrecta.');
                } else {
                    $usuario->password = $usuario->password_nuevo;
                    $usuario->hashPassword();
                    $usuario->debe_cambiar_password = 0;
                    if ($usuario->guardar()) {
                        $_SESSION['debe_cambiar_password'] = false;
                        if ($obligatorio) {
                            header('Location: ' . $usuario->rutaInicio());
                            exit;
                        }
                        Usuario::setAlerta('exito', 'Contraseña actualizada correctamente.');
                    } else {
                        Usuario::setAlerta('error', 'No se pudo actualizar la contraseña.');
                    }
                }
            }
        }

        $router->render('perfil/cambiar-password', [
            'titulo' => 'Cambiar Contraseña',
            'obligatorio' => $obligatorio,
            'usuario' => $usuario,
            'alertas' => Usuario::getAlertas(),
        ]);
    }

    /** Sirve fotografías de perfil solo a usuarios autenticados. */
    public static function foto()
    {
        isAuth();
        $id = (int) ($_GET['id'] ?? 0);
        $usuario = $id > 0 ? Usuario::find($id) : null;
        $ruta = $usuario ? Usuario::resolverRutaFoto($usuario->foto) : null;
        if (!$ruta) {
            http_response_code(404);
            exit;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($ruta);
        if (!isset(FOTO_MIME_EXT[$mime])) {
            http_response_code(404);
            exit;
        }

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($ruta));
        header('Cache-Control: private, max-age=3600');
        readfile($ruta);
        exit;
    }
}
