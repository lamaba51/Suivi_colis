<?php
require_once __DIR__ . "/../traitements/requete.php";

$classes   = getClasses();
$etudiants = getEtudiants();

$filtre_classe = isset($_GET['classe']) ? (int)$_GET['classe'] : null;
if ($filtre_classe) {
    $etudiants = array_filter($etudiants, function($e) use ($filtre_classe) {
        return $e['id_classe'] == $filtre_classe;
    });
}

// Prégénérer les matricules pour chaque classe (utilisé par le JavaScript)
$matricules = [];
foreach ($classes as $classe) {
    $matricules[$classe['id_classe']] = genererMatricule($classe['id_classe']);
}
?>

<h1 class="mt-4">Gestion des étudiants</h1>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Inscrire un étudiant</strong></div>
    <div class="card-body">
        <form method="POST" action="traitements/action.php">
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label">Classe</label>
                    <select name="id_classe" class="form-select" id="selectClasse" required onchange="remplirMatricule()">
                        <option value="">-- Choisir --</option>
                        <?php foreach ($classes as $classe) : ?>
                        <option value="<?= $classe['id_classe'] ?>">
                            <?= htmlspecialchars($classe['libelle']) ?>
                            — <?= htmlspecialchars($classe['niveau_libelle']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Matricule</label>
                    <input type="text" name="matricule" id="champMatricule" class="form-control bg-light"
                           placeholder="Choisir une classe" readonly required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date de naissance</label>
                    <input type="date" name="date_naissance" class="form-control">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" name="addEtudiant" class="btn btn-primary w-100">Inscrire</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tableau des matricules générés par classe, lu par le JavaScript -->
<script>
var matricules = <?= json_encode($matricules) ?>;

function remplirMatricule() {
    var select = document.getElementById('selectClasse');
    var champ  = document.getElementById('champMatricule');
    var id     = select.value;

    if (id && matricules[id]) {
        champ.value = matricules[id];
    } else {
        champ.value = '';
        champ.placeholder = 'Choisir une classe';
    }
}
</script>

<?php if ($filtre_classe) :
    $classe_info = getClasseById($filtre_classe);
    $meilleur    = meilleurEtudiantClasse($filtre_classe);
    $sup_moy     = etudiantsSupMoyenneClasse($filtre_classe);
?>
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                Meilleur étudiant — <?= htmlspecialchars($classe_info['libelle'] ?? '') ?>
            </div>
            <div class="card-body">
                <?php if ($meilleur) : ?>
                    <p class="mb-1">
                        <strong><?= htmlspecialchars($meilleur['nom'] . ' ' . $meilleur['prenom']) ?></strong>
                        (<?= $meilleur['matricule'] ?>)
                    </p>
                    <p class="mb-0">Moyenne : <strong class="text-success"><?= $meilleur['moyenne'] ?> / 20</strong></p>
                <?php else : ?>
                    <p class="text-muted mb-0">Aucune note disponible pour cette classe.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                Étudiants au-dessus de la moyenne de la classe
            </div>
            <div class="card-body">
                <?php if (!empty($sup_moy)) : ?>
                    <ul class="mb-0">
                        <?php foreach ($sup_moy as $s) : ?>
                        <li>
                            <?= htmlspecialchars($s['nom'] . ' ' . $s['prenom']) ?>
                            — <strong><?= $s['moyenne'] ?></strong>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else : ?>
                    <p class="text-muted mb-0">Aucun résultat disponible.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="etudiants">
            <div class="col-auto">
                <label class="col-form-label">Filtrer par classe :</label>
            </div>
            <div class="col-md-4">
                <select name="classe" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Toutes les classes</option>
                    <?php foreach ($classes as $c) : ?>
                    <option value="<?= $c['id_classe'] ?>" <?= ($filtre_classe == $c['id_classe']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['libelle']) ?> — <?= htmlspecialchars($c['niveau_libelle']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($filtre_classe) : ?>
            <div class="col-auto">
                <a href="?page=etudiants" class="btn btn-sm btn-outline-secondary">Voir tous</a>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-light">
        <strong>Liste des étudiants (<?= count($etudiants) ?>)</strong>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead class="table-secondary">
                <tr>
                    <th>Matricule</th>
                    <th>Nom et Prénom</th>
                    <th>Date de naissance</th>
                    <th>Classe</th>
                    <th>Moyenne</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($etudiants as $etu) :
                    $moyenne = moyenneEtudiant($etu['matricule']);
                    $statut  = statutEtudiant($etu['matricule']);
                ?>
                <tr>
                    <td><?= htmlspecialchars($etu['matricule']) ?></td>
                    <td><?= htmlspecialchars($etu['nom'] . ' ' . $etu['prenom']) ?></td>
                    <td>
                        <?php if ($etu['date_naissance']) {
                            echo date('d/m/Y', strtotime($etu['date_naissance']));
                        } else {
                            echo '—';
                        } ?>
                    </td>
                    <td><?= htmlspecialchars($etu['classe_libelle']) ?></td>
                    <td><strong><?= $moyenne ?> / 20</strong></td>
                    <td><span class="badge bg-<?= $statut[1] ?>"><?= $statut[0] ?></span></td>
                    <td>
                        <a href="?page=evaluations&matricule=<?= $etu['matricule'] ?>" class="btn btn-sm btn-info me-1">Notes</a>
                        <a href="?page=bulletin&matricule=<?= $etu['matricule'] ?>" class="btn btn-sm btn-warning me-1">Bulletin</a>
                        <a href="traitements/action.php?supprimerEtudiant=<?= $etu['matricule'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Supprimer cet étudiant et toutes ses notes ?')">
                            Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
