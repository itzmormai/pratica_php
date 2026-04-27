<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Pós-incrementação</h2>
    <?php
    $a = 7;

    echo "O valor contido em a é $a <br>";
    echo 'O valor contido em a após a incrementação é ' . $a++ . '<br>';
    echo "O valor atualizado é $a ";
    ?>
    <h2>Pré-incrementação</h2>
    <?php
    $a = 7;

    echo "O valor contido em a é $a <br>";
    echo 'O valor contido em a pré incrementação é ' . ++$a . '<br>';
    echo "O valor atualizado é $a ";
    ?>
<h1>------------------------------------------------------------------------------------</h1>
    <h2>Pós-decrementação</h2>
    <?php
    $a = 7;

    echo "O valor contido em a é $a <br>";
    echo 'O valor contido em a após a decrementação é ' . $a-- . '<br>';
    echo "O valor atualizado é $a ";
    ?>
    <h2>Pré-decrementação</h2>
    <?php
    $a = 7;

    echo "O valor contido em a é $a <br>";
    echo 'O valor contido em a pré decrementação é ' . --$a . '<br>';
    echo "O valor atualizado é $a ";
    ?>
</body>
</html>