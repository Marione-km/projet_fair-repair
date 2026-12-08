<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Modération - Fair'Repair</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', system-ui, sans-serif; }
        .card-custom { border: none; border-radius: 1rem; box-shadow: 0 5px 15px rgba(0,0,0,0.04); background: #ffffff; }
        .stat-card { border-radius: 1rem; border: none; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="tableauboard.php">
            <i class="bi bi-shield-lock-fill text-warning me-2"></i>Fair'Repair <span class="badge bg-danger ms-2">Admin / Modération</span>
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
    <div class="card-custom p-4 mb-4 border-start border-4 border-danger">
        <h3 class="fw-bold mb-1"><i class="bi bi-speedometer2 me-2 text-danger"></i>Tableau de Bord de Modération</h3>
        <p class="text-muted mb-0">Gestion de la sécurité, des signalements et des avis de la communauté.</p>
    </div>

    <!-- Statistiques KPI -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card bg-warning bg-opacity-10 text-dark p-3">
                <small class="text-uppercase fw-bold text-warning-emphasis">Signalements en attente</small>
                <h2 class="fw-bold mb-0 mt-1"><?= count(array_filter($signalements, fn($s) => $s['statut'] === 'en_attente')) ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-primary bg-opacity-10 text-primary p-3">
                <small class="text-uppercase fw-bold">Total Avis Publiés</small>
                <h2 class="fw-bold mb-0 mt-1"><?= count($les_avis) ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-success bg-opacity-10 text-success p-3">
                <small class="text-uppercase fw-bold">Signalements Traités</small>
                <h2 class="fw-bold mb-0 mt-1"><?= count(array_filter($signalements, fn($s) => $s['statut'] === 'traite')) ?></h2>
            </div>
        </div>
    </div>

    <!-- Onglets -->
    <ul class="nav nav-pills mb-4" id="modTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active fw-semibold" id="signalements-tab" data-bs-toggle="tab" data-bs-target="#signalements" type="button">
                <i class="bi bi-flag-fill me-2"></i>Signalements (<?= count($signalements) ?>)
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-semibold" id="avis-tab" data-bs-toggle="tab" data-bs-target="#avis" type="button">
                <i class="bi bi-star-fill me-2"></i>Modération Avis (<?= count($les_avis) ?>)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="modTabContent">
        <!-- Signalements -->
        <div class="tab-pane fade show active" id="signalements">
            <div class="card-custom shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase text-secondary">
                            <tr>
                                <th class="ps-4">Auteur</th>
                                <th>Cible</th>
                                <th>Motif</th>
                                <th>Statut</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($signalements)): ?>
                                <?php foreach ($signalements as $sig): ?>
                                    <tr>
                                        <td class="ps-4 fw-semibold"><?= htmlspecialchars($sig['auteur_prenom'] . ' ' . $sig['auteur_nom']) ?></td>
                                        <td class="text-danger fw-bold"><?= htmlspecialchars(($sig['cible_prenom'] ?? 'N/A') . ' ' . ($sig['cible_nom'] ?? '')) ?></td>
                                        <td><small class="text-muted"><?= htmlspecialchars($sig['motif']) ?></small></td>
                                        <td><span class="badge bg-warning text-dark"><?= $sig['statut'] ?></span></td>
                                        <td class="text-end pe-4">
                                            <?php if ($sig['statut'] === 'en_attente'): ?>
                                                <a href="moderation.php?action_signalement=traiter&id=<?= $sig['id_signalement'] ?>" class="btn btn-sm btn-success me-1">Traiter</a>
                                                <a href="moderation.php?action_signalement=rejeter&id=<?= $sig['id_signalement'] ?>" class="btn btn-sm btn-outline-secondary">Rejeter</a>
                                            <?php else: ?>
                                                <small class="text-muted">Classé</small>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">Aucun signalement.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Avis -->
        <div class="tab-pane fade" id="avis">
            <div class="card-custom shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase text-secondary">
                            <tr>
                                <th class="ps-4">Client</th>
                                <th>Prestation</th>
                                <th>Note</th>
                                <th>Commentaire</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($les_avis)): ?>
                                <?php foreach ($les_avis as $av): ?>
                                    <tr>
                                        <td class="ps-4 fw-semibold"><?= htmlspecialchars($av['client_prenom'] . ' ' . $av['client_nom']) ?></td>
                                        <td><?= htmlspecialchars($av['service_titre']) ?></td>
                                        <td class="text-warning fw-bold">⭐ <?= (int)$av['note'] ?>/5</td>
                                        <td><small class="text-muted"><?= htmlspecialchars($av['commentaire'] ?: 'Aucun commentaire') ?></small></td>
                                        <td class="text-end pe-4">
                                            <a href="moderation.php?action_avis=supprimer&id=<?= $av['id_avis'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cet avis ?');">Supprimer</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">Aucun avis.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>