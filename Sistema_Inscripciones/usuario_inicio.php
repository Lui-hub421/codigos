<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Página Principal</title>

  <style>
    body {
      background-color: #e6f2ff;
      font-family: Arial, sans-serif;
      margin: 0;
    }

    .header {
      display: flex;
      align-items: center;
      background-color: #2a1b9b;
      color: white;
      padding: 10px 20px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .header img {
      height: 60px;
      margin-right: 20px;
    }

    .header h3 {
      margin: 0;
      font-size: 20px;
    }

    .cuadro {
      width: 90%;
      max-width: 800px;
      margin: 50px auto;
      padding: 20px;
      text-align: center;
    }

    .cuadro h2 {
      margin-bottom: 30px;
    }

    .opciones {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .opcion-box {
      padding: 30px;
      border-radius: 10px;
      color: white;
      font-size: 18px;
      font-weight: bold;
      cursor: pointer;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .opcion-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0,0,0,0.3);
    }
    .empresa {
      background-color: #2e86de;
    }

    .sesion {
      background-color: #38ada9;
    }

    .curso {
      background-color: #e58e26;
    }

    .ver {
      background-color: #6c5ce7;
    }

    @media (max-width: 600px) {
      .opciones {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <div class="header">
    <img src="logo.jpg" alt="Logo de la empresa">
    <h3>ERS ENTRENAMIENTO Y CAPACITACIÓN - CAJAMARCA S.A.C</h3>
  </div>

  <div class="cuadro">
    <h2>Seleccione una opción</h2>

    <div class="opciones">
      <div class="opcion-box empresa" onclick="location.href='formulario.html'">
        Crear Empresa
      </div>

      <div class="opcion-box sesion" onclick="location.href='formuSESION.html'">
        Crear Sesión
      </div>

      <div class="opcion-box curso" onclick="location.href='otro.html'">
        Crear Curso
      </div>

      <div class="opcion-box ver" onclick="location.href='horario_usuario.php'">
        Visualización
      </div>
    </div>
  </div>

</body>
</html>