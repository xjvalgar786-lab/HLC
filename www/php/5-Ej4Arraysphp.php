<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

    $arrayTemperaturas = [

        "Enero" => $_GET['Enero'],
        "Febrero" => $_GET['Febrero'],
        "Marzo" => $_GET['Marzo'],
        "Abril" => $_GET['Abril'],
        "Mayo" => $_GET['Mayo'],
        "Junio" => $_GET['Junio'],
        "Julio" => $_GET['Julio'],
        "Agosto" => $_GET['Agosto'],
        "Septiembre" => $_GET['Septiembre'],
        "Octubre" => $_GET['Octubre'],
        "Noviembre" => $_GET['Noviembre'],
        "Diciembre" => $_GET['Diciembre'],

    ];

    foreach($arrayTemperaturas as $mes => $temperatura){
        echo $mes . " : " . $temperatura ."<br>";
    }
?>
</body>
</html>