<?php
session_start();

$logout_message = "Vous avez été déconnecté avec succès.";

$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], 
        $params["domain"], 
        $params["secure"], 
        $params["httponly"]
    );
}

session_destroy();

session_start();
$_SESSION['logout_message'] = $logout_message;

header('Location: login.php');
exit;
?>