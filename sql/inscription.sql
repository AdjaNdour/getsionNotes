
CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL REFERENCES roles(id) ON UPDATE CASCADE ON DELETE RESTRICT
);
Alter table utilisateurs
RENAME column nomComplet to nom_complet;

CREATE TABLE responsables (
    id SERIAL PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    telephone VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    adresse VARCHAR(255),
    bourse VARCHAR(50) DEFAULT 'aucune'
);

CREATE TABLE eleves (
    id SERIAL PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    prenom VARCHAR(50),
    nom VARCHAR(50),
    sexe VARCHAR(10),
    date_naissance DATE NOT NULL,
    lieu_naissance VARCHAR(100),
    matricule VARCHAR(50) NOT NULL UNIQUE,
    id_responsable INT NOT NULL REFERENCES responsables(id) ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE etablissements (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE anneeScolaires (
    id SERIAL PRIMARY KEY,
    annee VARCHAR(50) NOT NULL UNIQUE,
    actif INT NOT NULL DEFAULT 0
);

CREATE TABLE classes (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    niveau VARCHAR(50) DEFAULT 'Primaire',
    id_etablissement INT NOT NULL REFERENCES etablissements(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT unique_classe_etablissement UNIQUE (nom, id_etablissement)
);

CREATE TABLE statutsTransfert (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE inscriptions (
    id SERIAL PRIMARY KEY,
    id_eleve INT NOT NULL REFERENCES eleves(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_etablissement INT NOT NULL REFERENCES etablissements(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_classe INT NOT NULL REFERENCES classes(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_annee INT NOT NULL REFERENCES anneescolaires(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    id_utilisateur INT NOT NULL REFERENCES utilisateurs(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    statut_inscription VARCHAR(30) NOT NULL DEFAULT 'EN ATTENTE' CHECK (statut_inscription IN ('EN ATTENTE', 'INSCRIT', 'NON AFFECTE')),
    date_inscription TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT unique_inscription_eleve_annee UNIQUE (id_eleve, id_annee)
);

Alter table inscriptions
add column id_etablissement INT REFERENCES etablissements(id);

update inscriptions set id_etablissement = 1;

CREATE TABLE transferts (
    id SERIAL PRIMARY KEY,
    id_inscription INT NOT NULL REFERENCES inscriptions(id) ON UPDATE CASCADE ON DELETE CASCADE,
    etablissement_sortant VARCHAR(50),
    etablissement_entrant VARCHAR(50),
    id_statut INT REFERENCES statutsTransfert(id) ON UPDATE CASCADE ON DELETE SET NULL,
    date_transfert DATE NOT NULL DEFAULT CURRENT_DATE
);



INSERT INTO roles (nom) VALUES
('Administrateur'),
('Secrétaire'),
('Enseignant'),
('Surveillant');

INSERT INTO utilisateurs (nom_complet, login, role_id, password) VALUES
('Ndiaye Mariama', 'admin@gmail.com', 1, '123456'),
('Ba Awa', 'secretaire@gmail.com', 2, '123456'),
('Fall Ibrahima', 'enseignant@gmail.com', 3, '123456'),
('Sow Fatou', 'surveillant@gmail.com', 4, '123456');

INSERT INTO responsables (nom_complet, telephone) VALUES 
('Marieme Fall', '771234560'),
('Khadidiatou Sy', '781234567'),
('Ibrahima Tidjane', '771234567'),
('Babacar Diop', '780234567'),
('Saliou Mbaye', '789234567');

INSERT INTO eleves (nom_complet, matricule, date_naissance, id_responsable) VALUES 
('Fall Awa', 'MAT003', '2010-05-15', 1),
('Ba Mariama', 'MAT005', '2010-06-15', 2),
('Tidjane Chiekh', 'MAT004', '2010-04-15', 3),
('Diop Mouhamed', 'MAT001', '2010-05-12', 4),
('Ndiaye Aissatou', 'MAT002', '2010-05-15', 5);

INSERT INTO etablissements (nom) VALUES 
('Al Amal'); 

INSERT INTO anneeScolaires (annee, actif) VALUES
('2024-2025', 0),
('2025-2026', 0),
('2026-2027', 1);

INSERT INTO classes (nom, id_etablissement) VALUES 
('CI A',1),
('CP A',1),
('CE1 A',1),
('CE2 A',1),
('CM1 A',1),
('CM2 A',1);

INSERT INTO statutsTransfert (nom) VALUES 
('EN ATTENTE'),
('VALIDE'),
('REFUSE');

INSERT INTO inscriptions (id_eleve, id_classe, id_annee, id_utilisateur, statut_inscription) VALUES 
(1, 6, 2, 1, 'INSCRIT'),
(2, 6, 2, 1, 'INSCRIT'),
(3, 2, 2, 1, 'INSCRIT'),
(4, 1, 2, 1, 'NON AFFECTE'),
(5, 1, 2, 1, 'EN ATTENTE');


SELECT 
    i.id AS inscription_id,
    e.id AS eleve_id,e.nom_complet AS nom_eleve,e.matricule,e.date_naissance,
    r.id AS responsable_id,r.prenom AS prenom_responsable,r.nom AS nom_responsable,r.telephone AS telephone_responsable,
    c.id AS classe_id,c.nom AS classe,
    et.id AS etablissement_id,et.nom AS etablissement,
    an.id AS annee_id,an.annee AS annee_scolaire,
    i.statut_inscription,i.date_inscription,
    u.id AS utilisateur_id,u.nom_complet AS nom_utilisateur,u.login,
    ro.id AS role_id,ro.nom AS nom_role
FROM inscriptions i
INNER JOIN eleves e ON e.id = i.id_eleve
INNER JOIN responsables r ON r.id = e.id_responsable
INNER JOIN classes c ON c.id = i.id_classe
INNER JOIN etablissements et ON et.id = c.id_etablissement
INNER JOIN anneescolaires an ON an.id = i.id_annee
INNER JOIN utilisateurs u ON u.id = i.id_utilisateur
INNER JOIN roles ro ON ro.id = u.role_id
WHERE i.id_annee = 2;

select * from anneeScolaires;
UPDATE anneeScolaires set actif = 0 where id=3;