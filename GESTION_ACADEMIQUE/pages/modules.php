<?php
require_once __DIR__ . "/../traitements/requete.php";

$modules          = getModules();
$modulesDetailles = getModulesAvecClasses();
$classes          = getClasses();
?>

<h1 class="mt-4">Gestion des modules</h1>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Créer un module</strong></div>
    <div class="card-body">
        <form method="POST" action="traitements/action.php">
            <div class="row g-2">
                <div class="col-md-2">
                    <label class="form-label">Code</label>
                    <input type="text" name="code_module" class="form-control" placeholder="Ex: INF301" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Libellé</label>
                    <input type="text" name="libelle" class="form-control" placeholder="Ex: Génie Logiciel" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Coefficient</label>
                    <input type="number" name="coefficient" class="form-control" min="1" max="10" value="2" required>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" name="addModule" class="btn btn-primary w-100">Ajouter le module</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Affecter un module à une classe</strong></div>
    <div class="card-body">
        <form method="POST" action="traitements/action.php">
            <div class="row g-2">
                <div class="col-md-5">
                    <label class="form-label">Classe</label>
                    <select name="id_classe" class="form-select" required>
                        <option value="">-- Choisir une classe --</option>
                        <?php foreach ($classes as $classe) : ?>
                        <option value="<?= $classe['id_classe'] ?>">
                            <?= htmlspecialchars($classe['libelle']) ?> — <?= htmlspecialchars($classe['niveau_libelle']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Module</label>
                    <select name="code_module" class="form-select" required>
                        <option value="">-- Choisir un module --</option>
                        <?php foreach ($modules as $module) : ?>
                        <option value="<?= $module['code_module'] ?>">
                            <?= htmlspecialchars($module['libelle']) ?> (<?= $module['code_module'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" name="addModuleClasse" class="btn btn-success w-100">Affecter</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Liste des modules (<?= count($modulesDetailles) ?>)</strong></div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead class="table-secondary">
                <tr>
                    <th>Code</th>
                    <th>Module</th>
                    <th>Coefficient</th>
                    <th>Classes associées</th>
                    <th>Moyenne</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($modulesDetailles as $module) : ?>
                <tr>
                    <td><?= htmlspecialchars($module['code_module']) ?></td>
                    <td><strong><?= htmlspecialchars($module['libelle']) ?></strong></td>
                    <td class="text-center">
                        <span class="badge bg-warning text-dark"><?= $module['coefficient'] ?></span>
                    </td>
                    <td>
                        <?php if ($module['classes_associees']) : ?>
                            <?= htmlspecialchars($module['classes_associees']) ?>
                        <?php else : ?>
                            <em class="text-danger">Aucune classe</em>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if ($module['moyenne_module'] !== null) : ?>
                            <span class="badge bg-<?= $module['moyenne_module'] >= 10 ? 'success' : 'warning text-dark' ?>">
                                <?= number_format($module['moyenne_module'], 2) ?> / 20
                            </span>
                        <?php else : ?>
                            <span class="text-muted">Pas de notes</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="?page=evaluations" class="btn btn-sm btn-info me-1">Notes</a>
                        <a href="traitements/action.php?supprimerModule=<?= urlencode($module['code_module']) ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Supprimer ce module ?')">
                            Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
