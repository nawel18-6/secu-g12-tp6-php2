<?php
// Ouverture de la session pour modifier $persons, $lignes et $points  (slides 125-126)
session_start();

// acces seulement en post et avec une session : $_SERVER (slide 77), || (slide 66), if (slide 67)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

// fonction avec parametre et retour (slide 71)
// la superglobale post est accessible dans la fonction (slides 76 et 91-93)
function lirePost($cle) { 
    if (isset($_POST[$cle]) && is_string($_POST[$cle])) {
        return trim($_POST[$cle]);   // trim enleve les espaces inutiles
    }
    return '';
}

// recuperation des champs (slides 91-93)
$nom    = lirePost('nom');
$prenom = lirePost('prenom');
$points = lirePost('points');

// validation cote serveur : tableau indexe (slide 63) et conditions (slide 67)
$erreurs = array();
if ($nom === '') {
    $erreurs[] = "Le nom est obligatoire.";
}
if ($prenom === '') {
    $erreurs[] = "Le prénom est obligatoire.";
}
// ctype_digit : (slides 129-130)
if ($points === '' || !ctype_digit($points) || strlen($points) > 9) {
    $erreurs[] = "Les points doivent être un entier positif.";
}

//count (slide 65)
if (count($erreurs) > 0) {
    $_SESSION['error'] = implode(' ', $erreurs);
    header('Location: formAdd.php');
    exit;
}

// ajout en fin de tableau (slide 63), casting en entier (slide 62)
$_SESSION['persons'][] = array(
    'nom'    => $nom,
    'prenom' => $prenom,
    'points' => (int) $points
);

header('Location: index.php');
exit;