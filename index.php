<?php

/* CLASE 1 CÓMO FUNCIONA PHP*/

/* Actividad 1 */

$nombre = "Elena";
$ciudad = "Málaga";
$edad = 26;

echo "Hola me llamo $nombre<br>" ;
echo "Vivo en $ciudad<br>";
echo "Tengo $edad años.<br>";

/* Actividad 2 */

$colores = ["rojo", "azul", "verde"];

echo "Mi color favorito es " . $colores[1];

/* CLASE 2 CONDICIONALES*/

/* Actividad 1 */

$edad = 17;
if($edad >= 18){
  echo "Eres mayor de edad";
}else{
  echo "Eres menor de edad";
}

/* Actividad 2 */

$usuario = "admin";
$password = "1234";

if($usuario === "admin" && $password === "1234"){
  echo "Acceso concedido";
} else {
  echo "Acceso denegado";
}

/* Actividad 3 */

$hora = 14;

if($hora >= 6 && $hora <=12){
  echo "Buenos días";
}elseif($hora >= 13 && $hora <=20){
  echo "Buenas tardes";
}else{
  echo "Buenas noches";
}


/* CLASE 3 BUCLES*/

/* Actividad 1 */

$numeros = [3,7,10,15];

foreach($numeros as $numero){
  echo $numero . "<br>";
}

/* Actividad 2 */

$frutas = ["manzana","pera","banana"];

foreach($frutas as $fruta){
  echo "me gusta la $fruta<br>";
}

/* Actividad 3 */

$usuarios = [
  ["nombre" =>"Ana", "edad"=>17],
  ["nombre" =>"Luis", "edad"=>22],
  ["nombre" =>"Marta", "edad"=>15]
];

foreach($usuarios as $usuario){
  if($usuario["edad"] >=18){
    echo $usuario["nombre"] . " es mayor de edad<br>";
  }
}

/* CLASE 4 FUNCIONES*/

/* Actividad 1 */

function saludo($nombre){
  echo "Hola $nombre<br>";
}

saludo("Elena");

/* Actividad 2 */

function esMayorEdad($edad){
  return $edad >= 18;
}

esMayorEdad(25);
esMayorEdad(17);

/* Actividad 3 */

$usuario = ["nombre"=>"Ana","edad"=>25];

function mostrarUsuario($usuario){
  echo $usuario["nombre"] . " tiene " . $usuario["edad"] . " años.";
}

mostrarUsuario($usuario);


/* CLASE 5 FORMULARIOS + CLASE 6 SEGURIDAD BÁSICA*/

/* Actividad 1 */

?>

<!DOCTYPE html>
<html>
<head>
  <title>Formulario</title>
</head>
<body>

<form method="POST">
  <input type="text" name="nombre">
  <input type="number" name="edad">
  <button type="submit">Enviar</button>
</form>

<?php

/* isset comprueba si el usuario envió el campo */

/* Si añades esto evitas que el usuario mande los campos vacíos -> 
if(!empty($_POST["nombre"]) && !empty($_POST["edad"])){ */

/* los campos se validan por separado (&&) */

if(!empty($_POST["nombre"]) && !empty($_POST["edad"])){
  $nombre = htmlspecialchars($_POST["nombre"]);
  $edad = htmlspecialchars($_POST["edad"]);
  echo "Hola $nombre, tienes $edad años";
}

/* Actividad 2 */

  if($edad >= 18){
    echo "Puedes entrar";
  }else{
    echo "No puedes entrar";
  }


?>