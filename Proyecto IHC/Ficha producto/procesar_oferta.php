<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $nueva_oferta = floatval($_POST['oferta']);

    // Consultar el precio de salida y la oferta actual
    $sql = "SELECT precio, oferta_actual FROM productos WHERE id = $id";
    $resultado = $conn->query($sql);
    
    if ($resultado->num_rows > 0) {
        $prod = $resultado->fetch_assoc();
        $precio_salida = floatval($prod['precio']);
        
        // Si la oferta actual es nula, tomamos el precio de salida como base
        $oferta_actual = (floatval($prod['oferta_actual']) > 0) ? floatval($prod['oferta_actual']) : $precio_salida;

        // Validar que la nueva oferta sea mayor
        if ($nueva_oferta <= $precio_salida) {
            echo json_encode(["status" => "error", "mensaje" => "Tu oferta debe ser mayor al precio de salida ($" . number_format($precio_salida, 2) . ")"]);
            exit();
        }
        
        if ($nueva_oferta <= $oferta_actual) {
            echo json_encode(["status" => "error", "mensaje" => "La oferta actual es $" . number_format($oferta_actual, 2) . ". Debes ofertar más."]);
            exit();
        }

        // Actualizar la base de datos
        $update = "UPDATE productos SET oferta_actual = $nueva_oferta WHERE id = $id";
        if ($conn->query($update) === TRUE) {
            echo json_encode(["status" => "success", "nueva_oferta" => $nueva_oferta]);
        } else {
            echo json_encode(["status" => "error", "mensaje" => "Error al guardar en la base de datos."]);
        }
    } else {
        echo json_encode(["status" => "error", "mensaje" => "Producto no encontrado."]);
    }
}
?>