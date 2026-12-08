<?php
// init.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si la session n'existe pas mais que le cookie "Se souvenir de moi" est présent
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    
    require_once __DIR__ . '/Modele/utilisateur.php'; 
    
    $token = $_COOKIE['remember_me'];
    $user = getUserByRememberToken($token);

    if ($user) {
        // On recrée la session automatiquement avec toutes les variables nécessaires
        $_SESSION['user_id'] = $user['id_utilisateur'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'] ?? '';
    }
}