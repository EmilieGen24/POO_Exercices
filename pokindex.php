<?php include("Pokemon.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $bulbizarre = new Pokemon ("bulbizarre", 50, "plante", 70, 2);
    $salameche = new Pokemon ("salameche", 30, "feu", 70, 2);
    $carapuce = new Pokemon ("salameche", 20, "eau", 70, 2);
    $chenipan = new Pokemon ("chenipan", 20, "insecte", 50, 2);

    $bulbizarre->pokedex();
    echo "Le Pokemon";

    ?>
    
</body>
</html>