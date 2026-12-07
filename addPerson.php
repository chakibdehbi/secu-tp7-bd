<?php
// exo 13 : insertion des données reçues de formAdd.php (voir cours slides 91-94)
require 'db.php'; // connexion PDO (voir cours slides 80-82)

// Récupérer les valeurs du formulaire (voir cours slide 92)
// Les noms valNom, valPrenom, valPoints sont imposés par l'énoncé TP slide 32
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// La table person n'a pas d'AUTO_INCREMENT (énoncé TP slide 15) : on calcule le prochain id
$id = $pdo->query("SELECT COALESCE(MAX(id), 0) + 1 FROM person")->fetchColumn();

// Construire la requête paramétrée (voir cours slide 92)
$sql  = "INSERT INTO person (id, nom, prenom, points) VALUES (:id, :nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);

// Exécution de la requête (voir cours slide 92)
$stmt->execute(["id"=>$id, "nom"=>$nom, "prenom"=>$prenom, "points"=>$points]);

// Redirection vers la page principale (voir cours slide 93 et énoncé TP slide 33)
header('Location: index.html');
exit;
