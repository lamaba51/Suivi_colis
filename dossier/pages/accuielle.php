<?php
$stats = obtenirStatistiques();
?>

<h1 class="mt-4">Tableau de bord</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Accueil</li>
</ol>

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small">Niveaux</div>
                        <div class="h2 mb-0"><?php echo $stats['nb_niveaux']; ?></div>
                    </div>
                    <div><i class="fas fa-layer-group fa-3x opacity-50"></i></div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="index.php?page=niveaux">Voir détails</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small">Classes</div>
                        <div class="h2 mb-0"><?php echo $stats['nb_classes']; ?></div>
                    </div>
                    <div><i class="fas fa-chalkboard fa-3x opacity-50"></i></div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="index.php?page=classes">Voir détails</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small">Étudiants</div>
                        <div class="h2 mb-0"><?php echo $stats['nb_etudiants']; ?></div>
                    </div>
                    <div><i class="fas fa-user-graduate fa-3x opacity-50"></i></div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="index.php?page=etudiants">Voir détails</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small">Modules</div>
                        <div class="h2 mb-0"><?php echo $stats['nb_modules']; ?></div>
                    </div>
                    <div><i class="fas fa-book fa-3x opacity-50"></i></div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="index.php?page=modules">Voir détails</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-bar me-1"></i>
                Étudiants par niveau
            </div>
            <div class="card-body">
                <canvas id="chartEtudiantsNiveau" width="100%" height="50"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-info-circle me-1"></i>
                Actions rapides
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="index.php?page=inscrire_etudiant" class="btn btn-primary">Inscrire un étudiant</a>
                    <a href="index.php?page=ajouter_evaluation" class="btn btn-success">Ajouter une évaluation</a>
                    <a href="index.php?page=deliberation" class="btn btn-warning">Voir la délibération</a>
                    <a href="index.php?page=statistiques" class="btn btn-info">Voir les statistiques</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
var niveaux = <?php echo json_encode(array_column($stats['etudiants_par_niveau'], 'nom_niveau')); ?>;
var nbEtudiants = <?php echo json_encode(array_column($stats['etudiants_par_niveau'], 'nb_etudiants')); ?>;

var ctx = document.getElementById('chartEtudiantsNiveau');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: niveaux,
        datasets: [{
            label: "Nombre d'étudiants",
            data: nbEtudiants,
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>