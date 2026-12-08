<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Fair'Repair</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .profile-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025);
            background-color: #ffffff;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
    </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-gear-fill text-warning me-2"></i>Fair'Repair
        </a>
        <a href="tableauboard.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Retour au tableau de bord
        </a>
    </div>
</nav>

<div class="container my-5" style="max-width: 650px;">

    <!-- Messages de retour -->
    <?php if (!empty($message_success)): ?>
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <div><?= htmlspecialchars($message_success) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <div><?= htmlspecialchars($erreur) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Carte : Informations personnelles -->
    <div class="card p-4 p-sm-5 profile-card mb-4">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary me-3">
                <i class="bi bi-person-badge fs-4"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">Informations personnelles</h4>
                <p class="text-muted small mb-0">Gérez vos données personnelles</p>
            </div>
        </div>

        <form method="POST" action="profil.php">
            <input type="hidden" name="id_utilisateur" value="<?= htmlspecialchars($user['id_utilisateur'] ?? '1') ?>">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Prénom</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person"></i></span>
                        <input type="text" name="prenom" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($user['prenom']) ?>" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Nom</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person-fill"></i></span>
                        <input type="text" name="nom" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($user['nom']) ?>" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Téléphone</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-telephone"></i></span>
                        <input type="tel" name="telephone" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($user['telephone'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Adresse</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" name="adresse" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($user['adresse'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                <i class="bi bi-check-lg me-1"></i>Enregistrer les modifications
            </button>
        </form>
    </div>

    <!-- Carte : Informations de l'Atelier (si réparateur) -->
    <?php if (isset($user['role']) && $user['role'] === 'reparateur'): ?>
        <div class="card p-4 p-sm-5 profile-card mb-4 border-start border-4 border-success">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success me-3">
                    <i class="bi bi-tools fs-4"></i>
                </div>
                <div>
                    <h4 class="fw-bold text-success mb-0">Informations de l'Atelier</h4>
                    <p class="text-muted small mb-0">Gérez les détails professionnels de votre structure</p>
                </div>
            </div>

            <form method="POST" action="profil.php">
                <input type="hidden" name="update_reparateur" value="1">
                
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">Numéro SIRET</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-card-text"></i></span>
                        <input type="text" name="siret" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($user['siret'] ?? '') ?>" required maxlength="14">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">Nom de l'Atelier</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-shop"></i></span>
                        <input type="text" name="nom_atelier" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($user['nom_atelier'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">Adresse de l'Atelier</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-geo"></i></span>
                        <input type="text" name="adresse_atelier" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($user['adresse_atelier'] ?? '') ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                    <i class="bi bi-check-circle me-1"></i>Mettre à jour l'atelier
                </button>
            </form>
        </div>
    <?php endif; ?>

    <!-- Carte : Sécurité / Mot de passe -->
    <div class="card p-4 p-sm-5 profile-card">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning me-3">
                <i class="bi bi-shield-lock fs-4"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">Sécurité</h4>
                <p class="text-muted small mb-0">Modifiez votre mot de passe régulièrement</p>
            </div>
        </div>

        <form method="POST" action="profil.php">
            <input type="hidden" name="change_password" value="1">
            
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Ancien mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-lock"></i></span>
                    <input type="password" name="mot_de_passe_hash" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary small">Nouveau mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-key"></i></span>
                    <input type="password" name="nouveau_mot_de_passe_hash" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-warning text-dark w-100 fw-semibold py-2">
                <i class="bi bi-arrow-repeat me-1"></i>Changer le mot de passe
            </button>
        </form>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>