<?php
// Conexión a base de datos (ajustar luego)
// include 'conexion.php'; // Descomentar cuando tengas tu conexión lista

// Simulación de cursos (luego vendrán de la base de datos)
$cursos = [
  [
    'dia' => 'Lunes',
    'titulo' => 'Inducción General',
    'modalidad' => 'ERS - Presencial',
    'hora' => '8:00 AM - 6:00 PM',
    'aula' => 'Aula 500',
    'enlace' => 'inscripciones.php?curso=induccion'
  ],
  [
    'dia' => 'Martes',
    'titulo' => 'Riesgos de Fatalidad',
    'modalidad' => 'ERS - Presencial',
    'hora' => '2:00 PM - 6:00 PM',
    'aula' => 'Aula 401',
    'enlace' => 'inscripciones.php?curso=fatalidad'
  ],
  // Agrega más simulados según necesites
];

// Función para agrupar cursos por día
function cursosPorDia($dia, $cursos) {
  $html = '';
  foreach ($cursos as $curso) {
    if ($curso['dia'] === $dia) {
      $html .= '<div class="clase">';
      $html .= '<strong>' . $curso['titulo'] . '</strong>';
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Horario Semanal de Cursos</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body {
      background: #f4f8fb;
      color: #333;
      padding: 20px;
    }

    .header {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 10px;
      background: #004a99;
    }

    .header img {
      height: 80px;
    }

    .navigation {
      display: flex;
      justify-content: space-between;
      margin: 15px 0;
      font-size: 14px;
    }

    .navigation a {
      text-decoration: none;
      color: #007bff;
      transition: color 0.3s;
      cursor: pointer;
    }

    .navigation a:hover {
      text-decoration: underline;
      color: #004a99;
    }

    h2 {
      text-align: center;
      margin: 20px 0 10px;
      color: #004a99;
    }

    .semana-actual {
      text-align: center;
      font-size: 18px;
      color: #ff0000ff;
      font-weight: bold;
      margin-bottom: 15px;
    }

    table.horario {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    table.horario th, table.horario td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
      vertical-align: middle;
      height: 120px;
      min-width: 130px;
      max-width: 160px;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    table.horario th {
      background-color: #004a99;
      color: white;
      font-weight: normal;
    }

    .clase {
      background-color: #e0f3ff;
      position: relative;
    }

    .clase strong {
      display: block;
      font-size: 15px;
      color: #003366;
    }

    .btn-inscribirse {
      display: inline-block;
      margin-top: 6px;
      padding: 4px 10px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      text-decoration: none;
      font-size: 12px;
      transition: background-color 0.3s;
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

  <div class="navigation">
    <a id="btnAnterior">← Semana Anterior</a>
    <a id="btnSiguiente">Siguiente Semana →</a>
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
    const btnAnterior = document.getElementById("btnAnterior");
    const btnSiguiente = document.getElementById("btnSiguiente");

    let fechaBase = new Date();
    let primerDiaSemana = getLunes(fechaBase);

    function getLunes(fecha) {
      const day = fecha.getDay();
      const diff = fecha.getDate() - day + (day === 0 ? -6 : 1);
      return new Date(fecha.setDate(diff));
    }

    function formatearFecha(fecha) {
      const opciones = { day: 'numeric', month: 'long' };
      return fecha.toLocaleDateString('es-ES', opciones);
    }

    function actualizarSemanaTexto() {
      const inicio = new Date(primerDiaSemana);
      const fin = new Date(primerDiaSemana);
      fin.setDate(fin.getDate() + 6);
      semanaActual.textContent = `Semana del ${formatearFecha(inicio)} al ${formatearFecha(fin)}`;
    }

    btnAnterior.addEventListener("click", () => {
      primerDiaSemana.setDate(primerDiaSemana.getDate() - 7);
      actualizarSemanaTexto();
    });

    btnSiguiente.addEventListener("click", () => {
      primerDiaSemana.setDate(primerDiaSemana.getDate() + 7);
      actualizarSemanaTexto();
    });

    actualizarSemanaTexto();
  </script>
</body>
</html>
