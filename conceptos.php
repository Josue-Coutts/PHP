
<?php  
    //Declaración de variables en PHP
    // Las variables en PHP se declaran con el símbolo de dólar ($) seguido del nombre de la variable, recomendable no poner simbolos raros al inicio o numeros, y no usar espacios.
    $Nombre = "Josue";
    $Anios = 18;
    $Boleano = true;

    // Constantes en PHP para declarar una se usa la función define()
    define('Gravedad', 9.81); //El primer valor de la función es el nombre de la constante y el segundo el valor

    // En php las variables son dinamica, no es necesario declarar su tipo, tambien puede convertir el tipo de dato automaticamente segun la operacion que vamos hacer es decir si sumamos dos cadenas de texto con el + se convertira a numero, igual pasaria con el . si lo usamos para sumar dos numero se convertia a string 
    $Numero1 = 10;
    $Numero2 = "20";
    $Suma = $Numero1 + $Numero2; // El resultado sera 30
    
    // El var_dump es una funcion que nos muestra el tipo de dato y su valor
    var_dump($Nombre);
    var_dump($Anios);
    var_dump($Boleano);
    var_dump($Suma);

?>

<h1>
<?php
    //Formas de escribir el echo en PHP 
    //echo "Hola mundo"; El servidor muestra el mensaje "Hola mundo" en la página web   
?>
<?= 
    "Mi primera app" //Forma corta de escribir echo 
?> 
<?= 
    "Hola ".$Nombre //Mostramos variable con echo, el punto sirve para concatenar
    // Para hacer un salto de linea y que se note en la web se usa la etiqueta <br>
    ."<br> Tengo $Anios años"; // Las cadenas tambien se pueden escribir con comillas simples pero si queremos meter variables dentro de la cadena se usa comillas dobles
?> 
</h1>

<h2>
<?php  
    // if en PHP
    if($Anios >= 18){
        echo "Eres mayor de edad";
    }else if($Boleano){ //No importa si el else if va separado o junto aqui
        echo "Pero eres programador jeje";
    }
    else{
        echo "Eres menor de edad";
    }
?>
</h2>


    <?php if($Nombre >= 'Josue'): // if en otra forma?>
        <h2> Tu nombre es Josue </h2>
    <?php elseif($Boleano): //en esta forma de hacer el if, el elseif siempre va junto?>
        <h2> Eres un programador </h2>
    <?php else: ?>
        <h2> No te llamas Josue </h2>
    <?php endif; ?>

<?php  

    // Condicional ternario en php
    $Resultado = ($Numero1 >= 5) ? "Tu numero es mayor a 5" : "Tu numero es menor a 5"; // Similar a java 
    
    
    // Match en PHP
    $NewAge = match($Boleano){
        $Anios <= 2 => "Eres un bebe",
        $Anios <= 12 => "Eres un niño",
        $Anios <= 18 => "Eres un adolescente",
        default => "Eres un adulto"
    }
?>
    <h2><?= $Resultado ?></h2>
    <h2><?= $NewAge ?></h2>

<?php 
    // Arrays en PHP
    $MejoresLenguajes = ["PHP", "JavaScript", "Python", 1]; // Forma corta de declarar un array, se puede mezclar tipos de datos en un array
    $MejoresLenguajes[] = "Java"; // Si no pasamos un indice, se agrega al final
    $MejoresLenguajes[3] = "C++"; // Si pasamos un indice, se reemplaza el valor en esa posición

   $Persona = [ // Forma de declarar un array asociativo, es decir con clave y valor
    "Nombre" => "Josue",
    "Edad" => 18,
    "Lenguaje Favorito" => ["PHP", "JavaScript", "Python"]
   ];

    $Persona["Ciudad"] = "Mexico"; // Agregar un nuevo valor
    $Persona["Edad"] = 19; // Modificar un valor existente
    $Persona["Lenguaje Favorito"][] = "Java"; // Agregar un nuevo valor a un array dentro del array asociativo

?>

    <h2>El mejor lenguaje es <?= $MejoresLenguajes[0] ?></h2>
    <ul>
        <?php foreach($MejoresLenguajes as $key => $Lenguaje): // Foreach para recorrer un array con key sacamos el indice?>
            <li><?=$key + 1 . " " . $Lenguaje ?></li>
        <?php endforeach; ?>
    </ul>
<Style>
    :root{
        color-scheme: dark;
    }

    body{
        display: grid;
        place-content: center;
    }

</Style>