<?php
session_start();

require_once 'session.php';
require_once __DIR__ . '/Modele/utilisateur.php';
require_once __DIR__ . '/controlleur/traitementcarte.php';
require_once __DIR__ . '/controlleur/traitementrendezvous.php'; // Ton contrôleur de rendez-vous

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'carte':
        afficherCarte();
        break;

    case 'prendre_rdv':
    case 'rendezvous':
        gererRendezVous();
        break;

    default:
        // Par défaut, on peut afficher la carte ou l'accueil
       exit;
}