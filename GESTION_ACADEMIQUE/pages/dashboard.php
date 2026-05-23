<?php
require_once __DIR__ . "/../traitements/requete.php";

$stats = getStatsDashboard();
?>

<h1 class="mt-4">Tableau de bord</h1>
<p class="text-muted mb-4">Vue d'ensemble du système de gestion académique</p>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body text-center">
                <h3><?= $stats['total_etudiants'] ?></h3>
                <p class="mb-0">Étudiants</p>
            </div>
            <div class="card-footer text-center">
                <a href="?page=etudiants" class="text-white">Voir la liste</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body text-center">
                <h3><?= $stats['total_classes'] ?></h3>
                <p class="mb-0">Classes</p>
            </div>
            <div class="card-footer text-center">
                <a href="?page=classes" class="text-white">Voir les classes</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body text-center">
                <h3><?= $stats['total_modules'] ?></h3>
                <p class="mb-0">Modules</p>
            </div>
            <div class="card-footer text-center">
                <a href="?page=modules" class="text-white">Voir les modules</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body text-center">
                <h3><?= $stats['admissions']['admis'] ?? 0 ?></h3>
                <p class="mb-0">Admis</p>
            </div>
            <div class="card-footer text-center">
                <a href="?page=etudiants" class="text-white">Détails</a>
            </div>
        </div>
    </div>
</div>

<div class="row">

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-light"><strong>Étudiants par niveau</strong></div>
            <div class="card-body">
                <table class="table table-bordered table-sm">
                    <thead class="table-secondary">
                        <tr>
                            <th>Niveau</th>
                            <th>Nombre d'étudiants</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['etudiants_par_niveau'] as $niveau) : ?>
                        <tr>
                            <td><?= htmlspecialchars($niveau['libelle']) ?></td>
                            <td><?= $niveau['total'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-light"><strong>Résultats des étudiants</strong></div>
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead class="table-secondary">
                        <tr>
                            <th>Statut</th>
                            <th>Condition</th>
                            <th>Nombre</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td><strong>Admis</strong></td>
                            <td>Moyenne ≥ 10</td>
                            <td><?= $stats['admissions']['admis'] ?? 0 ?></td>
                        </tr>
                        <tr class="table-warning">
                            <td><strong>Ajournés</strong></td>
                            <td>5 ≤ Moyenne &lt; 10</td>
                            <td><?= $stats['admissions']['ajournes'] ?? 0 ?></td>
                        </tr>
                        <tr class="table-danger">
                            <td><strong>Exclus</strong></td>
                            <td>Moyenne &lt; 5</td>
                            <td><?= $stats['admissions']['exclus'] ?? 0 ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Actions rapides</strong></div>
    <div class="card-body">
        <a href="?page=etudiants"   class="btn btn-outline-primary me-2 mb-2">Inscrire un étudiant</a>
        <a href="?page=evaluations" class="btn btn-outline-success me-2 mb-2">Saisir des notes</a>
        <a href="?page=modules"     class="btn btn-outline-warning me-2 mb-2">Ajouter un module</a>
        <a href="?page=bulletin"    class="btn btn-outline-danger  me-2 mb-2">Générer un bulletin</a>
    </div>
</div>
