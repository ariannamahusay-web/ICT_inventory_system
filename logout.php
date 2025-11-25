<?php
session_start();




// Destroy everything
$_SESSION = []; // clear session array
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

// Redirect to login page (change filename if your login page is named differently)
header("Location: login.php");
exit;
?>
