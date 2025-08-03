<?php
session_start();

// Validar sesión de cliente
if (!isset(
  $_SESSION['usuario']) || 
  $_SESSION['tipo'] !== 'cliente') {
    header("Location: index.html");
    exit();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel Principal - ERS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      background: #f4f8fb;
    }

    .header {
      background-color: #004a99;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
    }

    .header img {
      height: 60px;
    }

    .logout {
      color: white;
      text-decoration: none;
      font-size: 16px;
      background-color: #e74c3c;
      padding: 8px 16px;
      border-radius: 6px;
      transition: background 0.3s;
    }

    .logout:hover {
      background-color: #c0392b;
    }

    .container {
      max-width: 1200px;
      margin: auto;
      padding: 40px 20px;
    }

    .bienvenida {
      text-align: center;
      margin-bottom: 40px;
    }

    .bienvenida h2 {
      color: #0056b3;
      margin-bottom: 10px;
    }

    .opciones {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }

    .opcion {
      background: white;
      border-left: 5px solid #0056b3;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .opcion:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .opcion h3 {
      color: #0056b3;
      margin-bottom: 10px;
    }

    .opcion p {
      font-size: 14px;
      color: #444;
      margin-bottom: 15px;
    }

    .opcion a {
      display: inline-block;
      padding: 10px 20px;
      background-color: #0056b3;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      transition: background-color 0.3s;
    }

    .opcion a:hover {
      background-color: #0056b3;
    }

    @media screen and (max-width: 600px) {
      .header {
        flex-direction: column;
        gap: 10px;
      }

      .header img {
        height: 50px;
      }

      .logout {
        padding: 6px 12px;
      }
    }

    .whatsapp-float {
      position: fixed;
      width: 60px;
      height: 60px;
      bottom: 40px;
      right: 40px;
      background-color: #25d366;
      color: #fff;
      border-radius: 50px;
      text-align: center;
      font-size: 30px;
      box-shadow: 2px 2px 3px #999;
      z-index: 100;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.3s ease;
    }

    .whatsapp-float:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

  <!-- ENCABEZADO CON LOGO Y CERRAR SESIÓN -->
  <div class="header">
    <img src="logo_ers.png" alt="Logo ERS">
    <a href="cerrar_sesion.php" class="logout">Cerrar sesión</a>
  </div>

  <div class="container">
    <!-- BIENVENIDA -->
    <div class="bienvenida">
      <h2>Bienvenido(a) al Sistema de Capacitación ERS</h2>
      <p>Selecciona una opción para continuar</p>
    </div>

    <!-- OPCIONES DEL MENÚ -->
    <div class="opciones">
      <div class="opcion">
        <h3>📅 Ver Horario</h3>
        <p>Consulta el horario completo de cursos disponibles esta semana.</p>
        <a href="horario.php">Ver ahora</a>
      </div>

      <div class="opcion">
        <h3>📌 Solicitar Curso</h3>
        <p>¿Necesitas un curso específico? Solicítalo al equipo de ERS.</p>
        <a href="/Solicitar_Curso.php">Solicitar</a>
      </div>

      <div class="opcion">
        <h3>📚 Mis Inscripciones</h3>
        <p>Revisa a qué cursos estás inscrito actualmente.</p>
        <a href="mis_cursos.php">Ver mis cursos</a>
      </div>

      <div class="opcion">
        <h3>📞 Contáctanos</h3>
        <p>¿Dudas o consultas? Comunícate con nuestro equipo.</p>
        <a href="contactanos.php">Contacto</a>
      </div>
    </div>
  </div>

  <a href="https://wa.me/51987879692?text=Hola%2C%20quisiera%20más%20información" class="whatsapp-float" target="_blank">
    <img src="whatsApp.png" alt="WhatsApp" style="width: 100%; height: 100%; object-fit: cover;">
  </a>

</body>
</html>
