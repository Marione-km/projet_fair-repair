<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver un Service </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">


<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="tableauboard.php">
            <i class="bi bi-gear-fill text-warning me-2"></i>Fair'Repair
        </a>
        <div class="d-flex text-white align-items-center">
            <a href="tableauboard.php" class="btn btn-outline-light btn-sm me-2">
                <i class="bi bi-arrow-left me-1"></i>Retour au tableau de bord
            </a>
            <a href="deconnexion.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<div class="container my-5" style="max-width: 650px;">

    
    <?php if (!empty($erreur)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($erreur) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white p-3">
            <h4 class="mb-0 fs-5"><i class="bi bi-calendar-check me-2"></i>Réserver un rendez-vous</h4>
        </div>
        
        <div class="card-body p-4">

            
            <div class="card mb-4 border-light bg-light">
                <div class="card-body">
                    <h5 class="card-title text-dark fw-bold mb-1">
                        <?= htmlspecialchars($service['titre']) ?>
                    </h5>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-shop me-1"></i><?= htmlspecialchars($service['nom_atelier'] ?? 'Atelier partenaire') ?>
                    </p>
                    
                    <?php if (!empty($service['description'])): ?>
                        <p class="small text-secondary mb-3"><?= htmlspecialchars($service['description']) ?></p>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-center border-top pt-2">
                        <span class="small text-muted">
                            <i class="bi bi-clock me-1"></i>Durée estimée : <?= (int)$service['duree_minutes'] ?> min
                        </span>
                        <span class="fs-5 fw-bold text-success">
                            <?= number_format($service['prix'], 2, ',', ' ') ?> €
                        </span>
                    </div>
                </div>
            </div>

        
            <form method="POST" action="rendezvous.php">
                

                <input type="hidden" name="id_service" value="<?= (int)$service['id_service'] ?>">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Date du RDV *</label>
                        <input type="date" name="date_rdv" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Heure *</label>
                        <input type="time" name="heure_rdv" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Type de vélo *</label>
                    <input type="text" name="type_velo" class="form-control" placeholder="ex: VTT, Vélo de ville, VAE (Électrique)..." required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Description du problème (optionnel)</label>
                    <textarea name="description_probleme" class="form-control" rows="3" placeholder="Précisez les bruits, pannes ou symptômes observés sur votre vélo..."></textarea>
                </div>

                <div class="card mt-4 mb-4 border-primary">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-credit-card me-2"></i>Paiement de la réservation 
        </div>
        <div class="card-body">
            <!--p class="text-muted small">Montant à régler pour valider le créneau : <strong>30.00 €</strong> (Acompte)</p>
            <input type="hidden" name="montant" value="30.00"-->

            <div class="mb-3">
                <label class="form-label">Nom sur la carte</label>
                <input type="text" name="nom_carte" class="form-control" placeholder="Jean Dupont" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Numéro de carte</label>
                <input type="text" name="numero_carte" class="form-control" maxlength="16" placeholder="4970 0000 0000 0000" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date d'expiration</label>
                    <input type="text" name="expiration" class="form-control" placeholder="MM/AA" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">CVV</label>
                    <input type="text" name="cvv" class="form-control" maxlength="3" placeholder="123" required>
                </div>
            </div>
            
            <input type="hidden" name="mode_paiement" value="Carte en ligne">
        </div>
    </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg fs-6">
                        <i class="bi bi-check-circle me-1"></i>Valider la réservation
                    </button>
                    <a href="tableauboard.php" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>