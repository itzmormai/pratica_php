<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center><?php
    
    $usuario_cartão_loja = false;
    $valor_compra = 99;
    $frete = 50;
    $recebeu_desconto = false;

    if($usuario_cartão_loja == true && $valor_compra >= 100){
        $frete = 0;
        $recebeu_desconto = true;
    }
    ?>

    <h1>Informaões do cliente</h1>
    <p>Possui cartão da loja?</p>
    <?php
    if($usuario_cartão_loja == true){
        echo 'Sim, ele ama a loja :D';
    }else{
        echo 'Não, não tem dinheiro nem pra comprar cartão';
    }
    ?>
    <br>
    <p>Valor da compra: <?= $valor_compra ?></p>
    <p>Possui desconto no frete?</p>
    <?php
    if($recebeu_desconto == true){
        echo 'Ss zé, recebeu desconto no baguio';
    }else{
        echo 'Pior que não';
    }
    ?>
    </center>
</body>
</html>