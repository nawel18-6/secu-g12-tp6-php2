<?php
session_start();

//  retour a index.php (slide 67)
if (!isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

$persons = $_SESSION['persons'];
$lignes  = count($persons);

//  boucle foreach (slide 69) 
$points = 0;
foreach ($persons as $person) {
    $points = $points + $person['points'];
}

// encodage json de persons, lignes et points (slides 131-132)
// tableau associatif (slide 64)
$json = json_encode(
    array('data' => $persons, 'lignes' => $lignes, 'points' => $points),
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau (JSON)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="table_container">
    <!-- affichage du json : htmlspecialchars (slides 129-130) -->
    <div class="json-box"><?php echo htmlspecialchars($json); ?></div>
    <div class="controls">
        <a href="index.php" class="btn btn-blue">Retour</a>
    </div>
</div>
</body>
</html>