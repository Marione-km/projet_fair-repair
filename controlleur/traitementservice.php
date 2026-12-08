<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Modele/fonctionservice.php';
require_once __DIR__ . '/../Modele/utilisateur.php';
require_once __DIR__ . '/../Modele/avis.php';

function gererservices() {

    if (!isset($_SESSION['user_id'])) {
        header('Location: connexion.php');
        exit;
    }

    $id_utilisateur = $_SESSION['user_id'];
    $user = getutilisateur($id_utilisateur);

    if ($user['role'] !== 'reparateur') {
        header('Location: tableauboard.php');
        exit;
    }

    // Gestion de la suppression d'un service
    if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
        $id_service = (int)$_GET['id'];
        
        // Optionnel : tu pourrais aussi supprimer physiquement le fichier image du serveur ici si tu le souhaites
        supprimerservice($id_service, $id_utilisateur);
        header('Location: services.php');
        exit;
    }

    // Gestion de l'ajout ou de la modification (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre = trim($_POST['titre'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $prix = (float)($_POST['prix'] ?? 0);
        $duree_minutes = (int)($_POST['duree_minutes'] ?? 0);
        $id_service = isset($_POST['id_service']) ? (int)$_POST['id_service'] : null;

        // Gestion de l'upload de l'image
        $image_nom = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $dossier_destination = __DIR__ . '/../uploads/';
            
            // Crée le dossier /uploads s'il n'existe pas
            if (!is_dir($dossier_destination)) {
                mkdir($dossier_destination, 0755, true);
            }

            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_nom = uniqid('service_') . '.' . strtolower($extension);
            
            // Déplacement du fichier vers le dossier uploads
            move_uploaded_file($_FILES['image']['tmp_name'], $dossier_destination . $image_nom);
        }

        if (!empty($titre) && $prix >= 0 && $duree_minutes > 0) {
            if ($id_service) {
                // Modification (la fonction gère si $image_nom est null pour garder l'ancienne image)
                modifierservice($id_service, $titre, $description, $prix, $duree_minutes, $image_nom, $id_utilisateur);
            } else {
                // Ajout
                ajouterservice($titre, $description, $prix, $duree_minutes, $image_nom, $id_utilisateur);
            }
            header('Location: services.php');
            exit;
        }
    }

    $service_a_modifier = null;
    if (isset($_GET['action']) && $_GET['action'] === 'editer' && isset($_GET['id'])) {
        $service_a_modifier = getServiceById((int)$_GET['id'], $id_utilisateur);
    }

    $services = getServicesParReparateur($id_utilisateur);





    require_once __DIR__ . '/../view/gestionservices/services.php';
}
?>