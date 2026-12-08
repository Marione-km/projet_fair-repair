
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(15, 23, 42, 0.75), rgba(15, 23, 42, 0.75)), 
                        url('view/authentification/velo.jpg') center/cover no-repeat fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .login-card {
            border: none;
            border-radius: 1.25rem;
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
        }
        .form-control:focus {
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
            color: #0f172a;
        }
    </style>
</head>
<body>

<div class="container my-5" style="max-width: 460px;">
    
    <!-- Header avec Logo / Retour -->
    <div class="text-center mb-4">
        <a href="index.php" class="text-decoration-none d-inline-block mb-2">
            <span class="brand-logo text-white">
                <i class="bi bi-gear-fill text-warning me-2"></i>Fair'Repair
            </span>
        </a>
        <p class="text-light-50 text-white-50 small mb-0">Rarez votre vélo en toute simplicité</p>
    </div>

    <!-- Carte de connexion -->
    <div class="card p-4 p-sm-5 login-card">
        
        <div class="text-center mb-4">
            <h3 class="fw-bold text-dark mb-1">Bienvenue !</h3>
            <p class="text-muted small">Saisissez vos identifiants pour accéder à votre espace</p>
        </div>

        <?php if (!empty($erreur)): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div><?= htmlspecialchars($erreur) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="connexion.php">
            
            <!-- Email -->
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Adresse Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email" name="email" class="form-control bg-light border-start-0" placeholder="nom@exemple.com" required>
                </div>
            </div>

            <!-- Mot de passe -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label fw-semibold text-secondary small">Mot de passe</label>
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" name="mot_de_passe" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                </div>
            </div>

            <!-- Souvenir de moi -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" name="souvenir" class="form-check-input" id="souvenir">
                    <label class="form-check-label small text-muted" for="souvenir">Se souvenir de moi</label>
                </div>
            </div>

            <!-- Bouton Submit -->
            <button type="submit" class="btn btn-primary w-100 btn-primary-custom shadow-sm mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
            </button>

            <!-- Lien Inscription -->
            <p class="text-center small text-muted mb-0">
                Pas encore inscrit ? 
                <a href="inscription.php" class="text-primary fw-bold text-decoration-none">Créer un compte</a>
            </p>
        </form>
    </div>

    <!-- Pied de page bas -->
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