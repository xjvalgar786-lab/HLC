<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

    $primerNumero = $_GET['num1'];
    $segundoNumero = $_GET['num2'];
    $arrayCienNumerosAleatorios;
    for($i=0; $i<100; $i++){
        $arrayCienNumerosAleatorios[$i] = rand(0,20);
        if($arrayCienNumerosAleatorios[$i] == $primerNumero ){
            $arrayCienNumerosAleatorios[$i] = $segundoNumero;
            echo '<span style="color:red;">' . $arrayCienNumerosAleatorios[$i] . '</span>' . ",";
        }else{
            echo $arrayCienNumerosAleatorios[$i] . ",";
        }
        
    }
   


    ?>
</body>
</html>