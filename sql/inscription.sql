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
    telephone_responsable VARCHAR(30) UNIQUE NOT NULL,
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

CREATE TABLE typeTransfert (string|null
    id SERIAL PRIMARY KEY,
    nomType VARCHAR(50) NOT NULL
);
CREATE TABLE transfert (
    id SERIAL PRIMARY KEY,
    typeTransfert_id INT REFERENCES typeTransfert(id),
    id_utilisateur int REFERENCES utilisateurs(id),
    inscription_id INT REFERENCES inscriptions(id) ON DELETE CASCADE
);

SELECT * FROM anneeScolaires;

SELECT * FROM roles;

SELECT * FROM utilisateurs;

SELECT * FROM classes;

SELECT * FROM eleves;

SELECT * FROM inscriptions;

SELECT * FROM transfert;
