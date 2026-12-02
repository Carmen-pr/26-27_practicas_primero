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

$datos=[
    "id_persona" => 0,
    "nombre" => "",
    "domicilio" => "",
    "edad" => 0,
];

$errores=[];


$id=intval($_REQUEST["id"] ?? -1); 
if ($id==-1)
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
    paginaError("No se encuentra a la persona");
    exit;
  }

$datos=$fila;

//Verificar el formulario.
if (isset($_POST["id"]))
  {
    $nombre="";

    if (isset($_POST["nombre"]))
      {
        $nombre=mb_trim($_POST["nombre"]);
      }
    //Verifico que el nombre es correcto.
    if (!$nombre || !validaCadena($nombre, 10, $nombre)) // <-- CORREGIDO: || en lugar de &&
      {
        $nombre=mb_substr($nombre, 0, 10);
        $errores["nombre"]="El nombre no puede estar vacio y debe tener como maximo 10 caracteres";
      }
    
    $datos["nombre"]=$nombre;

    //Si no hay errores, hago la modificacion.
    if (!$errores)
      {
        //se almacenan los datos en la base de datos.
        //convertir/escapar los datos para que no se rompa la consulta.
        $nombre=mysqli_real_escape_string($bd, $nombre);


        $sentencia="UPDATE personas set ".
                     " nombre='$nombre' ".
                      " where id_persona=$id";
        $res=$bd->execute_query($sentencia);
        if (!$res)
          { //Se ha producido un error en la consulta.
            $errores["general"]="Se ha producido un error en el almacenamiento de los datos en la base de datos";
          }
          else
            {
              //Si todo es correcto, redirijo a la pagina de ver persona.
              header("Location: prueba_bd_abrir.php?id=$id"); 
              exit;
            }
      }

  }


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
cuerpo($datos);  //llamo a la vista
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
function cuerpo(array $datos)
{
?>

  <br><br>
  MODIFICAR PERSONA<br>
  <form method="post">
    <input type="hidden" name="id" value="<?= $datos["id_persona"] ?>">
    nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($datos["nombre"]) ?>"><br>
    domicilio: <input type="text" name="domicilio" value="<?= htmlspecialchars($datos["domicilio"]) ?>"><br>
    <input type="submit" value="Modificar"> 
  </form> 

<?php


}
