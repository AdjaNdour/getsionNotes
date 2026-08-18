CREATE TABLE anneeScolaires (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(30) UNIQUE NOT NULL,
    date DATE DEFAULT CURRENT_DATE,
    actif INT DEFAULT 0
);

CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    nomRole VARCHAR(50) NOT NULL
);

CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    telephone VARCHAR(30) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role_id INT REFERENCES roles(id),
    password VARCHAR(255)
);

CREATE TABLE eleves (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    matricule VARCHAR(30) UNIQUE NOT NULL,
    nom_complet_responsable VARCHAR(50) NOT NULL,
    telephone_responsable VARCHAR(30) UNIQUE NOT NULL
);

CREATE TABLE classes (
    id SERIAL PRIMARY KEY,
    nomClasse VARCHAR(30) UNIQUE NOT NULL
);

CREATE TABLE etablissements (
    id SERIAL PRIMARY KEY,
    nomEtablissement VARCHAR(50) NOT NULL
);

CREATE TABLE statuts (
    id SERIAL PRIMARY KEY,
    nomStatut VARCHAR(50) NOT NULL
);

CREATE TABLE inscriptions (
    id SERIAL PRIMARY KEY,
    statut_id INT REFERENCES statuts(id),
    annee_id INT REFERENCES anneeScolaires(id) ON DELETE CASCADE,
    eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT REFERENCES classes(id) ON DELETE CASCADE,
    etablissement_id INT REFERENCES etablissements(id) ON DELETE CASCADE
);

CREATE TABLE typeTransfert (
    id SERIAL PRIMARY KEY,
    nomType VARCHAR(50) NOT NULL
);

CREATE TABLE transfert (
    id SERIAL PRIMARY KEY,
    typeTransfert_id INT REFERENCES typeTransfert(id),
    id_utilisateur int REFERENCES utilisateurs(id),
    inscription_id INT REFERENCES inscriptions(id) ON DELETE CASCADE
);


INSERT INTO roles (nomRole) VALUES
('Administrateur'),
('Secrétaire'),
('Enseignant'),
('Surveillant');


INSERT INTO utilisateurs (nom, prenom, telephone, email, role_id, password) VALUES
('Ndiaye', 'Mariama', '770000001', 'admin@gmail.com', 1, '123456'),
('Ba', 'Awa', '770000002', 'secretaire@gmail.com', 2, '123456'),
('Fall', 'Ibrahima', '770000003', 'enseignant@gmail.com', 3, '123456'),
('Sow', 'Fatou', '770000004', 'surveillant@gmail.com', 4, '123456');


INSERT INTO anneeScolaires (nom, date, actif) VALUES
('2024-2025', '2024-10-01', 0),
('2025-2026', '2025-10-01', 0),
('2026-2027', '2026-10-01', 1);


INSERT INTO classes (nomClasse) VALUES
('CI A'),
('CP A'),
('CE1 A'),
('CE2 A'),
('CM1 A'),
('CM2 A');


INSERT INTO etablissements (nomEtablissement) VALUES
('Primaire Al Amal');


INSERT INTO statuts (nomStatut) VALUES
('Inscrit'),
('Réinscrit'),
('Non Affecté'),
('En Attente'),
('Transféré'),
('Abandonné');


INSERT INTO eleves
(nom, prenom, matricule, nom_complet_responsable, telephone_responsable)
VALUES
('Fall', 'Awa', 'MAT003', 'Marieme Fall', '780000003'),
('Ba', 'Mariama', 'MAT005', 'Khadijatou Sy', '780000005'),
('Tidjane', 'Chiekh', 'MAT004', 'Ibrahima Tidjane', '780000004'),
('Diop', 'Mouhamed', 'MAT001', 'Babacar Diop', '780000001'),
('Ndiaye', 'Aissatou', 'MAT002', 'Saliou Ndiaye', '780000002');



INSERT INTO inscriptions
(statut_id, annee_id, eleve_id, classe_id, etablissement_id)
VALUES
(1, 3, 1, 6, 1),
(1, 3, 2, 6, 1),
(1, 3, 3, 2, 1),
(3, 3, 4, 1, 1),
(4, 3, 5, 1, 1);



INSERT INTO typeTransfert (nomType) VALUES
('Entrée'),
('Sortie');



SELECT * FROM anneeScolaires;
SELECT * FROM roles;
SELECT * FROM utilisateurs;
SELECT * FROM classes;
SELECT * FROM eleves;
SELECT * FROM etablissements;
SELECT * FROM statuts;
SELECT * FROM inscriptions;
SELECT * FROM typeTransfert;
SELECT * FROM transfert;

