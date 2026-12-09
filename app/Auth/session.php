<?php
if (session_status() === PHP_SESSION_DISABLED) {
    throw new RuntimeException('Les sessions PHP sont désactivées.');
}

ini_set('session.use_strict_mode', '1');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 3600,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    
    session_start();
}
