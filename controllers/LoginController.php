<?php

namespace Controllers;

use Model\IntentoLogin;
use Model\Usuario;
use MVC\Router;

class LoginController
{
    private static function texto(string $clave): string
    {
        $v = $_POST[$clave] ?? '';
        return is_string($v) ? $v : '';
    }

    public static function login(Router $router)
    {
        // Si ya hay sesión activa, redirige a su panel
        if (!empty($_SESSION['login']) && !empty($_SESSION['id'])) {
            $u = Usuario::find((int) $_SESSION['id']);
            if ($u && (int) $u->activo === 1) {
                $destino = ((int) $u->debe_cambiar_password === 1) ? '/cambiar-password' : $u->rutaInicio();
                header('Location: ' . $destino);
                exit;
            }
            $_SESSION = [];
        }

        Usuario::limpiarAlertas(); // limpia alertas previas
        $ident = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verificarCsrf();
            $ident = trim(self::texto('identificador'));
            $password = self::texto('password');

            if ($ident === '') {
                Usuario::setAlerta('error', 'Escribe tu correo electrónico o código.');
            }
            if ($password === '') {
                Usuario::setAlerta('error', 'Escribe tu contraseña.');
            }

            if (empty(Usuario::getAlertas()['error'])) {
                $intento = IntentoLogin::deClave($ident);

                if (mb_strlen($ident) > 255) {
                    Usuario::setAlerta('error', 'Usuario o contraseña incorrectos.');
                } elseif ($intento->segundosRestantes() > 0) {
                    Usuario::setAlerta('error', 'Demasiados intentos. Espera ' . $intento->segundosRestantes() . ' segundos.');
                } else {
                    $encontrado = Usuario::buscarPorIdentificador($ident);
                    $valido = $encontrado
                        && (int) $encontrado->activo === 1
                        && password_verify($password, $encontrado->password);

                    if ($valido) {
                        $intento->limpiar();
                        session_regenerate_id(true);
                        $_SESSION['id'] = (int) $encontrado->id;
                        $_SESSION['nombre'] = $encontrado->nombre;
                        $_SESSION['rol'] = $encontrado->rol;
                        $_SESSION['login'] = true;
                        $_SESSION['debe_cambiar_password'] = (int) $encontrado->debe_cambiar_password === 1;

                        $destino = $_SESSION['debe_cambiar_password']
                            ? '/cambiar-password'
                            : $encontrado->rutaInicio();
                        header('Location: ' . $destino);
                        exit;
                    }

                    $intento->fallar();
                    Usuario::setAlerta('error', 'Usuario o contraseña incorrectos.');
                }
            }
        }

        $router->render('auth/login', [
            'titulo' => 'Iniciar Sesión',
            'identificador' => $ident,
            'alertas' => Usuario::getAlertas(),
        ]);
    }

    public static function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        header('Location: /');
        exit;
    }
}
