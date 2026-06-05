<?php
session_start(); // දැනට පවතින Session එක ආරම්භ කරන්න

// සියලුම Session දත්ත මකා දමන්න
$_SESSION = array();

// Session Cookie එක තිබේ නම් එයද මකා දමන්න
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// අවසාන වශයෙන් Session එක සම්පූර්ණයෙන්ම විනාශ කරන්න
session_destroy();

// නැවත Login පිටුවට යොමු කරන්න
header("Location: login.php");
exit();
?>