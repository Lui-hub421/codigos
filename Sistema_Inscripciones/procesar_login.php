<?php 
include("confi.php");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Recibir datos del formulario
$usuario = $_POST['usuario'];
$codigo = $_POST['codigo']; 

// Verificar si es un cliente
$sql_cliente = "SELECT * FROM clientes_login WHERE usuario = ? AND codigo_acceso = ?";
$stmt_cliente = $conn->prepare($sql_cliente);
$stmt_cliente->bind_param("ss", $usuario, $codigo);
$stmt_cliente->execute();
$result_cliente = $stmt_cliente->get_result();

if ($result_cliente->num_rows === 1) {
    session_start();
    $row = $result_cliente->fetch_assoc();
    $_SESSION['usuario'] = $usuario;
    $_SESSION['tipo'] = 'cliente';
    $_SESSION['empresa'] = $row['empresa']; // Asegúrate que existe este campo
    header('Location: cliente_inicio.php'); // ← CORREGIDO AQUÍ
    exit();
}
$stmt_cliente->close();

// Verificar si es usuario ERS (contraseña encriptada)
$sql_usuario = "SELECT * FROM usuarios_login WHERE usuario = ?";
$stmt_usuario = $conn->prepare($sql_usuario);
$stmt_usuario->bind_param("s", $usuario);
$stmt_usuario->execute();
$result_usuario = $stmt_usuario->get_result();

if ($result_usuario->num_rows === 1) {
    $usuario_data = $result_usuario->fetch_assoc();
    if (password_verify($codigo, $usuario_data['contraseña'])) {
        session_start();
        $_SESSION['usuario'] = $usuario;
        $_SESSION['tipo'] = $usuario_data['rol'];
        header("Location: cliente_inicio.php");
        exit();
    }
}
$stmt_usuario->close();

// Si no coincide con ninguno
echo "<script>alert('Usuario o código incorrecto'); window.location.href = 'index.html';</script>";
exit();
?>