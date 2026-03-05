<?php
declare(strict_types=1);

namespace App\Core;

class Auth
{
    /**
     * Verifica si existe sesión válida
     */
    public static function check(): bool
    {
        return isset($_SESSION['access_token'], $_SESSION['expires_at'])
            && $_SESSION['expires_at'] > time();
    }

    /**
     * Obliga autenticación
     */
    public static function requireAuth(): void
    {
        if (!self::check()) {
            header("Location: /");
            exit;
        }
    }

    /**
     * Obliga que sea invitado (no logueado)
     */
    public static function requireGuest(): void
    {
        if (self::check()) {
            header("Location: /main");
            exit;
        }
    }

    /**
     * Cerrar sesión completamente
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();
        header("Location: /");
        exit;
    }
}