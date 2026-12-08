<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laisser un avis - Fair'Repair</title>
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
            border-radius: 1.25rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            background: #ffffff;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../../tableauboard.php">
            <i class="bi bi-gear-fill text-warning me-2"></i>Fair'Repair
        </a>
        <div class="d-flex text-white align-items-center">
            <a href="../../tableauboard.php" class="btn btn-outline-light btn-sm me-2">
                <i class="bi bi-arrow-left me-1"></i>Retour au tableau de bord
            </a>
            <a href="../../deconnexion.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<div class="container my-5" style="max-width: 550px;">
    <div class="card card-custom p-4 p-sm-5">
        <div class="text-center mb-4">
            <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning d-inline-block mb-3">
                <i class="bi bi-star-fill fs-2"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1">Noter votre réparation</h3>
            <p class="text-muted small">Partagez votre expérience pour aider les autres cyclistes</p>
        </div>
        
        <form action="../../avis.php" method="POST">
            <input type="hidden" name="id_rendez_vous" value="<?= htmlspecialchars($_GET['id_rdv'] ?? '') ?>">

            <!-- Sélection de la Note -->
            <div class="mb-4">
                <label for="note" class="form-label small fw-semibold text-secondary">Note attribuée *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-award"></i></span>
                    <select name="note" id="note" class="form-select bg-light border-start-0" required>
                        <option value="">-- Choisissez une note --</option>
                        <option value="5">⭐⭐⭐⭐⭐ (5/5 - Parfait)</option>
                        <option value="4">⭐⭐⭐⭐ (4/5 - Très bien)</option>
                        <option value="3">⭐⭐⭐ (3/5 - Correct)</option>
                        <option value="2">⭐⭐ (2/5 - Décevant)</option>
                        <option value="1">⭐ (1/5 - Très mauvais)</option>
                    </select>
                </div>
            </div>

            <!-- Commentaire -->
            <div class="mb-4">
                <label for="commentaire" class="form-label small fw-semibold text-secondary">Votre commentaire (facultatif)</label>
                <textarea name="commentaire" id="commentaire" class="form-control bg-light" rows="4" placeholder="Qu'avez-vous pensé du service, des délais et de l'accueil ?"></textarea>
            </div>

            <!-- Boutons -->
            <div class="d-flex gap-2">
                <a href="../../tableauboard.php" class="btn btn-light w-50 py-2 fw-semibold">Annuler</a>
                <button type="submit" class="btn btn-primary w-50 py-2 fw-semibold">
                    <i class="bi bi-send me-1"></i>Publier mon avis
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>