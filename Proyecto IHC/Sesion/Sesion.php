<?php
include '../conexion.php'; // Incluye la conexión y el session_start()

// Si el usuario ya está logueado, lo mandamos directo a Vender
if (isset($_SESSION['usuario_id'])) {
    header("Location: http://localhost/Proyecto%20IHC/Vender/Vender.php");
    exit();
}

$error = "";

// Si se envía el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['correo']) && isset($_POST['contrasena'])) {
        
        $correo = trim($_POST['correo']);
        $contrasena = trim($_POST['contrasena']);

        if (!empty($correo) && !empty($contrasena)) {
            // Buscar el usuario en la base de datos
            $stmt = $conn->prepare("SELECT id, nombre, contrasena FROM usuarios WHERE correo = ?");
            $stmt->bind_param("s", $correo);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado->num_rows == 1) {
                $usuario = $resultado->fetch_assoc();
                
                // Verificar contraseña
                if (password_verify($contrasena, $usuario['contrasena']) || $contrasena == $usuario['contrasena']) {
                    
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre'];
                    
                    header("Location: http://localhost/Proyecto%20IHC/Vender/Vender.php");
                    exit();
                } else {
                    $error = "La contraseña es incorrecta.";
                }
            } else {
                $error = "No existe una cuenta con este correo.";
            }
            $stmt->close();
        } else {
            $error = "Por favor, llena todos los campos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sesión - Mueble Subastas</title>
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="Sesion.css">
</head>
<body class="login-page">

	<div class="main-container">
		
		<div class="left-section">
			<div class="circle-image-container">
				<img src="../img/Silla_almacen.jpg" alt="Imagen de perfil" class="profile-image">
			</div>
		</div>

		<div class="right-section">
			<h2 class="title">Sesión</h2>
			
            <?php if(!empty($error)): ?>
                <div style="background-color: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; border: 1px solid #ef9a9a; text-align: center;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

			<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
				<div class="input-group">
					<input type="email" name="correo" placeholder="Correo electronico" required>
				</div>
				
				<div class="input-group">
					<input type="password" name="contrasena" placeholder="Contraseña" required>
				</div>

				<div class="button-group">
					<a href="#" class="btn" style="background-color: #dcdcdc; color: #666; text-decoration: none; display: flex; justify-content: center; align-items: center;">Registrarse</a>
					<button type="submit" class="btn">Iniciar Sesión</button>
				</div>
			</form>
		</div>

	</div>

</body>
</html>