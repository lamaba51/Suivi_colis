<?php
require_once __DIR__ . "/../traitements/requete.php";

$etudiants = getEtudiants();

$matricule = $_GET['matricule'] ?? '';

$etudiant         = null;
$evaluations      = [];
$moyenne_generale = 0;
$statut           = ['', 'secondary'];

if ($matricule) {
    $etudiant         = getEtudiantByMatricule($matricule);
    $evaluations      = getEvaluationsEtudiant($matricule);
    $moyenne_generale = moyenneEtudiant($matricule);
    $statut           = statutEtudiant($matricule);
}
?>

<h1 class="mt-4">Bulletins de notes</h1>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Sélectionner un étudiant</strong></div>
    <div class="card-body">
        <form method="GET" class="row g-2">
            <input type="hidden" name="page" value="bulletin">
            <div class="col-md-7">
                <!-- onchange : soumet le formulaire dès qu'on change la sélection -->
                <select name="matricule" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Choisir un étudiant --</option>
                    <?php foreach ($etudiants as $etu) : ?>
                    <option value="<?= $etu['matricule'] ?>"
                            <?= ($matricule === $etu['matricule']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($etu['nom'] . ' ' . $etu['prenom']) ?>
                        — <?= htmlspecialchars($etu['classe_libelle']) ?>
                        (<?= $etu['matricule'] ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <?php if ($matricule) : ?>
                <!-- Bouton pour ouvrir le PDF dans un nouvel onglet -->
                <a href="traitements/generer_pdf.php?matricule=<?= urlencode($matricule) ?>"
                   target="_blank"
                   class="btn btn-danger w-100">
                    Générer le PDF
                </a>
                <?php else : ?>
                <button class="btn btn-secondary w-100" disabled>Sélectionnez un étudiant</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php if ($matricule && $etudiant) : ?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <strong>Bulletin de : <?= htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']) ?></strong>
    </div>
    <div class="card-body">

        <!-- Informations générales et résultat -->
        <div class="row mb-4">
            <div class="col-md-6">
                <table class="table table-sm table-bordered">
                    <tr><th>Matricule</th><td><?= htmlspecialchars($etudiant['matricule']) ?></td></tr>
                    <tr><th>Nom complet</th><td><?= htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']) ?></td></tr>
                    <tr><th>Classe</th><td><?= htmlspecialchars($etudiant['classe_libelle']) ?></td></tr>
                    <tr><th>Niveau</th><td><?= htmlspecialchars($etudiant['niveau_libelle']) ?></td></tr>
                </table>
            </div>
            <div class="col-md-6 text-center">
                <p class="mt-3 mb-1 text-muted">Moyenne générale (TP exclus)</p>
                <div class="display-5 fw-bold text-<?= $statut[1] ?>">
                    <?= number_format($moyenne_generale, 2) ?> / 20
                </div>
                <span class="badge bg-<?= $statut[1] ?> fs-6 mt-2"><?= $statut[0] ?></span>
            </div>
        </div>

        <!-- Détail des notes par module -->
        <?php if (!empty($evaluations)) :

            $modules_notes = [];
            foreach ($evaluations as $eval) {
                $code = $eval['code_module'];
                if (!isset($modules_notes[$code])) {
                    $modules_notes[$code] = [
                        'libelle'     => $eval['module_libelle'],
                        'coefficient' => $eval['coefficient'],
                        'notes'       => []
                    ];
                }

                $modules_notes[$code]['notes'][$eval['type_evaluation']] = $eval['note'];
            }
        ?>
        <h5 class="mt-3 mb-3">Détail des notes par module</h5>
        <table class="table table-bordered table-hover">
            <thead class="table-secondary">
                <tr>
                    <th>Module</th>
                    <th class="text-center">Coeff.</th>
                    <th class="text-center">Devoir</th>
                    <th class="text-center">Examen</th>
                    <th class="text-center">TP (exclu)</th>
                    <th class="text-center">Moy. module</th>
                    <th class="text-center">Résultat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($modules_notes as $code => $mod) :
                    $nd = $mod['notes']['DEVOIR'] ?? null;
                    $ne = $mod['notes']['EXAMEN'] ?? null;
                    $nt = $mod['notes']['TP']     ?? null;

                    $valeurs = array_filter([$nd, $ne], fn($v) => $v !== null);
                    $moy_mod = count($valeurs) > 0 ? array_sum($valeurs) / count($valeurs) : null;
                ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($mod['libelle']) ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($code) ?></small>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-warning text-dark"><?= $mod['coefficient'] ?></span>
                    </td>
                    <td class="text-center"><?= $nd !== null ? number_format($nd, 2) : '—' ?></td>
                    <td class="text-center"><?= $ne !== null ? number_format($ne, 2) : '—' ?></td>
                    <td class="text-center text-muted"><?= $nt !== null ? number_format($nt, 2) : '—' ?></td>
                    <td class="text-center">
                        <?php if ($moy_mod !== null) : ?>
                            <span class="badge bg-<?= $moy_mod >= 10 ? 'success' : 'danger' ?>">
                                <?= number_format($moy_mod, 2) ?>
                            </span>
                        <?php else : ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if ($moy_mod !== null) : ?>
                            <?= $moy_mod >= 10
                                ? '<span class="badge bg-success">Validé</span>'
                                : '<span class="badge bg-danger">Non validé</span>' ?>
                        <?php else : ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php else : ?>
        <div class="alert alert-warning">
            Aucune note enregistrée pour cet étudiant.
        </div>
        <?php endif; ?>

    </div>
</div>

<?php elseif ($matricule && !$etudiant) : ?>
<div class="alert alert-danger">Étudiant introuvable.</div>

<?php else : ?>
<div class="alert alert-info">
    <strong>Comment utiliser cette page :</strong><br>
    Sélectionnez un étudiant pour voir son bulletin.
    Cliquez sur "Générer le PDF" pour télécharger son bulletin au format PDF.
    <br><em>Note : les TP ne sont pas pris en compte dans le calcul des moyennes.</em>
</div>
<?php endif; ?>
