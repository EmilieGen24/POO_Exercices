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
    $pikatchu = new Pokemon ("pikatchu", 250, "feu", 10);

    $pikatchu->setPokedex();

    echo $pikatchu->getPokedex();

    ?>
    
</body>
</html>