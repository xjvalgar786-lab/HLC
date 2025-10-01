<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

if(($_GET['txtNum1'])>0 && ($_GET['txtNum1']<100)){ 
    echo $_GET['txtNum1'] . " milla/s gastan " . $_GET['txtNum1']*0.04 . " galones";
} else {
    echo "No has introducido ninguna cantidad";
}


?>

</body>
</html>