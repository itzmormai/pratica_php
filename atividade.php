<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center><h1>Fixa do Paciente</h1>
    <?=
    $nome = 'José da Silva';
    $idade = 18;
    $peso = 60;
    $status_idade = false;
    $status_peso = false;
    $status_autorizacao = false;

    if($idade >=16 && $idade < 70){
        $status_idade = true;
    }else{
        $status_idade = false;
    }

    if($peso >= 50){
        $status_peso = true;
    }else{
        $status_peso = false;
    }

    if($status_idade == true && $status_peso == true){
        $status_autorizacao = true;
    }else{
        $status_autorizacao = false;
    }

    ?>
    <p>Nome: <?= $nome; ?></p>
    <p>Idade: <?= $idade, $status_idade ? ' (Idade compativel)' : ' (Idade não compativel)'; ?></p>
    <p>peso: <?= $peso, $status_peso ? ' (Peso Compativel)' : ' (Peso incompativel)'; ?></p>
    <p>Paciente: <?= $status_autorizacao ? ' (Autorizado doação de sangue)' : ' (Não autorizado)' ?></p>
    </center>
    
</body>
</html>