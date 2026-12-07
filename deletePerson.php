<?php
// exo 15 : suppression de la personne dont l'id vient de formDelete.php (voir cours slides 101-103)
require 'db.php'; // connexion PDO (voir cours slides 80-82)

// Récupérer la valeur du formulaire (voir cours slide 103)
// Le nom valId est imposé par l'énoncé TP slide 40
$id = $_POST["valId"];

// Construire la requête paramétrée DELETE (voir cours slide 103)
$sql  = "DELETE FROM person WHERE id=:id";
$stmt = $pdo->prepare($sql);

// Exécution de la requête (voir cours slide 103)
$stmt->execute(["id"=>$id]);

// Redirection vers la page principale (voir cours slide 103)
header('Location: index.html');
exit;
