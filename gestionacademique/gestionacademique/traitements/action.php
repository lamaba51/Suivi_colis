a<?php
require_once "requete.php";

$dossier= "http://localhost/phpe/gestionacademique/";

// --- ACTIONS NIVEAUX ---
if (isset($_POST['ajoutUser'])) {
    extract($_POST);
    if ($a_faire == "modifier") {
        editUsers($id, $nom);
    } else {
        addUsers($nom);
    }
    header("Location: " . $dossier . "?page=classeniveau");
    exit();
}

if (isset($_GET['idUserSup'])) {
    global $pdo;
    $pdo->prepare("DELETE FROM niveau WHERE id_niveau = ?")->execute([$_GET['idUserSup']]);
    header("Location: " . $dossier . "?page=classeniveau");
    exit();
}

// --- ACTIONS CLASSES ---
if (isset($_POST['btn_classe'])) {
    extract($_POST);
    if ($action_classe == "modifier") {
        editClasse($id, $classe_nom, $niveau_id);
    } else {
        addClasse($niveau_id, $classe_nom);
    }
    header("Location: " . $dossier . "?page=classeniveau");
    exit();
}

if (isset($_GET['idClasseSup'])) {
    global $pdo;
    $pdo->prepare("DELETE FROM classe WHERE id_classe = ?")->execute([$_GET['idClasseSup']]);
    header("Location: " . $dossier . "?page=classeniveau");
    exit();
}
// Gestion Inscription / Modification Étudiant
// --- ACTIONS ETUDIANT ---
if (isset($_POST['btn_etu'])) {
    extract($_POST);
    if ($faire == "modifier") {
        // Ta fonction editEtu si tu en as une, sinon addEtu
    } else {
        addEtu($mat, $nom, $pre, $cl_id);
    }
    header("Location: " . $dossier . "?page=etudiants&id_cl=" . $cl_id);
    exit();
}
// Traitement des Evaluations (Bouton btn_eval)
if (isset($_POST['btn_eval'])) {
    extract($_POST); // Récupère id_etudiant, id_module, note, type_evaluation, action_eval, id_cl_retour
    
    if ($action_eval == "supprimer") {
        deleteEvaluation($id_etudiant, $id_module, $type_evaluation);
    } else {
        // saveEvaluation s'occupe de l'ajout (C.3) ou de la modification (C.2.o)
        saveEvaluation($id_etudiant, $id_module, $note, $type_evaluation);
    }
    
    // Redirection vers la page avec le filtre de classe conservé
    header("Location: ../index.php?page=evaluations&id_cl=" . $id_cl_retour);
    exit();
}

// Traitement Liaison Module/Classe
if (isset($_POST['btn_lier_mod'])) {
    extract($_POST);
    lierModuleClasse($id_classe, $id_module);
    header("Location: ../index.php?page=evaluations&id_cl=" . $id_classe);
    exit();
}
// --- AJOUT ET LIAISON RAPIDE DE MODULE ---
if (isset($_POST['btn_lier_module'])) {
    extract($_POST); // Récupère id_classe_liaison, nom_nouveau_module, id_module_existant

    if (!empty($nom_nouveau_module)) {
        // 1. On crée le module d'abord (appelle la fonction addModule de requete.php)
        addModule($nom_nouveau_module);
        
        // 2. On récupère l'ID du module qu'on vient de créer
        global $pdo;
        $id_mod = $pdo->lastInsertId();
        
        // 3. On le lie à la classe
        lierModuleClasse($id_classe_liaison, $id_mod);
    } 
    elseif (!empty($id_module_existant)) {
        // Si on a juste choisi un module dans la liste sans en créer un nouveau
        lierModuleClasse($id_classe_liaison, $id_module_existant);
    }

    header("Location: ../index.php?page=evaluations&id_cl=" . $id_classe_liaison);
    exit();
}
// Vérifie si on a cliqué sur le bouton d'inscription
if (isset($_POST['btn_etu'])) {
    // 1. On récupère les valeurs envoyées par le formulaire
    $mat = $_POST['mat'];   // C'est le matricule généré (ex: LIC-DA-005)
    $nom = $_POST['nom'];
    $pre = $_POST['pre'];
    $cl_id = $_POST['cl_id'];

    // 2. On appelle ta fonction addEtu qui est déjà dans ton fichier requêtes
    // Elle fait : INSERT INTO etudiant(id_etudiant, nom, prenom, id_classe)
    if (!empty($mat) && !empty($cl_id)) {
        $succes = addEtu($mat, $nom, $pre, $cl_id);
        
        if ($succes) {
            // Redirection vers la liste avec un message de succès
            header("Location: ../index.php?page=etudiants&id_cl=" . $cl_id . "&msg=ajoute");
        } else {
            header("Location: ../index.php?page=etudiants&id_cl=" . $cl_id . "&msg=erreur");
        }
    } else {
        header("Location: ../index.php?page=etudiants&msg=champs_manquants");
    }
    exit();
}
