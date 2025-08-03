<?php
include("confi.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['datos'])) {
    $datos = json_decode($_POST['datos'], true);
    $id_curso = 1; // Cambia esto si necesitas otro ID de curso

    foreach ($datos as $p) {
        $dni = $conn->real_escape_string($p['dni']);
        $nombre = $conn->real_escape_string($p['nombre']);
        $puesto = $conn->real_escape_string($p['puesto']);
        $empresa = $conn->real_escape_string($p['empresa']);
        $fecha = date("Y-m-d");

        $sql = "INSERT INTO participantes (id_curso, dni, nombre, puesto, empresa, fecha_inscripcion)
                VALUES ('$id_curso', '$dni', '$nombre', '$puesto', '$empresa', '$fecha')";
        $conn->query($sql);
    }

    echo "<script>alert('✅ Participantes guardados correctamente.'); window.location.href = 'inscripciones.php';</script>";
} else {
    echo "No se recibieron datos.";
}
?>
