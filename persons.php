<?php
// Exo 12 : afficher le contenu de la table PERSON (voir énoncé TP slide 30)
require 'db.php'; // connexion PDO (voir cours slides 80-82)

// Construction et exécution de la requête (voir cours slides 83-84)
$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person");
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Persons</title></head>
<body>
<h1>Result:</h1>
<table border="1">
<?php
// Parcours des résultats (tableau associatif) et affichage en tableau HTML (voir cours slides 84-85)
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
?>
    <tr>
        <td><?php echo htmlspecialchars($row['id']) ?></td>
        <td><?php echo htmlspecialchars($row['nom']) ?></td>
        <td><?php echo htmlspecialchars($row['prenom']) ?></td>
        <td><?php echo htmlspecialchars($row['points']) ?></td>
    </tr>
<?php
}
?>
</table>
</body>
</html>
