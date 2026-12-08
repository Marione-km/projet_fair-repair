<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


require_once __DIR__ . '/../Modele/utilisateur.php';
require_once __DIR__ . '/../Modele/question.php';

 function traiterinscription(){
    $erreur = "";

    if($_SERVER['REQUEST_METHOD']=== 'POST'){
       $nom = trim($_POST['nom'] ?? '') ;
       $prenom = trim($_POST['prenom'] ?? '');
       $email = trim($_POST['email'] ?? '');
       $mot_de_passe_hash = $_POST['mot_de_passe_hash'] ?? '';
       $telephone = trim($_POST['telephone'] ?? '');
       $adresse = trim($_POST['adresse'] ?? '');
       $id_question = (int)($_POST['id_question'] ?? 0);
       $reponse_texte = trim($_POST['reponse_texte'] ?? '');
       $conditions_acceptees = isset($_POST['conditions_acceptees']);

       if(!$conditions_acceptees){
        $erreur = "Vous devez accepter les conditions générales d'utilisation";
       }
        elseif(verifyemail($email)){
         $erreur = "Cet email est déjà utilisé par un autre compte.";
        }
         else{
             $id_utilisateur = inscription($nom, $prenom, $email, $mot_de_passe_hash, $telephone, $adresse);  
         if($id_utilisateur){
               enregisterereponsesecurite($id_utilisateur, $id_question, $reponse_texte);
                header ('location: connexion.php');
                exit;
         }
         else{
            $erreur = "Une erreur est survenue lors de l'inscription.";
         }
       }
    }
    $questions = gettouteslesquestions();
    require_once __DIR__ . '/../view/authentification/inscription.php';
 }


/* function traitementconnexion(){
  $erreur ='';

if($_SERVER['REQUEST_METHOD']=== 'POST'){
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    
    $user = connexion($email, $mot_de_passe);
    

    if($user){
        $_SESSION['user_id'] = $user['id_utilisateur'];
        $_SESSION['user_role'] = $user['role'];

        if (isset($_POST['souvenir'])) {
    // Génération d'un token sécurisé aléatoire
    $token = bin2hex(random_bytes(32));
    $expiry = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60)); // Valide 30 jours

    // On enregistre en BDD
    mettreAJourRememberToken($user['id_utilisateur'], $token, $expiry);

    // On pose un cookie sécurisé (HttpOnly)
    setcookie('remember_me', $token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
}
    require
        header('location: tableauboard.php');
        exit;
    }

    else{
        $erreur = "email ou mot de passe incorrect";
    }

}

    require_once __DIR__ . '/../view/authentification/connexion.php';
 }*/


function traitementconnexion(){
    $erreur = '';

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $email = trim($_POST['email'] ?? '');
        $mot_de_passe = $_POST['mot_de_passe'] ?? '';
        
        $user = connexion($email, $mot_de_passe);
        
        if($user){
            $_SESSION['user_id'] = $user['id_utilisateur'];
            $_SESSION['user_role'] = $user['role'];

            if (isset($_POST['souvenir'])) {
                // Génération d'un token sécurisé aléatoire
                $token = bin2hex(random_bytes(32));
                $expiry = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60)); // Valide 30 jours

                // On enregistre en BDD
                mettreAJourRememberToken($user['id_utilisateur'], $token, $expiry);

                // On pose un cookie sécurisé (HttpOnly)
                setcookie('remember_me', $token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
            }

            // Redirection selon le rôle
            $role = strtolower(trim($user['role'] ?? ''));
            if (in_array($role, ['admin', 'moderateur'])) {
                header('Location: moderation.php');
            } else {
                header('Location: tableauboard.php');
            }
            exit();
        } else {
            $erreur = "Email ou mot de passe incorrect";
        }
    }

    require_once __DIR__ . '/../view/authentification/connexion.php';
}



function traitementprofil(){
 if(!isset($_SESSION['user_id'])){
    header('location: connexion.php' );
    exit;
 } 

$id_utilisateur = $_SESSION['user_id'];
$message_success = '';
$erreur ='';

if($_SERVER['REQUEST_METHOD']=== 'POST'){
if (isset($_POST['id_utilisateur'])) {
$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$adresse = trim($_POST['adresse'] ?? '');

$profil = modifierinfocommun($id_utilisateur, $nom, $prenom, $email, $telephone, $adresse);
if($profil === true){
    $message_success = "Informations personnelles mises à jour !";
}
   else {
    $erreur = $profil;
            }
}

elseif(isset($_POST['update_reparateur'])){
$siret = trim($_POST['siret'] ?? '');
$nom_atelier = trim($_POST['nom_atelier'] ?? '');
$adresse_atelier = trim($_POST['adresse_atelier'] ?? '');
$latitude = null;
$longitude = null;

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


if(modifierinforeparateur($id_utilisateur, $siret, $nom_atelier, $adresse_atelier, $latitude, $longitude)){
  $message_success = "Informations de l'atelier mises à jour !";      
}
else{
  $erreur = "Erreur lors de la mise à jour de l'atelier.";  
}

}

elseif(isset($_POST['change_password'])){
$mot_de_passe_hash = $_POST['mot_de_passe_hash'] ?? '';
$nouveau_mot_de_passe_hash = $_POST['nouveau_mot_de_pase_hash'] ?? '';

$password = modifiermotdepasse($id_utilisateur, $mot_de_passe_hash, $nouveau_mot_de_passe_hash);
if($password){
    $message_success ="mot de passe mise à jour";
}

else{
    $erreur = $password;
}
}

}

$user = getutilisateur($id_utilisateur);
    require_once __DIR__ . '/../view/authentification/profil.php';
}






function deconnexion() {
    session_start();

    if (isset($_SESSION['user_id'])) {
        require_once __DIR__ . '/../Modele/utilisateur.php'; // Ajuste le chemin si besoin
        mettreAJourRememberToken($_SESSION['user_id'], null, null);
    }

    // 2. Supprimer le cookie "Se souvenir de moi" en le périmant
    if (isset($_COOKIE['remember_me'])) {
        setcookie('remember_me', '', time() - 3600, '/');
    }


    $_SESSION = array();
    session_destroy();
    header('Location: connexion.php');
    exit;
}



?>