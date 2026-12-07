<?php
include("connexion.php");

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$age = $_POST['age'];
$adresse = $_POST['adresse'];
$classe = $_POST['classe'];

$sql = "INSERT INTO etudiants
(nom, prenom, age, adresse, classe)
VALUES (?, ?, ?, ?, ?)";

$stmt = $connexion->prepare($sql);
$stmt->bind_param("ssiss", $nom, $prenom, $age, $adresse, $classe);

if ($stmt->execute()) {
    echo "Etudiant ajoute avec succes !";
} else {
    echo "Erreur lors de l'ajout.";
}

$stmt->close();
$connexion->close();
?>