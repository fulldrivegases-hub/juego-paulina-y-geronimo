<?php 

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'juego';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
//var_dump($conn); exit;
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], algo: PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuario (correo, password_hash) VALUES ('$email', '$password')";
    if  ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registro exitoso. A continuación, inicie sesión.'); window.location.href='login.php';</script>";
    } else {    
        echo "<script>alert('Error en el registro: "  . $conn->error . "');</script>";
    }
  
}
 $conn->close();
?>   
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" >
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
    <h2 class="mb-4">Bienvenido al sistema de registro</h2>
    <form action="registro.php" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">correo electronico</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña:</label>
            <input type="password"  id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Registrarse</button>
        </form>
        <p class="mt-3">¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        </div>
</body>
</html>