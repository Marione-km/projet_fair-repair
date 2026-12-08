<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Réparateur - Fair'Repair</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .stat-card {
            border: none;
            border-radius: 0.85rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
        }
        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.04);
            background: #ffffff;
        }
        .table hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.02);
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
            <span class="me-3 d-none d-md-inline text-light">Bonjour, <strong><?= htmlspecialchars($user['prenom']) ?></strong></span>
            <a href="tableauboard.php?action=basculer" 
               class="btn btn-outline-light btn-sm me-2" 
               onclick="return confirm('Voulez-vous repasser sur votre espace client ?');">
               <i class="bi bi-person me-1"></i>Mode Client
            </a>
            <a href="profil.php" class="btn btn-outline-light btn-sm me-2"><i class="bi bi-person-gear me-1"></i>Profil</a>
            <a href="deconnexion.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<div class="container my-5">
    
    <!-- En-tête de l'Atelier -->
    <div class="card-custom p-4 mb-4 border-start border-4 border-success">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <span class="badge bg-success bg-opacity-10 text-success fw-bold mb-2 px-3 py-2 rounded-pill">Atelier Enregistré</span>
                <h2 class="fw-bold mb-1">Atelier <?= htmlspecialchars($user['nom_atelier']) ?></h2>
                <p class="text-muted mb-0 small">
                    <i class="bi bi-card-heading me-1"></i>SIRET : <strong><?= htmlspecialchars($user['siret']) ?></strong> 
                    <span class="mx-2">•</span> 
                    <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($user['adresse_atelier']) ?>
                </p>
            </div>
            <a href="services.php" class="btn btn-primary fw-semibold px-4 py-2 shadow-sm">
                <i class="bi bi-tools me-2"></i>Gérer mes prestations
            </a>
        </div>
    </div>

    <!-- Cartes KPI (Statistiques rapides) -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card-custom p-3 stat-card shadow-sm border-start border-3 border-warning">
                <div class="text-muted small fw-semibold">Demandes reçues</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?= count($rendezvous_liste ?? []) ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-custom p-3 stat-card shadow-sm border-start border-3 border-info">
                <div class="text-muted small fw-semibold">En attente</div>
                <div class="fs-3 fw-bold text-info mt-1">
                    <?= count(array_filter($rendezvous_liste ?? [], fn($r) => $r['statut'] === 'en_attente')) ?>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-custom p-3 stat-card shadow-sm border-start border-3 border-primary">
                <div class="text-muted small fw-semibold">Interventions en cours</div>
                <div class="fs-3 fw-bold text-primary mt-1">
                    <?= count(array_filter($rendezvous_liste ?? [], fn($r) => $r['statut'] === 'en_cours')) ?>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-custom p-3 stat-card shadow-sm border-start border-3 border-success">
                <div class="text-muted small fw-semibold">Terminés</div>
                <div class="fs-3 fw-bold text-success mt-1">
                    <?= count(array_filter($rendezvous_liste ?? [], fn($r) => $r['statut'] === 'termine')) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau principal des RDV -->
    <div class="card-custom shadow-sm overflow-hidden">
        <div class="p-4 bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-calendar-check text-primary me-2"></i>Planning des rendez-vous
            </h5>
            <span class="badge bg-light text-dark border px-3 py-2">
                Total : <?= count($rendezvous_liste ?? []) ?> RDV
            </span>
        </div>

        <div class="card-body p-0">
            <?php if (!empty($rendezvous_liste)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-secondary small text-uppercase">
                            <tr>
                                <th class="ps-4">Date & Heure</th>
                                <th>Client</th>
                                <th>Service</th>
                                <th>Vélo & Problème</th>
                                <th>Prix Total</th>
                                <th>Statut</th>
                                <th>Paiement</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rendezvous_liste as $rdv): ?>
                                <tr>
                                    <!-- Date & Heure -->
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= date('d/m/Y', strtotime($rdv['date_heure'])) ?></div>
                                        <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($rdv['date_heure'])) ?></small>
                                    </td>

                                    <!-- Client -->
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($rdv['client_prenom'] . ' ' . $rdv['client_nom']) ?></div>
                                        <small class="text-muted"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars($rdv['client_telephone'] ?? $rdv['client_email']) ?></small>
                                    </td>

                                    <!-- Service -->
                                    <td>
                                        <span class="fw-semibold text-dark"><?= htmlspecialchars($rdv['service_titre']) ?></span>
                                        <div><small class="text-muted"><i class="bi bi-hourglass-split me-1"></i><?= (int)$rdv['duree_minutes'] ?> min</small></div>
                                    </td>

                                    <!-- Vélo & Problème -->
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-20">
                                            <?= htmlspecialchars($rdv['type_velo']) ?>
                                        </span>
                                        <?php if (!empty($rdv['description_probleme'])): ?>
                                            <p class="small text-muted mb-0 mt-1 text-truncate" style="max-width: 180px;" title="<?= htmlspecialchars($rdv['description_probleme']) ?>">
                                                <?= htmlspecialchars($rdv['description_probleme']) ?>
                                            </p>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Prix Total -->
                                    <td class="fw-bold text-success">
                                        <?= number_format($rdv['prix_total'], 2, ',', ' ') ?> €
                                    </td>

                                    <!-- Statut -->
                                    <td>
                                        <?php
                                        $status_badges = [
                                            'en_attente' => 'bg-warning text-dark bg-opacity-20 border border-warning',
                                            'confirme'   => 'bg-info text-dark bg-opacity-20 border border-info',
                                            'en_cours'   => 'bg-primary text-white',
                                            'termine'    => 'bg-success text-white',
                                            'annule'     => 'bg-danger text-white'
                                        ];
                                        $badge_class = $status_badges[$rdv['statut']] ?? 'bg-secondary text-white';
                                        ?>
                                        <span class="badge badge-status <?= $badge_class ?>">
                                            <?= str_replace('_', ' ', ucfirst($rdv['statut'])) ?>
                                        </span>
                                    </td>

                                    <!-- Paiement -->
                                    <td>
                                        <?php if (!empty($rdv['est_paye'])): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                <i class="bi bi-check-circle me-1"></i>Payé
                                            </span>
                                            <div class="small text-muted mt-1"><?= htmlspecialchars($rdv['mode_paiement'] ?? '') ?></div>
                                        <?php else: ?>
                                            <?php if ($rdv['statut'] !== 'annule'): ?>
                                                <form method="POST" action="tableauboard.php" class="d-flex gap-1 align-items-center">
                                                    <input type="hidden" name="action_paiement" value="1">
                                                    <input type="hidden" name="id_rendez_vous" value="<?= $rdv['id_rendez_vous'] ?>">
                                                    <select name="mode_paiement" class="form-select form-select-sm" style="width: 90px;">
                                                        <option value="Espèces">Espèces</option>
                                                        <option value="CB">CB</option>
                                                        <option value="En ligne">En ligne</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Valider le paiement">
                                                        <i class="bi bi-check"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted small">—</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Actions -->
                                    <td class="text-end pe-4">
                                        <form method="POST" action="tableauboard.php" class="d-inline-flex gap-1">
                                            <input type="hidden" name="action_statut" value="1">
                                            <input type="hidden" name="id_rendez_vous" value="<?= $rdv['id_rendez_vous'] ?>">

                                            <?php if ($rdv['statut'] === 'en_attente'): ?>
                                                <button type="submit" name="statut" value="confirme" class="btn btn-sm btn-success px-3 fw-semibold" title="Accepter">
                                                    <i class="bi bi-check-lg me-1"></i>Confirmer
                                                </button>
                                                <button type="submit" name="statut" value="annule" class="btn btn-sm btn-outline-danger" title="Refuser" onclick="return confirm('Refuser ce rendez-vous ?');">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>

                                            <?php elseif ($rdv['statut'] === 'confirme'): ?>
                                                <button type="submit" name="statut" value="en_cours" class="btn btn-sm btn-primary px-3 fw-semibold" title="Démarrer">
                                                    <i class="bi bi-play-fill me-1"></i>Démarrer
                                                </button>
                                                <button type="submit" name="statut" value="annule" class="btn btn-sm btn-outline-danger" title="Annuler" onclick="return confirm('Annuler ce rendez-vous ?');">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>

                                            <?php elseif ($rdv['statut'] === 'en_cours'): ?>
                                                <button type="submit" name="statut" value="termine" class="btn btn-sm btn-success px-3 fw-semibold" title="Terminer">
                                                    <i class="bi bi-check2-circle me-1"></i>Terminer
                                                </button>

                                            <?php else: ?>
                                                <span class="text-muted small">—</span>
                                            <?php endif; ?>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-5 text-center text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary"></i>
                    <h5 class="fw-normal">Aucun rendez-vous reçu pour le moment</h5>
                    <p class="small text-muted mb-0">Les demandes de vos clients apparaîtront ici.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>