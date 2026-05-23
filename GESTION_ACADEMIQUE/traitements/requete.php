<?php
require_once __DIR__ . "/db.php";


/* ===== NIVEAUX ===== */

function compterNiveaux() {
    global $pdo;
    return (int) $pdo->query("SELECT COUNT(*) FROM niveau")->fetchColumn();
}

function ajouterNiveau($libelle) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO niveau (libelle) VALUES (?)");
    return $stmt->execute([$libelle]);
}

function getNiveaux() {
    global $pdo;
    return $pdo->query("SELECT * FROM niveau ORDER BY id_niveau")->fetchAll();
}

function supprimerNiveau($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM niveau WHERE id_niveau = ?");
    return $stmt->execute([$id]);
}

function niveauSansClasse() {
    global $pdo;
    $sql = "SELECT n.* FROM niveau n
            LEFT JOIN classe c ON n.id_niveau = c.id_niveau
            WHERE c.id_classe IS NULL";
    return $pdo->query($sql)->fetchAll();
}


/* ===== CLASSES ===== */

function ajouterClasse($libelle, $id_niveau) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO classe (libelle, id_niveau) VALUES (?, ?)");
    return $stmt->execute([$libelle, $id_niveau]);
}

function getClasses() {
    global $pdo;
    $sql = "SELECT c.*, n.libelle AS niveau_libelle
            FROM classe c
            JOIN niveau n ON c.id_niveau = n.id_niveau
            ORDER BY n.libelle, c.libelle";
    return $pdo->query($sql)->fetchAll();
}

function getClasseById($id) {
    global $pdo;
    $sql = "SELECT c.*, n.libelle AS niveau_libelle
            FROM classe c
            JOIN niveau n ON c.id_niveau = n.id_niveau
            WHERE c.id_classe = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function supprimerClasse($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM classe WHERE id_classe = ?");
    return $stmt->execute([$id]);
}

function classesParNiveau() {
    global $pdo;
    $sql = "SELECT n.libelle AS niveau,
                   GROUP_CONCAT(c.libelle ORDER BY c.libelle SEPARATOR ', ') AS classes
            FROM niveau n
            LEFT JOIN classe c ON n.id_niveau = c.id_niveau
            GROUP BY n.id_niveau, n.libelle
            ORDER BY n.id_niveau";
    return $pdo->query($sql)->fetchAll();
}


/* ===== ÉTUDIANTS ===== */

function genererMatricule($id_classe) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT c.libelle AS classe, n.libelle AS niveau
                           FROM classe c
                           JOIN niveau n ON c.id_niveau = n.id_niveau
                           WHERE c.id_classe = ?");
    $stmt->execute([$id_classe]);
    $info = $stmt->fetch();

    if (!$info) return '';

    // Construire le préfixe : ex "Licence 2" + "GL" → "L2GL"
    // On extrait le numéro du niveau depuis son libellé (Licence 1 → 1, Master 2 → 2)
    preg_match('/\d+/', $info['niveau'], $num);
    $num_niveau = $num[0] ?? '1';

    // Première lettre du type (L pour Licence, M pour Master)
    $type = strtoupper(substr($info['niveau'], 0, 1));

    // Nom de la classe sans espaces et en majuscules
    $classe = strtoupper(str_replace(' ', '', $info['classe']));

    // Préfixe final : ex L2GL, M1IAGE
    $prefixe = $type . $num_niveau . $classe;

    // Chercher le dernier matricule avec ce préfixe
    $stmt2 = $pdo->prepare("SELECT matricule FROM etudiant
                            WHERE matricule LIKE ?
                            ORDER BY matricule DESC LIMIT 1");
    $stmt2->execute([$prefixe . '%']);
    $dernier = $stmt2->fetch();

    if ($dernier) {
        // Extraire le numéro à la fin du matricule et incrémenter
        $numero = (int) substr($dernier['matricule'], strlen($prefixe));
        $nouveau_numero = $numero + 1;
    } else {
        // Premier étudiant de cette classe
        $nouveau_numero = 1;
    }

    // Formater avec des zéros devant : 1 → 001
    return $prefixe . str_pad($nouveau_numero, 3, '0', STR_PAD_LEFT);
}

function inscrireEtudiant($matricule, $nom, $prenom, $date, $id_classe) {
    global $pdo;
    $sql = "INSERT INTO etudiant (matricule, nom, prenom, date_naissance, id_classe)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$matricule, $nom, $prenom, $date ?: null, $id_classe]);
}

function getEtudiants() {
    global $pdo;
    $sql = "SELECT e.*, c.libelle AS classe_libelle, n.libelle AS niveau_libelle
            FROM etudiant e
            JOIN classe c ON e.id_classe = c.id_classe
            JOIN niveau n ON c.id_niveau = n.id_niveau
            ORDER BY e.nom, e.prenom";
    return $pdo->query($sql)->fetchAll();
}

function etudiantsParClasse($id_classe) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id_classe = ? ORDER BY nom, prenom");
    $stmt->execute([$id_classe]);
    return $stmt->fetchAll();
}

