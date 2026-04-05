<?php
include("conexion.php");

$sql = "SELECT taller, horario, horas FROM registros";
$result = $conn->query($sql);

$datos = [];

while($row = $result->fetch_assoc()){
    $datos[] = $row;
}

echo json_encode($datos);

$conn->close();
?>