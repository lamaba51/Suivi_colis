<?php
include "db.php";

// --- GESTION DES NIVEAUX ---
function getUsers(){
    global $pdo;
    return $pdo->query("SELECT * FROM niveau ORDER BY nom")->fetchAll();
}

function addUsers($nom){
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO niveau(nom) VALUES(?)");
    return $stmt->execute([$nom]);
}

function editUsers($id, $nom){
    global $pdo;
    $stmt = $pdo->prepare("UPDATE niveau SET nom=? WHERE id_niveau=?");
    return $stmt->execute([$nom, $id]);
}

function findUserbyId($id){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM niveau WHERE id_niveau = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function findClassebyId($id){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM classe WHERE id_classe = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- GESTION DES CLASSES ---
function getClasse(){
    global $pdo;
    return $pdo->query("SELECT * FROM classe ORDER BY nom")->fetchAll();
}

function addClasse($id_niveau, $nom) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO classe(id_niveau, nom) VALUES(?, ?)");
        return $stmt->execute([$id_niveau, $nom]);
    } catch (PDOException $e) {
        // On vérifie si c'est une erreur de doublon (Code SQLSTATE 23000)
        if ($e->getCode() == 23000) {
            return false; // On retourne false pour indiquer que ça n'a pas marché
        }
        // Pour les autres types d'erreurs, on peut choisir de les relancer ou retourner false
        return false;
    }
}

// Pour le regroupement 
function getClassesParNiveau($id_niveau){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM classe WHERE id_niveau = ?");
    $stmt->execute([$id_niveau]);
    return $stmt->fetchAll();
}
// Trouver une classe par son ID




function getEtuParClasse($id_cl){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id_classe = ?");
    $stmt->execute([$id_cl]);
    return $stmt->fetchAll();
}

// B Inscription / Modification
function addEtu($mat, $nom, $pre, $cl_id){
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO etudiant(id_etudiant, nom, prenom, id_classe) VALUES(?,?,?,?)");
    return $stmt->execute([$mat, $nom, $pre, $cl_id]);
}

// Calcule la moyenne d'un étudiant 
function moyEtu($id_etu){
    global $pdo;
    $stmt = $pdo->prepare("SELECT AVG(note) as m FROM note WHERE id_etudiant=?");
    $stmt->execute([$id_etu]);
    $r = $stmt->fetch();
    return $r['m'] ? round($r['m'], 2) : 0;
}

// Trouver le meilleur étudiant d'une classe (Direct SQL)
function majorCl($id_cl) {
    global $pdo;
    $sql = "SELECT e.*, AVG(n.note) as moyenne 
            FROM etudiant e 
            JOIN note n ON e.id_etudiant = n.id_etudiant 
            WHERE e.id_classe = ? 
            GROUP BY e.id_etudiant 
            ORDER BY moyenne DESC 
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_cl]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//  Trouver le meilleur étudiant d'un niveau
function majorNiv($id_niv) {
    global $pdo;
    $sql = "SELECT e.*, AVG(n.note) as moyenne 
            FROM etudiant e 
            JOIN note n ON e.id_etudiant = n.id_etudiant 
            JOIN classe c ON e.id_classe = c.id_classe 
            WHERE c.id_niveau = ? 
            GROUP BY e.id_etudiant 
            ORDER BY moyenne DESC 
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_niv]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//  Moyenne de la classe pour la comparaison
function moyCl($id_cl) {
    global $pdo;
    $sql = "SELECT AVG(note) FROM note n 
            JOIN etudiant e ON n.id_etudiant = e.id_etudiant 
            WHERE e.id_classe = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_cl]);
    return round($stmt->fetchColumn(), 2);
}
//  REQUETES MODULES ET EVALUATIONS 



//  Récupérer la liste de tous les modules
function getModules() {
    global $pdo;
    return $pdo->query("SELECT * FROM module ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
}

//  Associer un module à une classe (Table de liaison)
function lierModuleClasse($id_cl, $id_mod) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT IGNORE INTO classe_module (id_classe, id_module) VALUES (?, ?)");
    return $stmt->execute([$id_cl, $id_mod]);
}
// Récupère les modules spécifiquement liés à une classe via la table de liaison
function getModulesByClasse($id_cl) {
    global $pdo;
    $sql = "SELECT m.* FROM module m 
            JOIN classe_module cm ON m.id_module = cm.id_module 
            WHERE cm.id_classe = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_cl]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
