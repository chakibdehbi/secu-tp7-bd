-- exo 4 : création de la base de données (voir cours slides 33 et 39)
CREATE DATABASE IF NOT EXISTS db_persons;

-- exo 5 : lister les bases de données (voir énoncé TP slide 13)
SHOW DATABASES;

-- exo 6 : sélectionner la BD (voir énoncé TP slide 15)
USE db_persons;

-- exo 6 : création de la table person (voir cours slides 34 et 39)
CREATE TABLE IF NOT EXISTS person (id INT PRIMARY KEY,
                                   nom VARCHAR(20),
                                   prenom VARCHAR(20),
                                   points FLOAT);

-- exo 7 : lister les tables (voir énoncé TP slide 17)
SHOW TABLES;

-- exo 8 : lire une table avec LIMIT (voir énoncé TP slide 19)
SELECT table_catalog, table_name, avg_row_length FROM information_schema.partitions LIMIT 5;
SELECT table_name FROM information_schema.partitions LIMIT 5;

-- exo 9 : structure d'une table (voir énoncé TP slide 21)
DESCRIBE person;

 -- Exo 10 : CRUD, langage de manipulation des données (voir cours slide 46)
INSERT INTO person VALUES (1, "nom1", "prenom1", 5);       -- INSERT : insérer une ligne
INSERT INTO person VALUES (2, "nom2", "prenom2", 10);
INSERT INTO person VALUES (3, "nom3", "prenom3", 15);
SELECT * FROM person;                                      -- SELECT : lire toutes les colonnes
SELECT nom, prenom FROM person;                            -- SELECT : lire 2 colonnes
UPDATE person SET points = 12 WHERE id = 2;                -- UPDATE : modifier une ligne
SELECT * FROM person;
DELETE FROM person WHERE id = 3;                           -- DELETE : supprimer une ligne
SELECT * FROM person;
