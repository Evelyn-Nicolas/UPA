<?php
include("conexion.php");

// DATOS DEL FORM
$nombre = $_POST['nombre'];
$paterno = $_POST['paterno'];
$materno = $_POST['materno'];
$matricula = $_POST['matricula'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$carrera = $_POST['carrera'];
$taller = $_POST['taller'];

// 🔥 NUEVO: HORARIOS (día + hora)
if(isset($_POST['horario'])){

    $horariosArray = $_POST['horario'];

    // Validar que sean exactamente 2
    if(count($horariosArray) != 2){
        echo "<script>alert('Debes seleccionar exactamente 2 horarios'); window.history.back();</script>";
        exit();
    }

    // Convertir a texto para guardar
    $horario = implode(" | ", $horariosArray);

    // 🔥 IMPORTANTE: aquí ya NO calculamos horas
    $horas = 0;

} else {
    echo "<script>alert('Debes seleccionar horarios'); window.history.back();</script>";
    exit();
}

// INSERTAR
$sql = "INSERT INTO registros 
(nombre, paterno, materno, matricula, correo, telefono, carrera, taller, horario, horas)
VALUES ('$nombre','$paterno','$materno','$matricula','$correo','$telefono','$carrera','$taller','$horario','$horas')";

if ($conn->query($sql)) {
    echo "<script>alert('Registro exitoso'); window.location='index.html';</script>";
} else {
    echo "<script>alert('Error o matrícula duplicada'); window.history.back();</script>";
}

$conn->close();
?>