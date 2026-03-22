<?php
    const API_URL = "https://whenisthenextmcufilm.com/api"; // Constante en PHP, no se puede modificar su valor
    # Usamos Curl para hacer una petición a la API
    $ch = curl_init(API_URL); // Inicializamos Curl con la URL de la API
    // No mostramos la respuesta en la pantalla
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // No verificamos el certificado util si es un entorno local.
    /* Ejecutar la petición
       y guardamos la respuesta
    */
    $resultado = curl_exec($ch);
    // Una alternativa de curl es usar file_get_contents, pero no es tan flexible como curl
    // $resultado = file_get_contents(API_URL); solo para GET
    $datos = json_decode($resultado, true); // Convertimos la respuesta a un array asociativo
    //curl_close($ch); // Cerramos la conexión

    
?>

<head>
    <meta charset="UTF-8" />
    <title>La Próxima película de Marvel</title>
    <meta name="description" content="Conoce la fecha de estreno de la próxima película de Marvel" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css">
</head>

<main>
    <section>
        <img src="<?= $datos["poster_url"]; ?>" width = 200px alt="Poster de <?= $datos["title"] ?>"
        style="border-radius: 30px;">
    </section>
    <hgroup>
        <h3><?= $datos["title"] ?> se estrena en <?= $datos["days_until"] ?> dias</h3>
        <p>Fecha de estreno: <?= $datos["release_date"] ?></p>
        <p>La siguente en estreno es: <?= $datos["following_production"]["title"] ?></p>
    </hgroup>
</main>

<Style>
    :root{
        color-scheme: dark;
    }

    body{
        display: grid;
        place-content: center;
    }
    section{
        display: flex;
        justify-content: center;
        text-align: center;
    }
    hgroup{
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
    }
    img{
        margin: 0 auto;
    }

</Style>