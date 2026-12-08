<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VeloHelp - Carte des Réparateurs</title>
  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map {
            height: 550px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?action=tableauboard">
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
  
    <div class="container my-4">
        <h2 class="fw-bold mb-1">Ateliers de réparation en Île-de-France</h2>
        <p class="text-muted mb-4">Trouvez un réparateur à proximité et prenez rendez-vous.</p>

        <div id="map"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Initialisation de la carte Leaflet centrée sur l'Île-de-France
        const map = L.map('map').setView([48.8566, 2.3522], 10);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap / VeloHelp'
        }).addTo(map);

        // Injection sécurisée du JSON PHP
        const reparateurs = <?= $reparateurs_json ?? '[]' ?>;

        console.log("Données réparateurs reçues :", reparateurs);

        // Boucle d'affichage des marqueurs
        reparateurs.forEach(rep => {
            const lat = parseFloat(rep.latitude);
            const lng = parseFloat(rep.longitude);

            if (!isNaN(lat) && !isNaN(lng)) {
                const marker = L.marker([lat, lng]).addTo(map);

                const popupContent = `
                    <div style="min-width: 180px;">
                        <h6 style="margin:0 0 5px 0; font-weight:bold;">${rep.nom_atelier}</h6>
                        <p style="margin:0 0 5px 0; font-size: 0.85rem; color: #555;">${rep.adresse_atelier}</p>
                        <p style="margin:0 0 10px 0; font-size: 0.85rem;">📞 ${rep.telephone ? rep.telephone : 'Non renseigné'}</p>
                        <a href="index.php?action=rendezvous&id_reparateur=${rep.id_utilisateur}" class="btn btn-sm btn-primary w-100 text-white" style="text-decoration:none;">
                            Réserver un créneau
                        </a>
                    </div>
                `;

                marker.bindPopup(popupContent);
            }
        });
    </script>
</body>
</html>