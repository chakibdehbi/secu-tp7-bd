<?php
// exo 14 : mise à jour des données reçues de formUpdate.php (voir cours slides 96-99)
require 'db.php'; // connexion PDO (voir cours slides 80-82)

// Récupérer les valeurs du formulaire (voir cours slide 99)
// Les noms valId, valNom, valPrenom, valPoints sont imposés par l'énoncé TP slide 36
$id     = $_POST["valId"];
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Construire la requête paramétrée UPDATE (voir cours slide 99)
$sql  = "UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id";
$stmt = $pdo->prepare($sql);

// Exécution de la requête (voir cours slide 99)
$stmt->execute(["id"=>$id, "nom"=>$nom, "prenom"=>$prenom, "points"=>$points]);

// Redirection vers la page principale (voir cours slide 99 et énoncé TP slide 37)
header('Location: index.html');
exit;
