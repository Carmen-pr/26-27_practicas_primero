<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

mysqli_report(MYSQLI_REPORT_OFF);

//controlador 
// en el controlador solo va los conroladores lo demas va abajo, en el controlador va la esructura de la pagina, el resto va en la vista



//datos basicos

$usuario=getenv("MYSQL_USER");
$contraseña=getenv("MYSQL_PASSWORD");
$servidor="loacalhost:3307";
$basedatos=getenv("MYSQL_DATABASE");

$bd = mysqli_connect($servidor, $usuario, $contraseña, $basedatos);
if ($bd->connect_errno) 
  {
    paginaError("No se ha podido conectar a la base de datos");
    exit;
  }

$bd->set_charset("utf8");

$consulta = mysqli_query($bd, "SELECT * from personas");

$fila = mysqli_fetch_assoc($consulta);




$barra=[
     [
       "TEXTO"=> "inicio",
       "ENLACE" =>"/index.php", // Cambiado LINK por ENLACE
     ],
      [ 
       "TEXTO"=> "pruebas",   
       "ENLACE" =>"./index.php", // Cambiado LINK por ENLACE y ruta relativa
     ], 
       [ 
       "TEXTO"=> "pasopar"  
     ] 
];

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Base de Datos" , $barra);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{
    ?>
    <!-- esto va en el head -->  
     <?php


}

//vista
function cuerpo()
{
?>


<?php


}
