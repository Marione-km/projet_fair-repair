<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


require_once __DIR__ . '/../Modele/utilisateur.php';
require_once __DIR__ . '/../Modele/fonctionservice.php';
require_once __DIR__ . '/../Modele/rendez-vous.php';
require_once __DIR__ . '/../Modele/avis.php';

function tableaudeboard(){

    if(!isset($_SESSION['user_id'])){
        header('Location: connexion.php');
        exit;
    }

    $id_utilisateur = $_SESSION['user_id'];
    $user = getutilisateur($id_utilisateur);

    
    if(isset($_GET['action']) && $_GET['action'] === 'basculer') {
        $nouveau_role = ($user['role'] === 'reparateur') ? 'client' : 'reparateur';

        if ($nouveau_role === 'client' || !empty($user['siret'])) {
            modifierrole($id_utilisateur, $nouveau_role);
            $_SESSION['user_role'] = $nouveau_role;
            header('Location: tableauboard.php');
            exit;
        }
    }

   /* if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['siret'])) {
    $siret           = trim($_POST['siret'] ?? '');
    $nom_atelier     = trim($_POST['nom_atelier'] ?? '');
    $adresse_atelier = trim($_POST['adresse_atelier'] ?? '');
    $latitude        = null;
    $longitude       = null;
    
    if (!empty($adresse_atelier)) {
        // Encodage de l'adresse pour l'URL
        $url = 'https://api-adresse.data.gouv.fr/search/?q=' . urlencode($adresse_atelier) . '&limit=1';

        // Utilisation de cURL au lieu de file_get_contents pour contourner les blocages SSL/AMPPS
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'VeloHelpApp/1.0');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Ignore les certificats SSL en local
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);

        $json = curl_exec($ch);
        curl_close($ch);

        if ($json !== false) {
            $data = json_decode($json, true);

            // Vérification si un résultat avec coordonnées existe
            if (!empty($data['features'][0]['geometry']['coordinates'])) {
                // L'API Adresse renvoie [longitude, latitude]
                $longitude = $data['features'][0]['geometry']['coordinates'][0];
                $latitude  = $data['features'][0]['geometry']['coordinates'][1];
            }
        }
    }

    $id_utilisateur = $_SESSION['user_id'] ?? null;

        if (devenirreparateur($id_utilisateur, $siret, $nom_atelier, $adresse_atelier, $latitude, $longitude)) {
            $_SESSION['user_role'] = 'reparateur';
           //header('Location: tableauboard.php');
           header('Location: index.php?action=tableauboard');
            exit;
        }
    }*/

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['siret'])) {
    $siret           = trim($_POST['siret'] ?? '');
    $nom_atelier     = trim($_POST['nom_atelier'] ?? '');
    $adresse_atelier = trim($_POST['adresse_atelier'] ?? '');
    $latitude        = null;
    $longitude       = null;
    
    if (!empty($adresse_atelier)) {
        // Encodage de l'adresse pour l'API gouv
        $url = 'https://api-adresse.data.gouv.fr/search/?q=' . urlencode($adresse_atelier) . '&limit=1';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'VeloHelpApp/1.0');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);

        $json = curl_exec($ch);
        curl_close($ch);

        if ($json !== false) {
            $data = json_decode($json, true);

            if (!empty($data['features'][0]['geometry']['coordinates'])) {
                // L'API Adresse renvoie [longitude, latitude]
                $longitude = $data['features'][0]['geometry']['coordinates'][0];
                $latitude  = $data['features'][0]['geometry']['coordinates'][1];
            }
        }
    }

    // Récupération sécurisée de l'ID utilisateur quelle que soit la clé utilisée dans la session
    $id_utilisateur = $_SESSION['user_id'] ?? $_SESSION['id_utilisateur'] ?? $_SESSION['id_user'] ?? null;

    if ($id_utilisateur && devenirreparateur($id_utilisateur, $siret, $nom_atelier, $adresse_atelier, $latitude, $longitude)) {
        $_SESSION['user_role'] = 'reparateur';
        header('Location: index.php?action=tableauboard');
        exit;
    } else {
        // En cas d'erreur de session ou de BDD
        echo "Erreur lors de la mise à jour. ID Utilisateur : " . var_export($id_utilisateur, true);
        exit;
    }
}


    if ($user['role'] === 'reparateur') {
        $rendezvous_liste = getRendezVousParReparateur($id_utilisateur);
        require_once __DIR__ . '/../view/tableaudeboard/tableauboardreparateur.php';
    } else {

    $recherche = trim($_GET['recherche'] ?? '');

        // Gestion de la pagination
        $limiteParPage = 6; 
        $pageActuelle = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
        $offset = ($pageActuelle - 1) * $limiteParPage;

        // Récupération des données filtrées et paginées pour le client
        $totalServices = getTotalServices($recherche);
        $totalpages = ceil($totalServices / $limiteParPage);
        $services = getServicesPagnes($recherche,  $limiteParPage, $offset);

        $mes_rendezvous = obtenirRendezVousParClient($id_utilisateur);
        
        $services = getTousLesServices(); 
        $mes_rendezvous = obtenirRendezVousParClient($id_utilisateur);
        require_once __DIR__ . '/../view/tableaudeboard/tableauboardclient.php';
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_statut'])) {
    $id_rdv = (int)($_POST['id_rendez_vous'] ?? 0);
    $nouveau_statut = trim($_POST['statut'] ?? '');
    $id_reparateur = $_SESSION['user_id'];

    if ($id_rdv > 0 && !empty($nouveau_statut)) {
      
        modifierStatutRendezVous($id_rdv, $id_reparateur, $nouveau_statut);
        
        header('Location: tableauboard.php');
        exit;
    }
}
}
?>