<?php

require_once __DIR__ . '/../connexionBD/configureBD.php';

function verifyemail($email){
$pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
$req = "SELECT id_utilisateur from utilisateur where email = ? ";
$stmt = $pdo->prepare($req);
$stmt ->execute([$email]);
return $stmt ->fetch();
}

}



function inscription($nom, $prenom, $email, $mot_de_passe_hash, $telephone, $adresse){
$pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
        $hash = password_hash($mot_de_passe_hash, PASSWORD_BCRYPT);
        $date_acceptation_conditions = date('Y-m-d H:i:s');
$req = "INSERT INTO utilisateur(nom, prenom, email, mot_de_passe_hash, telephone, adresse, role, conditions_acceptees, date_acceptation_conditions) VALUES(?, ?, ?, ?, ?, ?, 'client', 1, ?)";
$stmt = $pdo ->prepare($req);
$stmt -> execute([$nom, $prenom, $email, $hash, $telephone, $adresse, $date_acceptation_conditions]);
 return $pdo -> lastInsertId();
}
}


function enregisterereponsesecurite($id_utilisateur, $id_question, $reponse_texte){
 $pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
$reponse_final = strtolower(trim($reponse_texte,));
$hash_reponse = password_hash($reponse_final, PASSWORD_BCRYPT);
$req = "INSERT INTO reponse_securite(id_utilisateur, id_question, reponse_hash )VALUES(?, ?, ?)";
$stmt = $pdo -> prepare($req);
$stmt ->execute([$id_utilisateur, $id_question, $hash_reponse]);
}
}


function connexion($email, $mot_de_passe){
$pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
$req="SELECT * from utilisateur where email = ?";
$stmt = $pdo -> prepare($req);
$stmt -> execute([$email]);
$user = $stmt ->fetch();
 
if($user && password_verify($mot_de_passe, $user['mot_de_passe_hash'])){
 return $user;
}
return false;
}
}


function getutilisateur($id_utilisateur){
   $pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{ 
$req = "SELECT * from utilisateur where id_utilisateur = ?";
$stmt = $pdo ->prepare($req);
$stmt ->execute([$id_utilisateur]);
return $stmt ->fetch();
}
}


function mettreAJourRememberToken($id_utilisateur, $token, $expiry) {
    $pdo = connectDB();
    if (!$pdo) return false;
    $req = "UPDATE UTILISATEUR SET remember_token = ?, token_expiry = ? WHERE id_utilisateur = ?";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$token, $expiry, $id_utilisateur]);
}

function getUserByRememberToken($token) {
    $pdo = connectDB();
    if (!$pdo) return null;
    $req = "SELECT * FROM UTILISATEUR WHERE remember_token = ? AND token_expiry > NOW()";
    $stmt = $pdo->prepare($req);
    $stmt->execute([$token]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}



function devenirreparateur($id_utilisateur, $siret, $nom_atelier, $adresse_atelier, $latitude, $longitude){
 $pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
 $req = "UPDATE utilisateur set role ='reparateur', siret = ?, nom_atelier = ?, adresse_atelier = ? , latitude = ? , longitude = ? where id_utilisateur =? ";
$stmt = $pdo->prepare($req);
 return $stmt->execute([$siret, $nom_atelier, $adresse_atelier, $latitude, $longitude, $id_utilisateur]);
}
}



function modifierrole($id_utilisateur, $nouveau_role){

$pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{

    $req = "UPDATE utilisateur set role = ? where id_utilisateur = ?";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$nouveau_role, $id_utilisateur]);
}
}


function modifierinfocommun($id_utilisateur, $nom, $prenom, $email, $telephone, $adresse){
    $pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{

if (verifyemail($email, $id_utilisateur)) {
        return "Ce email est déjà utilisé par un autre compte.";
    }

$req = "UPDATE utilisateur set nom = ?, prenom = ?, email = ?, telephone = ?, adresse = ? where id_utilisateur =? ";
$stmt = $pdo ->prepare($req);
$stmt ->execute([$nom, $prenom, $email, $telephone, $adresse, $id_utilisateur]);

return true ;
}
}


function modifierinforeparateur($id_utilisateur, $siret, $nom_atelier, $adresse_atelier, $latitude, $longitude){
    $pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
$req ="UPDATE utilisateur set siret = ?, nom_atelier = ?, adresse_atelier = ?, latitude = ?, longitude = ? where id_utilisateur =?  ";
$stmt = $pdo ->prepare($req);
 return $stmt ->execute([$siret, $nom_atelier, $adresse_atelier,$latitude, $longitude, $id_utilisateur]);
}
}


function modifiermotdepasse($id_utilisateur, $mot_de_passe_hash, $nouveau_mot_de_passe_hash){
$pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
        $user= getutilisateur($id_utilisateur);

        if(!$user || !password_verify($mot_de_passe_hash, $user['mot_de_passe_hash'])){
            return "ancien mot de passe incorret";
        }

$hash = password_hash($nouveau_mot_de_passe_hash, PASSWORD_BCRYPT);
    $req = "UPDATE utilisateur set mot_de_passe_hash = ? where id_utilisateur = ?";
    $stmt = $pdo->prepare($req);
    $stmt->execute([$hash, $id_utilisateur]);
    return true;
}
}



function getReparateursCarte() {
    $pdo = connectDB();
    if (!$pdo) return [];

    $req = "SELECT id_utilisateur, nom_atelier, adresse_atelier, telephone, latitude, longitude 
            FROM UTILISATEUR 
            WHERE 
             latitude IS NOT NULL 
              AND longitude IS NOT NULL";

    $stmt = $pdo->query($req);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getutilisateurParReparateur($id_reparateur) {
    $pdo = connectDB();
    if (!$pdo) {
        return [];
    }

    else{
    $req = "SELECT * FROM utilisateur WHERE id_utilisateur = ? and role = 'reparateur'";
    $stmt = $pdo->prepare($req);
    $stmt->execute([$id_reparateur]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}
?>