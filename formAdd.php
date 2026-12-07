<?php /* exo 13 : formulaire d'insertion, sans CSS ni JS (voir énoncé TP slide 32 et cours slide 91) */ ?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Ajouter une personne</title></head>
<body>
<!-- Form Action="addPerson.php" Method="POST" (voir énoncé TP slide 32 et cours slide 91) -->
<form action="addPerson.php" method="POST">
    <p>Nom: <input type="text" name="valNom" id="form_nom"></p>
    <p>Prénom: <input type="text" name="valPrenom" id="form_prenom"></p>
    <p>Points: <input type="text" name="valPoints" id="form_points"></p>
    <input type="submit" value="Insérer">
</form>
</body>
</html>
