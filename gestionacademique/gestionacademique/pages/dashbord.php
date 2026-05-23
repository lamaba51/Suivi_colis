<?php 
// Initialisation des données pour le Dashboard
include_once 'traitements/action.php' 
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Vue d'ensemble et Statistiques</li>
    </ol>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4 shadow border-0">
                <div class="card-body">
                    <div class="small text-white-50">Total Classes</div>
                    <div class="display-6 fw-bold"><?= $stats['nb_classes'] ?></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4 shadow border-0">
                <div class="card-body">
                    <div class="small text-white-50">Total Étudiants</div>
                    <div class="display-6 fw-bold"><?= $stats['nb_etudiants'] ?></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4 shadow border-0">
                <div class="card-body">
                    <div class="small text-white-50">Total Modules</div>
                    <div class="display-6 fw-bold"><?= $stats['nb_modules'] ?></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4 shadow border-0">
                <div class="card-body">
                    <div class="small text-white-50">Étudiants Admis</div>
                    <div class="display-6 fw-bold"><?= $stats['nb_admis'] ?></div>
                </div>
            </div>
        </div>
    </div>

    <h3 class="mb-4 mt-2 text-secondary"><i class="fas fa-layer-group me-2"></i>Répartition par Niveau</h3>

    <?php foreach($niveaux as $niv): ?>
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-bold">
                NIVEAU : <?= strtoupper($niv['nom']) ?>
            </div>
            <div class="card-body bg-light">
                <div class="row">
                    <?php 
                    $classes = getClassesEtEffectifsParNiveau($niv['id_niveau']); 
                    if(empty($classes)):
                    ?>
                        <div class="col-12 text-muted italic">Aucune classe pour ce niveau.</div>
                    <?php else: ?>
                        <?php foreach($classes as $cl): ?>
                            <div class="col-xl-3 col-md-6 mb-3">
                                <div class="card h-100 border-start border-4 border-primary shadow-sm">
                                    <div class="card-body py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="text-xs fw-bold text-primary text-uppercase mb-1" style="font-size: 0.75rem;">
                                                    <?= $cl['nom_classe'] ?>
                                                </div>
                                                <div class="h4 mb-0 fw-bold"><?= $cl['nb_etudiants'] ?></div>
                                                <div class="small text-muted">Étudiants</div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-users fa-2x text-gray-200" style="color: #e9ecef;"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer py-1 bg-white border-0">
                                        <a href="http://localhost/phpe/gestionacademique/index.php?page=etudiants&id_cl=<?= $cl['id_classe'] ?>" class="text-decoration-none small">Voir la liste →</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-secondary text-white">
            <i class="fas fa-table me-1"></i> Résultats par Étudiant
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr class="table-light">
                        <th>Étudiant</th>
                        <th class="text-center">Moyenne</th>
                        <th class="text-center">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $etudiantsStatus = getStatutsEtudiants();
                    foreach($etudiantsStatus as $etu): 
                    ?>
                    <tr>
                        <td class="ps-3"><?= $etu['prenom'] ?> <?= $etu['nom'] ?></td>
                        <td class="text-center fw-bold"><?= round($etu['moyenne'], 2) ?></td>
                        <td class="text-center">
                            <span class="badge bg-<?= $etu['color'] ?> px-3"><?= $etu['statut'] ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>