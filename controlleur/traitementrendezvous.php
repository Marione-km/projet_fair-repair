<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Modele/utilisateur.php';
require_once __DIR__ . '/../Modele/fonctionservice.php';
require_once __DIR__ . '/../Modele/rendez-vous.php';

function gererRendezVous() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: connexion.php');
        exit;
    }

    $id_client = (int)$_SESSION['user_id'];
    $id_utilisateur = $id_client;
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_service = (int)($_POST['id_service'] ?? 0);
        $date_rdv = trim($_POST['date_rdv'] ?? '');
        $heure_rdv = trim($_POST['heure_rdv'] ?? '');
        $type_velo = trim($_POST['type_velo'] ?? '');
        $description_probleme = trim($_POST['description_probleme'] ?? '');
        $mode_paiement = trim($_POST['mode_paiement'] ?? 'Carte en ligne');
        $date_heure = !empty($date_rdv) && !empty($heure_rdv) ? $date_rdv . ' ' . $heure_rdv . ':00' : null;

        if ($id_service > 0 && $date_heure && !empty($type_velo)) {
            $succes = creerRendezVous($id_client, $id_service, $date_heure, $type_velo, $description_probleme, $mode_paiement);

            if ($succes) {
                header('Location: tableauboard.php?msg=rdv_succes');
                exit;
            } else {
                $erreur = "Une erreur est survenue lors de la réservation.";
            }
        } else {
            $erreur = "Veuillez remplir tous les champs obligatoires.";
        }
    }

    $id_service = (int)($_GET['id_service'] ?? $_POST['id_service'] ?? 0);
    $id_reparateur = (int)($_GET['id_reparateur'] ?? $_POST['id_reparateur'] ?? 0);
    
    if ($id_service <= 0 && $id_reparateur <= 0) {
        header('Location: tableauboard.php');
        exit;
    }

if ($id_reparateur > 0) {
        $reparateur =  getutilisateurParReparateur($id_reparateur);
        if (!$reparateur) {
            header('Location: tableauboard.php');
            exit;
        }
        // Tu peux aussi récupérer les services de ce réparateur pour les afficher dans la vue
        $services = getServicesParReparateur($id_reparateur); // ou équivalent

        if (!empty($services)) {
            // On prend le premier service par défaut pour alimenter $service
            $service = $services[0];
        }
    } 
    // Cas 2 : On vient directement d'un service du tableau de bord
    elseif ($id_service > 0) {
        $service = getServiceGlobalById($id_service);
    }

    // Sécurité : si aucun service n'a pu être trouvé
    if (!$service) {
        header('Location: tableauboard.php');
        exit;
    }

    

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_statut'])) {
    $id_rdv = (int)($_POST['id_rendez_vous'] ?? 0);
    $statut = trim($_POST['statut'] ?? '');

    if ($id_rdv > 0 && !empty($statut)) {
        modifierStatutRendezVous($id_rdv, $id_utilisateur, $statut);
        header('Location: tableauboard.php?msg=statut_mis_a_jour');
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_paiement'])) {
    $id_rdv = (int)($_POST['id_rendez_vous'] ?? 0);
    $mode_paiement = trim($_POST['mode_paiement'] ?? 'Espèces');

    if ($id_rdv > 0) {
        enregistrerPaiementRendezVous($id_rdv, $id_utilisateur, $mode_paiement);
        header('Location: tableauboard.php?msg=paiement_valide');
        exit;
    }
}


    require_once __DIR__ . '/../view/rendez-vous/reservation.php';
}


function traiterAnnulationClient() {

    if (!isset($_SESSION['user_id'])) {
        header('Location: connexion.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_rendezvous'], $_POST['motif'])) {
        $id_rdv = (int)$_POST['id_rendez_vous'];
        $motif  = trim($_POST['motif']);
        $id_client = (int)$_SESSION['user_id'];

        if (!empty($motif) && $id_rdv > 0) {
            annulerRendezVousClient($id_rdv, $id_client, $motif);
        }
    }
    header('Location: tableauboard.php');
    exit;
}
?>