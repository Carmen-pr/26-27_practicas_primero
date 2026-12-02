<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

mysqli_report(MYSQLI_REPORT_OFF);

//controlador 
// en el controlador solo va los conroladores lo demas va abajo, en el controlador va la esructura de la pagina, el resto va en la vista



//datos basicos

$usuario=getenv("MYSQL_USER");
$contraseña=getenv("MYSQL_PASSWORD");
$servidor=getenv("MYSQL_SERVIDOR");
$basedatos=getenv("MYSQL_DATABASE");


$bd = mysqli_connect($servidor, $usuario, $contraseña, $basedatos);
if (!$bd || $bd->connect_errno) 
  {
    paginaError("No se ha podido conectar a la base de datos");
    exit;
  }

$bd->set_charset("utf8");


$id = intval($_REQUEST["id"] ?? -1);
if ($id == -1)
  {
    paginaError("No se ha indicado el id de la persona");
    exit;
  }

//Verifico que existe la persona.
$sentencia="SELECT * from personas where id_persona=$id";
$consulta = mysqli_query($bd, $sentencia);
if (!$consulta)
  {
    paginaError("Ha producido un error en la consulta a la base de datos");
    exit;
  }

//Obtenemos la fila de la persona. Si es correcto.
$fila = $consulta->fetch_assoc();
//Generar la consulta para una tabla.
if (!$fila)
  {
    paginaError("No existe la persona");
    exit;
  }

//Si necesito hago cambios en campos, 
//Por ejemplo, la fecha de formato americano al español, etc.



//Valores iniciales para la consulta.










$f = [];
while ($fila = mysqli_fetch_assoc($consulta)) {
    $fila["enlace"] = "<a href=\abrir.php?id={$fila["id_persona"]}>";
    "<img src=\"/imagenes/24x24/ver.png\" alt=\"ver\" title=\"ver\"></a>";
    "</a>".
    "<a href=\"modificar.php?id={$fila["id_persona"]}\">".
    "<img src=\"/imagenes/24x24/modificar.png\" alt=\"modificar\" title=\"modificar\"></a>";
    "</a>";
    $f[] = $fila;
}
//$fila = mysqli_fetch_assoc($consulta);




$barra=[
     [
       "TEXTO"=> "inicio",
       "ENLACE" =>"/index.php", // Cambiado LINK por ENLACE
     ],
      [ 
       "TEXTO"=> "pruebas",   
       "ENLACE" =>"./index.php", // Cambiado LINK por ENLACE y ruta relativa
     ] 
];

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Base de Datos" , $barra);
cuerpo($fila);  //llamo a la vista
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
function cuerpo(array $fila)
{
?>

  <br><br>
  PERSONA<br>
  NOMBRE: <?= htmlspecialchars($fila["nombre"]) ?><br>

<?php


}
