<?php
// 1. Conectamos a la base de datos (subimos un nivel)
include '../conexion.php';

// 2. Obtenemos el ID del producto desde la URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 3. Buscamos el producto en la base de datos
$sql = "SELECT * FROM productos WHERE id = $id";
$resultado = $conn->query($sql);

// 4. Si el producto existe, lo mostramos
if ($resultado->num_rows > 0) {
    $prod = $resultado->fetch_assoc();
    
    // 5. Calculamos la oferta actual. Si es nula o 0, mostramos el precio de salida.
    $oferta_actual = (isset($prod['oferta_actual']) && $prod['oferta_actual'] > 0) ? $prod['oferta_actual'] : $prod['precio'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($prod['nombre']); ?> - Subastas</title>
    
    <link rel="stylesheet" href="Producto.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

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

    <section class="ficha-producto">

        <button class="btn-volver" onclick="window.location.href='../Catalogo/Catalogo.php'">
            <i class="fas fa-arrow-left"></i> Volver
        </button>
        
        <div class="ficha-container">
            
            <!-- Columna Izquierda: Imagen -->
            <div class="ficha-imagen">
                <img src="../Vender/uploads/<?php echo htmlspecialchars($prod['imagen']); ?>" alt="<?php echo htmlspecialchars($prod['nombre']); ?>">
            </div>

            <!-- Columna Derecha: Información -->
            <div class="ficha-info">
                <h1><?php echo htmlspecialchars($prod['nombre']); ?></h1>
                
                <!-- SECCIÓN DE PRECIOS DINÁMICA -->
                <div class="precios" style="background: #fff; padding: 1.5rem; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 1.5rem;">
                    <p style="font-size: 1.4rem; color: #666; margin-bottom: 0.5rem;">
                        Precio de salida: <strong style="color: #333;">$<?php echo number_format($prod['precio'], 2); ?></strong>
                    </p>
                    <p style="font-size: 1.6rem; color: var(--purple); font-weight: bold; margin: 0;">
                        Oferta actual: 
                        <span id="ofertaActual" style="font-size: 2.2rem;">
                            $<?php echo number_format($oferta_actual, 2); ?>
                        </span>
                    </p>
                </div>

                <!-- FORMULARIO DE OFERTA -->
                <div class="form-oferta" style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
                    <input type="number" id="nuevaOferta" placeholder="Oferta mayor a $<?php echo number_format($oferta_actual, 2); ?>" step="0.01" style="flex: 1; padding: 1.2rem; border: 2px solid #ccc; border-radius: 8px; font-size: 1.2rem;">
                    <button class="btn-ofertar" onclick="realizarOferta(<?php echo $prod['id']; ?>)" style="background-color: var(--purple); color: #fff; border: none; padding: 1.2rem 2.5rem; font-size: 1.2rem; font-weight: bold; border-radius: 8px; cursor: pointer;">Hacer una oferta</button>
                </div>
                <div id="mensajeError" style="font-weight: bold; margin-bottom: 1.5rem; font-size: 1.2rem;"></div>
                
                <div class="detalles">
                    <h3>Descripción</h3>
                    <p><?php echo nl2br(htmlspecialchars($prod['descripcion'])); ?></p>
                    
                    <?php if(!empty($prod['caracteriticas'])): ?>
                        <h3>Características</h3>
                        <p><?php echo nl2br(htmlspecialchars($prod['caracteriticas'])); ?></p>
                    <?php endif; ?>

                    <h3>Detalles de la subasta</h3>
                    <ul class="fechas-lista">
                        <li><i class="fa-regular fa-calendar-plus"></i> <strong>Publicado el:</strong> <?php echo date('d/m/Y H:i', strtotime($prod['fecha_creacion'])); ?></li>
                        
                        <?php if(!empty($prod['fecha_cierre'])): ?>
                            <li><i class="fa-regular fa-calendar-xmark"></i> <strong>Cierra el:</strong> <?php echo date('d/m/Y H:i', strtotime($prod['fecha_cierre'])); ?></li>
                        <?php else: ?>
                            <li><i class="fa-regular fa-calendar-xmark"></i> <strong>Cierra el:</strong> Por definir</li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Botones de Acción Extra -->
                <div class="acciones" style="margin-top: 2rem;">
                    <button class="btn-vendedor" style="background-color: #fff; color: #333; border: 2px solid #ccc; padding: 1.2rem 2.5rem; font-size: 1.2rem; border-radius: 8px; cursor: pointer; flex: 1;">Contactar al vendedor</button>
                </div>
            </div>

        </div>

    </section>

    <!-- FOOTER -->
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

    <!-- SCRIPT DE JAVASCRIPT PARA ACTUALIZAR EN TIEMPO REAL -->
    <script>
    function realizarOferta(idProducto) {
        const inputOferta = document.getElementById('nuevaOferta');
        const valorOferta = parseFloat(inputOferta.value);
        const divError = document.getElementById('mensajeError');
        const spanOferta = document.getElementById('ofertaActual');

        // Extraer el valor actual (quitando el $ y las comas)
        let ofertaTexto = spanOferta.innerText.replace('$', '').replace(/,/g, '');
        let ofertaActual = parseFloat(ofertaTexto);

        if (isNaN(valorOferta) || valorOferta <= 0) {
            divError.innerText = "Por favor, ingresa un número válido.";
            divError.style.color = "red";
            return;
        }

        if (valorOferta <= ofertaActual) {
            divError.innerText = "Tu oferta debe ser mayor a la oferta actual ($" + ofertaActual.toFixed(2) + ").";
            divError.style.color = "red";
            return;
        }

        const formData = new FormData();
        formData.append('id', idProducto);
        formData.append('oferta', valorOferta);

        fetch('procesar_oferta.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                spanOferta.innerText = "$" + data.nueva_oferta.toFixed(2);
                divError.innerText = "¡Oferta realizada con éxito!";
                divError.style.color = "green";
                inputOferta.value = ""; 
                inputOferta.placeholder = "Oferta mayor a $" + data.nueva_oferta.toFixed(2);
            } else {
                divError.innerText = data.mensaje;
                divError.style.color = "red";
            }
        })
        .catch(error => {
            divError.innerText = "Error de conexión con el servidor.";
            divError.style.color = "red";
        });
    }
    </script>

</body>
</html>
<?php
} else {
    // Si el producto no existe o el ID es inválido
    echo "<div style='text-align:center; margin-top: 15rem; font-family: sans-serif;'>";
    echo "<h2>Producto no encontrado</h2>";
    echo "<p>El artículo que buscas no existe o fue eliminado.</p>";
    echo "<a href='../Catalogo/Catalogo.php' style='display:inline-block; margin-top: 2rem; padding: 1rem 2rem; background: #b57edc; color: white; text-decoration: none; border-radius: 8px;'>Volver al catálogo</a>";
    echo "</div>";
}
?>