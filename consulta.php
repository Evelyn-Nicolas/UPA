<?php
include("conexion.php");

$matricula = $_GET['matricula'];

$sql = "SELECT * FROM registros WHERE matricula='$matricula'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    echo json_encode([
        "nombre" => $row["nombre"] . " " . $row["paterno"],
        "horas" => $row["horas"]
    ]);
} else {
    echo json_encode(["error" => "No encontrado"]);
}

$conn->close();
?>