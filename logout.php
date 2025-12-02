<?php
session_start();

error_log("Logout process started");
error_log("Session data before destroy: " . print_r($_SESSION, true));


$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
error_log("Redirecting to: " . $redirect);

header("Location: " . $redirect);
exit();
?>