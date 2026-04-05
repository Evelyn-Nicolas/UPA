<?php
include("conexion.php");

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// DEBUG (puedes borrar después)
# echo $usuario . " - " . $password;

$sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$password'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "ok";
} else {
    echo "error";
}
?>