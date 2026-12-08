<?php
/*require_once __DIR__ . '/../Modele/utilisateur.php';
require_once __DIR__ . '/../Modele/signalement.php';
require_once __DIR__ . '/../Modele/avis.php';

function moderer() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: connexion.php');
        exit();
    }

    $id_utilisateur = $_SESSION['user_id'];
    $user = getutilisateur($id_utilisateur);
    
    $user = getutilisateur($id_utilisateur);



    if (!in_array($user['role'], ['moderateur'])) {
        header('Location: tableauboard.php');
        exit();
    }

    if (isset($_GET['action_signalement']) && isset($_GET['id'])) {
        $id_signalement = (int)$_GET['id'];
        $statut = $_GET['action_signalement'] === 'traiter' ? 'traite' : 'rejete';
        
        traiterSignalement($id_signalement, $statut, $id_utilisateur);
        header('Location: moderation.php?success=signalement_mis_a_jour');
        exit();
    }

    if (isset($_GET['action_avis']) && $_GET['action_avis'] === 'supprimer' && isset($_GET['id'])) {
        $id_avis = (int)$_GET['id'];
        supprimerAvisByAdmin($id_avis);
        header('Location: moderation.php?success=avis_supprime');
        exit();
    }

    $signalements = getTousLesSignalements();
    $les_avis = getTousLesAvis();

    //header('Location: moderation.php');
    require_once __DIR__ . '/../view/moderation/moderation.php';
    exit();
}*/

require_once __DIR__ . '/../Modele/utilisateur.php';
require_once __DIR__ . '/../Modele/signalement.php';
require_once __DIR__ . '/../Modele/avis.php';

function moderer() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: connexion.php');
        exit();
    }

    $id_utilisateur = $_SESSION['user_id'];
    $user = getutilisateur($id_utilisateur);
    
    // Normaliser le rôle en minuscules
    $role = strtolower(trim($user['role'] ?? ''));
    
    // Si l'utilisateur n'est NI admin NI moderateur, on le renvoie vers le tableau de bord client
    if (!in_array($role, ['admin', 'moderateur'])) {
        header('Location: tableauboard.php');
        exit();
    }

    // Gestion des actions (Signalements)
    if (isset($_GET['action_signalement']) && isset($_GET['id'])) {
        $id_signalement = (int)$_GET['id'];
        $statut = $_GET['action_signalement'] === 'traiter' ? 'traite' : 'rejete';
        
        traiterSignalement($id_signalement, $statut, $id_utilisateur);
        header('Location: moderation.php?success=signalement_mis_a_jour');
        exit();
    }

    // Gestion des actions (Avis)
    if (isset($_GET['action_avis']) && $_GET['action_avis'] === 'supprimer' && isset($_GET['id'])) {
        $id_avis = (int)$_GET['id'];
        supprimerAvisByAdmin($id_avis);
        header('Location: moderation.php?success=avis_supprime');
        exit();
    }

    // Récupération des données pour la vue
    global $signalements, $les_avis;
    $signalements = getTousLesSignalements() ?? [];
    $les_avis = getTousLesAvis() ?? [];

    // Affichage de la vue (SANS redirection en boucle !)
    require_once __DIR__ . '/../view/moderation/moderation.php';
    exit();
}
?>