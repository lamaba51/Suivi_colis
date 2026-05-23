<?php
session_start();

// Si l'utilisateur est déjà connecté, on le redirige vers l'index
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Vérification simplifiée sans base de données pour éviter les blocages
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_saisi = $_POST['email'];
    $mdp_saisi = $_POST['mot_de_passe'];

    if ($email_saisi === 'admin@test.com' && $mdp_saisi === 'admin123') {
        $_SESSION['user_id'] = 1;
        $_SESSION['user_nom'] = 'Admin';
        header('Location: index.php');
        exit;
    } else {
        echo "<p style='color:red;'>Identifiants incorrects</p>";
    }
}
?>
<h1>Connexion</h1>
<form action="login.php" method="POST">
    <label>Email :</label>
    <input type="email" name="email" required><br><br>
    
    <label>Mot de passe :</label>
    <input type="password" name="mot_de_passe" required><br><br>
    
    <button type="submit">Se connecter</button>
</form>