-- =====================================================
-- BASE DE DONNÉES : gestion_academique
-- Mini Projet PHP L2 GL 2026
-- =====================================================

CREATE DATABASE IF NOT EXISTS gestion_academique CHARACTER SET utf8 COLLATE utf8_general_ci;
USE gestion_academique;

-- Table des niveaux
CREATE TABLE niveau (
    id_niveau INT PRIMARY KEY AUTO_INCREMENT,
    libelle   VARCHAR(50) NOT NULL UNIQUE
);

-- Table des classes, liées à un niveau
CREATE TABLE classe (
    id_classe INT PRIMARY KEY AUTO_INCREMENT,
    libelle   VARCHAR(50) NOT NULL,
    id_niveau INT NOT NULL,
    FOREIGN KEY (id_niveau) REFERENCES niveau(id_niveau) ON DELETE CASCADE
);

-- Table des étudiants, chaque étudiant est dans une classe
CREATE TABLE etudiant (
    matricule      VARCHAR(20) PRIMARY KEY,
    nom            VARCHAR(100) NOT NULL,
    prenom         VARCHAR(100) NOT NULL,
    date_naissance DATE,
    id_classe      INT NOT NULL,
    FOREIGN KEY (id_classe) REFERENCES classe(id_classe) ON DELETE CASCADE
);

-- Table des modules (matières)
CREATE TABLE module (
    code_module VARCHAR(20) PRIMARY KEY,
    libelle     VARCHAR(100) NOT NULL,
    coefficient INT NOT NULL CHECK (coefficient > 0)
);

-- Liaison classes-modules (un module peut être dans plusieurs classes)
CREATE TABLE classe_module (
    id_classe   INT NOT NULL,
    code_module VARCHAR(20) NOT NULL,
    PRIMARY KEY (id_classe, code_module),
    FOREIGN KEY (id_classe)   REFERENCES classe(id_classe)   ON DELETE CASCADE,
    FOREIGN KEY (code_module) REFERENCES module(code_module) ON DELETE CASCADE
);

-- Table des évaluations (notes)
-- UNIQUE sur (matricule, code_module, type) : 1 seule note par type et par module
CREATE TABLE evaluation (
    id_evaluation   INT PRIMARY KEY AUTO_INCREMENT,
    matricule       VARCHAR(20) NOT NULL,
    code_module     VARCHAR(20) NOT NULL,
    type_evaluation ENUM('DEVOIR','EXAMEN','TP') NOT NULL,
    note            DECIMAL(4,2) NOT NULL CHECK (note BETWEEN 0 AND 20),
    date_evaluation DATE NOT NULL,
    FOREIGN KEY (matricule)   REFERENCES etudiant(matricule)  ON DELETE CASCADE,
    FOREIGN KEY (code_module) REFERENCES module(code_module)  ON DELETE CASCADE,
    UNIQUE KEY unique_eval (matricule, code_module, type_evaluation)
);

-- =====================================================
-- DONNÉES DE TEST
-- =====================================================

-- CORRECTION : 5 niveaux (le sujet dit "cinq (5) niveaux")
INSERT INTO niveau (libelle) VALUES
('Licence 1'),
('Licence 2'),
('Master 1'),
('Master 2'),
('Master 3');

-- Classes par niveau
INSERT INTO classe (libelle, id_niveau) VALUES
('GL',    1), ('IAGE',  1), ('CYBER', 1),  -- Licence 1
('GL',    2), ('IAGE',  2), ('CYBER', 2),  -- Licence 2
('GL',    3), ('IAGE',  3),                -- Master 1
('GL',    4),                              -- Master 2
('GL',    5);                              -- Master 3

-- Modules
INSERT INTO module (code_module, libelle, coefficient) VALUES
('INF101','Introduction a la Programmation', 3),
('INF102','Algorithmique',                   3),
('INF103','Bases de Donnees',                2),
('INF201','Programmation Java',              3),
('INF202','Structures de Donnees',           3),
('INF203','Systemes d Exploitation',         2),
('INF204','Reseaux Informatiques',           2),
('MAT101','Mathematiques 1',                 2),
('MAT201','Mathematiques Discretes',         2),
('ANG101','Anglais Technique 1',             1),
('ANG201','Anglais Technique 2',             1);

