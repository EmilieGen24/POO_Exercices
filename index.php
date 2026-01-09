<?php include("Voiture.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
    // on crée la donnée
    $clio = new Voiture("verte", 5, 60, 50);
    $mustang = new Voiture ();
   
    // En public : $clio->couleur="rouge";
    // En public : $clio->nbPortes=3;

    // En private :
    
    $clio->setCouleur("verte");
    $clio->setNbPortes(5);
    $clio->setKm(20);
    $clio->setEssence(45);
    $clio->setFeu("allumer");
    $clio->setTableau("allumer");


    

    echo "La voiture est " . $clio->getCouleur() . " avec " . $clio->getNbPortes() . " portes" . " a roulé " . $clio->getKm() . " km";
    echo "<br>";
    echo $clio->getEssence();
    echo "<br>";
    echo "Les feux sont " . $clio->getFeu();
    echo "<br>";
    echo $clio->getTableau();

    // echo "La voiture est " . $mustang->couleur . " et elle a " . $mustang->nbPortes . " portes" ;
    
    // On appelle la fonction
    // $clio->rouler();
    
    
    ?>
    
</body>
</html>