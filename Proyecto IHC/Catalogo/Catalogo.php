<?php
include '../conexion.php';
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Cpmátible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Inicio</title>

	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="Catalogo.css">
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

<!-- catalog section starts -->

<section class="products" id="products">

	<h1 class="heading">CATALOGO DE SUBASTAS</h1><br><br>

	<div class="search-form">
		<form action="" class="search-bar">
			<input type="search" placeholder="Busca un mueble" id="searchBox" maxlength="100">
			<label for="searchBox" class="fa-solid fa-search"></label>
		</form>
		<a href=""></a>
	</div>

	<div class="box-container">

	<?php
    // 1. Consultamos todos los productos
    $sql = "SELECT * FROM productos ORDER BY fecha_creacion DESC";
    $resultado = $conn->query($sql);

    // 2. Si hay productos, los recorremos uno por uno
    if ($resultado->num_rows > 0) {
        while($prod = $resultado->fetch_assoc()) {
            
            // Calculamos la oferta actual. Si está vacía o es 0, usamos el precio de salida.
            $oferta_mostrar = (isset($prod['oferta_actual']) && $prod['oferta_actual'] > 0) ? $prod['oferta_actual'] : $prod['precio'];
            
            echo '<div class="box">';
            echo '  <div class="image">';
            // Imagen con la ruta correcta a Vender/uploads/
            echo '      <img src="../Vender/uploads/' . htmlspecialchars($prod['imagen']) . '" alt="' . htmlspecialchars($prod['nombre']) . '">';
            echo '      <h3>' . htmlspecialchars($prod['nombre']) . '</h3>';
            echo '      <div class="content">';
            echo '          <span>Precio de salida: $' . number_format($prod['precio'], 2) . '</span><br>';
            // AQUÍ ESTÁ LA MAGIA: Imprimimos la variable dinámica
            echo '          <span>Oferta actual: <strong>$' . number_format($oferta_mostrar, 2) . '</strong></span>';
            echo '      </div>';	
            echo '  </div>';
            // Enlace al producto pasando el ID
            echo '  <a href="../Ficha producto/Producto.php?id=' . $prod['id'] . '" class="btn">Más detalles</a>';
            echo '</div>';
        }
    } else {
        echo "<p style='font-size: 1.5rem;'>No hay subastas activas por el momento.</p>";
    }
    ?>
		
	</div>

</section>

<!-- catalog section ends-->

<!-- footer section starts -->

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
            <a href="http://localhost/Proyecto%20IHC/Perfil/Perfil.php">Perfil</a>			</div>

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

<!-- footer section ends -->

</body>
</html>