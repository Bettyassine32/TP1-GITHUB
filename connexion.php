<?php
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$basededonnees = "gestion_etudiants";

$connexion = new mysqli(
    $serveur,
    $utilisateur,
    $motdepasse,
    $basededonnees
);

if ($connexion->connect_error) {
    die("Erreur de connexion : " . $connexion->connect_error);
}
?>