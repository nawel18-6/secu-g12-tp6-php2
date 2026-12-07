<?php
// Ouverture de la session pour retrouver les variables de index.php (les slides 125-126)
session_start();

unset($_SESSION['persons']);
//creation d'un tableau associatif de personnes avec nom, prénom et points si la session est vide, (le slide 64)
if (!array_key_exists('persons', $_SESSION)) {
    $_SESSION['persons'] = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15],
    ];
}
//initialisation des variables ,slide 60
$persons = $_SESSION['persons'];
$sum = 0;
$i = 0;


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>TP6 - Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div id="table_container">
        <table>
            <!-- //en-tete : classes col_number, col_text, col_text, col_number, col_chkbox  -->
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
                <th class="col_chkbox">Select</th>
            </tr>
            <?php
            //une boucle foreach pour remplir le tableau html,(slide 70) 
            foreach ($persons as $info) {
                $nom = $info['nom'] ?? '';
                $prenom = $info['prenom'] ?? '';
                $points = (int) ($info['points'] ?? 0);

                $sum += $points;
                $i++;




                //affichage des lignes du tableau html avec des echos(slide 27,61)

                echo "<tr>";

                echo "<td class='col_number'>" . $i . "</td>";
                echo "<td class='col_text'>" . $nom . "</td>";
                echo "<td class='col_text'>" . $prenom . "</td>";
                echo "<td class='col_number'>" . $points . "</td>";
                echo "<td class='col_chkbox'><input type='checkbox'></td>";

                echo "</tr>";;
            }
            ?>
        </table>

        <div id="container_summary">
            <p id="p1"><?php echo $i; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $sum; ?></p>
        </div>

        <div id="container_btn">
            <!--  envoi avec POST vers dataJson.php vu dans les slides 90-93 -->
            <form action="dataJson.php" method="POST" target="_blank">
                <input type="submit" value="Console Tableau" class="btn_consol">
            </form>

            <!--  envoi avec POST vers formDelete.php vu dans les slides 90-93 -->

            <form action="formDelete.php" method="POST" target="_blank">
                <input type="submit" value="supprimer" class="btn_del">
            </form>

            <!--  envoi avec POST vers formAdd.php vu dans les slides 90-93 -->

            <form action="formAdd.php" method="POST" target="_blank">
                <input type="submit" value="ajouter" class="btn_add">
            </form>
        </div>
    </div>
</body>

</html>