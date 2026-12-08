<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Client - Fair'Repair</title>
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
            background: #ffffff;
        }
        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }
        .service-img {
            height: 180px;
            object-fit: cover;
            background-color: #e9ecef;
            width: 100%;
        }
        .badge-status {
            padding: 0.4em 0.7em;
            font-weight: 600;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-gear-fill text-warning me-2"></i>Fair'Repair
        </a>
        <div class="d-flex text-white align-items-center">
            <span class="me-3 d-none d-md-inline text-light">Bonjour, <strong><?= htmlspecialchars($user['prenom']) ?></strong> (Client)</span>

            <!-- Bouton dans la navbar si l'utilisateur possède déjà un atelier -->
            <?php if (!empty($user['siret'])): ?>
                <a href="tableauboard.php?action=basculer" 
                   class="btn btn-outline-success btn-sm me-2" 
                   onclick="return confirm('Voulez-vous basculer sur votre espace réparateur ?');">
                   <i class="bi bi-tools me-1"></i>Passer en mode Réparateur
                </a>
            <?php endif; ?>

            <a href="profil.php" class="btn btn-outline-light btn-sm me-2"><i class="bi bi-person-gear me-1"></i>Mon Profil</a>
            <a href="deconnexion.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<div class="container my-5">
    
    <!-- Hero Banner -->
    <div class="card-custom p-4 mb-4 border-start border-4 border-primary">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-1">Espace Client</h2>
                <p class="text-muted mb-0">Bienvenue sur votre espace. Choisissez une prestation parmi nos réparateurs partenaires.</p>
            </div>
            <div>
                <a href="index.php?action=carte" class="btn btn-info text-white fw-bold px-4 py-2 shadow-sm">
                    <i class="bi bi-map me-2"></i>Carte des Ateliers
                </a>
            </div>
        </div>
    </div>

    <!-- S'il n'a pas encore de SIRET, proposition de devenir réparateur -->
    <?php if (empty($user['siret'])): ?>
        <div class="card-custom p-4 border-start border-4 border-success mb-4">
            <h5 class="fw-bold text-success mb-1">Vous souhaitez proposer vos services de réparation ?</h5>
            <p class="text-muted small mb-3">Devenez réparateur partenaire VeloHelp dès maintenant et développez votre activité.</p>
            
            <button class="btn btn-success fw-semibold" type="button" onclick="document.getElementById('formReparateur').classList.toggle('d-none')">
                <i class="bi bi-person-plus me-1"></i>Devenir Réparateur
            </button>

            <form method="POST" id="formReparateur" class="d-none mt-4 border-top pt-3" action="tableauboard.php">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-semibold">Numéro SIRET *</label>
                        <input type="text" name="siret" class="form-control" required maxlength="14" placeholder="123 456 789 00012">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-semibold">Nom de votre atelier *</label>
                        <input type="text" name="nom_atelier" class="form-control" required placeholder="ex: Atelier Cycles Paris">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-semibold">Adresse de votre atelier *</label>
                        <input type="text" name="adresse_atelier" class="form-control" required placeholder="ex: 15 Rue de la Paix, Paris">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary fw-semibold px-4">Valider mon compte Réparateur</button>
            </form>
        </div>
    <?php endif; ?>

    <!-- Section : Services disponibles sous forme de cartes avec filtres, recherche et pagination -->
    <div class="card-custom p-4 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-wrench-adjustable me-2 text-primary"></i>Services disponibles
            </h5>
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                <?= count($services ?? []) ?> prestation(s) affichée(s)
            </span>
        </div>

        <!-- Formulaire de Recherche et Filtres -->
        <form method="GET" action="tableauboard.php" class="row g-2 align-items-center mb-4 p-3 bg-light rounded-3 border shadow-sm">
    <div class="col-md-9 col-lg-10">
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" name="recherche" class="form-control border-start-0 ps-0" 
                   placeholder="Rechercher un service par titre ou description..." 
                   value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>">
        </div>
    </div>

    <div class="col-md-3 col-lg-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100 fw-semibold">
            Rechercher
        </button>
        <?php if (!empty($_GET['recherche'])): ?>
            <a href="tableauboard.php" class="btn btn-outline-secondary" title="Réinitialiser la recherche">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        <?php endif; ?>
    </div>
</form>

        <!-- Liste des services -->
        <?php if (!empty($services)): ?>
            <div class="row g-4">
                <?php foreach ($services as $service): ?>
                    <?php 
                    // Récupération des notes et avis pour chaque service
                    $statsAvis = getStatistiquesAvisParService($service['id_service']); 
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card service-card h-100 bg-white border">
                            <!-- Image du service -->
                            <?php if (!empty($service['image'])): ?>
                                <img src="uploads/<?= htmlspecialchars($service['image']) ?>" class="card-img-top service-img" alt="<?= htmlspecialchars($service['titre']) ?>">
                            <?php else: ?>
                                <div class="service-img d-flex align-items-center justify-content-center text-muted bg-light">
                                    <i class="bi bi-tools fs-1 text-secondary opacity-50"></i>
                                </div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column justify-content-between p-4">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="fw-bold text-dark mb-0 fs-5"><?= htmlspecialchars($service['titre']) ?></h6>
                                        <span class="badge bg-success fs-6 fw-semibold px-3 py-2 ms-2">
                                            <?= number_format($service['prix'], 2, ',', ' ') ?> €
                                        </span>
                                    </div>

                                    <!-- Bloc Étoiles & Avis -->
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

                                    <?php if (!empty($service['description'])): ?>
                                        <p class="text-muted small mb-3" style="min-height: 2.5rem;">
                                            <?= htmlspecialchars($service['description']) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto">
                                    <small class="text-secondary fw-semibold">
                                        <i class="bi bi-clock me-1 text-primary"></i><?= (int)$service['duree_minutes'] ?> min
                                    </small>

                                    <div class="d-flex gap-2 align-items-center">
                                        <!-- Bouton Signaler -->
                                        <?php if (isset($service['id_utilisateur']) && $service['id_utilisateur'] !== $_SESSION['user_id']): ?>
                                            <button type="button" class="btn btn-outline-warning btn-sm px-2" data-bs-toggle="modal" data-bs-target="#modalSignaler<?= $service['id_service'] ?>" title="Signaler ce service">
                                                <i class="bi bi-flag-fill"></i>
                                            </button>
                                        <?php endif; ?>

                                        <a href="rendezvous.php?id_service=<?= $service['id_service'] ?>" class="btn btn-primary btn-sm px-3 fw-semibold">
                                            <i class="bi bi-calendar-plus me-1"></i>Réserver
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modale de Signalement -->
                    <?php if (isset($service['id_utilisateur']) && $service['id_utilisateur'] !== $_SESSION['user_id']): ?>
                        <div class="modal fade" id="modalSignaler<?= $service['id_service'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <form action="signalement.php" method="POST">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Signaler cet utilisateur</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-start">
                                            <input type="hidden" name="id_cible" value="<?= $service['id_utilisateur'] ?>">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Motif du signalement *</label>
                                                <textarea name="motif" class="form-control" rows="4" required placeholder="Expliquez brièvement la raison de votre signalement..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-danger fw-semibold">Envoyer le signalement</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php endforeach; ?>
            </div>

            <!-- Liens de Pagination -->
            <?php if (isset($totalpages) && $totalpages > 1): ?>
                <div class="d-flex justify-content-center mt-5">
                    <nav>
                        <ul class="pagination">
                            <?php for ($i = 1; $i <= $totalpages; $i++): ?>
                                <li class="page-item <?= ($i == $pageActuelle) ? 'active' : '' ?>">
                                    <a class="page-link" href="tableauboard.php?page=<?= $i ?>&recherche=<?= urlencode($recherche ?? '') ?>&categorie=<?= urlencode($categorie ?? '') ?>">
                                        <?= $i ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary"></i>
                <p class="mb-0">Aucun service disponible pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Section : Mes Rendez-vous -->
    <div class="card-custom shadow-sm overflow-hidden">
        <div class="p-4 bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-calendar-event me-2 text-primary"></i>Mes Rendez-vous
            </h5>
            <span class="badge bg-light text-dark border px-3 py-2">
                Total : <?= count($mes_rendezvous ?? []) ?> RDV
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th class="ps-4">Date & Heure</th>
                            <th>Atelier</th>
                            <th>Service</th>
                            <th>Statut</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($mes_rendezvous)): ?>
                            <?php foreach ($mes_rendezvous as $rdv): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= date('d/m/Y', strtotime($rdv['date_heure'])) ?></div>
                                        <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($rdv['date_heure'])) ?></small>
                                    </td>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($rdv['nom_atelier']) ?></td>
                                    <td><?= htmlspecialchars($rdv['service_titre']) ?></td>
                                    <td>
                                        <?php
                                        $status_badges = [
                                            'en_attente' => ['label' => 'En attente', 'class' => 'bg-warning text-dark bg-opacity-20 border border-warning'],
                                            'confirme'   => ['label' => 'Confirmé !', 'class' => 'bg-success text-white'],
                                            'en_cours'   => ['label' => 'En cours', 'class' => 'bg-primary text-white'],
                                            'termine'    => ['label' => 'Terminé', 'class' => 'bg-secondary text-white'],
                                            'annule'     => ['label' => 'Refusé / Annulé', 'class' => 'bg-danger text-white']
                                        ];
                                        $badge = $status_badges[$rdv['statut']] ?? ['label' => $rdv['statut'], 'class' => 'bg-secondary text-white'];
                                        ?>
                                        <span class="badge badge-status <?= $badge['class'] ?>">
                                            <?= $badge['label'] ?>
                                        </span>
                                        
                                        <?php if ($rdv['statut'] === 'annule' && !empty($rdv['motif_annulation'])): ?>
                                            <div class="small text-muted mt-1">
                                                <em>Motif : <?= htmlspecialchars($rdv['motif_annulation']) ?></em>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <?php if ($rdv['statut'] !== 'annule' && $rdv['statut'] !== 'termine'): ?>
                                            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalAnnuler<?= $rdv['id_rendez_vous'] ?>">
                                                <i class="bi bi-x-circle me-1"></i>Annuler
                                            </button>
                                        <?php endif; ?>

                                        <?php if ($rdv['statut'] === 'termine'): ?>
                                            <a href="view/gestionavis/laisseravis.php?id_rdv=<?= $rdv['id_rendez_vous'] ?>" class="btn btn-sm btn-outline-primary fw-semibold">
                                                ⭐ Laisser un avis
                                            </a>
                                            <a href="facture.php?id_rdv=<?= $rdv['id_rendez_vous'] ?>" target="_blank" class="btn btn-sm btn-outline-success fw-semibold">
                                            <i class="bi bi-file-earmark-pdf me-1"></i>Facture PDF
                                             </a>
                                        <?php endif; ?>

                                        <!-- Modale d'annulation -->
                                        <div class="modal fade text-start" id="modalAnnuler<?= $rdv['id_rendez_vous'] ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <form action="annulerrendezvous.php" method="POST">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title fw-bold">Annuler le rendez-vous</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id_rendezvous" value="<?= $rdv['id_rendez_vous'] ?>">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Motif de l'annulation *</label>
                                                                <textarea name="motif" class="form-control" rows="3" required placeholder="Ex: Empêchement de dernière minute..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fermer</button>
                                                            <button type="submit" class="btn btn-danger">Confirmer l'annulation</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-calendar-x fs-2 d-block mb-2 text-secondary"></i>
                                    Vous n'avez aucun rendez-vous pour le moment.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>