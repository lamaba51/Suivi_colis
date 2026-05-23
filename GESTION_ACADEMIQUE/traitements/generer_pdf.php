<?php

require('../libs/fpdf/fpdf186/fpdf.php');


class PDF extends FPDF
{
    function Header()
    {
        // Police
        $this->SetFont('Arial','B',16);

        // Titre
        $this->Cell(0,10,'GESTION ACADEMIQUE',0,1,'C');

        // Ligne
        $this->Line(10,20,200,20);

        // Saut
        $this->Ln(10);
    }

    function Footer()
    {
        // Position à 1.5 cm du bas
        $this->SetY(-15);

        // Police
        $this->SetFont('Arial','I',8);

        // Numéro page
        $this->Cell(
            0,
            10,
            'Page '.$this->PageNo(),
            0,
            0,
            'C'
        );
    }
}

// Création PDF
$pdf = new PDF();

// Ajouter page
$pdf->AddPage();

// Police
$pdf->SetFont('Arial','',12);

// Texte
$pdf->Cell(0,10,'Bonjour depuis FPDF !',0,1);

// Affichage PDF
$pdf->Output();

?>