<?php include("Voiture.php"); ?>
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

    // Exercicen VOITURE
    $clio = new Voiture("verte", 5, 60, 50);
  
    echo "La voiture est " . $clio->getCouleur() . " avec " . $clio->getNbPortes() . " portes" . " a roulé " . $clio->getKm() . " km";
    echo "<br>";
    echo $clio->getEssence();
    echo "<br>";
    echo "Les feux sont " . $clio->getFeu();
    echo "<br>";
    
    // On appelle la fonction
    $clio->rouler(45);
    $clio->allumerFeu();
    $clio->tdBord();
    $clio->fairePlein();
    echo "<br>";

    // Exercicen VOITURE
    $bulbizarre = new Pokemon ("bulbizarre", 50, "plante", 70, 2);
    $salameche = new Pokemon ("salameche", 30, "feu", 70, 2);
    $carapuce = new Pokemon ("salameche", 20, "eau", 70, 2);
    $chenipan = new Pokemon ("chenipan", 20, "insecte", 50, 2);

    
   $bulbizarre->pokedex();
   $bulbizarre->attaque($carapuce);

//    arene($bulbizarre,$carapuce);



    
    
    ?>
    
</body>
</html>