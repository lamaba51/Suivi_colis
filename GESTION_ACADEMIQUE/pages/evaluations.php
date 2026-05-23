<?php
require_once __DIR__ . "/../traitements/requete.php";

$evaluations = getEvaluations();
$etudiants   = getEtudiants();
$modules     = getModules();

$filtre = $_GET['matricule'] ?? '';
if ($filtre) {
    $evaluations = array_filter($evaluations, function($e) use ($filtre) {
        return $e['matricule'] === $filtre;
    });
}
?>

<h1 class="mt-4">Évaluations</h1>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Saisir une note</strong></div>
    <div class="card-body">
        <form method="POST" action="traitements/action.php">
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label">Étudiant</label>
                    <select name="matricule" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($etudiants as $etu) : ?>
                        <option value="<?= $etu['matricule'] ?>"
                                <?= ($filtre === $etu['matricule']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($etu['nom'] . ' ' . $etu['prenom']) ?>
                            (<?= $etu['matricule'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Module</label>
                    <select name="code_module" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($modules as $mod) : ?>
                        <option value="<?= $mod['code_module'] ?>">
                            <?= htmlspecialchars($mod['libelle']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Type</label>
                    <select name="type_evaluation" class="form-select" required>
                        <option value="DEVOIR">Devoir</option>
                        <option value="EXAMEN">Examen</option>
                        <option value="TP">TP</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Note (0–20)</label>
                    <input type="number" name="note" class="form-control"
                           min="0" max="20" step="0.25" required
                           placeholder="Ex: 14.50">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" name="addEvaluation" class="btn btn-primary w-100">
                        Enregistrer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if ($filtre) : ?>
<!-- Bandeau d'info quand on filtre par étudiant -->
<div class="alert alert-info d-flex justify-content-between align-items-center">
    <span>Notes filtrées pour : <strong><?= htmlspecialchars($filtre) ?></strong></span>
    <a href="?page=evaluations" class="btn btn-sm btn-outline-secondary">Voir toutes</a>
</div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header bg-light">
        <strong>Liste des évaluations (<?= count($evaluations) ?>)</strong>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead class="table-secondary">
                <tr>
                    <th>Date</th>
                    <th>Étudiant</th>
                    <th>Module</th>
                    <th>Type</th>
                    <th>Note</th>
                    <th>Résultat</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($evaluations as $eval) :
                    $note = (float)$eval['note'];
                    if     ($note >= 16) $couleur = 'success';
                    elseif ($note >= 12) $couleur = 'info';
                    elseif ($note >= 10) $couleur = 'primary';
                    elseif ($note >= 5)  $couleur = 'warning';
                    else                 $couleur = 'danger';
                ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($eval['date_evaluation'])) ?></td>
                    <td>
                        <?= htmlspecialchars($eval['nom'] . ' ' . $eval['prenom']) ?><br>
                        <small class="text-muted"><?= $eval['matricule'] ?></small>
                    </td>
                    <td><?= htmlspecialchars($eval['module_libelle']) ?></td>
                    <td><?= $eval['type_evaluation'] ?></td>
                    <td>
                        <span class="badge bg-<?= $couleur ?>">
                            <?= number_format($note, 2) ?> / 20
                        </span>
                    </td>
                    <td>
                        <?= $note >= 10
                            ? '<span class="badge bg-success">Validé</span>'
                            : '<span class="badge bg-danger">Insuffisant</span>' ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-1"
                                data-bs-toggle="modal"
                                data-bs-target="#modifierModal"
                                data-matricule="<?= htmlspecialchars($eval['matricule']) ?>"
                                data-module="<?= htmlspecialchars($eval['code_module']) ?>"
                                data-type="<?= htmlspecialchars($eval['type_evaluation']) ?>"
                                data-note="<?= $note ?>"
                                data-etudiant="<?= htmlspecialchars($eval['nom'] . ' ' . $eval['prenom']) ?>"
                                data-modlib="<?= htmlspecialchars($eval['module_libelle']) ?>">
                            Modifier
                        </button>

                        <a href="traitements/action.php?supprimerEvaluation=<?= urlencode($eval['matricule'] . '|' . $eval['code_module'] . '|' . $eval['type_evaluation']) ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Supprimer cette note ?')">
                            Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modifierModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="traitements/action.php" class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Modifier la note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <!-- Champs cachés : identifient quelle note on modifie -->
                <input type="hidden" name="matricule"       id="m_matricule">
                <input type="hidden" name="code_module"     id="m_module">
                <input type="hidden" name="type_evaluation" id="m_type">

                <div class="mb-3">
                    <label class="form-label">Étudiant</label>
                    <input type="text" id="m_etudiant" class="form-control" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Module</label>
                    <input type="text" id="m_modlib" class="form-control" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Type d'évaluation</label>
                    <input type="text" id="m_typeaff" class="form-control" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nouvelle note (0–20)</label>
                    <input type="number" name="note" id="m_note" class="form-control"
                           min="0" max="20" step="0.25" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" name="modifyEvaluation" class="btn btn-primary">Enregistrer</button>
            </div>

        </form>
    </div>
</div>

<script>
document.getElementById('modifierModal').addEventListener('show.bs.modal', function (event) {
    var btn = event.relatedTarget;

    document.getElementById('m_matricule').value = btn.dataset.matricule;
    document.getElementById('m_module').value    = btn.dataset.module;
    document.getElementById('m_type').value      = btn.dataset.type;
    document.getElementById('m_note').value      = btn.dataset.note;
    document.getElementById('m_etudiant').value  = btn.dataset.etudiant;
    document.getElementById('m_modlib').value    = btn.dataset.modlib;
    document.getElementById('m_typeaff').value   = btn.dataset.type;
});
</script>
