<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Action : Modifier statut
if (isset($_GET['action']) && $_GET['action'] === 'toggle') {
    $stmt = $pdo->prepare('UPDATE livres SET disponible = NOT disponible WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    header('Location: index.php');
    exit;
}

// Action : Supprimer
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $stmt = $pdo->prepare('DELETE FROM livres WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    header('Location: index.php');
    exit;
}

$livres = $pdo->query('SELECT * FROM livres')->fetchAll();
?>
<h1>Gestion de la Bibliothèque</h1>
<p>Bonjour <?= htmlspecialchars($_SESSION['user_nom']) ?> | <a href="logout.php">Déconnexion</a></p>

<p><a href="ajouter.php">[+] Ajouter un livre</a></p>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Année</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($livres as $livre): ?>
        <tr>
            <td><?= htmlspecialchars($livre['titre']) ?></td>
            <td><?= htmlspecialchars($livre['auteur']) ?></td>
            <td><?= htmlspecialchars($livre['annee_publication']) ?></td>
            <td><?= $livre['disponible'] ? 'Disponible' : 'Emprunté' ?></td>
            <td>
                <a href="index.php?action=toggle&id=<?= $livre['id'] ?>">Changer statut</a> | 
                <a href="index.php?action=delete&id=<?= $livre['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>