/**
 *  Enregistrer une note
 * Gère automatiquement l'Ajout (INSERT) ou la Modification (UPDATE)
 * si une note existe déjà pour le trio Etudiant + Module + Type
 */
function saveEvaluation($id_etu, $id_mod, $note, $type) {
    global $pdo;
    
    // Vérifier si l'enregistrement existe déjà 
    $stmt = $pdo->prepare("SELECT id_note FROM note WHERE id_etudiant = ? AND id_module = ? AND type_evaluation = ?");
    $stmt->execute([$id_etu, $id_mod, $type]);
    $exist = $stmt->fetch();

    if ($exist) {
        // La note existe : on la MODIFIE 
        $sql = "UPDATE note SET note = ?, date_evaluation = NOW() WHERE id_note = ?";
        return $pdo->prepare($sql)->execute([$note, $exist['id_note']]);
    } else {
        // La note n'existe pas : on l'AJOUTE 
        $sql = "INSERT INTO note (id_etudiant, id_module, note, type_evaluation, date_evaluation) VALUES (?, ?, ?, ?, NOW())";
        return $pdo->prepare($sql)->execute([$id_etu, $id_mod, $note, $type]);
    }
}

//  Supprimer une évaluation spécifique
function deleteEvaluation($id_etu, $id_mod, $type) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM note WHERE id_etudiant = ? AND id_module = ? AND type_evaluation = ?");
    return $stmt->execute([$id_etu, $id_mod, $type]);
}

// Affichage de l'historique (avec Jointures pour avoir les noms au lieu des IDs)
function getHistoriqueNotes($id_cl = null) {
    global $pdo;
    $sql = "SELECT n.*, e.nom as etu_nom, e.prenom, m.nom as mod_nom 
            FROM note n
            JOIN etudiant e ON n.id_etudiant = e.id_etudiant
            JOIN module m ON n.id_module = m.id_module";
    
    if ($id_cl) {
        $sql .= " WHERE e.id_classe = " . intval($id_cl);
    }
    
    $sql .= " ORDER BY n.date_evaluation DESC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
function calculerMoyenneClasse($id_cl) {
    global $pdo;
    $sql = "SELECT AVG(n.note) as moy_classe 
            FROM note n
            JOIN etudiant e ON n.id_etudiant = e.id_etudiant
            WHERE e.id_classe = ? AND n.type_evaluation IN ('Devoir', 'Examen')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_cl]);
    $res = $stmt->fetch();
    return $res['moy_classe'] ? round($res['moy_classe'], 2) : "N/A";
}
//  IDENTIFICATION ET STATUTS (ADMIS, AJOURNÉ, EXCLU) ---
function getStatutsEtudiants() {
    global $pdo;
    
    // On récupère la moyenne de chaque étudiant (en excluant les TP)
    $sql = "SELECT e.id_etudiant, e.nom, e.prenom, c.nom as classe_nom, 
            AVG(CASE WHEN n.type_evaluation IN ('Devoir', 'Examen') THEN n.note END) as moyenne
            FROM etudiant e
            JOIN classe c ON e.id_classe = c.id_classe
            LEFT JOIN note n ON e.id_etudiant = n.id_etudiant
            GROUP BY e.id_etudiant, e.nom, e.prenom, c.nom";
            
    $resultats = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    
    // On définit le statut selon les critères demandés
    foreach ($resultats as &$r) {
        $moy = $r['moyenne'];
        
        if ($moy === null) {
            $r['statut'] = "Pas de notes";
            $r['color'] = "secondary";
        } elseif ($moy >= 10) {
            $r['statut'] = "Admis";
            $r['color'] = "success"; 
        } elseif ($moy >= 5) {
            $r['statut'] = "Ajourné";
            $r['color'] = "warning text-dark";
        } else {
            $r['statut'] = "Exclu";
            $r['color'] = "danger"; 
        }
    }
    return $resultats;
}

