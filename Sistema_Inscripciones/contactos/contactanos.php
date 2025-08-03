<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nombre = htmlspecialchars(trim($_POST['nombre']));
  $empresa = htmlspecialchars(trim($_POST['empresa']));
  $correo = htmlspecialchars(trim($_POST['correo']));
  $mensaje = htmlspecialchars(trim($_POST['mensaje']));

  // Tu correo (destinatario principal)
  $destinatario = "ld3302078@gmail.com"; // 

  // Asunto del correo
  $asunto = "Nuevo mensaje desde el formulario de contacto";

  // Contenido del mensaje
  $contenido = "Has recibido un nuevo mensaje de contacto:\n\n";
  $contenido .= "Nombre: $nombre\n";
  $contenido .= "Empresa: $empresa\n";
  $contenido .= "Correo: $correo\n";
  $contenido .= "Mensaje:\n$mensaje\n";

  // Encabezados del correo
  $headers = "From: $correo\r\n";
  $headers .= "Reply-To: $correo\r\n";
  $headers .= "CC: $correo\r\n"; 

  // Enviar el correo
  if (mail($destinatario, $asunto, $contenido, $headers)) {
    $mensajeEnviado = true;
  } else {
    $mensajeError = true;
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Contáctanos - ERS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f4f8fb;
      padding: 20px;
      margin: 0;
    }

    .container {
      max-width: 700px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #004a99;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #333;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 6px;
      resize: vertical;
    }

    .btn {
      margin-top: 20px;
      padding: 12px 20px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .btn:hover {
      background-color: #0056b3;
    }

    .note {
      font-size: 14px;
      color: #555;
      margin-top: 10px;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Contáctanos</h2>
    <p class="note">¿Dudas o consultas? Comunícate con nuestro equipo llenando este formulario.</p>

    <?php if (!empty($mensajeEnviado)): ?>
      <div class="success">✅ Tu mensaje fue enviado correctamente. Pronto nos pondremos en contacto.</div>
    <?php elseif (!empty($mensajeError)): ?>
      <div class="error">❌ Ocurrió un error al enviar tu mensaje. Intenta nuevamente más tarde.</div>
    <?php endif; ?>

    <form method="POST" action="">
      <label for="nombre">Nombre completo:</label>
      <input type="text" name="nombre" id="nombre" required>

      <label for="empresa">Empresa:</label>
      <input type="text" name="empresa" id="empresa" required>

      <label for="correo">Correo electrónico:</label>
      <input type="email" name="correo" id="correo" required>

      <label for="mensaje">Mensaje:</label>
      <textarea name="mensaje" id="mensaje" rows="5" required placeholder="Escribe tu duda o consulta aquí..."></textarea>

      <button type="submit" class="btn">Enviar mensaje</button>
    </form>
  </div>

</body>
</html>
