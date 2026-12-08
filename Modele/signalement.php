<?php
require_once __DIR__ . '/../connexionBD/configureBD.php';


function creerSignalement($id_auteur, $id_cible, $motif) {
    $pdo = connectDB();
    if (!$pdo) return false;

    $req = "INSERT INTO SIGNALEMENT (id_auteur, id_cible, motif) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$id_auteur, $id_cible, $motif]);
}


function getTousLesSignalements() {
    $pdo = connectDB();
    if (!$pdo) return [];

    $req = "SELECT S.*, 
                   A.nom AS auteur_nom, A.prenom AS auteur_prenom,
                   C.nom AS cible_nom, C.prenom AS cible_prenom
            FROM SIGNALEMENT S
            JOIN UTILISATEUR A ON S.id_auteur = A.id_utilisateur
            LEFT JOIN UTILISATEUR C ON S.id_cible = C.id_utilisateur
            ORDER BY S.date_signalement DESC";

    $stmt = $pdo->query($req);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function traiterSignalement($id_signalement, $statut, $id_moderateur) {
    $pdo = connectDB();
    if (!$pdo) return false;

    $req = "UPDATE SIGNALEMENT 
            SET statut = ?, date_traitement = NOW(), id_moderateur = ? 
            WHERE id_signalement = ?";
            
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$statut, $id_moderateur, $id_signalement]);
}
?>