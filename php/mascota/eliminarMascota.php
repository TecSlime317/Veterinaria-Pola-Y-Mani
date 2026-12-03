<?php
// awa123691: Confirma la eliminación mediante GET y elimina mediante POST.
require_once __DIR__ . '/funcionesMascota.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Valida el ID oculto enviado por la pantalla de confirmación.
    $id = filter_input(INPUT_POST, 'ID_Mascota', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false || $id === null) {
        mostrarMensajeMascota('ID no válido', 'Se requiere un ID de mascota válido.', 400);
    }

    try {
        // Inicia una transacción para eliminar citas y mascota como una operación conjunta.
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conexion = Database::getinstancia()->getConnection();

        $conexion->begin_transaction();

        // Las citas usan la mascota como llave foránea, por lo que deben eliminarse primero.
        $consultaCitas = $conexion->prepare('DELETE FROM cita WHERE ID_Mascota = ?');
        $consultaCitas->bind_param('i', $id);
        $consultaCitas->execute();
        $consultaCitas->close();

        $consultaMascota = $conexion->prepare('DELETE FROM mascota WHERE ID_Mascota = ?');
        $consultaMascota->bind_param('i', $id);
        $consultaMascota->execute();
        $seElimino = $consultaMascota->affected_rows > 0;
        $consultaMascota->close();

        if (!$seElimino) {
            // Si la mascota no existía, deshace la transacción y muestra el error correspondiente.
            $conexion->rollback();
            mostrarMensajeMascota('No encontrada', 'No se encontró una mascota con ese ID.', 404);
        }

        $conexion->commit();

        header('Location: ../../html/mascota/IndexMascota.html', true, 303);
        exit;
    } catch (mysqli_sql_exception $error) {
        if (isset($conexion)) {
            $conexion->rollback();
        }

        error_log('Error al eliminar la mascota: ' . $error->getMessage());
        mostrarMensajeMascota('No se pudo eliminar', 'Ocurrió un error al eliminar la mascota y sus citas.', 500);
    }
}

// Cualquier solicitud que no sea GET en esta sección se considera método no permitido.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    mostrarMensajeMascota('Método no permitido', 'Método de solicitud no permitido.', 405);
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    mostrarMensajeMascota('ID no válido', 'Se requiere un ID de mascota válido.', 400);
}

try {
    $mascota = obtenerMascotaPorId((int) $id);
    if ($mascota === null) {
        mostrarMensajeMascota('No encontrada', 'No se encontró una mascota con ese ID.', 404);
    }
} catch (mysqli_sql_exception $error) {
    error_log('Error al consultar la mascota para eliminarla: ' . $error->getMessage());
    mostrarMensajeMascota('No se pudo consultar', 'Ocurrió un error al consultar la información de la mascota.', 500);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar mascota - Veterinaria Pola y Maní</title>
    <link rel="stylesheet" href="../../css/index.css">
</head>
<body>
<main class="contenedor contenedor-angosto">
    <header class="encabezado"><h1>Eliminar mascota</h1></header>

    <p>
        ¿Seguro que deseas eliminar a la mascota
        <strong><?= valorCampoMascota($mascota['Nombre']) ?></strong>
        (ID <?= valorCampoMascota($mascota['ID_Mascota']) ?>)? Esta acción no se puede deshacer.
    </p>
    <p class="nota">Esta acción también eliminará las citas registradas para esta mascota.</p>

    <form class="formulario" action="eliminarMascota.php" method="post">
        <input type="hidden" name="ID_Mascota" value="<?= valorCampoMascota($mascota['ID_Mascota']) ?>">
        <div class="acciones-formulario">
            <a class="boton boton-secundario" href="../../html/mascota/IndexMascota.html">Cancelar</a>
            <button class="boton" type="submit">Eliminar</button>
        </div>
    </form>
</main>
</body>
</html>
