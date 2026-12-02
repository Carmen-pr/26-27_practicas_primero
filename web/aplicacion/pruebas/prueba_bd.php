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


//Generar la consulta para una tabla.
//Valores iniciales para la consulta.
$sentSelect="nombre, id_persona";
$sentFrom="personas";
$sentWhere="";
$sentOrder="nombre";

//Miro si hay criterios de filtrado
if (isset($_POST["f"])) 
  {
    $nombre = $_POST["nombre"]?? "";

    if ($nombre) 
      {
        $nombre = mb_strtoupper($nombre);
        $sentWhere = "nombre regexp '.*$nombre.*'"; //Expresiones regulares para filtrar por nombre

      }
  }


//Relleno la sentencia.
$sentencia = "SELECT $sentSelect" . 
          " from $sentFrom";
if ($sentWhere) 
  $sentencia .= " where $sentWhere";
if ($sentOrder) 
  $sentencia .= " order by $sentOrder";


$consulta = mysqli_query($bd, $sentencia);



$f = []; 
while ($fila = mysqli_fetch_assoc($consulta)) {
    $fila["enlace"] = "<a href=\"prueba_bd_abrir.php?id={$fila["id_persona"]}\">" . // <-- CORREGIDO: comillas y puntos de concatenación
    "<img src=\"/imagenes/24x24/ver.png\" alt=\"ver\" title=\"ver\"></a>" .
    "<a href=\"prueba_bd_modificar.php?id={$fila["id_persona"]}\">" .
    "<img src=\"/imagenes/24x24/modificar.png\" alt=\"modificar\" title=\"modificar\"></a>";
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
cuerpo($f);  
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
function cuerpo(array $f) 
{
?>

  <br><br>
  Criterios de filtrado<br>
  <form method="post">
    nombre: <input type="text" name="nombre"><br>
    <input type="submit" name="f" value="filtrar"><br>
  </form> 
  <table>
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Operaciones</th>
      </tr>
    </thead>
    <tbody>
      <?php
      foreach ($f as $fila) 
      {
        echo "<tr>";
        echo "<td>{$fila["nombre"]}</td>";
         echo "<td>{$fila["enlace"]}</td>";
        echo "</tr>".PHP_EOL;
      }
      ?>
    </tbody>
  </table>

<?php


}
