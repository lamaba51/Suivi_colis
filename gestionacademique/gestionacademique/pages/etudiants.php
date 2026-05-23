<?php 
// Inclusion du traitement
include_once 'traitements/action.php';

// 1. Logique pour le matricule du FORMULAIRE (celui qui sera utilisé pour le prochain inscrit)


if($id_cl) {
    // On récupère les infos de la classe (nécessaire pour le préfixe et le code)
    $info_cl = getClasseById($id_cl); 
    if($info_cl) {
        $prefixe = strtoupper(substr($info_cl['niveau_nom'], 0, 3)); 
        $classe_code = strtoupper(substr($info_cl['nom'], 0, 2));   
        $prochain_id = getNextIdEtudiant(); 
        $matricule_genere_form = $prefixe . "-" . $classe_code . "-" . str_pad($prochain_id, 3, "0", STR_PAD_LEFT);
    }
}
?>

<div class="container-fluid mt-3">
    <div class="row">
        <div class="col-md-4">
            <div class="card border-primary mb-3 shadow-sm">
                <div class="card-header bg-primary text-white"><b>INSCRIPTION</b></div>
                <div class="card-body">
                    <form method="POST" action="http://localhost/phpe/gestionacademique/traitements/action.php">
                        <input type="hidden" name="faire" value="ajouter">
                        
                        <label class="small fw-bold text-primary">Matricule à générer :</label>
                        <input type="text" name="mat" class="form-control mb-2 bg-light fw-bold text-primary" 
                               value="<?= $matricule_genere_form ?>" readonly>
                        
                        <input type="text" name="pre" class="form-control mb-2" placeholder="Prénom" required>
                        <input type="text" name="nom" class="form-control mb-2" placeholder="Nom" required>
                        
                        <input type="hidden" name="cl_id" value="<?= $id_cl ?>">
                        
                        <button type="submit" name="btn_etu" class="btn btn-primary w-100 fw-bold" <?= !$id_cl ? 'disabled' : '' ?>>
                            VALIDER L'INSCRIPTION
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-info shadow-sm">
                <div class="card-header bg-info text-white small"><b>MAJORS PAR NIVEAU</b></div>
                <ul class="list-group list-group-flush small">
                    <?php foreach($liste_niveaux as $n): $mN = majorNiv($n['id_niveau']); ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= $n['nom'] ?> : <b><?= $mN ? $mN['prenom'].' ('.round($mN['moyenne'],2).')' : '---' ?></b>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-3 bg-light border-dark shadow-sm">
                <div class="card-body py-2">
                    <form method="GET" action="index.php" class="row g-2 align-items-center">
                        <input type="hidden" name="page" value="etudiants">
                        <div class="col-auto"><span class="fw-bold">Classe :</span></div>
                        <div class="col-auto">
                            <select name="id_cl" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value=""> Sélectionner </option>
                                <?php foreach($liste_classe as $c): ?>
                                    <option value="<?= $c['id_classe'] ?>" <?= $id_cl == $c['id_classe'] ? 'selected' : '' ?>><?= $c['nom'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                </div>
            </div>

            <?php if($id_cl): ?>
                <div class="mb-3">
                    <a href="http://localhost/phpe/gestionacademique/index.php?page=etudiants&id_cl=<?= $id_cl ?>" class="btn btn-sm <?= !$filtre_superieur ? 'btn-secondary' : 'btn-outline-secondary' ?>">Tous</a>
                    <a href="http://localhost/phpe/gestionacademique/index.php?page=etudiants&id_cl=<?= $id_cl ?>&view=top" class="btn btn-sm <?= $filtre_superieur ? 'btn-success' : 'btn-outline-success' ?>">
                        <i class="fas fa-filter"></i> Au-dessus de la moyenne 
                    </a>
                </div>

                <div class="card shadow-sm border-dark">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center small">
                        <b>LISTE DES ÉTUDIANTS</b>
                        <span class="badge bg-light text-dark">Moyenne Classe : <?= $moy_cl ?></span>
                    </div>
                    <div class="card-body p-0 text-center">
                        <table class="table table-hover table-striped mb-0 align-middle">
                            <thead class="table-secondary small text-uppercase">
                                <tr>
                                    <th>Matricule</th> 
                                    <th class="text-start">Nom Complet</th>
                                    <th>Moyenne</th>
                                    <th>Documents</th> <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <?php 
                                foreach ($liste_etu as $e): 
                                    $me = moyEtu($e['id_etudiant']);
                                    if($filtre_superieur && $me <= $moy_cl) continue;

                                    // --- GÉNÉRATION DU MATRICULE DYNAMIQUE POUR L'AFFICHAGE ---
                                    $pref = strtoupper(substr($info_cl['niveau_nom'], 0, 3));
                                    $cl_cod = strtoupper(substr($info_cl['nom'], 0, 2));
                                    $mat_affichage = $pref . "-" . $cl_cod . "-" . str_pad($e['id_etudiant'], 3, "0", STR_PAD_LEFT);
                                ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-light text-dark border border-dark fw-bold" style="font-size: 0.85rem;">
                                            <?= $mat_affichage ?>
                                        </span>
                                    </td>
                                    
                                    <td class="text-start">
                                        <?= strtoupper($e['nom']) ?> <?= $e['prenom'] ?>
                                        <?php if($me > $moy_cl && $me > 0): ?>
                                            <span class="badge bg-success" style="font-size:0.5rem">TOP</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td class="fw-bold text-primary"><?= $me ?></td>

                                    <td>
                                               <a href="http://localhost/phpe/gestionacademique/pages/bulletin.php?id_etu=<?= $e['id_etudiant'] ?>" 
                                                target="_blank" 
                                                class="btn btn-outline-info btn-sm py-0 px-2">
                                               <i class="fas fa-file-pdf"></i> Bulletin
                                                </a>
                                    </td>

                                    <td>
                                        <form action="http://localhost/phpe/gestionacademique/traitements/action.php" method="POST" onsubmit="return confirm('Supprimer cet étudiant ?')">
                                            <input type="hidden" name="id_etu_sup" value="<?= $e['id_etudiant'] ?>">
                                            <input type="hidden" name="id_cl_retour" value="<?= $id_cl ?>">
                                            <button type="submit" name="btn_suppr_etu" class="btn btn-danger btn-sm py-0 px-2" style="font-size:0.7rem">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>