<?php
include("conexion.php");

$id = $_POST['id'];
$horas = $_POST['horas'];

$sql = "UPDATE registros SET horas = horas + $horas WHERE id = $id";

$conn->query($sql);

header("Location: admin.php");
?>