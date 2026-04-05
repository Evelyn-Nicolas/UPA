<?php
include("conexion.php");

$sql = "SELECT * FROM registros";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Admin UPA</title>

<script src="https://unpkg.com/@phosphor-icons/web"></script>

<style>
body{
    font-family: Arial;
    background: #f1f5f9;
    margin:0;
}

header{
    background:#0f172a;
    color:white;
    padding:15px;
    text-align:center;
    font-size:20px;
}

.container{
    width:90%;
    margin:30px auto;
}

table{
    width:100%;
    border-collapse: collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

th{
    background:#1e293b;
    color:white;
    padding:15px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f9fafb;
}

input{
    padding:5px;
    width:70px;
}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#1d4ed8;
}

.horas{
    font-weight:bold;
    color:#16a34a;
}

/* 🔥 BOTÓN BONITO */
.btn-container{
    display:flex;
    justify-content:center;
    margin-top:30px;
}

.btn-inicio{
    background:#0f172a;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    font-weight:600;
    font-size:15px;
    cursor:pointer;
    display:flex;
    align-items:center;
    gap:8px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    transition:0.3s;
}

.btn-inicio:hover{
    background:#1e293b;
    transform:scale(1.05);
}
</style>

</head>

<body>

<header>
    Panel Administrador - Control de Horas
</header>

<div class="container">

<table>
<tr>
    <th>Nombre</th>
    <th>Matrícula</th>
    <th>Taller</th>
    <th>Horas</th>
    <th>Sumar Horas</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['nombre']; ?></td>
    <td><?php echo $row['matricula']; ?></td>
    <td><?php echo $row['taller']; ?></td>

    <td class="horas"><?php echo $row['horas']; ?> hrs</td>

    <td>
        <form action="actualizar_horas.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="number" name="horas" placeholder="+hrs" required>
            <button type="submit">Agregar</button>
        </form>
    </td>
</tr>
<?php } ?>

</table>

<!-- 🔥 BOTÓN DE INICIO BONITO Y CENTRADO -->
<div class="btn-container">
    <button onclick="location.href='index.html'" class="btn-inicio">
        <i class="ph ph-house"></i> Inicio
    </button>
</div>

</div>

</body>
</html>