<?php
require_once "requete.php";

/* =========================GESTION DES NIVEAUX========================= */

if (isset($_POST['addNiveau'])) {
    extract($_POST);
    if (compterNiveaux() < 5) {
        if (ajouterNiveau($libelle)) {
            header("location: ../index.php?page=niveaux");
        }
    } else {
        header("location: ../index.php?page=niveaux");
    }
    exit;
}

if (!empty($_GET['supprimerNiveau'])) {
    if (supprimerNiveau($_GET['supprimerNiveau'])) {
        header("location: ../index.php?page=niveaux");
        exit;
    }
}

/* =========================GESTION DES CLASSES========================= */

if (isset($_POST['addClasse'])) {
    extract($_POST);
    if (ajouterClasse($libelle, $id_niveau)) {
        header("location: ../index.php?page=classes");
        exit;
    }
}

if (!empty($_GET['supprimerClasse'])) {
    if (supprimerClasse($_GET['supprimerClasse'])) {
        header("location: ../index.php?page=classes");
        exit;
    }
}

/* =========================GESTION DES ETUDIANTS========================= */

if (isset($_POST['addEtudiant'])) {
    extract($_POST);
    if (inscrireEtudiant($matricule, $nom, $prenom, $date_naissance, $id_classe)) {
        header("location: ../index.php?page=etudiants");
        exit;
    }
}

if (!empty($_GET['supprimerEtudiant'])) {
    if (supprimerEtudiant($_GET['supprimerEtudiant'])) {
        header("location: ../index.php?page=etudiants");
        exit;
    }
}

/* =========================GESTION DES MODULES========================= */

if (isset($_POST['addModule'])) {
    extract($_POST);
    if (ajouterModule($code_module, $libelle, $coefficient)) {
        header("location: ../index.php?page=modules");
        exit;
    }
}

if (isset($_POST['addModuleClasse'])) {
    extract($_POST);
    if (ajouterModuleClasse($id_classe, $code_module)) {
        header("location: ../index.php?page=modules");
        exit;
    }
}

if (!empty($_GET['supprimerModule'])) {
    if (supprimerModule($_GET['supprimerModule'])) {
        header("location: ../index.php?page=modules");
        exit;
    }
}

/* =========================GESTION DES EVALUATIONS========================= */

if (isset($_POST['addEvaluation'])) {
    extract($_POST);
    if (ajouterEvaluation($matricule, $code_module, $type_evaluation, $note)) {
        header("location: ../index.php?page=evaluations");
        exit;
    }
}

if (isset($_POST['modifyEvaluation'])) {
    extract($_POST);
    modifierEvaluation($matricule, $code_module, $type_evaluation, $note);
    header("location: ../index.php?page=evaluations");
    exit;
}

if (!empty($_GET['supprimerEvaluation'])) {
    list($matricule, $code_module, $type) = explode('|', $_GET['supprimerEvaluation']);
    if (supprimerEvaluation($matricule, $code_module, $type)) {
        header("location: ../index.php?page=evaluations");
        exit;
    }
}
?>
