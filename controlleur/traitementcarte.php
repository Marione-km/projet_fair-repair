<?php

require_once __DIR__ . '/../Modele/utilisateur.php';

function afficherCarte() {
    // 1. Récupération des données via le modèle
    $reparateurs = getReparateursCarte();

    // 2. Formatage en JSON pour la carte Leaflet
    $reparateurs_json = json_encode($reparateurs);

    // 3. Appel de la vue
    require_once __DIR__ . '/../view/carte.php';
}