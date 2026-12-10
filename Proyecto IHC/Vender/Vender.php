<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Recibir datos del formulario
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $caracteriticas = $_POST['caracteriticas'];
    $precio = $_POST['precio'];
    $fecha_cierre = !empty($_POST['fecha_cierre']) ? $_POST['fecha_cierre'] : NULL;

    // 2. Lógica para subir la imagen
    $imagen = "default.jpg";
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        // Creamos la carpeta uploads si no existe
        if (!file_exists('uploads')) { mkdir('uploads', 0777, true); }
        
        $imagen = time() . "_" . basename($_FILES['imagen']['name']);
        $rutaDestino = "uploads/" . $imagen;
        move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino);
    }

    // 3. Insertar en la base de datos
    $sql = "INSERT INTO productos (nombre, descripcion, caracteriticas, precio, oferta_actual, imagen, fecha_cierre) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssddss", $nombre, $descripcion, $caracteriticas, $precio, $precio, $imagen, $fecha_cierre);
    
    if ($stmt->execute()) {
        // Redirigir al catálogo si sale bien (ajustada a tu carpeta real)
        header("Location: ../Catalogo/Catalogo.php"); 
        exit();
    } else {
        echo "Error al guardar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Vender - Mueble Subastas</title>

	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="Vender.css">

</head>

<body>

<!-- header section starts -->
	<header>
		<a href="" class="logo">Mueble Subastas</a>

		<nav class="navbar">
			<a href="http://localhost/Proyecto%20IHC/Home/Home.php">Inicio</a>
	        <a href="http://localhost/Proyecto%20IHC/Catalogo/Catalogo.php">Subastas</a>
	        <a href="http://localhost/Proyecto%20IHC/Vender/Vender.php">Vender</a>
	        <a href="../Preguntas/Ayuda.html">Ayuda</a>
	        <a href="http://localhost/Proyecto%20IHC/Perfil/Perfil.php">Perfil</a>
		</nav>

		<div class="icons">
			<a href="" class="fas fa-user"></a>
			<a href="" class="fas fa-bell"></a>
		</div>
	</header>
<!-- header section ends -->

<!-- post section starts -->
	<div class="head">
		<h1 class="title">PANEL DE VENTAS</h1>
	</div>

	<section class="post">
		
		<h1>CREAR PUBLICACIÓN</h1>

		<!-- Formulario corregido -->
		<form action="" method="POST" enctype="multipart/form-data" class="create">

			<div class="column_one">
				<input type="text" name="nombre" placeholder="Nombre del producto" required>
				<textarea name="descripcion" placeholder="Descripción del producto"></textarea>
				<textarea name="caracteriticas" placeholder="Caracteristicas del producto"></textarea>				
			</div>

			<div class="column_two">
				<div class="image">
					<input type="file" name="imagen" id="file" hidden>
					<label for="file" class="upload-btn">
						<i class="fas fa-cloud-upload-alt"></i>
						<span>Subir imagen</span>
					</label>
				</div>
				
				<input type="text" name="precio" placeholder="Precio MXN" required>
				<input type="date" name="fecha_cierre"><br>
				
				<span>Fecha de envio para revisión:</span>
				<span>Fecha de publicación:</span>
				
				<button type="submit" class="btn_post">Publicar</button>
			</div>

		</form>
		<!-- Fin del formulario -->

	</section>
<!-- post section ends -->

<!-- footer section starts -->
	<section class="footer">

		<div class="box-container">

			<div class="box">
				<h3>Mueble Subastas</h3>
				<img src="../img/logo.png" alt="Logo">
			</div>

			<div class="box">
				<h3>Enlaces</h3>
					<a href="http://localhost/Proyecto%20IHC/Home/Home.php">Inicio</a>
			        <a href="http://localhost/Proyecto%20IHC/Catalogo/Catalogo.php">Subastas</a>
			        <a href="http://localhost/Proyecto%20IHC/Vender/Vender.php">Vender</a>
			        <a href="../Preguntas/Ayuda.html">Ayuda</a>
			        <a href="http://localhost/Proyecto%20IHC/Perfil/Perfil.php">Perfil</a>
			</div>

			<div class="box">
				<h3>Redes sociales</h3>
				<a href="" class="fa-brands fa-facebook"><span> Facebook</span></a>
				<a href="" class="fa-brands fa-instagram"><span> Instagram</span></a>
				<a href="" class="fa-brands fa-youtube"><span> Youtube</span></a>
				<a href="" class="fa-brands fa-linkedin"><span> Linkedin</span></a>
			</div>

			<div class="box">
				<h3>Legales</h3>
				<a href="" class="fas fa-shield-alt"><span> Politicas de privacidad</span></a>
				<a href="" class="fas fa-file-contract"><span> Terminos de uso</span></a>
				<a href="" class="fas fa-cookie"><span> Cookies</span></a>
			</div>
		</div>

		<hr><br><br>
		<label>Copyright 2026 Yareth Pazarón Pérez 23580036 Todos los derechos están reservados</label>
	</section>
<!-- footer section ends -->

</body>
</html>