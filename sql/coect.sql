-- BASE DE DONNEES : GESTION SCOLAIRE & INSCRIPTIONS
-- FICHIER        : coect.sql
-- DESCRIPTION    : Schéma complet normalisé avec associations

-- Suppression des tables existantes (dans l'ordre inverse des dépendances)
DROP TABLE IF EXISTS transferts CASCADE;
DROP TABLE IF EXISTS inscriptions CASCADE;
DROP TABLE IF EXISTS niveauClasses CASCADE;
DROP TABLE IF EXISTS classes CASCADE;
DROP TABLE IF EXISTS niveaux CASCADE;
DROP TABLE IF EXISTS eleves CASCADE;
DROP TABLE IF EXISTS responsables CASCADE;
DROP TABLE IF EXISTS utilisateurs CASCADE;
DROP TABLE IF EXISTS roles CASCADE;
DROP TABLE IF EXISTS etablissements CASCADE;
DROP TABLE IF EXISTS anneeScolaires CASCADE;
DROP TABLE IF EXISTS statutsTransfert CASCADE;

-- Suppression des types ENUM s'ils existent
DROP TYPE IF EXISTS type_bourse CASCADE;
DROP TYPE IF EXISTS type_sexe CASCADE;
DROP TYPE IF EXISTS type_statut_inscription CASCADE;

-- 1. TYPES ENUMÉRÉS

-- Type pour les bourses scolaires
CREATE TYPE type_bourse AS ENUM ('AUCUNE', 'PARTIELLE', 'TOTALE', 'COMPLETE');

-- Type pour le sexe
CREATE TYPE type_sexe AS ENUM ('M', 'F');

-- Type pour le statut d'inscription
CREATE TYPE type_statut_inscription AS ENUM ('EN ATTENTE', 'INSCRIT', 'NON AFFECTE');

-- 2. TABLES FONDAMENTALES (SANS DÉPENDANCES)

-- Table des Rôles utilisateurs
CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

-- Table des Responsables légaux (Parents / Tuteurs)
CREATE TABLE responsables (
    id SERIAL PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    telephone VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100),
    adresse VARCHAR(255)
);

