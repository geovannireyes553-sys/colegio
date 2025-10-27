<?php
// --- CONFIGURACIÓN DE CONEXIÓN ---
$host = "mysql-geovanni.alwaysdata.net"; // Servidor de AlwaysData
$usuario = "geovanni";                   // Tu usuario MySQL
$contrasena = "GR2025REYES";             // ⚠️ Tu contraseña real
$base_datos = "geovanni_tendaonline";    // Nombre completo de la base

// --- CONECTAR A LA BASE DE DATOS ---
$conexion = new mysqli($host, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die("❌ Error al conectar: " . $conexion->connect_error);
}

// --- CONSULTA ---
$sql = "SELECT * FROM reservas_patinaje LIMIT 15";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registros de Reservas de Patinaje</title>
    <!-- Vincular el archivo CSS externo -->
    <link rel="style.css" href="style.css">
</head>
<body>
    <h2>Primeros 15 registros de la tabla <em>reservas_patinaje</em></h2>

    <?php
    // --- MOSTRAR RESULTADOS ---
    if ($resultado && $resultado->num_rows > 0) {
        echo "<table>";
        echo "<tr>";

        // Encabezados
        $campos = $resultado->fetch_fields();
        foreach ($campos as $campo) {
            echo "<th>" . htmlspecialchars($campo->name) . "</th>";
        }
        echo "</tr>";

        // Filas de datos
        $resultado->data_seek(0);
        while ($fila = $resultado->fetch_assoc()) {
            echo "<tr>";
            foreach ($fila as $valor) {
                echo "<td>" . htmlspecialchars($valor) . "</td>";
            }
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p class='mensaje'>No hay registros en la tabla seleccionada.</p>";
    }

    // --- CERRAR CONEXIÓN ---
    $conexion->close();
    ?>
</body>
</html>