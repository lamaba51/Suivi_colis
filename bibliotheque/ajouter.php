<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO livres (titre, auteur, annee_publication, disponible) VALUES (?, ?, ?, 1)');
    $stmt->execute([$_POST['titre'], $_POST['auteur'], $_POST['annee_publication']]);
    header('Location: index.php');
    exit;
}
?>
<h1>Ajouter un livre</h1>
<form action="ajouter.php" method="POST">
    <label>Titre :</label>
    <input type="text" name="titre" required><br><br>
    
    <label>Auteur :</label>
    <input type="text" name="auteur" required><br><br>
    
    <label>Année :</label>
    <input type="number" name="annee_publication" required><br><br>
    
    <button type="submit">Enregistrer</button>
    <a href="index.php">Annuler</a>
</form>