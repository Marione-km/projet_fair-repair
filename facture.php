<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit;
}

$id_rdv = isset($_GET['id_rdv']) ? (int)$_GET['id_rdv'] : 0;
if ($id_rdv <= 0) {
    die("ID de rendez-vous invalide.");
}


require_once __DIR__ . '/connexionBD/configureBD.php';
require_once __DIR__ . '/Modele/rendez-vous.php'; 
require_once __DIR__ . '/lib/fpdf19/fpdf.php';

// 3. Récupération des données de la facture
$info = getInfosFacture($id_rdv);

if (!$info) {
    die("Facture introuvable.");
}

// 4. Génération du PDF avec FPDF
class PDF extends FPDF {
    // En-tête de la page
    function Header() {
        // Logo ou Titre de l'entreprise
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, "FACTURE - Fair'Repair", 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, "Plateforme de mise en relation de reparateur de velo et client ", 0, 1, 'C');
        $this->Ln(10);
    }

    // Pied de page
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

// Informations de l'atelier (Réparateur)
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(100, 6, "Atelier : " . utf8_decode($info['nom_atelier']), 0, 1);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(100, 5, "Reparateur : " . utf8_decode($info['rep_prenom'] . ' ' . $info['rep_nom']), 0, 1);
$pdf->Cell(100, 5, "Adresse : " . utf8_decode($info['adresse_atelier']), 0, 1);
$pdf->Cell(100, 5, "SIRET : " . $info['siret'], 0, 1);
$pdf->Ln(10);

// Informations du client
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(100, 6, "Facture pour :", 0, 1);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(100, 5, utf8_decode($info['client_prenom'] . ' ' . $info['client_nom']), 0, 1);
$pdf->Cell(100, 5, $info['client_email'], 0, 1);
$pdf->Ln(10);

// Numéro de facture et Date
$pdf->Cell(100, 5, "Facture N : FA-" . $info['id_rendez_vous'], 0, 1);
$pdf->Cell(100, 5, "Date du rendez-vous : " . date('d/m/Y H:i', strtotime($info['date_heure'])), 0, 1);
$pdf->Ln(10);

// Tableau des prestations
$pdf->SetFillColor(230, 230, 230);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(110, 8, "Description de la Prestation", 1, 0, 'L', true);
$pdf->Cell(30, 8, "Duree", 1, 0, 'C', true);
$pdf->Cell(50, 8, "Prix TTC", 1, 1, 'R', true);

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(110, 8, utf8_decode($info['service_titre']), 1, 0, 'L');
$pdf->Cell(30, 8, $info['duree_minutes'] . ' min', 1, 0, 'C');
$pdf->Cell(50, 8, number_format($info['prix'], 2, ',', ' ') . " EUR", 1, 1, 'R');

$pdf->Ln(10);

// Total
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(140, 8, "Total a payer :", 0, 0, 'R');
$pdf->Cell(50, 8, number_format($info['prix'], 2, ',', ' ') . " EUR", 1, 1, 'R', true);

// Sortie du fichier PDF (affichage direct dans le navigateur)
$pdf->Output('I', 'Facture_RDV_' . $info['id_rendez_vous'] . '.pdf');
exit;