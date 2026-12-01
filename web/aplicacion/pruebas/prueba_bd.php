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

$consulta = mysqli_query($bd, "SELECT * from personas ");



$fila = [];
while ($fila = mysqli_fetch_assoc($consulta)) {
    $fila["enlace"] = "<a href=\abrir.php?id={$fila["id_persona"]}\">";
    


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

  <br><br>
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
