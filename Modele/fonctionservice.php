<?php
require_once __DIR__ . '/../connexionBD/configureBD.php';


function getServicesParReparateur($id_utilisateur) {
    $pdo = connectDB();
    if (!$pdo) {
        return [];
    }

    else{
    $req = "SELECT * FROM SERVICE WHERE id_utilisateur = ? ORDER BY id_service DESC";
    $stmt = $pdo->prepare($req);
    $stmt->execute([$id_utilisateur]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}

function getServiceById($id_service, $id_utilisateur) {
    $pdo = connectDB();
    if (!$pdo){
     return false;
    }
else{
    $req = "SELECT * FROM SERVICE WHERE id_service = ? AND id_utilisateur = ?";
    $stmt = $pdo->prepare($req);
    $stmt->execute([$id_service, $id_utilisateur]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}

function ajouterservice($titre, $description, $prix, $duree_minutes, $image, $id_utilisateur) {
    $pdo = connectDB();
    if (!$pdo) {
        return false;
    }

    $req = "INSERT INTO SERVICE (titre, description, prix, duree_minutes, image, id_utilisateur) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$titre, $description, $prix, $duree_minutes, $image, $id_utilisateur]);
}

function modifierservice($id_service, $titre, $description, $prix, $duree_minutes, $image, $id_utilisateur) {
    $pdo = connectDB();
    if (! $pdo){
        return false;
    }

    
    if ($image !== null) {
        $req = "UPDATE SERVICE SET titre = ?, description = ?, prix = ?, duree_minutes = ?, image = ? WHERE id_service = ? AND id_utilisateur = ?";
        $stmt = $pdo->prepare($req);
        return $stmt->execute([$titre, $description, $prix, $duree_minutes, $image, $id_service, $id_utilisateur]);
    } else {
        // Pas de nouvelle image, on ne touche pas à la colonne image
        $req = "UPDATE SERVICE SET titre = ?, description = ?, prix = ?, duree_minutes = ? WHERE id_service = ? AND id_utilisateur = ?";
        $stmt = $pdo->prepare($req);
        return $stmt->execute([$titre, $description, $prix, $duree_minutes, $id_service, $id_utilisateur]);
    }
}

function supprimerservice($id_service, $id_utilisateur) {
    $pdo = connectDB();
    if (!$pdo){
 return false;
    }
    else{
    $req = "DELETE FROM SERVICE WHERE id_service = ? AND id_utilisateur = ?";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$id_service, $id_utilisateur]);
}
}

function getServiceGlobalById($id_service) {
    $pdo = connectDB();
    if (!$pdo) return false;

    $req = "SELECT s.*, u.nom_atelier, u.adresse_atelier, u.nom AS nom_reparateur, u.prenom AS prenom_reparateur 
            FROM SERVICE s 
            JOIN UTILISATEUR u ON s.id_utilisateur = u.id_utilisateur 
            WHERE s.id_service = ?";
    $stmt = $pdo->prepare($req);
    $stmt->execute([$id_service]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


function getTousLesServices() {
    $pdo = connectDB();
    if (!$pdo) return [];

    $req = "SELECT s.*, u.nom_atelier 
            FROM SERVICE s 
            JOIN UTILISATEUR u ON s.id_utilisateur = u.id_utilisateur 
            ORDER BY s.id_service DESC";
    $stmt = $pdo->prepare($req);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getTotalServices($recherche = '',) {
    $pdo = connectDB();
    if (!$pdo) return 0;

    $sql = "SELECT COUNT(*) as total FROM service WHERE 1=1";
    $params = [];

    if (!empty($recherche)) {
        $sql .= " AND (titre LIKE ? OR description LIKE ?)";
        $params[] = '%' . $recherche . '%';
        $params[] = '%' . $recherche . '%';
    }


    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return (int)($result['total'] ?? 0);
}

function getServicesPagnes($recherche = '', $limit = 6, $offset = 0) {
    $pdo = connectDB();
    if (!$pdo) return [];

    $sql = "SELECT * FROM service WHERE 1=1";
    $params = [];

    if (!empty($recherche)) {
        $sql .= " AND (titre LIKE ? OR description LIKE ?)";
        $params[] = '%' . $recherche . '%';
        $params[] = '%' . $recherche . '%';
    }


    // On force $limit et $offset en entiers pour éviter les erreurs SQL
    $limit = (int)$limit;
    $offset = (int)$offset;

    $sql .= " ORDER BY id_service DESC LIMIT $limit OFFSET $offset";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>