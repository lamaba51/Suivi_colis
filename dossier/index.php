<?php
$dossierpublic = "public";
include_once "include/header.php";
include_once "include/navbar.php";
include_once "include/sidebar.php";
require_once "traitement/requette.php";

$page = isset($_GET['page']) ? $_GET['page'] : "accuielle";

$pages = [
    'accuielle' => 'accuielle.php',
    'niveaux' => 'niveaux.php',
    'ajouter_niveau' => 'ajouter_niveau.php',
    'classes' => 'classes.php',
    'ajouter_classe' => 'ajouter_classe.php',
    'etudiants' => 'etudiants.php',
    'inscrire_etudiant' => 'inscrire_etudiant.php',
    'meilleurs_etudiants' => 'meilleurs_etudiants.php',
    'modules' => 'modules.php',
    'ajouter_module' => 'ajouter_module.php',
    'affecter_module' => 'affecter_module.php',
    'evaluations' => 'evaluations.php',
    'ajouter_evaluation' => 'ajouter_evaluation.php',
    'gerer_notes' => 'gerer_notes.php',
    'deliberation' => 'deliberation.php',
    'statistiques' => 'statistiques.php',
    'bulletins' => 'bulletins.php',
    'bulletin_etudiant' => 'bulletin_etudiant.php',
    'etudiants_classe' => 'etudiants_classe.php',
    'modules_classe' => 'modules_classe.php',
    'detail_etudiant' => 'detail_etudiant.php',
    'etudiants_au_dessus_moyenne' => 'etudiants_au_dessus_moyenne.php'
];

if (isset($pages[$page]) && file_exists("pages/" . $pages[$page])) {
    include_once "pages/" . $pages[$page];
} else {
    include_once "pages/error404.php";
}

include_once "include/footer.php";
?>