function getEtudiantByMatricule($matricule) {
    global $pdo;
    $sql = "SELECT e.*, c.libelle AS classe_libelle, n.libelle AS niveau_libelle
            FROM etudiant e
            JOIN classe c ON e.id_classe = c.id_classe
            JOIN niveau n ON c.id_niveau = n.id_niveau
            WHERE e.matricule = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$matricule]);
    return $stmt->fetch();
}

function supprimerEtudiant($matricule) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM etudiant WHERE matricule = ?");
    return $stmt->execute([$matricule]);
}

function meilleurEtudiantClasse($id_classe) {
    global $pdo;
    $sql = "SELECT e.matricule, e.nom, e.prenom,
                   ROUND(AVG(ev.note), 2) AS moyenne
            FROM etudiant e
            JOIN evaluation ev ON e.matricule = ev.matricule
            WHERE e.id_classe = ?
              AND ev.type_evaluation IN ('DEVOIR','EXAMEN')
            GROUP BY e.matricule, e.nom, e.prenom
            ORDER BY moyenne DESC
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_classe]);
    return $stmt->fetch();
}


function etudiantsSupMoyenneClasse($id_classe) {
    global $pdo;
    $moy_classe = moyenneClasse($id_classe);
    $sql = "SELECT e.matricule, e.nom, e.prenom,
                   ROUND(AVG(ev.note), 2) AS moyenne
            FROM etudiant e
            JOIN evaluation ev ON e.matricule = ev.matricule
            WHERE e.id_classe = ?
              AND ev.type_evaluation IN ('DEVOIR','EXAMEN')
            GROUP BY e.matricule, e.nom, e.prenom
            HAVING moyenne > ?
            ORDER BY moyenne DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_classe, $moy_classe]);
    return $stmt->fetchAll();
}


/* ===== MODULES ===== */

function ajouterModule($code, $libelle, $coef) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO module (code_module, libelle, coefficient) VALUES (?, ?, ?)");
    return $stmt->execute([$code, $libelle, $coef]);
}

function getModules() {
    global $pdo;
    return $pdo->query("SELECT * FROM module ORDER BY libelle")->fetchAll();
}

function supprimerModule($code) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM module WHERE code_module = ?");
    return $stmt->execute([$code]);
}

function ajouterModuleClasse($id_classe, $code_module) {
    global $pdo;
    $check = $pdo->prepare("SELECT COUNT(*) FROM classe_module WHERE id_classe = ? AND code_module = ?");
    $check->execute([$id_classe, $code_module]);
    if ($check->fetchColumn() > 0) {
        return false;
    }
    $stmt = $pdo->prepare("INSERT INTO classe_module (id_classe, code_module) VALUES (?, ?)");
    return $stmt->execute([$id_classe, $code_module]);
}

function getModulesAvecClasses() {
    global $pdo;
    $sql = "SELECT m.*,
                   GROUP_CONCAT(c.libelle ORDER BY c.libelle SEPARATOR ', ') AS classes_associees,
                   ROUND(AVG(CASE WHEN ev.type_evaluation IN ('DEVOIR','EXAMEN') THEN ev.note END), 2) AS moyenne_module
            FROM module m
            LEFT JOIN classe_module cm ON m.code_module = cm.code_module
            LEFT JOIN classe c         ON cm.id_classe = c.id_classe
            LEFT JOIN evaluation ev    ON m.code_module = ev.code_module
            GROUP BY m.code_module, m.libelle, m.coefficient
            ORDER BY m.libelle";
    return $pdo->query($sql)->fetchAll();
}


/* ===== ÉVALUATIONS ===== */

function ajouterEvaluation($matricule, $code, $type, $note) {
    global $pdo;
    $sql = "INSERT INTO evaluation (matricule, code_module, type_evaluation, note, date_evaluation)
            VALUES (?, ?, ?, ?, CURDATE())
            ON DUPLICATE KEY UPDATE note = VALUES(note), date_evaluation = CURDATE()";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$matricule, $code, $type, $note]);
}

