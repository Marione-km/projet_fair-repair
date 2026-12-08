<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirection automatique si l'utilisateur est déjà connecté
if (isset($_SESSION['user_id'])) {
    header('Location: tableauboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fair'Repair - Réparation de vélos entre particuliers et pros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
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
        .hero-section {
            background: linear-gradient(135deg, #212529 0%, #343a40 100%);
            color: #ffffff;
        }
    </style>
</head>
<body>

    <!-- Barre de navigation harmonisée avec ton tableau de bord -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-gear-fill text-warning me-2"></i>Fair'Repair
            </a>
            <div class="d-flex gap-2">
                <a href="connexion.php" class="btn btn-outline-light btn-sm fw-semibold px-3">Se connecter</a>
                <a href="inscription.php" class="btn btn-warning btn-sm fw-semibold text-dark px-3">S'inscrire</a>
            </div>
        </div>
    </nav>

    <!-- Section principale (Hero) sombre & jaune -->
    <header class="hero-section py-5 border-bottom border-secondary">
        <div class="container py-4 text-center">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3 fw-semibold">
                <i class="bi bi-lightning-charge-fill me-1"></i>Plateforme de dépannage vélo rapide
            </span>
            <h1 class="display-5 fw-bold mb-3">
                Votre vélo en panne ? Trouvez un réparateur près de chez vous.
            </h1>
            <p class="lead text-light opacity-75 mx-auto mb-4" style="max-width: 650px;">
                Réservez un créneau en quelques clics pour vos réparations courantes : freins, crevaisons, réglages et entretien complet.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="connexion.php" class="btn btn-warning btn-lg px-4 fw-bold text-dark shadow-sm">
                    Trouver un réparateur
                </a>
                <a href="connexion.php" class="btn btn-outline-light btn-lg px-4 fw-semibold">
                    Proposer mes services
                </a>
            </div>
        </div>
    </header>

    <!-- Aperçu des services avec tes classes .service-card -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold text-dark mb-4">Nos prestations les plus demandées</h2>
            <div class="row g-4 justify-content-center">
                
                <!-- Service 1 -->
                <div class="col-md-5">
                    <div class="service-card h-100 p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning-subtle text-warning-emphasis p-3 rounded-3 me-3">
                                <i class="bi bi-shield-check fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">Dépannage frein</h5>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i>Durée moyenne : 30 min</small>
                            </div>
                        </div>
                        <p class="text-muted mb-0">
                            Diagnostic complet du système de freinage, réglage de la tension des câbles et centrage des étriers pour un arrêt net et sécurisé.
                        </p>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="col-md-5">
                    <div class="service-card h-100 p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-dark text-warning p-3 rounded-3 me-3">
                                <i class="bi bi-tools fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">Réparation roue</h5>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i>Durée moyenne : 30 min</small>
                            </div>
                        </div>
                        <p class="text-muted mb-0">
                            Remplacement de chambre à air ou de pneu suite à une crevaison, vérification de la jante et remise en pression optimale.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Comment ça marche dans une carte blanche .card-custom -->
    <section class="pb-5">
        <div class="container">
            <div class="card-custom p-5 text-center">
                <h2 class="fw-bold text-dark mb-5">Comment ça marche ?</h2>
                <div class="row g-4">
                    <div class="col-md-4">
    <div class="fs-1 text-warning mb-2"><i class="bi bi-geo-alt-fill"></i></div>
    <h5 class="fw-bold text-dark">1. Trouvez un réparateur</h5>
    <p class="text-muted">Localisez un atelier près de chez vous grâce à la <strong>carte interactive</strong> ou parcourez la liste des services disponibles.</p>
</div>
                    <div class="col-md-4">
                        <div class="fs-1 text-warning mb-2"><i class="bi bi-calendar-check"></i></div>
                        <h5 class="fw-bold text-dark">2. Réservez un créneau</h5>
                        <p class="text-muted">Sélectionnez la date et l'heure qui vous conviennent selon la durée de l'intervention.</p>
                    </div>
                    <div class="col-md-4">
                        <div class="fs-1 text-warning mb-2"><i class="bi bi-file-earmark-pdf"></i></div>
                        <h5 class="fw-bold text-dark">3. Roulez et téléchargez</h5>
                        <p class="text-muted">Une fois le vélo réparé, laissez un avis et récupérez votre facture PDF en un clic.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pied de page sombre -->
    <footer class="py-4 bg-dark text-white-50 text-center">
        <div class="container">
            <small>&copy; <?= date('Y') ?> <strong class="text-warning">Fair'Repair</strong> — Tous droits réservés.</small>
        </div>
    </footer>

</body>
</html>