//  STATISTIQUES POUR LES CARTES ---
function getStatsDashboard() {
    global $pdo;
    $s = [];
    $s['nb_classes'] = $pdo->query("SELECT COUNT(*) FROM classe")->fetchColumn();
    $s['nb_etudiants'] = $pdo->query("SELECT COUNT(*) FROM etudiant")->fetchColumn();
    $s['nb_modules'] = $pdo->query("SELECT COUNT(*) FROM module")->fetchColumn();
    
    // On compte les admis (ceux qui ont une moyenne >= 10)
    $sql_admis = "SELECT COUNT(*) FROM (
                    SELECT id_etudiant FROM note 
                    WHERE type_evaluation IN ('Devoir', 'Examen')
                    GROUP BY id_etudiant HAVING AVG(note) >= 10
                  ) as t";
    $s['nb_admis'] = $pdo->query($sql_admis)->fetchColumn();
    
    return $s;
}
function calculerMoyenneEtudiant($id_etu) {
    global $pdo;
    $sql = "SELECT AVG(note) as moyenne FROM note WHERE id_etudiant = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id_etu]);
    $res = $stmt->fetch();
    return $res['moyenne'] ? round($res['moyenne'], 2) : "0.00";
}
function findEtudiantById($id_etu) {
    global $pdo;
    $sql = "SELECT e.*, c.nom as classe_nom 
            FROM etudiant e 
            JOIN classe c ON e.id_classe = c.id_classe 
            WHERE e.id_etudiant = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id_etu]);
    return $stmt->fetch();
}
function getNotesEtudiant($id_etu) {
    global $pdo;
    $sql = "SELECT ev.*, m.nom as mod_nom 
            FROM note ev 
            JOIN module m ON ev.id_module = m.id_module 
            WHERE ev.id_etudiant = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id_etu]);
    return $stmt->fetchAll();
}
// Ajoute un nouveau module dans la table module
function addModule($nom) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO module(nom) VALUES(?)");
        return $stmt->execute([$nom]);
    } catch (PDOException $e) {
        return false;
    }
}
//  Pour récupérer le prochain numéro
function getNextIdEtudiant() {
    global $pdo;
    $res = $pdo->query("SELECT MAX(CAST(SUBSTRING_INDEX(id_etudiant, '-', -1) AS UNSIGNED)) as max_id FROM etudiant")->fetch();
    return ($res['max_id'] ?? 0) + 1;
}

//  Pour récupérer les noms du niveau et de la classe
function getClasseById($id) {
    global $pdo;
    $sql = "SELECT c.*, n.nom as niveau_nom 
            FROM classe c 
            JOIN niveau n ON c.id_niveau = n.id_niveau 
            WHERE c.id_classe = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}
if (isset($_POST['btn_suppr_etu'])) {
    $id = $_POST['id_etu_sup'];
    $cl = $_POST['id_cl_retour'];
    $pdo->prepare("DELETE FROM etudiant WHERE id_etudiant = ?")->execute([$id]);
    header("Location: ../index.php?page=etudiants&id_cl=".$cl);
    exit();
}
// --- RÉCUPÉRER TOUS LES NIVEAUX (Déjà existant sous le nom getUsers, mais mieux ici pour la clarté) ---
function getAllNiveaux() {
    global $pdo;
    return $pdo->query("SELECT * FROM niveau ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
}

// --- RÉCUPÉRER LES CLASSES ET EFFECTIFS POUR UN NIVEAU DONNÉ ---
function getClassesEtEffectifsParNiveau($id_niveau) {
    global $pdo;
    $sql = "SELECT c.id_classe, c.nom as nom_classe, COUNT(e.id_etudiant) as nb_etudiants 
            FROM classe c 
            LEFT JOIN etudiant e ON c.id_classe = e.id_classe 
            WHERE c.id_niveau = ?
            GROUP BY c.id_classe, c.nom";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_niveau]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function EtudiantById($id) {
    global $pdo; // On indique à la fonction d'utiliser le $pdo défini dans db.php
    
    $sql = "SELECT e.*, c.nom AS nom_classe, n.nom AS niveau_nom 
            FROM etudiant e
            JOIN classe c ON e.id_classe = c.id_classe
            JOIN niveau n ON c.id_niveau = n.id_niveau
            WHERE e.id_etudiant = :id";
            
    $req = $pdo->prepare($sql); 
    $req->execute(['id' => $id]);
    return $req->fetch(PDO::FETCH_ASSOC);
}

