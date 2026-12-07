<?php

session_start();
if(ini_get("sesion.use_cookies")){
    $p = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $p['path'],
        $p['domain'],
        $p['secure'],
        $p['httponly'],

    );
}

session_destroy();
header('Location: login.php');
exit;