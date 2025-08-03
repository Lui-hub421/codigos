<?php
require_once "confi.php";

// Obtener todos los instructores registrados
$queryInstructores = "SELECT nombre FROM instructores ORDER BY nombre ASC";
$resInstructores = $conn->query($queryInstructores);
$instructores = [];

while ($fila = $resInstructores->fetch_assoc()) {
    $instructores[] = $fila['nombre'];
}

// Obtener los horarios asignados
$queryHorarios = "SELECT * FROM horarios";
$resHorarios = $conn->query($queryHorarios);

$horario = [];

while ($fila = $resHorarios->fetch_assoc()) {
    $instructor = $fila['instructor'];
    $dia = $fila['dia'];

    $contenido = "<div class='bloque-curso'><strong>{$fila['nombre_curso']}</strong><br>"
               . "{$fila['horario']}<br>"
               . strtoupper($fila['modalidad']) . "<br>"
               . "{$fila['aula']}</div>";

    if (!isset($horario[$instructor][$dia])) {
        $horario[$instructor][$dia] = [];
    }

    $horario[$instructor][$dia][] = $contenido;
}

// Días de la semana
$dias = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Horario Semanal</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
      background-color: #f9f9f9;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      table-layout: fixed;
    }

    th, td {
      border: 1px solid #c00;
      text-align: center;
      vertical-align: middle;
      word-wrap: break-word;
      height: 130px; /* altura fija para uniformidad */
      max-height: 130px;
      padding: 5px;
      overflow: hidden;
    }

    th {
      background-color: #004a99;
      color: white;
    }

    td {
      background-color: #fff;
    }

    .curso {
      font-size: 0.95em;
      line-height: 1.4em;
    }

    .bloque-curso {
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background-color: #e5f1ff;
      padding: 6px;
      border-radius: 6px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
      font-size: 0.85em;
      line-height: 1.3em;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .titulo {
      text-align: center;
      font-size: 1.8em;
      margin-bottom: 20px;
    }

    .logo {
      width: 60px;
      vertical-align: middle;
      margin-right: 10px;
    }

    .contenedor-titulo {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
    }

    td:first-child {
      font-weight: bold;
      background-color: #f0f0f0;
    }
  </style>
</head>
<body>

  <div class="titulo">
    <div class="contenedor-titulo">
      <img src="ERS_LOGO.png" alt="ERS" class="logo">
      <h2>Horario Semanal</h2>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width: 150px;">Instructor</th>
        <?php foreach ($dias as $dia): ?>
          <th><?= $dia ?></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($instructores as $nombre): ?>
        <tr>
          <td><?= $nombre ?></td>
          <?php foreach ($dias as $dia): ?>
            <td class="curso">
              <?php
                if (isset($horario[$nombre][$dia])) {
                    echo implode("", $horario[$nombre][$dia]);
                }
              ?>
            </td>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</body>
</html>
