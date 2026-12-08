<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte </title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), 
                        url('view/authentification/velo.jpg') center/cover no-repeat fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            padding: 2rem 0;
        }
        .register-card {
            border: none;
            border-radius: 1.25rem;
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.96);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
        }
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        .btn-primary-custom {
            background-color: #0d6efd;
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.2s ease-in-out;
        }
        .btn-primary-custom:hover {
            background-color: #0b5ed7;
            transform: translateY(-1px);
        }
        .brand-logo {
            font-size: 1.8rem;
            font-weight: 800;
            color: #ffffff;
        }
        .section-title {
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<div class="container my-4" style="max-width: 580px;">
    
    <!-- En-tête -->
    <div class="text-center mb-4">
        <a href="index.php" class="text-decoration-none d-inline-block mb-2">
            <span class="brand-logo">
                <i class="bi bi-gear-fill text-warning me-2"></i>Fair'Repair
            </span>
        </a>
        <p class="text-white-50 small mb-0">Rejoignez notre communauté de passionnés et d'ateliers</p>
    </div>

    <!-- Carte d'inscription -->
    <div class="card p-4 p-sm-5 register-card">
        
        <div class="text-center mb-4">
            <h3 class="fw-bold text-dark mb-1">Créer un compte</h3>
            <p class="text-muted small">Remplissez vos informations pour commencer</p>
        </div>

        <?php if (!empty($erreur)): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div><?= htmlspecialchars($erreur) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="inscription.php">
            
            <!-- Section : Identité -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Prénom *</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person"></i></span>
                        <input type="text" name="prenom" class="form-control bg-light border-start-0" placeholder="Jean" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Nom *</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person-fill"></i></span>
                        <input type="text" name="nom" class="form-control bg-light border-start-0" placeholder="Dupont" required>
                    </div>
                </div>
            </div>

            <!-- Email & Mot de passe -->
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Adresse Email *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control bg-light border-start-0" placeholder="jean.dupont@exemple.com" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Mot de passe *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-lock"></i></span>
                    <input type="password" name="mot_de_passe_hash" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                </div>
            </div>

            <!-- Téléphone & Adresse -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Téléphone *</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-telephone"></i></span>
                        <input type="tel" name="telephone" class="form-control bg-light border-start-0" placeholder="06 12 34 56 78" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary small">Adresse *</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" name="adresse" class="form-control bg-light border-start-0" placeholder="12 Rue de Paris" required>
                    </div>
                </div>
            </div>

            <hr class="my-4 text-muted">

            <!-- Section : Sécurité -->
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-shield-lock-fill text-primary me-2"></i>
                <span class="fw-bold text-primary section-title">Sécurité du compte</span>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Question secrète *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-patch-question"></i></span>
                    <select name="id_question" class="form-select bg-light border-start-0" required>
                        <option value="">Sélectionnez une question...</option>
                        <?php foreach ($questions as $q): ?>
                            <option value="<?= $q['id_question'] ?>"><?= htmlspecialchars($q['libelle_question']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary small">Réponse secrète *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-key"></i></span>
                    <input type="text" name="reponse_texte" class="form-control bg-light border-start-0" placeholder="Votre réponse" required>
                </div>
            </div>

            <!-- CGU -->
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="conditions_acceptees" id="cguCheck" required>
                <label class="form-check-label small text-muted" for="cguCheck">
                    J'accepte les <a href="#" target="_blank" class="text-primary text-decoration-none">Conditions Générales d'Utilisation</a> *
                </label>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary w-100 btn-primary-custom shadow-sm mb-3">
                <i class="bi bi-person-plus-fill me-2"></i>S'inscrire
            </button>

            <!-- Lien Connexion -->
            <p class="text-center small text-muted mb-0">
                Déjà un compte ? 
                <a href="connexion.php" class="text-primary fw-bold text-decoration-none">Se connecter</a>
            </p>
        </form>
    </div>

    <!-- Pied de page -->
    <div class="text-center mt-4">
        <a href="pageaccuiel.php" class="text-white-50 text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i>Retour au site principal
        </a>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>