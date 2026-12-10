<?php
// Ouverture de la session pour modifier $persons, $lignes et $points  (slides 125-126)
session_start();

// acces seulement en post et avec une session : $_SERVER (slide 77), || (slide 66), if (slide 67)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['persons'])) {
    header('Location: index.php');   // redirection (enonce, slide 8)
    exit;
}

// fonction avec parametre et retour (slide 71)
// la superglobale post est accessible dans la fonction (slides 76 et 91-93)
function lirePost(string $cle): string {
    if (isset($_POST[$cle]) && is_string($_POST[$cle])) {
        return trim($_POST[$cle]);
    }
    return ''; 
}

// recuperation de l'id saisi (slides 91-93)
$id = lirePost('id');

//  count (slide 65)
$lignes = count($_SESSION['persons']);

// validation cote serveur : l'id doit etre un entier positif (slide 67)
if ($id === '' || !ctype_digit($id)) {
    $_SESSION['error'] = "L'ID doit être un entier positif.";
    header('Location: formDelete.php');
    exit;
}

// casting en entier (slide 62)
$id = (int) $id;

// validation cote serveur : l'id doit exister
if ($id < 1 || $id > $lignes) {
    $_SESSION['error'] = "Aucune ligne ne porte l'ID " . $id . ".";
    header('Location: formDelete.php');
    exit;
}

// suppression : la ligne n°id est a l'index id - 1 (slide 63)
unset($_SESSION['persons'][$id - 1]);

// array_values reindexe le tableau (slide 65)
$_SESSION['persons'] = array_values($_SESSION['persons']);

header('Location: index.php');
exit;