-- Modules par classe
-- L1 GL(1), L1 IAGE(2), L1 CYBER(3)
INSERT INTO classe_module VALUES
(1,'INF101'),(1,'INF102'),(1,'INF103'),(1,'MAT101'),(1,'ANG101'),
(2,'INF101'),(2,'INF102'),(2,'MAT101'),(2,'ANG101'),
(3,'INF101'),(3,'INF103'),(3,'MAT101');
-- L2 GL(4), L2 IAGE(5), L2 CYBER(6)
INSERT INTO classe_module VALUES
(4,'INF201'),(4,'INF202'),(4,'INF203'),(4,'INF204'),(4,'MAT201'),(4,'ANG201'),
(5,'INF201'),(5,'INF202'),(5,'MAT201'),(5,'ANG201'),
(6,'INF203'),(6,'INF204'),(6,'MAT201');
-- M1 GL(7), M1 IAGE(8)
INSERT INTO classe_module VALUES
(7,'INF201'),(7,'INF202'),(7,'INF203'),(7,'MAT201'),
(8,'INF201'),(8,'MAT201');

-- Étudiants
INSERT INTO etudiant VALUES
('L2GL001','Diallo','Amadou',  '2003-05-12',4),
('L2GL002','Ndiaye','Fatou',   '2003-08-22',4),
('L2GL003','Sow',   'Ibrahima','2002-11-05',4),
('L2GL004','Ba',    'Mariama', '2003-03-17',4),
('L2GL005','Fall',  'Cheikh',  '2002-07-30',4),
('L1GL001','Diouf', 'Ousmane', '2004-09-09',1),
('L1GL002','Mbaye', 'Sokhna',  '2004-02-18',1),
('L1GL003','Gueye', 'Aliou',   '2004-06-01',1),
('L2IA001','Sarr',  'Aissatou','2003-01-14',5),
('L2IA002','Kane',  'Moussa',  '2003-06-28',5);

-- Notes
INSERT INTO evaluation VALUES
(NULL,'L2GL001','INF201','DEVOIR',14.00,'2024-10-15'),
(NULL,'L2GL001','INF201','EXAMEN',13.50,'2025-01-15'),
(NULL,'L2GL001','INF201','TP',    15.00,'2024-11-10'),
(NULL,'L2GL001','INF202','DEVOIR',16.00,'2024-10-20'),
(NULL,'L2GL001','INF202','EXAMEN',15.00,'2025-01-20'),
(NULL,'L2GL001','INF203','DEVOIR',12.00,'2024-11-05'),
(NULL,'L2GL001','INF203','EXAMEN',11.00,'2025-01-25'),
(NULL,'L2GL002','INF201','DEVOIR', 8.00,'2024-10-15'),
(NULL,'L2GL002','INF201','EXAMEN', 9.50,'2025-01-15'),
(NULL,'L2GL002','INF202','DEVOIR',11.00,'2024-10-20'),
(NULL,'L2GL002','INF202','EXAMEN',10.00,'2025-01-20'),
(NULL,'L2GL003','INF201','DEVOIR',18.00,'2024-10-15'),
(NULL,'L2GL003','INF201','EXAMEN',17.50,'2025-01-15'),
(NULL,'L2GL003','INF202','DEVOIR',16.00,'2024-10-20'),
(NULL,'L2GL003','INF202','EXAMEN',15.50,'2025-01-20'),
(NULL,'L2GL003','INF203','DEVOIR',14.00,'2024-11-05'),
(NULL,'L2GL003','INF203','EXAMEN',13.00,'2025-01-25'),
(NULL,'L2GL004','INF201','DEVOIR', 6.00,'2024-10-15'),
(NULL,'L2GL004','INF201','EXAMEN', 5.50,'2025-01-15'),
(NULL,'L2GL005','INF201','DEVOIR', 3.00,'2024-10-15'),
(NULL,'L2GL005','INF201','EXAMEN', 2.50,'2025-01-15'),
(NULL,'L2IA001','INF201','DEVOIR',13.00,'2024-10-15'),
(NULL,'L2IA001','INF201','EXAMEN',14.00,'2025-01-15'),
(NULL,'L2IA002','INF201','DEVOIR', 7.00,'2024-10-15'),
(NULL,'L2IA002','INF201','EXAMEN', 6.00,'2025-01-15'),
(NULL,'L1GL001','INF101','DEVOIR',12.00,'2024-10-10'),
(NULL,'L1GL001','INF101','EXAMEN',11.00,'2025-01-10'),
(NULL,'L1GL001','MAT101','DEVOIR',10.00,'2024-10-12'),
(NULL,'L1GL001','MAT101','EXAMEN', 9.00,'2025-01-12'),
(NULL,'L1GL002','INF101','DEVOIR',15.00,'2024-10-10'),
(NULL,'L1GL002','INF101','EXAMEN',16.00,'2025-01-10'),
(NULL,'L1GL003','INF101','DEVOIR', 4.00,'2024-10-10'),
(NULL,'L1GL003','INF101','EXAMEN', 3.50,'2025-01-10');
