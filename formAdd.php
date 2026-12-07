<?php
// Ouverture de la session pour retrouver les variables de index.php (les slides 125-126)
session_start();


// recuperation du message d'erreur de addperson (slides 117-128)
$erreur = "";
if (isset($_SESSION['error'])) {   // condition if (slide 67)
    $erreur = $_SESSION['error'];
    unset($_SESSION['error']);     
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

    <!-- envoi avec la methode post vers addPerson.php (slides 90-93) -->
    <form action="addPerson.php" method="post">
        <div class="form_group">
            <label class="form_label" for="form_nom">Nom:</label>
            <input type="text" id="form_nom" name="nom" class="form_field">
        </div>
        <div class="form_group">
            <label class="form_label" for="form_prenom">Prénom:</label>
            <input type="text" id="form_prenom" name="prenom" class="form_field">
        </div>
        <div class="form_group">
            <label class="form_label" for="form_points">Points:</label>
            <input type="number" id="form_points" name="points" class="form_field">
        </div>
        <div class="form_buttons">
            <button type="submit" class="btn btn-blue">Ajouter</button>
           
            <a href="index.php" class="btn btn-blue">Annuler</a>
        </div>
    </form>
</div>
</body>
</html>
