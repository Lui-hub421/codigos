<?php
require_once "confi.php";

// Obtener instructores de la base de datos
$instructores = [];
$sql = "SELECT nombre FROM instructores";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $instructores[] = $row["nombre"];
    }
}

// Procesar el formulario al enviar
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $instructor = $_POST["instructor"];
    $nombre_curso = $_POST["nombre_curso"];
    $modalidad = $_POST["modalidad"];
    $horario = $_POST["horario"];
    $proyecto = $_POST["proyecto"];
    $capacidad = $_POST["capacidad"];
    $aula = $_POST["aula"];
    $dia = $_POST["dia"];

    $sql = "INSERT INTO horarios (instructor, nombre_curso, modalidad, horario, proyecto, capacidad, aula, dia) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $instructor, $nombre_curso, $modalidad, $horario, $proyecto, $capacidad, $aula, $dia);

    if ($stmt->execute()) {
        $mensaje = "✅ Curso agregado correctamente.";
    } else {
        $mensaje = "❌ Error al agregar el curso: " . $conn->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Curso</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }
        h2 {
            color: #333;
            text-align: center;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            max-width: 500px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            margin: auto;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .btn {
            margin-top: 20px;
            background: #28a745;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
        }
        .mensaje {
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
            color: #155724;
        }
    </style>
</head>
<body>

<h2>Agregar Nuevo Curso</h2>

<form method="post">
    <label>Instructor:</label>
    <select name="instructor" required>
        <option value="">-- Selecciona un instructor --</option>
        <?php foreach ($instructores as $nombre): ?>
            <option value="<?= htmlspecialchars($nombre) ?>"><?= htmlspecialchars($nombre) ?></option>
        <?php endforeach; ?>
    </select>

    <label>Nombre del Curso:</label>
    <input type="text" name="nombre_curso" required>

    <label>Modalidad:</label>
    <select name="modalidad" required>
        <option value="Presencial">Presencial</option>
        <option value="Virtual">Virtual</option>
    </select>

    <label>Horario:</label>
    <input type="text" name="horario" placeholder="Ej: 9:00 - 12:00" required>

    <label>Proyecto:</label>
    <input type="text" name="proyecto">

    <label>Capacidad:</label>
    <input type="number" name="capacidad" min="1" required>

    <label>Aula:</label>
    <input type="text" name="aula">

    <label>Día:</label>
    <select name="dia" required>
        <option value="Lunes">Lunes</option>
        <option value="Martes">Martes</option>
        <option value="Miércoles">Miércoles</option>
        <option value="Jueves">Jueves</option>
        <option value="Viernes">Viernes</option>
        <option value="Sábado">Sábado</option>
        <option value="Domingo">Domingo</option>
    </select>

    <button type="submit" class="btn">Agregar Curso</button>
</form>

<?php if ($mensaje): ?>
    <div class="mensaje"><?= $mensaje ?></div>
<?php endif; ?>

</body>
</html>
