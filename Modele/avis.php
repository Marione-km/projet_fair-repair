<?php
require_once __DIR__ . '/../connexionBD/configureBD.php';

function creerAvis($id_client, $id_rendez_vous, $note, $commentaire) {
    $pdo = connectDB();
    if (!$pdo) return false;

    $reqRdv = "SELECT id_rendez_vous, statut FROM RENDEZ_VOUS WHERE id_rendez_vous = ? AND id_client = ?";
    $stmtRdv = $pdo->prepare($reqRdv);
    $stmtRdv->execute([$id_rendez_vous, $id_client]);
    $rdv = $stmtRdv->fetch(PDO::FETCH_ASSOC);

    if (!$rdv) return false;

    $req = "INSERT INTO AVIS (id_rendez_vous, id_client, note, commentaire) 
            VALUES (?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($req);
    return $stmt->execute([
        $id_rendez_vous, 
        $id_client, 
        $note, 
        $commentaire
    ]);
}

function getStatistiquesAvisParService($id_service) {
    $pdo = connectDB();
    if (!$pdo) return ['moyenne' => 0, 'total' => 0];

    $req = "SELECT AVG(A.note) as moyenne, COUNT(A.id_avis) as total
            FROM AVIS A
            JOIN RENDEZ_VOUS R ON A.id_rendez_vous = R.id_rendez_vous
            WHERE R.id_service = ?";
            
    $stmt = $pdo->prepare($req);
    $stmt->execute([$id_service]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);

    return [
        'moyenne' => $res['moyenne'] ? round((float)$res['moyenne'], 1) : 0,
        'total'   => (int)($res['total'] ?? 0)
    ];
}


function getAvisDetailParService($id_service) {
    $pdo = connectDB();
    if (!$pdo) return [];

    $req = "SELECT A.note, A.commentaire, U.prenom, U.nom
            FROM AVIS A
            JOIN RENDEZ_VOUS R ON A.id_rendez_vous = R.id_rendez_vous
            JOIN UTILISATEUR U ON A.id_client = U.id_utilisateur
            WHERE R.id_service = ?
            ORDER BY A.id_avis DESC";
            
    $stmt = $pdo->prepare($req);
    $stmt->execute([$id_service]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getTousLesAvis() {
    $pdo = connectDB();
    if (!$pdo) return [];

    $req = "SELECT A.*, 
                   U.nom AS client_nom, U.prenom AS client_prenom,
                   S.titre AS service_titre
            FROM AVIS A
            JOIN UTILISATEUR U ON A.id_client = U.id_utilisateur
            JOIN RENDEZ_VOUS R ON A.id_rendez_vous = R.id_rendez_vous
            JOIN SERVICE S ON R.id_service = S.id_service
            ORDER BY A.id_avis DESC";

    $stmt = $pdo->query($req);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function supprimerAvisByAdmin($id_avis) {
    $pdo = connectDB();
    if (!$pdo) return false;

    $req = "DELETE FROM AVIS WHERE id_avis = ?";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$id_avis]);
}

?>
