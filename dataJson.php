<?php
// exo 16 : renvoie le contenu de la table person en JSON (voir énoncé TP slide 44)
require 'db.php'; // connexion PDO (voir cours slides 80-82)

// L'en-tête indique au navigateur que la réponse est du JSON
header('Content-Type: application/json; charset=utf-8');

// Lecture de toutes les lignes (voir cours slides 83-84)
$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

// Résultats dans un tableau associatif (voir cours slide 84)
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Conversion des types pour avoir de vrais nombres en JSON
foreach ($persons as &$p) {
    $p['id']     = (int) $p['id'];
    $p['points'] = (float) $p['points'];
}

// Encodage JSON de la liste (voir énoncé TP slide 44)
echo json_encode($persons);
