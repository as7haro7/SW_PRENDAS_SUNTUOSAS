<?php
/**
 * para manejo de sesiones
 */

class Session {
    
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }
    
    public static function get($key, $default = null) {
        self::start();
        return $_SESSION[$key] ?? $default;
    }
    
    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }
    
    public static function remove($key) {
        self::start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    
    public static function destroy() {
        self::start();
        session_unset();
        session_destroy();
    }
    
    public static function isLoggedIn() {
        return self::has('usuario_id');
    }
    
    public static function getUserId() {
        return self::get('usuario_id');
    }
    
    public static function getUsername() {
        return self::get('usuario_nombre');
    }
    
    public static function getUserRole() {
        return self::get('usuario_rol');
    }
    
    public static function isAdmin() {
        return self::get('usuario_rol') === 'administrador';
    }
    
    public static function isVendedor() {
        return self::get('usuario_rol') === 'vendedor';
    }
    
    public static function setFlash($key, $message) {
        self::set('flash_' . $key, $message);
    }
    
    public static function getFlash($key) {
        $message = self::get('flash_' . $key);
        self::remove('flash_' . $key);
        return $message;
    }
    
    public static function hasFlash($key) {
        return self::has('flash_' . $key);
    }

    public static function pull($key) {
        $value = self::get($key);
        self::remove($key);
        return $value;
    }

    
    //para las cockies
    public static function setCookie($name, $value, $expire = 0, $path = '/', $secure = false, $httponly = true) {
        setcookie($name, $value, $expire, $path, '', $secure, $httponly);
        if ($expire === 0) {
            $_COOKIE[$name] = $value;
        } else {
            $_COOKIE[$name] = $value;
        }
    }

    public static function getCookie($name, $default = null) {
        return $_COOKIE[$name] ?? $default;
    }

    public static function deleteCookie($name, $path = '/') {
        setcookie($name, '', time() - 3600, $path);
        unset($_COOKIE[$name]);
    }
}
?>