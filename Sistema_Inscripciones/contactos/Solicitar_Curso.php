<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $curso = $_POST['curso'];
  $cantidad = $_POST['cantidad'];
  $empresa = $_POST['empresa'];
  $correo = $_POST['correo'];
  $formato = $_POST['formato'];

  $destinatario = "ld3302078@gmail.com"; 
  $asunto = "Solicitud de curso";

  $mensaje = "Se ha recibido una nueva solicitud de curso:\n\n";
  $mensaje .= "Curso solicitado: $curso\n";
  $mensaje .= "Cantidad de personas: $cantidad\n";
  $mensaje .= "Empresa: $empresa\n";
  $mensaje .= "Correo de contacto: $correo\n";
  $mensaje .= "Formato deseado: $formato\n";

  $headers = "From: $correo";

  if (mail($destinatario, $asunto, $mensaje, $headers)) {
    $exito = true;
  } else {
    $error = true;
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Solicitar Curso - ERS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <style>
    * {
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body {
      background: #f4f8fb;
      padding: 20px;
      color: #333;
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
      margin-bottom: 10px;
    }

    p {
      text-align: center;
      font-size: 15px;
      margin-bottom: 30px;
    }

    label {
      font-weight: bold;
      margin-top: 15px;
      display: block;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    textarea {
      resize: vertical;
      height: 100px;
    }

    .btn {
      margin-top: 20px;
      padding: 12px 20px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
    }

    .btn:hover {
      background-color: #0056b3;
    }

    .success-msg {
      background: #d4edda;
      border-left: 5px solid #28a745;
      padding: 12px;
      border-radius: 6px;
      margin-top: 20px;
      display: none;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Solicitar Curso</h2>
    <p>¿Necesitas un curso específico? Solicítalo al equipo de ERS.</p>

    <?php if (!empty($exito)): ?>
      <div class="success-msg">
        ✅ Tu solicitud ha sido enviada correctamente. Pronto nos comunicaremos contigo.
      </div>
    <?php elseif (!empty($error)): ?>
      <div class="success-msg" style="background:#f8d7da;border-left-color:#dc3545;">
        ❌ Hubo un error al enviar la solicitud. Intenta nuevamente.
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <label>Nombre del Curso:</label>
      <input type="text" name="curso" required>

      <label>¿Cuántas personas lo requieren?</label>
      <input type="number" name="cantidad" min="1" required>

      <label>Empresa:</label>
      <input type="text" name="empresa" required>

      <label>Correo de contacto:</label>
      <input type="email" name="correo" required>

      <label>¿En qué formato desean el curso?</label><br>
      <div style="display: flex; gap: 20px; margin-top: 5px;">
        <label><input type="radio" name="formato" value="Presencial" required> Presencial</label>
        <label><input type="radio" name="formato" value="Virtual"> Virtual</label>
        <label><input type="radio" name="formato" value="Lima"> Lima</label>
      </div>

      <button type="submit" class="btn">Solicitar</button>
    </form>
  </div>

</body>
</html>