-- Table des Établissements scolaires
CREATE TABLE etablissements (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

-- Table des Années Scolaires
CREATE TABLE anneeScolaires (
    id SERIAL PRIMARY KEY,
    annee VARCHAR(50) NOT NULL UNIQUE,
    actif INT NOT NULL DEFAULT 0 CHECK (actif IN (0, 1))
);

-- Table des Niveaux (de CI jusqu'à Terminale)
CREATE TABLE niveaux (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

-- Table des Classes (Lettres : A, B, C, D...)
CREATE TABLE classes (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

-- Table des Statuts de transfert
CREATE TABLE statutsTransfert (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

-- 3. TABLES AVEC CLÉS ÉTRANGÈRES

-- Table des Utilisateurs du système
CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL REFERENCES roles(id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- Table des Élèves (avec documents et photos)
CREATE TABLE eleves (
    id SERIAL PRIMARY KEY,
    prenom VARCHAR(50) NOT NULL,
    nom VARCHAR(50) NOT NULL,
    nom_complet VARCHAR(100) NOT NULL,
    sexe type_sexe NOT NULL,
    date_naissance DATE NOT NULL,
    lieu_naissance VARCHAR(100),
    matricule VARCHAR(50) NOT NULL UNIQUE,
    photo_identite VARCHAR(255),               -- Photo d'identité
    extrait_naissance VARCHAR(255),            -- Photo/Scan de l'extrait de naissance
    certificat_naissance VARCHAR(255),         -- Photo/Scan du certificat de naissance ou médical
    bulletins TEXT[] DEFAULT '{}',             -- Tableau de photos/scans des anciens bulletins
    id_responsable INT NOT NULL REFERENCES responsables(id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- Table d'association : niveauClasses (Association Niveaux <-> Classes <-> Établissement)
CREATE TABLE niveauClasses (
    id SERIAL PRIMARY KEY,
    id_niveau INT NOT NULL REFERENCES niveaux(id) ON UPDATE CASCADE ON DELETE CASCADE,
    id_classe INT NOT NULL REFERENCES classes(id) ON UPDATE CASCADE ON DELETE CASCADE,
    id_etablissement INT NOT NULL REFERENCES etablissements(id) ON UPDATE CASCADE ON DELETE CASCADE,
    nom VARCHAR(100),                          -- Ex: "CI A", "CP B", "6ème A", "Terminale S1 A"
    CONSTRAINT unique_niveau_classe_etablissement UNIQUE (id_niveau, id_classe, id_etablissement)
);

-- Table des Inscriptions
CREATE TABLE inscriptions (
    id SERIAL PRIMARY KEY,
    id_eleve INT NOT NULL REFERENCES eleves(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_etablissement INT NOT NULL REFERENCES etablissements(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_niveau_classe INT NOT NULL REFERENCES niveauClasses(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_annee INT NOT NULL REFERENCES anneeScolaires(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_utilisateur INT NOT NULL REFERENCES utilisateurs(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    bourse type_bourse NOT NULL DEFAULT 'AUCUNE',
    statut_inscription type_statut_inscription NOT NULL DEFAULT 'EN ATTENTE',
    date_inscription TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT unique_inscription_eleve_annee UNIQUE (id_eleve, id_annee)
);

-- Table des Transferts d'élèves
CREATE TABLE transferts (
    id SERIAL PRIMARY KEY,
    id_inscription INT NOT NULL REFERENCES inscriptions(id) ON UPDATE CASCADE ON DELETE CASCADE,
    etablissement_sortant VARCHAR(100),
    etablissement_entrant VARCHAR(100),
    id_statut INT REFERENCES statutsTransfert(id) ON UPDATE CASCADE ON DELETE SET NULL,
    date_transfert DATE NOT NULL DEFAULT CURRENT_DATE
);

-- 4. INSERTION DES DONNÉES DE DÉPART (SEED DATA)

-- Rôles
INSERT INTO roles (nom) VALUES
('Administrateur'),
('Secrétaire'),
('Enseignant'),
('Surveillant');

-- Utilisateurs
INSERT INTO utilisateurs (nom_complet, login, role_id, password) VALUES
('Ndiaye Mariama', 'admin@gmail.com', 1, '123456'),
('Ba Awa', 'secretaire@gmail.com', 2, '123456'),
('Fall Ibrahima', 'enseignant@gmail.com', 3, '123456'),
('Sow Fatou', 'surveillant@gmail.com', 4, '123456');

-- Responsables
INSERT INTO responsables (nom_complet, telephone, email, adresse) VALUES 
('Marieme Fall', '771234560', 'marieme.fall@gmail.com', 'Dakar, Médina'),
('Khadidiatou Sy', '781234567', 'khadidiatou.sy@gmail.com', 'Dakar, Mermoz'),
('Ibrahima Tidjane', '771234567', 'ibrahima.tidjane@gmail.com', 'Dakar, Parcelles'),
('Babacar Diop', '780234567', 'babacar.diop@gmail.com', 'Pikine, Tally Bou Mack'),
('Saliou Mbaye', '789234567', 'saliou.mbaye@gmail.com', 'Guédiawaye, Hamo');

-- Niveaux (du CI jusqu'à la Terminale)
INSERT INTO niveaux (nom) VALUES
('CI'),
('CP'),
('CE1'),
('CE2'),
('CM1'),
('CM2'),
('6eme'),
('5eme'),
('4eme'),
('3eme'),
('Seconde'),
('Premiere'),
('Terminale');

-- Classes (Lettres)
INSERT INTO classes (nom) VALUES
('A'),
('B'),
('C'),
('D');

-- Établissements
INSERT INTO etablissements (nom) VALUES 
('Al Amal'),
('Lycée Moderne');

-- Années Scolaires
INSERT INTO anneeScolaires (annee, actif) VALUES
('2024-2025', 0),
('2025-2026', 1),
('2026-2027', 0);

-- Associations NiveauClasses pour l'établissement 1 (Al Amal)
INSERT INTO niveauClasses (id_niveau, id_classe, id_etablissement, nom) VALUES
(1, 1, 1, 'CI A'),
(1, 2, 1, 'CI B'),
(2, 1, 1, 'CP A'),
(2, 2, 1, 'CP B'),
(3, 1, 1, 'CE1 A'),
(3, 2, 1, 'CE1 B'),
(4, 1, 1, 'CE2 A'),
(5, 1, 1, 'CM1 A'),
(6, 1, 1, 'CM2 A'),
(7, 1, 1, '6eme A'),
(8, 1, 1, '5eme A'),
(9, 1, 1, '4eme A'),
(10, 1, 1, '3eme A'),
(11, 1, 1, 'Seconde A'),
(12, 1, 1, 'Premiere A'),
(13, 1, 1, 'Terminale A');

-- Statuts de Transfert
INSERT INTO statutsTransfert (nom) VALUES 
('EN ATTENTE'),
('VALIDE'),
('REFUSE');

-- Élèves (avec photos, extrait, certificat et tableau de bulletins)
INSERT INTO eleves (prenom, nom, nom_complet, sexe, date_naissance, lieu_naissance, matricule, photo_identite, extrait_naissance, certificat_naissance, bulletins, id_responsable) VALUES 
('Awa', 'Fall', 'Fall Awa', 'F', '2010-05-15', 'Dakar', 'MAT003', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', ARRAY['https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg'], 1),
('Mariama', 'Ba', 'Ba Mariama', 'F', '2010-06-15', 'Saint-Louis', 'MAT005', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', ARRAY['https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg'], 2),
('Chiekh', 'Tidjane', 'Tidjane Chiekh', 'M', '2010-04-15', 'Thiès', 'MAT004', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', ARRAY['https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg'], 3),
('Mouhamed', 'Diop', 'Diop Mouhamed', 'M', '2010-05-12', 'Dakar', 'MAT001', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', ARRAY['https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg'], 4),
('Aissatou', 'Ndiaye', 'Ndiaye Aissatou', 'F', '2010-05-15', 'Dakar', 'MAT002', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', ARRAY['https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg', 'https://i.pinimg.com/1200x/95/af/86/95af86fa9ef8282785b75ec2bdb0c805.jpg'], 5);

-- Inscriptions (avec bourse, statut et association niveauClasse)
INSERT INTO inscriptions (id_eleve, id_etablissement, id_niveau_classe, id_annee, id_utilisateur, bourse, statut_inscription) VALUES 
(1, 1, 9, 2, 1, 'TOTALE', 'INSCRIT'),       -- Fall Awa -> CM2 A (id=9)
(2, 1, 9, 2, 1, 'PARTIELLE', 'INSCRIT'),    -- Ba Mariama -> CM2 A (id=9)
(3, 1, 3, 2, 1, 'AUCUNE', 'INSCRIT'),       -- Tidjane Chiekh -> CP A (id=3)
(4, 1, 1, 2, 1, 'AUCUNE', 'NON AFFECTE'),   -- Diop Mouhamed -> CI A (id=1)
(5, 1, 1, 2, 1, 'COMPLETE', 'EN ATTENTE');  -- Ndiaye Aissatou -> CI A (id=1)

-- 5. REQUÊTES DE TEST & VÉRIFICATION

-- Vue globale des inscriptions avec toutes les jointures
SELECT 
    i.id AS inscription_id,
    e.id AS eleve_id,
    e.nom_complet AS nom_eleve,
    e.matricule,
    e.sexe,
    e.date_naissance,
    e.photo_identite,
    e.extrait_naissance,
    e.certificat_naissance,
    e.bulletins,
    r.id AS responsable_id,
    r.nom_complet AS nom_responsable,
    r.telephone AS telephone_responsable,
    r.email AS email_responsable,
    r.adresse AS adresse_responsable,
    n.nom AS niveau,
    c.nom AS classe,
    nc.nom AS niveau_classe,
    et.id AS etablissement_id,
    et.nom AS etablissement,
    an.id AS annee_id,
    an.annee AS annee_scolaire,
    i.bourse,
    i.statut_inscription,
    i.date_inscription,
    u.id AS utilisateur_id,
    u.nom_complet AS nom_utilisateur,
    u.login,
    ro.nom AS nom_role
FROM inscriptions i
INNER JOIN eleves e ON e.id = i.id_eleve
INNER JOIN responsables r ON r.id = e.id_responsable
INNER JOIN niveauClasses nc ON nc.id = i.id_niveau_classe
INNER JOIN niveaux n ON n.id = nc.id_niveau
INNER JOIN classes c ON c.id = nc.id_classe
INNER JOIN etablissements et ON et.id = i.id_etablissement
INNER JOIN anneeScolaires an ON an.id = i.id_annee
INNER JOIN utilisateurs u ON u.id = i.id_utilisateur
INNER JOIN roles ro ON ro.id = u.role_id
WHERE i.id_annee = 2;


select * from inscriptions;