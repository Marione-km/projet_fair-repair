<?php
session_start();

require_once __DIR__ . '/../Modele/utilisateur.php';
require_once __DIR__ . '/../Modele/signalement.php';


function signalement(){
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_auteur = $_SESSION['user_id'];
    $id_cible = isset($_POST['id_cible']) ? (int)$_POST['id_cible'] : null;
    $motif = trim($_POST['motif'] ?? '');

    if ($id_cible && !empty($motif)) {
        $succes = creerSignalement($id_auteur, $id_cible, $motif);
        if ($succes) {
            header('Location: tableauboard.php?success=signalement_envoye');
            exit();
        }
    }
}

header('Location: tableauboard.php?error=signalement_echec');
exit();
}
?>