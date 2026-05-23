<?php 
$dossier_public = "http://localhost/projet/gestionacademique/gestionacademique/public/";
$utilisateur_a_modifier=false;
$classe_a_modifier=false;
$etudiant_a_modifier=false;
$module_a_modifier=false;



include_once "includes/header.php";
include_once "includes/navbar.php";
include_once "includes/sidebar.php";
require_once "traitements/requete.php";

include_once "traitements/action.php";
$liste_niveaux = getUsers();
$liste_classe = getClasse();
$id_cl = isset($_GET['id_cl']) ? $_GET['id_cl'] : null;
$filtre_superieur = isset($_GET['view']) && $_GET['view'] == 'top' ? true : false;

$liste_etu = $id_cl ? getEtuParClasse($id_cl) : [];
$m_classe  = $id_cl ? majorCl($id_cl) : null; 
$moy_cl    = $id_cl ? moyCl($id_cl) : 0;

$id_cl = isset($_GET['id_cl']) ? $_GET['id_cl'] : null;

$id_cl_filtre = $_GET['id_cl'] ?? null;

$toutes_classes = getClasse(); 
$tous_modules = getModules(); 

// 2. Gestion du filtre par classe
$id_cl_filtre = $_GET['id_cl'] ?? null;
$etudiants = $id_cl_filtre ? getEtuParClasse($id_cl_filtre) : [];
$historique = getHistoriqueNotes($id_cl_filtre);

// 3. RECUPERATION DES DONNEES POUR LA MODIFICATION (Via URL)
$edit_e = $_GET['edit_e'] ?? ''; // ID Etudiant
$edit_m = $_GET['edit_m'] ?? ''; // ID Module
$edit_t = $_GET['edit_t'] ?? ''; // Type
$edit_v = $_GET['edit_v'] ?? ''; // Valeur (Note)

$is_edit = !empty($edit_e); // On vérifie si on est en train de modifier
;
$stats = getStatsDashboard();
$matricule_genere_form = "";
$info_cl = null;
if(isset($_GET['idUserModif'])){
    $utilisateur_a_modifier=findUserbyId($_GET['idUserModif']);
};
// ... après $utilisateur_a_modifier ...
$classe_a_modifier = null;
if (isset($_GET['idClasseModif'])) {
    $classe_a_modifier = findClassebyId($_GET['idClasseModif']);
}

$stats = getStatsDashboard();
$niveaux = getAllNiveaux();
if(isset($_GET['idetum'])){
    $etudiant_a_modifier=findEtudiantbyId($_GET['idetum']);
};
$page=isset($_GET['page']) ? $_GET['page']:'acceuil' ;
if (file_exists("pages/$page.php")) {
    include_once "pages/$page.php";
}else{
    include_once "pages/erreur404.php";
}

include_once "includes/footer.php";
?>