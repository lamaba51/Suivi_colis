<?php 
// Utilisation de chemins relatifs pour remonter d'un dossier
require_once '../traitements/db.php'; 
require_once '../traitements/requete.php'; 

// 1. Récupération de l'ID depuis l'URL (index.php?page=bulletin&id_etu=...)
$id_etu = $_GET['id_etu'] ?? null;

if (!$id_etu) {
    die("<div class='alert alert-danger'>Erreur : Aucun étudiant sélectionné.</div>");
}

// 2. Récupération des données via PDO
$etudiant = EtudiantById($id_etu); 
$notes = getNotesEtudiant($id_etu);
$moyenneG = moyEtu($id_etu);

if (!$etudiant) {
    die("<div class='alert alert-danger'>Erreur : Étudiant introuvable en base de données.</div>");
}

// 3. Génération du matricule visuel (ex: LIC-DA-005)
$prefixe = strtoupper(substr($etudiant['niveau_nom'], 0, 3)); 
$classe_code = strtoupper(substr($etudiant['nom_classe'], 0, 2));   
$mat_affichage = $prefixe . "-" . $classe_code . "-" . str_pad($etudiant['id_etudiant'], 3, "0", STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin - <?= $mat_affichage ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .bulletin-paper {
            background: white;
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            padding: 25mm;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            position: relative;
        }
        .header-line { border-bottom: 3px solid #0d6efd; margin-bottom: 20px; }
        .footer-sign { margin-top: 50px; }
        
        /* Cacher les boutons à l'impression */
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .bulletin-paper { margin: 0; box-shadow: none; border: none; width: 100%; }
        }
    </style>
</head>
<body>

<div class="container no-print text-center my-4">
    <button onclick="window.print()" class="btn btn-primary px-4 shadow">
        <i class="fas fa-print"></i> Imprimer / Enregistrer en PDF
    </button>
    
</div>

<div class="bulletin-paper">
    <div class="row header-line pb-3">
       
        <div class="col-6 text-end">
            <h4 class="mb-0">INSTITUT ACADÉMIQUE</h4>
            <p class="small">Année Scolaire : 2025-2026</p>
        </div>
    </div>

    <div class="text-center my-4">
        <h2 class="text-decoration-underline uppercase">BULLETIN DE NOTES</h2>
    </div>

    <div class="row mb-5">
        <div class="col-7">
            <table class="table table-borderless sm">
                <tr><td><strong>MATRICULE :</strong></td> <td class="text-primary fw-bold"><?= $mat_affichage ?></td></tr>
                <tr><td><strong>NOM :</strong></td> <td><?= strtoupper($etudiant['nom']) ?></td></tr>
                <tr><td><strong>PRÉNOM :</strong></td> <td><?= $etudiant['prenom'] ?></td></tr>
            </table>
        </div>
        <div class="col-5">
            <table class="table table-borderless sm">
                <tr><td><strong>CLASSE :</strong></td> <td><?= $etudiant['nom_classe'] ?></td></tr>
                <tr><td><strong>NIVEAU :</strong></td> <td><?= $etudiant['niveau_nom'] ?></td></tr>
            </table>
        </div>
    </div>

    <table class="table table-bordered border-dark text-center align-middle">
        <thead class="table-light">
            <tr>
                <th class="text-start ps-4 py-3">MODULES D'ENSEIGNEMENT</th>
                <th style="width: 150px;">NOTES / 20</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($notes)): ?>
                <?php foreach ($notes as $n): ?>
                <tr>
                    <td class="text-start ps-4"><?= $n['mod_nom'] ?></td>
                    <td class="fw-bold fs-5"><?= number_format($n['note'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                
            <?php else: ?>
                <tr><td colspan="2" class="py-4 text-muted">Aucune note enregistrée</td></tr>
            <?php endif; ?>
        </tbody>
        <tfoot class="table-primary border-primary">
            <tr>
                <th class="text-end pe-4 py-3">MOYENNE GÉNÉRALE</th>
                <th class="fs-4"><?= number_format($moyenneG, 2) ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="mt-4 p-3 bg-light rounded border">
        <strong>DÉCISION DU JURY : </strong>
        <?php if($moyenneG >= 10): ?>
            <span class="text-success fw-bold">ADMIS(E)</span>
        <?php else: ?>
            <span class="text-danger fw-bold">AJOURNÉ(E)</span>
        <?php endif; ?>
    </div>

    <div class="row footer-sign">
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <p>Fait à Dakar, le <?= date('d/m/Y') ?></p>
            <p class="mt-4 fw-bold text-decoration-underline">Le Directeur des Études</p>
            <div style="height: 80px;"></div> </div>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</body>
</html>