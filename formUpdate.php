<?php /* exo 14 : formulaire de mise à jour, sans CSS ni JS (voir énoncé TP slide 36 et cours slide 97) */ ?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier une personne</title></head>
<body>
<!-- Form Action="updatePerson.php" Method="POST" (voir énoncé TP slide 36 et cours slide 98) -->
<form action="updatePerson.php" method="POST">
    <p>id: <input type="text" name="valId" id="form_id"></p>
    <p>Nom: <input type="text" name="valNom" id="form_nom"></p>
    <p>Prénom: <input type="text" name="valPrenom" id="form_prenom"></p>
    <p>Points: <input type="text" name="valPoints" id="form_points"></p>
    <input type="submit" value="Edit">
</form>
</body>
</html>
