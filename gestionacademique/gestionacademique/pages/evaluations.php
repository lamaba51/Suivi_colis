<?php require_once 'traitements/action.php'; ?>

<div class="container mt-4">

    <div class="row mb-4 <?= !$id_cl_filtre ? 'justify-content-center mt-5' : '' ?>">
        <div class="<?= !$id_cl_filtre ? 'col-md-6 text-center' : 'col-12' ?>">
            <div class="card bg-dark text-white shadow-sm">
                <div class="card-body d-flex <?= !$id_cl_filtre ? 'flex-column' : 'justify-content-between' ?> align-items-center py-2">
                    <h5 class="mb-<?= !$id_cl_filtre ? '3' : '0' ?>">GESTION DES ÉVALUATIONS</h5>
                    <form method="GET" action="http://localhost/phpe/gestionacademique/index.php" class="d-flex align-items-center">
                        <input type="hidden" name="page" value="evaluations">
                        <select name="id_cl" class="form-select" onchange="this.form.submit()" style="min-width: 250px;">
                            <option value="">-- Sélectionner une classe --</option>
                            <?php foreach($toutes_classes as $c): ?>
                                <option value="<?= $c['id_classe'] ?>" <?= $id_cl_filtre == $c['id_classe'] ? 'selected' : '' ?>><?= $c['nom'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if ($id_cl_filtre): 
        // Calcul des stats pour l'affichage
        $moy_cl = calculerMoyenneClasse($id_cl_filtre);
        $nb_sup = 0;
        foreach($etudiants as $e) { if(moyEtu($e['id_etudiant']) >= 10) $nb_sup++; }
    ?>
    
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="alert alert-info py-2 mb-0 small shadow-sm">
                <strong>Moyenne Générale :</strong> <?= $moy_cl ?> / 20
            </div>
        </div>
        <div class="col-md-6">
            <div class="alert alert-success py-2 mb-0 small shadow-sm">
                <strong>Étudiants admis (Moy >= 10) :</strong> <?= $nb_sup ?> / <?= count($etudiants) ?>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-3 border-info shadow-sm">
                <div class="card-header bg-info text-white fw-bold small">CONFIG. MODULE</div>
                <div class="card-body p-2">
                    <form action="traitements/action.php" method="POST">
                        <input type="hidden" name="id_classe_liaison" value="<?= $id_cl_filtre ?>">
                        <input type="text" name="nom_nouveau_module" class="form-control form-control-sm mb-2" placeholder="Nom nouveau module">
                        <select name="id_module_existant" class="form-select form-select-sm mb-2">
                            <option value="">-- Ou choisir existant --</option>
                            <?php foreach(getModules() as $m): ?>
                                <option value="<?= $m['id_module'] ?>"><?= $m['nom'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="btn_lier_module" class="btn btn-primary btn-sm w-100 fw-bold">AJOUTER / LIER</button>
                    </form>
                </div>
            </div>

            <div class="card border-success shadow-sm">
                <div class="card-header bg-success text-white fw-bold small">SAISIE DES NOTES</div>
                <div class="card-body p-2">
                    <form action="http://localhost/phpe/gestionacademique/traitements/action.php" method="POST">
                        <input type="hidden" name="id_cl_retour" value="<?= $id_cl_filtre ?>">
                        <input type="hidden" name="action_eval" value="<?= $is_edit ? 'modifier' : 'ajouter' ?>">
                        
                        <select name="id_etudiant" class="form-select form-select-sm mb-2" required>
                            <option value="">-- Élève --</option>
                            <?php foreach($etudiants as $e): ?>
                                <option value="<?= $e['id_etudiant'] ?>" <?= ($edit_e == $e['id_etudiant']) ? 'selected' : '' ?>><?= $e['nom'] ?> <?= $e['prenom'] ?></option>
                            <?php endforeach; ?>
                        </select>

                        <select name="id_module" class="form-select form-select-sm mb-2" required>
                            <option value="">-- Module --</option>
                            <?php foreach($tous_modules as $m): ?>
                                <option value="<?= $m['id_module'] ?>" <?= ($edit_m == $m['id_module']) ? 'selected' : '' ?>><?= $m['nom'] ?></option>
                            <?php endforeach; ?>
                        </select>

                        <div class="row g-1 mb-2">
                            <div class="col-6"><input type="number" step="0.25" name="note" class="form-control form-control-sm" placeholder="Note" value="<?= $edit_v ?>" required></div>
                            <div class="col-6">
                                <select name="type_evaluation" class="form-select form-select-sm">
                                    <option value="Devoir" <?= ($edit_t == 'Devoir') ? 'selected' : '' ?>>Devoir</option>
                                    <option value="Examen" <?= ($edit_t == 'Examen') ? 'selected' : '' ?>>Examen</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" name="btn_eval" class="btn btn-dark btn-sm w-100 fw-bold">ENREGISTRER</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-dark">
                <div class="card-header bg-light fw-bold small">HISTORIQUE DES ÉVALUATIONS</div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-dark small">
                            <tr>
                                <th class="ps-2">Étudiant</th>
                                <th>Module</th>
                                <th class="text-center">Note</th>
                                <th class="text-end pe-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php foreach($historique as $n): ?>
                            <tr>
                                <td class="ps-2"><strong><?= strtoupper($n['etu_nom']) ?></strong> <?= $n['prenom'] ?></td>
                                <td><?= $n['mod_nom'] ?> <span class="badge bg-secondary" style="font-size:0.65rem"><?= $n['type_evaluation'] ?></span></td>
                                <td class="text-center fw-bold text-<?= $n['note'] >= 10 ? 'success' : 'danger' ?>"><?= $n['note'] ?></td>
                                <td class="text-end pe-2">
                                    <a href="index.php?page=evaluations&id_cl=<?= $id_cl_filtre ?>&edit_e=<?= $n['id_etudiant'] ?>&edit_m=<?= $n['id_module'] ?>&edit_t=<?= $n['type_evaluation'] ?>&edit_v=<?= $n['note'] ?>" class="btn btn-link btn-sm text-warning p-0 me-2 border-0">Mod.</a>
                                    <form action="traitements/action.php" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                                        <input type="hidden" name="id_etudiant" value="<?= $n['id_etudiant'] ?>">
                                        <input type="hidden" name="id_module" value="<?= $n['id_module'] ?>">
                                        <input type="hidden" name="type_evaluation" value="<?= $n['type_evaluation'] ?>">
                                        <input type="hidden" name="id_cl_retour" value="<?= $id_cl_filtre ?>">
                                        <input type="hidden" name="action_eval" value="supprimer">
                                        <button type="submit" name="btn_eval" class="btn btn-link btn-sm text-danger p-0 border-0">Suppr.</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>