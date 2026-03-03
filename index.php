<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curso PHP midulive </title>
    <link rel="stylesheet" href="/curso midulive/style.css">

</head>

<body>
    <h1>Curso de php</h1>
    <?php
    $name = 'Reyneldis';
    $isDev = true;
    $age = 30;


    $output = "Hola $name, con una edad de $age. 😜";

    //Ternaria
    // $outputAge = $isOld
    //     ? 'Eres joven, estas ready'
    //     : 'Eres viejo,estas jodido';
    //



    $outputAge = match (true) {
        $age < 2  => "Eres un niño,$name",
        $age < 10 => "Eres un adolecente, $name",
        $age < 18 => "Eres un joven, $name",
        $age < 30 => "Eres un eres un adulto, $name",
        default   => "Hueles mas a madera q a fruta, $name"
    };

    $mejorLenguaje = ["PHP", " JavaScript", "React", "Python",];
    $mejorLenguaje[4] = "Java";
    $mejorLenguaje[6] = "TypeScript";

    $personas = [
        "nombre" => "Reyneldis",
        "age" => 32,
        "idioma" => "español",
        "isDev" => true,
        "lenguaje" => ["PHP", "JavaScript", "Python"]

    ];
    ?>
    <!-- <?php
            $comida = 'key';

            $return_value = match ($comida) {
                'apple' => 'This comida is an apple',
                'bar' => 'This comida is a bar',
                'key' => 'This comida is a key',
            };

            var_dump($return_value);
            ?> -->
    <ul>
        <?php foreach ($mejorLenguaje as $indice => $lenguaje) : ?>
            <li><?= $indice . " " . $lenguaje ?></li>
        <?php endforeach; ?>

    </ul>


    <h2>El mejor lenguaje es :<?= $mejorLenguaje[6] ?></h2>
    <!-- <h2><?= $outputAge ?></h2>
    <h2><?= $output ?></h2> -->

    <!-- <?php
            if ($isOld): ?>
        <h2>Eres viejo, lo siento</h2>
    <?php elseif ($isOld) : ?>
        <h2>No eres viejo , pero eres dev</h2>
    <?php else : ?>
        <h2>Eres joven</h2>
        </h2>
    <?php endif; ?> -->


</body>

</html>