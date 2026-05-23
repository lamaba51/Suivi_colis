
<div class="card">
    <div class="card-header bg-primary text-white">
        Classes du niveau <?= $$utilisateur_a_modifier['nom'] ?>
    </div>

    <div class="card-body">

        <?php if (count($liste_classe) > 0): ?>

            <ul class="list-group">
                <?php foreach ($liste_classe as $classe): ?>
                    <li class="list-group-item">
                        <?= $classe['nom'] ?>
                    </li>
                <?php endforeach; ?>
            </ul>

        <?php else: ?>

            <div class="alert alert-warning">
                Ce niveau ne contient aucune classe.
            </div>

        <?php endif; ?>

        <br>
        <a href="?page=classeniveau" class="btn btn-secondary">
            Retour
        </a>

    </div>
</div>
