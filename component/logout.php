<?php
session_start();

// Nettoyer toutes les variables de session
$_SESSION = array();

// Si tu veux aussi supprimer le cookie de session (recommandé)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finalement détruire la session
session_destroy();

http_response_code(200);
echo json_encode(['success' => true]);
?>
