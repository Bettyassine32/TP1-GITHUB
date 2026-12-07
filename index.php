<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des etudiants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Ajouter un etudiant</h2>

<form action="ajouter.php" method="POST">

    <label>Nom :</label>
    <input type="text" name="nom" required>

    <label>Prenom :</label>
    <input type="text" name="prenom" required>

    <label>Age :</label>
    <input type="number" name="age" required>

    <label>Adresse :</label>
    <input type="text" name="adresse">

    <label>Classe :</label>
    <input type="text" name="classe" required>

    <button type="submit">Ajouter l'étudiant</button>

</form>

</body>
</html>