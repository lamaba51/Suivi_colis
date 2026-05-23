<?php include_once 'traitements/action.php' ?>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card mb-4 border-primary shadow-sm">
            <div class="card-header bg-primary text-white">
                <b><?= $utilisateur_a_modifier ? "MODIFIER LE NIVEAU" : "NOUVEAU NIVEAU" ?></b>
            </div>
            <div class="card-body">
                <form method="POST" action="traitements/action.php">
                    <input type="hidden" name="a_faire" value="<?= $utilisateur_a_modifier ? "modifier" : "ajouter" ?>">
                    <?php if($utilisateur_a_modifier): ?>
                        <input type="hidden" name="id" value="<?= $utilisateur_a_modifier['id_niveau'] ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Nom du niveau</label>
                        <input type="text" name="nom" class="form-control" 
                               value="<?= $utilisateur_a_modifier['nom'] ?? '' ?>" 
                               placeholder="Ex: Licence 1" required>
                    </div>
                    <button type="submit" name="ajoutUser" class="btn btn-success w-100 fw-bold text-uppercase">
                        <?= $utilisateur_a_modifier ? "Valider la modification" : "Enregistrer" ?>
                    </button>
                    <?php if($utilisateur_a_modifier): ?>
                        <a href="http://localhost/phpe/gestionacademique/index.php?page=classeniveau" class="btn btn-sm btn-link w-100 text-secondary mt-2 text-decoration-none">Annuler la modification</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="card border-success shadow-sm">
            <div class="card-header bg-success text-white">
                <b><?= $classe_a_modifier ? "MODIFIER LA CLASSE" : "NOUVELLE CLASSE" ?></b>
            </div>
            <div class="card-body">
                <form method="POST" action="http://localhost/phpe/gestionacademique/traitements/action.php">
                    <input type="hidden" name="action_classe" value="<?= $classe_a_modifier ? "modifier" : "ajouter" ?>">
                    <?php if($classe_a_modifier): ?>
                        <input type="hidden" name="id" value="<?= $classe_a_modifier['id_classe'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Nom de la classe</label>
                        <input type="text" name="classe_nom" class="form-control" 
                               value="<?= $classe_a_modifier['nom'] ?? '' ?>" 
                               placeholder="Ex: IAGE" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rattacher au Niveau</label>
                        <select name="niveau_id" class="form-select">
                            <?php foreach($liste_niveaux as $n): ?>
                                <option value="<?= $n['id_niveau'] ?>" 
                                    <?= ($classe_a_modifier && $classe_a_modifier['id_niveau'] == $n['id_niveau']) ? 'selected' : '' ?>>
                                    <?= $n['nom'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" name="btn_classe" class="btn btn-primary w-100 fw-bold text-uppercase">
                        <?= $classe_a_modifier ? "Mettre à jour" : "Ajouter la classe" ?>
                    </button>
                    <?php if($classe_a_modifier): ?>
                        <a href="http://localhost/phpe/gestionacademique/index.php?page=classeniveau" class="btn btn-sm btn-link w-100 text-secondary mt-2 text-decoration-none">Annuler</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm border-dark">
            <div class="card-header bg-dark text-white text-center">
                <b>RÉCAPITULATIF : NIVEAUX ET CLASSES</b>
            </div>
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-secondary text-center">
                    <tr>
                        <th style="width: 25%;">NIVEAU</th>
                        <th>CLASSES RATTACHÉES</th>
                        <th style="width: 35%;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($liste_niveaux as $niv): ?>
                    <tr>
                        <td class="fw-bold text-uppercase px-3"><?= htmlspecialchars($niv['nom']) ?></td>
                        <td>
                            <?php 
                            $mes_classes = getClassesParNiveau($niv['id_niveau']); 
                            if (empty($mes_classes)): 
                            ?>
                                <span class="text-danger small italic p-2">Aucune classe rattachée.</span>
                            <?php else: ?>
                                <div class="dropdown p-1">
                                    <button class="btn btn-sm btn-outline-info dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                                        Voir les classes (<?= count($mes_classes) ?>)
                                    </button>
                                    <ul class="dropdown-menu shadow w-100">
                                        <?php foreach($mes_classes as $cl): ?>
                                            <li class="d-flex justify-content-between align-items-center border-bottom py-2 px-3">
                                                <span><?= htmlspecialchars($cl['nom']) ?></span>
                                                <div class="btn-group">
                                                    <a href="http://localhost/phpe/gestionacademique/index.php?page=classeniveau&idClasseModif=<?= $cl['id_classe'] ?>" 
                                                       class="btn btn-sm btn-outline-warning py-0">Modifier</a>
                                                    
                                                    <a href="http://localhost/phpe/gestionacademique/traitements/action.php?idClasseSup=<?= $cl['id_classe'] ?>" 
                                                       class="btn btn-sm btn-outline-danger py-0" 
                                                       onclick="return confirm('Supprimer cette classe ?')">Supprimer</a>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="http://localhost/phpe/gestionacademique/index.php?page=classeniveau&idUserModif=<?= $niv['id_niveau'] ?>" 
                                   class="btn btn-sm btn-warning fw-bold">Modifier</a>
                                
                                <a href="http://localhost/phpe/gestionacademique/traitements/action.php?idUserSup=<?= $niv['id_niveau'] ?>" 
                                   class="btn btn-sm btn-danger fw-bold" 
                                   onclick="return confirm('Voulez-vous vraiment supprimer ce niveau ?')">Supprimer</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger mt-3 py-2 small fw-bold text-center">
                Erreur : <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>
    </div>
</div>