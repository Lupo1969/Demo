<?php
    // variables
    $nombre = "Luis";
    $isDev = true;
    $edad = 55;
    // + suma
    // . concatena
    // var_dump muestra el tipo y contenido de una variable
    // is_string (devuelve un true en caso que sea string)
    // is_bool (devuelve un true en caso que sea booleano)
    // is_int (devuelve un true en caso que sea integer)
    // is_string($nombre)
    var_dump($nombre);
    var_dump($isDev);
    var_dump($edad);
    $output = "Hola $nombre, con una edad de $edad";

    //Constante global
    define('logo', 'https://cdn.freebiesupply.com/logos/large/2x/php-1-logo-svg-vector.svg');
    const ELOG = "Elog";

    //IF
    $isOld = $edad > 40;

    //if ($isOld) {
    //    echo "<h2> Eres viejo, excelente tienes experiencia</h2>";
    //} else {
    //    echo "<h2> Eres Joven, te falta experiencia</h2>";
    //}

    //ternaria (similar al if else)
    //$outputEdad = $isOld
    //  ? "eres viejo, buenaaa"
    //  : "Eres joven, mala";
    //? >    sacar el espacio para que no moleste, debe ser el cierre
    //<h2><?= $outputEdad ? ></h2>

?>
<img src="<?= logo ?>" alt="Elog" width="200">
<h1>
    <?="Hola " . $nombre . "edad: " . $edad ?>
    <?= $output?>
</h1>

<style>
    :root {
        color-scheme: light dark;
    }

    body {
        display: grid;
        place-content: center;
    }
</style>