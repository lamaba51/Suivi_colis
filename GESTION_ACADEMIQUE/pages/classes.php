<?php
require_once __DIR__ . "/../traitements/requete.php";

$niveaux          = getNiveaux();
$classes          = getClasses();
$structure        = classesParNiveau();
$niveauxVides     = niveauSansClasse();
?>

<h1 class="mt-4">Gestion des classes</h1>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Créer une classe</strong></div>
    <div class="card-body">
        <form method="POST" action="traitements/action.php">
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label">Nom de la classe</label>
                    <input type="text" name="libelle" class="form-control"
                           placeholder="Ex : GL" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Niveau</label>
                    <select name="id_niveau" class="form-select" required>
                        <option value="">-- Choisir un niveau --</option>
                        <?php foreach ($niveaux as $niv) : ?>
                        <option value="<?= $niv['id_niveau'] ?>">
                            <?= htmlspecialchars($niv['libelle']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" name="addClasse" class="btn btn-primary">
                        Créer la classe
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Structure académique (classes par niveau)</strong></div>
    <div class="card-body">
        <table class="table table-bordered table-sm">
            <thead class="table-secondary">
                <tr><th>Niveau</th><th>Classes</th></tr>
            </thead>
            <tbody>
                <?php foreach ($structure as $ligne) : ?>
                <tr>
                    <td><strong><?= htmlspecialchars($ligne['niveau']) ?></strong></td>
                    <td>
                        <?php if ($ligne['classes']) : ?>
                            <?= htmlspecialchars($ligne['classes']) ?>
                        <?php else : ?>
                            <em class="text-danger">Aucune classe</em>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Liste des classes (<?= count($classes) ?>)</strong></div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead class="table-secondary">
                <tr>
                    <th>#</th>
                    <th>Classe</th>
                    <th>Niveau</th>
                    <th>Effectif</th>
                    <th>Moyenne de classe</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($classes as $classe) :

                    $etudiants_classe = etudiantsParClasse($classe['id_classe']);
                    $moyenne_classe   = moyenneClasse($classe['id_classe']);
                    $nb               = count($etudiants_classe);
                ?>
                <tr>
                    <td><?= $classe['id_classe'] ?></td>
                    <td><strong><?= htmlspecialchars($classe['libelle']) ?></strong></td>
                    <td><?= htmlspecialchars($classe['niveau_libelle']) ?></td>
                    <td><?= $nb ?> étudiant<?= $nb > 1 ? 's' : '' ?></td>
                    <td>
                        <?php if ($moyenne_classe > 0) : ?>
                            <span class="badge bg-<?= $moyenne_classe >= 10 ? 'success' : 'warning text-dark' ?>">
                                <?= $moyenne_classe ?> / 20
                            </span>
                        <?php else : ?>
                            <span class="text-muted">Pas de notes</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="?page=etudiants&classe=<?= $classe['id_classe'] ?>"
                           class="btn btn-sm btn-info me-1">
                            Étudiants
                        </a>
                        <a href="?page=modules&classe=<?= $classe['id_classe'] ?>"
                           class="btn btn-sm btn-secondary me-1">
                            Modules
                        </a>
                        <a href="traitements/action.php?supprimerClasse=<?= $classe['id_classe'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Supprimer cette classe et tous ses étudiants ?')">
                            Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($niveauxVides)) : ?>
<div class="alert alert-warning">
    <strong>Attention !</strong> Les niveaux suivants n'ont aucune classe :
    <?php foreach ($niveauxVides as $niv) : ?>
        <span class="badge bg-warning text-dark"><?= htmlspecialchars($niv['libelle']) ?></span>
    <?php endforeach; ?>
</div>
<?php endif; ?>
