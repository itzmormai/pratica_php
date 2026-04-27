<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    

    function calcularImposto(){
       $salario = 190400;
        $aliquota = 0;
        $pagar = 0;

        if($salario <=190400 && $salario < 282700){
        $aliquota = 7.5;
        $pagar = ($aliquota * $salario) / 100;
        
        echo "<br>";
        echo "O total de imposto a se pagar é: $pagar que representa cerca de $aliquota% do seu salario.";
        
        }
    }

    echo calcularImposto(1.90500);
    ?>
</body>
</html>