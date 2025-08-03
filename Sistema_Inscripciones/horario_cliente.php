<?php
require_once "confi.php"; // Asegúrate que este archivo contenga tu conexión con $conn

// Consultar todos los cursos
$query = "SELECT * FROM horarios";
$resultado = $conn->query($query);

$cursos = [];
while ($fila = $resultado->fetch_assoc()) {
  $cursos[] = [
    'dia' => $fila['dia'],
    'titulo' => $fila['nombre_curso'],
    'modalidad' => strtoupper($fila['modalidad']),
    'hora' => $fila['horario'],
    'aula' => "Aula " . $fila['aula'],
    'enlace' => 'inscripciones.php?curso=' . urlencode($fila['nombre_curso'])
  ];
}

function cursosPorDia($dia, $cursos) {
  $html = '';
  foreach ($cursos as $curso) {
    if ($curso['dia'] === $dia) {
      $html .= '<div class="clase">';
      $html .= '<strong>' . $curso['titulo'] . '</strong><br>';
      $html .= $curso['modalidad'] . '<br>';
      $html .= $curso['hora'] . '<br>';
      $html .= $curso['aula'] . '<br>';
      $html .= '<a href="' . $curso['enlace'] . '" class="btn-inscribirse">Inscribirse</a>';
      $html .= '</div>';
    }
  }
  return $html;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Horario Semanal de Cursos</title>
  <style>
    * { box-sizing: border-box; font-family: "Segoe UI", sans-serif; }
    body { background: #f4f8fb; padding: 20px; }
    h2 { text-align: center; color: #004a99; }

    .header { display: flex; justify-content: center; background: #004a99; padding: 10px; }
    .header img { height: 80px; }

    .semana-actual { text-align: center; font-size: 18px; font-weight: bold; color: red; margin: 15px 0; }

    table.horario {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    th, td {
      border: 1px solid #ccc;
      padding: 12px;
      text-align: center;
      vertical-align: top;
      min-width: 150px;
      height: 140px;
    }

    th {
      background-color: #004a99;
      color: white;
    }

    .clase {
      background-color: #e0f3ff;
      border-radius: 5px;
      padding: 5px;
    }

    .clase strong {
      font-size: 15px;
      color: #003366;
    }

    .btn-inscribirse {
      display: inline-block;
      margin-top: 6px;
      padding: 4px 10px;
      background-color: #007bff;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-size: 12px;
    }

    .btn-inscribirse:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

<div class="header">
  <img src="logo_ers.png" alt="Logo ERS">
</div>

<h2>Visualiza el Horario y Realiza tu Inscripción</h2>
<div class="semana-actual" id="semanaActual">Semana actual</div>

<table class="horario">
  <thead>
    <tr>
      <th>Lunes</th>
      <th>Martes</th>
      <th>Miércoles</th>
      <th>Jueves</th>
      <th>Viernes</th>
      <th>Sábado</th>
      <th>Domingo</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><?= cursosPorDia('Lunes', $cursos) ?></td>
      <td><?= cursosPorDia('Martes', $cursos) ?></td>
      <td><?= cursosPorDia('Miércoles', $cursos) ?></td>
      <td><?= cursosPorDia('Jueves', $cursos) ?></td>
      <td><?= cursosPorDia('Viernes', $cursos) ?></td>
      <td><?= cursosPorDia('Sábado', $cursos) ?></td>
      <td><?= cursosPorDia('Domingo', $cursos) ?></td>
    </tr>
  </tbody>
</table>

<script>
  const semanaActual = document.getElementById("semanaActual");

  function actualizarSemanaTexto() {
    const hoy = new Date();
    const inicioSemana = new Date(hoy.setDate(hoy.getDate() - hoy.getDay() + 1));
    const finSemana = new Date(inicioSemana);
    finSemana.setDate(inicioSemana.getDate() + 6);

    const opciones = { day: 'numeric', month: 'long' };
    semanaActual.textContent = `Semana del ${inicioSemana.toLocaleDateString('es-ES', opciones)} al ${finSemana.toLocaleDateString('es-ES', opciones)}`;
  }

  actualizarSemanaTexto();
</script>

</body>
</html>
