<?php /* exo 15 : formulaire de suppression, sans CSS ni JS (voir énoncé TP slide 40 et cours slide 102) */ ?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Supprimer une personne</title></head>
<body>
<!-- Form Action="deletePerson.php" Method="POST" (voir énoncé TP slide 40 et cours slide 102) -->
<form action="deletePerson.php" method="POST">
    <p>id: <input type="text" name="valId" id="form_id"></p>
    <input type="submit" value="Supprimer">
</form>
</body>
</html>
