<?php if($meilleur): ?>

<div class="alert alert-success">
    <strong>Meilleur étudiant :</strong><br>
    Nom : <?= $meilleur['nom'] ?><br>
    Prénom : <?= $meilleur['prenom'] ?><br>
    Moyenne : <?= number_format($meilleur['moyenne'],2) ?>
</div>

<?php else: ?>

<div class="alert alert-warning">
    Aucun étudiant trouvé dans cette classe.
</div>

<?php endif; ?>
