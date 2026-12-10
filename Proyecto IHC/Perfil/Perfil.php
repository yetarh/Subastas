<?php
include '../conexion.php';

$id_perfil = 1;

// Si el formulario fue enviado, guardamos los datos
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $nacionalidad = $_POST['nacionalidad'];
    $genero = $_POST['genero'];
    $imagen = $_POST['imagen_actual'];

    // Si se subió una nueva imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        if (!file_exists('uploads')) { mkdir('uploads', 0777, true); }
        
        $imagen = time() . "_" . basename($_FILES['imagen']['name']);
        $rutaDestino = "uploads/" . $imagen;
        move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino);
    }

    // Actualizar en la base de datos
    $sql = "UPDATE perfiles SET nombre=?, descripcion=?, nacionalidad=?, genero=?, imagen=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $nombre, $descripcion, $nacionalidad, $genero, $imagen, $id_perfil);
    
    // Ejecutamos la consulta (sin mostrar alertas)
    $stmt->execute();
    
    // Redirigimos a la misma página para que se actualicen los datos visualmente
    // (y así evitar que al recargar se vuelva a enviar el formulario)
    header("Location: Perfil.php");
    exit();
}

// Obtener los datos actuales del perfil
$sql = "SELECT * FROM perfiles WHERE id = $id_perfil";
$resultado = $conn->query($sql);
$perfil = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Perfil</title>

	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="Perfil.css">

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

<!-- content section start -->
	
<section class="block">

	<h1 class="profile-title">PERFIL</h1>

	<div class="profile-box">
        
        <!-- FORMULARIO -->
        <form action="" method="POST" enctype="multipart/form-data" style="display: flex; gap: 4rem; width: 100%;">
            
            <!-- Ocultamos el nombre de la imagen actual para no perderla si no se cambia -->
            <input type="hidden" name="imagen_actual" value="<?php echo htmlspecialchars($perfil['imagen']); ?>">

            <div class="image">
    <!-- Imagen actual -->
    <img src="uploads/<?php echo htmlspecialchars($perfil['imagen']); ?>" alt="Foto de perfil" class="profile-img">
    
    <!-- Input oculto -->
    <input type="file" name="imagen" id="file" hidden>
    
    <!-- Botón para subir (Label) -->
    <label for="file" class="btn-upload">
        <i class="fas fa-cloud-upload-alt"></i> Subir nueva imagen
    </label>
</div>

            <div class="content" style="flex: 1; display: flex; flex-direction: column; gap: 1.5rem;">
                
                <input type="text" name="nombre" placeholder="Nombre" value="<?php echo htmlspecialchars($perfil['nombre']); ?>">

                <textarea name="descripcion" placeholder="Agrega una descripción para tu perfil"><?php echo htmlspecialchars($perfil['descripcion']); ?></textarea>

                <div class="row-selects" style="display: flex; gap: 2rem;">
                    <div class="select-group">
                        <label for="nacionalidad">Nacionalidad</label>
                        <select name="nacionalidad" id="nacionalidad">
                            <option value="">Selecciona...</option>
                            <?php 
                            $paises = ["Antigua y Barbuda", "Bahamas", "Barbados", "Belice", "Canadá", "Costa Rica", "Cuba", "Dominica", "El Salvador", "Estados Unidos", "Granada", "Guatemala", "Haití", "Honduras", "Jamaica", "México", "Nicaragua", "Panamá", "Republica Dominicana", "San Cristóbal y Nieves", "Santa Lucía y San Vicente", "Las Granadinas"];
                            foreach ($paises as $pais) {
                                // Si el país guardado coincide con el de la lista, lo seleccionamos
                                $selected = ($perfil['nacionalidad'] == $pais) ? "selected" : "";
                                echo "<option value='$pais' $selected>$pais</option>";
                            }
                            ?>
                        </select>
                    </div>
                
                    <div class="select-group">
                        <label for="genero">Genero</label>
                        <select name="genero" id="genero">
                            <option value="">Selecciona...</option>
                            <?php 
                            $generos = ["Mujer", "Hombre", "Otro"];
                            foreach ($generos as $gen) {
                                $selected = ($perfil['genero'] == $gen) ? "selected" : "";
                                echo "<option value='$gen' $selected>$gen</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-save">Guardar</button>

            </div>
        </form>
	</div>

</section>

<!-- content section ends -->

	<section class="footer">

		<div class="box-container">

			<div class="box">
				<h3>Mueble Subastas</h3>
				<img src="../img/logo.png">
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
				<h3>Redes sociales</h3>
				<a href="" class="fas fa-shield-alt"><span> Politicas de privacidad</span></a>
				<a href="" class="fas fa-file-contract"><span> Terminos de uso</span></a>
				<a href="" class="fas fa-cookie"><span> Cookies</span></a>
			</div>
		</div>

		<hr><br><br><label>Copyrigth 2026 Yareth Pazarón Pérez 23580036 Todos los derechos estan reservados</label>
	</section>


</body>
</html>