<?php
// Ouverture de la session pour modifier $persons, $lignes et $points  (les slides 125-126)
session_start();

// recuperation du message d'erreur venant de deleteperson (slides 117-128)
$erreur = "";
if (isset($_SESSION['error'])) {   // condition if (slide 67)
    $erreur = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="form_container" class="page_form">
    <?php
    // affiche l'erreur s'il y en a une (slide 67)
    if ($erreur !== "") {
        echo "<p class=\"error\">" . htmlspecialchars($erreur) . "</p>";
    }
    ?>

    <!-- envoi avec la methode post vers deletePerson.php (slides 90-93) -->
    <form action="deletePerson.php" method="post">
        <div class="form_group">
            <label class="form_label" for="form_id">ID:</label>
            <input type="number" id="form_id" name="id" class="form_field">
        </div>
        <div class="form_buttons">
            <button type="submit" class="btn btn-blue">Supprimer</button>
            <a href="index.php" class="btn btn-blue">Annuler</a>
        </div>
    </form>
</div>
</body>
</html> 