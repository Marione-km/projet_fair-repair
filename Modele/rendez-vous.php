<?php
require_once __DIR__ . '/../connexionBD/configureBD.php';

function creerRendezVous($id_client, $id_service, $date_heure, $type_velo, $description_probleme, $mode_paiement) {
    $pdo = connectDB();
    if (!$pdo) return false;

    $reqService = "SELECT id_utilisateur, prix FROM SERVICE WHERE id_service = ?";
    $stmtService = $pdo->prepare($reqService);
    $stmtService->execute([$id_service]);
    $service = $stmtService->fetch(PDO::FETCH_ASSOC);

    if (!$service) return false;

    $id_reparateur = (int)$service['id_utilisateur'];
    $prix_total = (float)$service['prix'];
    
    $est_paye = 1; 
    $date_paiement = date('Y-m-d H:i:s');

    $req = "INSERT INTO RENDEZ_VOUS (date_heure, type_velo, description_probleme, statut,  prix_total,  est_paye, 
                mode_paiement,date_paiement, id_client, id_reparateur, id_service ) VALUES (?, ?, ?, 'en_attente', ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($req);
    return $stmt->execute([$date_heure, $type_velo,$description_probleme,$prix_total, $est_paye,
        $mode_paiement, $date_paiement, $id_client, $id_reparateur, $id_service ]);
}


function getRendezVousParReparateur($id_reparateur) {
    $pdo = connectDB();
    if (!$pdo) return [];

    $req = "SELECT r.*, 
                   s.titre AS service_titre, 
                   s.duree_minutes, 
                   u.nom AS client_nom, 
                   u.prenom AS client_prenom, 
                   u.telephone AS client_telephone,
                   u.email AS client_email
            FROM RENDEZ_VOUS r
            JOIN SERVICE s ON r.id_service = s.id_service
            JOIN UTILISATEUR u ON r.id_client = u.id_utilisateur
            WHERE r.id_reparateur = ?
            ORDER BY r.date_heure ASC";

    $stmt = $pdo->prepare($req);
    $stmt->execute([$id_reparateur]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



function modifierStatutRendezVous($id_rendez_vous, $id_reparateur, $nouveau_statut) {
    $pdo = connectDB();
    if (!$pdo) return false;

    $statuts_valides = ['en_attente', 'confirme', 'en_cours', 'termine', 'annule'];
    if (!in_array($nouveau_statut, $statuts_valides)) {
        return false;
    }

    $req = "UPDATE RENDEZ_VOUS 
            SET statut = ? 
            WHERE id_rendez_vous = ? AND id_reparateur = ?";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$nouveau_statut, $id_rendez_vous, $id_reparateur]);
}
 

function enregistrerPaiementRendezVous($id_rendez_vous, $id_reparateur, $mode_paiement) {
    $pdo = connectDB();
    if (!$pdo) return false;

    $req = "UPDATE RENDEZ_VOUS 
            SET est_paye = 1, 
                mode_paiement = ?, 
                date_paiement = NOW() 
            WHERE id_rendez_vous = ? AND id_reparateur = ?";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$mode_paiement, $id_rendez_vous, $id_reparateur]);
}



function obtenirRendezVousParClient($id_client) {
    $pdo = connectDB(); 
    if (!$pdo) return [];

    $req = "SELECT r.*, s.titre AS service_titre, s.duree_minutes, 
                   u.nom_atelier, u.nom AS reparateur_nom, u.prenom AS reparateur_prenom
            FROM RENDEZ_VOUS r
            JOIN SERVICE s ON r.id_service = s.id_service
            JOIN UTILISATEUR u ON r.id_reparateur = u.id_utilisateur
            WHERE r.id_client = ?
            ORDER BY r.date_heure DESC";

    $stmt = $pdo->prepare($req);
    $stmt->execute([$id_client]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function annulerRendezVousClient($id_rdv, $id_client, $motif) {
    $pdo = connectDB();
    if (!$pdo) return false;

    $req = "UPDATE RENDEZVOUS 
            SET statut = 'annule', 
                motif_annulation = ? 
            WHERE id_rendez_vous = ? AND id_client = ?";

    $stmt = $pdo->prepare($req);
    return $stmt->execute([$motif, $id_rdv, $id_client]);
}


function getInfosFacture($id_rendez_vous) {
    $pdo = connectDB();
    if (!$pdo) return false;

    $req = "SELECT r.id_rendez_vous, r.date_heure, r.statut,
                   s.titre AS service_titre, s.description AS service_description, s.prix, s.duree_minutes,
                   c.nom AS client_nom, c.prenom AS client_prenom, c.email AS client_email,
                   rep.nom_atelier, rep.adresse_atelier, rep.siret, rep.nom AS rep_nom, rep.prenom AS rep_prenom
            FROM RENDEZ_VOUS r
            JOIN SERVICE s ON r.id_service = s.id_service
            JOIN UTILISATEUR c ON r.id_client = c.id_utilisateur
            JOIN UTILISATEUR rep ON s.id_utilisateur = rep.id_utilisateur
            WHERE r.id_rendez_vous = ?";
            
    $stmt = $pdo->prepare($req);
    $stmt->execute([$id_rendez_vous]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>