<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Services - Fair'Repair</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.04);
            background: #ffffff;
        }
        .service-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }
        .service-img {
            height: 180px;
            object-fit: cover;
            background-color: #e9ecef;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="tableauboard.php">
            <i class="bi bi-gear-fill text-warning me-2"></i>Fair'Repair
        </a>
        <div class="d-flex text-white align-items-center">
            <a href="tableauboard.php" class="btn btn-outline-light btn-sm me-2">
                <i class="bi bi-arrow-left me-1"></i>Tableau de Bord
            </a>
            <a href="deconnexion.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></a>
            
        </div>
    </div>
</nav>

<div class="container my-5">
    
    <div class="d-flex align-items-center mb-4">
        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary me-3">
            <i class="bi bi-tools fs-3"></i>
        </div>
        <div>
            <h2 class="fw-bold mb-0">Mes Prestations & Tarifs</h2>
            <p class="text-muted small mb-0">Ajoutez et gérez les services proposés à vos clients avec des visuels attrayants</p>
        </div>
    </div>

    <div class="row g-4">
        
        <!-- Formulaire d'ajout / modification (Colonne de gauche) -->
        <div class="col-lg-4">
            <div class="card card-custom p-4 sticky-top" style="top: 2rem;">
                <h5 class="fw-bold mb-3 text-primary">
                    <i class="bi bi-pencil-square me-2"></i>
                    <?= isset($service_a_modifier) && $service_a_modifier ? 'Modifier le service' : 'Ajouter une prestation' ?>
                </h5>

                <!-- ATTENTION : Ne pas oublier enctype="multipart/form-data" pour l'upload de fichiers ! -->
                <form method="POST" action="services.php" enctype="multipart/form-data">
                    <?php if (isset($service_a_modifier) && $service_a_modifier): ?>
                        <input type="hidden" name="id_service" value="<?= $service_a_modifier['id_service'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Titre du service *</label>
                        <input type="text" name="titre" class="form-control bg-light" 
                               value="<?= htmlspecialchars($service_a_modifier['titre'] ?? '') ?>" 
                               placeholder="ex: Révision complète" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Description</label>
                        <textarea name="description" class="form-control bg-light" rows="3" 
                                  placeholder="Détails de l'intervention..."><?= htmlspecialchars($service_a_modifier['description'] ?? '') ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-semibold text-secondary">Prix (€) *</label>
                            <input type="number" step="0.01" min="0" name="prix" class="form-control bg-light" 
                                   value="<?= htmlspecialchars($service_a_modifier['prix'] ?? '') ?>" placeholder="35.00" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-semibold text-secondary">Durée (min) *</label>
                            <input type="number" min="1" name="duree_minutes" class="form-control bg-light" 
                                   value="<?= htmlspecialchars($service_a_modifier['duree_minutes'] ?? '') ?>" placeholder="30" required>
                        </div>
                    </div>

                    <!-- Champ Photo -->
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Photo d'illustration</label>
                        <input type="file" name="image" class="form-control bg-light" accept="image/*">
                        <div class="form-text small">Format recommandé : JPG, PNG.</div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                        <i class="bi bi-check-circle me-1"></i>
                        <?= isset($service_a_modifier) && $service_a_modifier ? 'Mettre à jour' : 'Enregistrer le service' ?>
                    </button>

                    <?php if (isset($service_a_modifier) && $service_a_modifier): ?>
                        <a href="services.php" class="btn btn-light text-secondary w-100 mt-2 text-decoration-none small">Annuler</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Grille des services sous forme de Cartes (Colonne de droite) -->
        <div class="col-lg-8">
            <div class="card card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0 text-dark">Services actuellement proposés</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                        <?= count($services ?? []) ?> service(s)
                    </span>
                </div>

                <?php if (empty($services)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary"></i>
                        <p class="mb-0">Vous n'avez encore enregistré aucun service.</p>
                    </div>
                <?php else: ?>
    <div class="row g-3">
        <?php foreach ($services as $s): ?>
            <?php 
            // Récupération des statistiques d'avis pour ce service
            $statsAvis = getStatistiquesAvisParService($s['id_service']); 
            ?>
            <div class="col-md-6">
                <div class="card service-card h-100 bg-white border">
                    <!-- Affichage de l'image (ou image par défaut si vide) -->
                    <?php if (!empty($s['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($s['image']) ?>" class="card-img-top service-img" alt="Service">
                    <?php else: ?>
                        <div class="service-img d-flex align-items-center justify-content-center text-muted bg-light">
                            <i class="bi bi-image fs-2"></i>
                        </div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h6 class="fw-bold text-dark mb-0"><?= htmlspecialchars($s['titre']) ?></h6>
                                <span class="badge bg-success fs-6 fw-semibold">
                                    <?= number_format($s['prix'], 2, ',', ' ') ?> €
                                </span>
                            </div>

                            <!-- Bloc Étoiles & Avis inséré ici -->
                            <div class="d-flex align-items-center mb-2">
                                <?php if ($statsAvis['total'] > 0): ?>
                                    <div class="text-warning me-2 small">
                                        <?php 
                                        $noteArrondie = round($statsAvis['moyenne']);
                                        for ($i = 1; $i <= 5; $i++): 
                                        ?>
                                            <i class="bi bi-star-<?= $i <= $noteArrondie ? 'fill' : 'star' ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="fw-bold text-dark small me-1"><?= $statsAvis['moyenne'] ?>/5</span>
                                    <span class="text-muted small">(<?= $statsAvis['total'] ?> avis)</span>
                                <?php else: ?>
                                    <small class="text-muted"><i class="bi bi-star me-1"></i>Aucun avis</small>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (!empty($s['description'])): ?>
                                <p class="text-muted small mb-3 text-truncate" title="<?= htmlspecialchars($s['description']) ?>">
                                    <?= htmlspecialchars($s['description']) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto">
                            <small class="text-secondary">
                                <i class="bi bi-clock me-1"></i><?= (int)$s['duree_minutes'] ?> min
                            </small>
                            
                            <div class="btn-group">
                                <a href="services.php?action=editer&id=<?= $s['id_service'] ?>" class="btn btn-outline-primary btn-sm" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="services.php?action=supprimer&id=<?= $s['id_service'] ?>" 
                                   class="btn btn-outline-danger btn-sm"
                                   title="Supprimer"
                                   onclick="return confirm('Confirmer la suppression de ce service ?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>