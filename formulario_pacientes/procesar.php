<style>
        body {
            background-color: lightgray;
            color: black;
            font-family: Arial, Helvetica, sans-serif;
            text-align: center;
        }

        label {
            display: block;
        }

        input,
        textarea {
            padding: 5px;
            margin: 5px, 0;
        }

        button {
            padding: 10px 20px;
            background-color: lightslategray;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background-color: green;
        }
    </style>
</head>

<?php
if (isset($_POST["confirmar"])){
echo "<h4 style='text-align: center; margin-top: 200px;'
>¡El formulario ha sido completado con exito!<h4>";
exit();
}else{

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$rut = $_POST['rut'];
$sexo = $_POST['sexo'];
$direccion = $_POST['direccion'];
$telefono= $_POST['telefono'];
$correo= $_POST['correo'];
$motivo= $_POST['motivo'];

/* Utilizo estilos de css para mantener el texto centrado, utilizamos <div></div>
para agrupar los elementos */
echo "<div style='text-align: center; margin-top: 100px;'";
echo "Hola ". $nombre . " " . $apellido .", bienvenido!"."<br>"."<br>";
echo "¿Los datos ingresados son correctos?"."<br>"."<br>";
echo "RUT: ".$rut."<br>";
echo "Sexo: ".$sexo."<br>";
echo "Direccion: ".$direccion."<br>";
echo "Teléfono de contacto: ".$telefono."<br>";
echo "Correo electrónico: ".$correo."<br>";
echo "Motivo de la consulta es: ".$motivo;
echo "</div>";

/*Nuevamente hago uso de la función isset junto con la condicional if,
en este caso, si el usuario presiona el botón, isset devuelve true,
redirecciona hacia el formulario con la función "header" la cual php ejecuta y 
le dice al navegador como comportarse y a continuación,
le indicamos la url donde debe dirigirse.
Para finalizar, indicamos exit para detener el código actual y mostrar
el formulario en su lugar. */
} if (isset($_POST["modificar"])){
header("Location: formulario.html");   
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Confirmación</title>
</head>
<body>
<br>
<br>
<form method="POST" action="">
    <button type="submit" name="confirmar">Confirmar datos</button>
&nbsp;
    <button type="submit" name="modificar">Modificar datos</button>

</form>
</body>
</html>


