<?php
session_start();

require_once __DIR__ . '/../Modele/utilisateur.php';
require_once __DIR__ . '/../Modele/avis.php';


function gererTraitementAvis() {

    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'client') {
        header('Location: connexion.php');
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_client = $_SESSION['user_id'];
        $id_rendez_vous = $_POST['id_rendez_vous'] ?? null;
        $note = $_POST['note'] ?? null;
        $commentaire = $_POST['commentaire'] ?? '';

        if ($id_rendez_vous && $note >= 1 && $note <= 5) {
            $succes = creerAvis($id_client, $id_rendez_vous, (int)$note, $commentaire);
            
            if ($succes) {
                header('Location: tableauboard.php?success=avis_ajoute');
                exit();
            }
        }
    }

    header('Location: tableauboard.php?error=erreur_avis');
    exit();
}