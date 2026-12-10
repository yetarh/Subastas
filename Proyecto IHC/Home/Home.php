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
	<link rel="stylesheet" type="text/css" href="Home.css">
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
    <!-- Enlace al usuario -->
    <a href="http://localhost/Proyecto%20IHC/Sesion/Sesion.php" title="Ir a Sesión">
        <i class="fas fa-user"></i>
    </a>
    
    <!-- Enlace a notificaciones (le puse # porque está vacío) -->
    <a href="#" title="Notificaciones">
        <i class="fas fa-bell"></i>
    </a>
</div>

	</header>

<!-- header section ends -->

<!-- welcome section starts -->

	<section class="welcome" id="home">
			<div class="content">
				<h1>ENCUENTRA LOS NUEVOS MUEBLES PARA TU HOGAR</h1><br><br><br>
				<span>Las oportunidades comienzan con una oferta. Descubre nuestras subastas, realiza tus ofertas y convierte cada oportunidad en una posibilidad.</span>
			</div>
			<div class="image">
				<img src="../img/Silla_almacen.jpg">
			</div>
	</section>

<!-- welcome section ends -->

<!-- card section starts -->

	<section class="card">
		<div class="icons">
			<a href="" class="fa-solid fa-house"></a>		
			<div class="info">
				<span>Queremos que se sienta como en casa. Participe en nuestra subasta de muebles con total confianza: aquí cada pieza tiene una historia y usted es parte de ella. ¡Bienvenido a la familia!</span>		
			</div>

		</div>

		<div class="icons">
			<a href="" class="fa-solid fa-heart"></a>		
			<div class="info">
				<span>En Muebles Subastas todo es una elección con sentido. Aquí encontrará piezas únicas que justifican cada puja. Llévese a casa algo que realmente vale la pena y disfrútelo cada día.</span>		
			</div>

		</div>
	</section>

<!-- card section ends -->

<!-- catalog section starts -->

	<section class="products" id="products">

		<br><h1 class="heading">LAS SUBASTAS MÁS POPULARES</h1><br>
		<div class="box-container">

			<div class="box">
				<div class="image">
					<img src="../img/Sofa_repisa.jpg">
					<h3>Sofa con repisa</h3>
					<div class="content">
						<span>Precio de salida:</span><br>
						<span>Oferta actual:</span>
					</div>	
				</div>
				<a href="" class="btn">Más detalles</a>
			</div>
			<div class="box">
				<div class="image">
					<img src="../img/Litera_escalera.jpg">
					<h3>Litera con escalera</h3>
					<div class="content">
						<span>Precio de salida:</span><br>
						<span>Oferta actual:</span>
					</div>	
				</div>
				<a href="" class="btn">Más detalles</a>
			</div>
			<div class="box">
				<div class="image">
					<img src="../img/Cama_escritorio.jpg">
					<h3>Cama con escritorio</h3>
					<div class="content">
						<span>Precio de salida:</span><br>
						<span>Oferta actual:</span>
					</div>	
				</div>
				<a href="" class="btn">Más detalles</a>
			</div>
			<div class="box">
				<div class="image">
					<img src="../img/Respaldo_almacen.jpg">
					<h3>Respaldo con almacenamiento</h3>
					<div class="content">
						<span>Precio de salida:</span><br>
						<span>Oferta actual:</span>
					</div>	
				</div>
				<a href="" class="btn">Más detalles</a>
			</div><div class="box">
				<div class="image">
					<img src="../img/Puf_baul.jpg">
					<h3>Puf con baul</h3>
					<div class="content">
						<span>Precio de salida:</span><br>
						<span>Oferta actual:</span>
					</div>	
				</div>
				<a href="" class="btn">Más detalles</a>
			</div>
			<div class="box">
				<div class="image">
					<img src="../img/Sillon_almacen.jpg">
					<h3>Sillón con almacenamiento</h3>
					<div class="content">
						<span>Precio de salida:</span><br>
						<span>Oferta actual:</span>
					</div>	
				</div>
				<a href="" class="btn">Más detalles</a>
			</div>
			<div class="box">
				<div class="image">
					<img src="../img/Baul_almacen.jpg">
					<h3>Baul con almacenamiento</h3>
					<div class="content">
						<span>Precio de salida:</span><br>
						<span>Oferta actual:</span>
					</div>	
				</div>
				<a href="" class="btn">Más detalles</a>
			</div>
			<div class="box">
				<div class="image">
					<img src="../img/Sillon_biblioteca.jpg">
					<h3>Sillón con biblioteca</h3>
					<div class="content">
						<span>Precio de salida:</span><br>
						<span>Oferta actual:</span>
					</div>	
				</div>
				<a href="" class="btn">Más detalles</a>
			</div>
			
		</div>

	</section>

<!-- catalog section ends-->

<!-- card  section starts -->

	<section class="card">

		<div class="icons">
			<a href="" class="fa-solid fa-image"></a>		
				<div class="info">
					<span>Muebles unicos</span>		
				</div>
		</div>

		<div class="icons">
			<a href="" class="fa-solid fa-object-group"></a>		
				<div class="info">
					<span>Publica articulos</span>		
				</div>
		</div>

		<div class="icons">
			<a href="" class="fa-solid fa-credit-card"></a>		
				<div class="info">
					<span>Pagos faciles</span>		
				</div>
		</div>

		<div class="icons">
			<a href="" class="fa-solid fa-message"></a>		
				<div class="info">
					<span>Resuelve dudas rapido</span>		
				</div>
		</div>

		<div class="icons">
			<a href="" class="fa-solid fa-book-medical"></a>		
				<div class="info">
					<span>Seguridad y transparencia</span>		
				</div>
		</div>

	</section>

<!-- card section ends -->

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

<!-- footer section ends -->

</body>
</html>