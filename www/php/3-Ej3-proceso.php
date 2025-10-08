<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

   
    <?php
        $horas = $_GET['horas'];
        $minutos = $_GET['minutos'];

         $horasCadena =(String) $horas;

         switch ($minutos){
            case "00":
                $minutoLetra = "en punto";
                break;
            case "15":
                $minutoLetra = "y cuarto";
                break;
            case "30":
                $minutoLetra = "y media";
                break;
            case "45":
                $minutoLetra = "menos cuarto";

                if($minutos == "45"){
               
            
                break;

            }
        }
            

        switch ($horasCadena){

            case 12:
                $horasCadena = "doce";
                break;
            case 1:
                $horasCadena = "una";
                break;
            case 2:
                $horasCadena = "dos";
                break;  
            case 3:
                $horasCadena = "tres";    
                break;
            case 4:
                $horasCadena = "cuatro";    
                break;  
            case 5:
                $horasCadena = "cinco";
                break;  
            case 6:
                $horasCadena = "seis";    
                break;
            case 7:
                $horasCadena = "siete";
                break;  
            case 8:
                $horasCadena = "ocho";    
                break;  
            case 9:
                $horasCadena = "nueve";
                break;
            case 10:
                $horasCadena = "diez";    
                break;  
            case 11:
                $horasCadena = "once";    
                break;      
            case 12:
                $horasCadena = "doce";    
                break;  
            case 13:
                $horasCadena = "una";    
                break;
            case 14:
                $horasCadena = "dos";    
                break;
            case 15:
                $horasCadena = "tres";
                break;
            case 16:
                $horasCadena = "cuatro"; 
                break;
            case 17:
                $horasCadena = "cinco";    
                break;          
            case 18:
                $horasCadena = "seis";        
                break;
            case 19:
                $horasCadena = "siete";    
                break;  
            case 20:
                $horasCadena = "ocho";    
                break;
            case 21:
                $horasCadena = "nueve";
                break;  
            case 22:  
                $horasCadena = "diez";    
                break;
            case 23:
                $horasCadena = "once";        
                break;
              }

       

            if($horas >=06 && $horas <=12){
                $tramoDia = "mañana";
            } elseif ($horas >=13 && $horas <=20){
                $tramoDia = "tarde";    
            } else {
                $tramoDia = "noche";
            }

            if($minutos == "45"){
                $horasCadena = (String) ($horas + 1)%23;
            }
            echo "La cita se ha elegido a " . ($horas == 13 || $horas == 1 ? "la" : "las" ). " " . $horasCadena . " " .$minutoLetra. " de la " .$tramoDia;
    
        ?>

        
</body>
</html>