function modifierEvaluation($matricule, $code, $type, $note) {
    global $pdo;
    $sql = "UPDATE evaluation SET note = ?
            WHERE matricule = ? AND code_module = ? AND type_evaluation = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$note, $matricule, $code, $type]);
}

function supprimerEvaluation($matricule, $code, $type) {
    global $pdo;
    $sql = "DELETE FROM evaluation WHERE matricule = ? AND code_module = ? AND type_evaluation = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$matricule, $code, $type]);
}

function getEvaluations() {
    global $pdo;
    $sql = "SELECT ev.*, e.nom, e.prenom, m.libelle AS module_libelle
            FROM evaluation ev
            JOIN etudiant e ON ev.matricule = e.matricule
            JOIN module m   ON ev.code_module = m.code_module
            ORDER BY ev.date_evaluation DESC";
    return $pdo->query($sql)->fetchAll();
}

function getEvaluationsEtudiant($matricule) {
    global $pdo;
    $sql = "SELECT ev.*, m.libelle AS module_libelle, m.coefficient
            FROM evaluation ev
            JOIN module m ON ev.code_module = m.code_module
            WHERE ev.matricule = ?
            ORDER BY m.libelle, ev.type_evaluation";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$matricule]);
    return $stmt->fetchAll();
}


/* ===== CALCULS ===== */

function moyenneEtudiant($matricule) {
    global $pdo;
    $sql = "SELECT AVG(note) AS moyenne FROM evaluation
            WHERE matricule = ? AND type_evaluation IN ('DEVOIR','EXAMEN')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$matricule]);
    $r = $stmt->fetch();
    return ($r && $r['moyenne'] !== null) ? round($r['moyenne'], 2) : 0;
}

function moyenneClasse($id_classe) {
    global $pdo;
    $sql = "SELECT AVG(sous_requete.moy) AS moyenne_classe
            FROM (
                SELECT AVG(ev.note) AS moy
                FROM etudiant e
                JOIN evaluation ev ON e.matricule = ev.matricule
                WHERE e.id_classe = ? AND ev.type_evaluation IN ('DEVOIR','EXAMEN')
                GROUP BY e.matricule
            ) AS sous_requete";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_classe]);
    $r = $stmt->fetch();
    return ($r && $r['moyenne_classe'] !== null) ? round($r['moyenne_classe'], 2) : 0;
}

function statutEtudiant($matricule) {
    $moy = moyenneEtudiant($matricule);
    if ($moy >= 10) return ["ADMIS",   "success"];
    if ($moy >= 5)  return ["AJOURNÉ", "warning"];
    return              ["EXCLU",   "danger"];
}

function getStatsDashboard() {
    global $pdo;
    $stats = [];

    $stats['total_etudiants'] = $pdo->query("SELECT COUNT(*) AS total FROM etudiant")->fetch()['total'];
    $stats['total_classes']   = $pdo->query("SELECT COUNT(*) AS total FROM classe")->fetch()['total'];
    $stats['total_modules']   = $pdo->query("SELECT COUNT(*) AS total FROM module")->fetch()['total'];

    $sql = "SELECT n.libelle, COUNT(e.matricule) AS total
            FROM niveau n
            LEFT JOIN classe c   ON n.id_niveau = c.id_niveau
            LEFT JOIN etudiant e ON c.id_classe = e.id_classe
            GROUP BY n.id_niveau, n.libelle
            ORDER BY n.id_niveau";
    $stats['etudiants_par_niveau'] = $pdo->query($sql)->fetchAll();

    $sql = "SELECT
                SUM(CASE WHEN moy >= 10 THEN 1 ELSE 0 END) AS admis,
                SUM(CASE WHEN moy >= 5 AND moy < 10 THEN 1 ELSE 0 END) AS ajournes,
                SUM(CASE WHEN moy < 5 THEN 1 ELSE 0 END) AS exclus
            FROM (
                SELECT e.matricule, AVG(ev.note) AS moy
                FROM etudiant e
                JOIN evaluation ev ON e.matricule = ev.matricule
                WHERE ev.type_evaluation IN ('DEVOIR','EXAMEN')
                GROUP BY e.matricule
            ) AS resultats";
    $stats['admissions'] = $pdo->query($sql)->fetch();

    return $stats;
}
?>
