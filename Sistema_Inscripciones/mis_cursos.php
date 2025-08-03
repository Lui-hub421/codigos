<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] !== 'cliente') {
    echo "<script>alert('Acceso denegado. Por favor, inicia sesión.'); window.location.href = 'index.html';</script>";
    exit();
}

include("confi.php");

$empresa = $_SESSION['empresa'];

// Consultar sesiones asociadas a la empresa
$sql = "SELECT * FROM sesiones WHERE empresa = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $empresa);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mis Cursos - ERS</title>
  <style>
    body {
      background: #f4f8fb;
      font-family: "Segoe UI", sans-serif;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 1000px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #004a99;
      margin-bottom: 20px;
    }

    .curso {
      background: #eaf6ff;
      border-left: 5px solid #004a99;
      padding: 15px 20px;
      margin-bottom: 10px;
      cursor: pointer;
      border-radius: 8px;
      transition: background 0.3s;
    }

    .curso:hover {
      background: #d2ebff;
    }

    .curso h3 {
      margin: 0;
      font-size: 18px;
      color: #003366;
    }

    .participantes {
      display: none;
      margin-top: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      padding: 10px;
      border: 1px solid #ccc;
      text-align: center;
    }

    th {
      background: #004a99;
      color: white;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Mis Cursos Inscritos</h2>

    <!-- Curso 1 -->
    <div class="curso" onclick="toggleTabla('ind')">
      <h3>📘 Inducción General</h3>
      <div id="ind" class="participantes">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Nombre</th>
              <th>DNI</th>
              <th>Empresa</th>
              <th>Correo</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>1</td><td>Juan Perez Rodriguez</td><td>74185296</td><td>ERS</td><td>juan@empresa.com</td></tr>
            <tr><td>2</td><td>Andrea Ruiz Principe</td><td>75896321</td><td>ERS</td><td>andrea@empresa.com</td></tr>
            <!-- Más participantes -->
          </tbody>
        </table>
      </div>
    </div>


  </div>

  <script>
    function toggleTabla(id) {
      const panel = document.getElementById(id);
      panel.style.display = panel.style.display === "block" ? "none" : "block";
    }
  </script>

</body>
</html>

