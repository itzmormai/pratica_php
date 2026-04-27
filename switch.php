<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 

    $parametro = 2;

    switch($parametro){
        case 1:
            echo 'entrou no case 1';
            break;
        case 2:
            echo 'entrou no case 2';
            break;
        case 3:
            echo 'entrou no case 3';
            break;
        case 4:
            echo 'entrou no case 4';
            break;
        default:
            echo 'Entrou no default';
        break;
    }
    ?>
</body>
</html>