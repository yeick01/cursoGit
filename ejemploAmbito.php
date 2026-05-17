<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $nombre="Stiven";

    function dameNombre(){
        $nombre="Merry";
    }


    echo $nombre;
    //para convertir una variable global en local se utiliza la palabra reservada global seguida del nombre de la variable, pero es recomendable no hacerlo ya que puede generar confusiones y errores en el código
    //sedebe utilizar detro de la funcion para hacer golal la que esta afuera
    ?>
</body>
</html>