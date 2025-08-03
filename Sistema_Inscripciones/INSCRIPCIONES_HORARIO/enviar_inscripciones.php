<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dni = $_POST['dni'];
    $nombre = $_POST['nombre'];
    $puesto = $_POST['puesto'];
    $empresa = $_POST['empresa'];
    $correo = $_POST['correo'];

    // DESTINATARIO (correo de tu empresa)
    $destino = "empresa@tudominio.com"; // <-- Cámbialo por el correo que recibirá las inscripciones

    $asunto = "Nueva Inscripción al Curso";
    $mensaje = "
    <strong>DNI:</strong> $dni<br>
    <strong>Nombre:</strong> $nombre<br>
    <strong>Puesto:</strong> $puesto<br>
    <strong>Empresa:</strong> $empresa<br>
    <strong>Correo de contacto:</strong> $correo<br>
    ";

    $headers = "From: $correo\r\n";
    $headers .= "Reply-To: $correo\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    if (mail($destino, $asunto, $mensaje, $headers)) {
        echo "<script>alert('✅ Inscripción enviada correctamente'); window.location.href='inscripcion.php';</script>";
    } else {
        echo "<script>alert('❌ Error al enviar la inscripción.'); window.history.back();</script>";
    }
}
?>
