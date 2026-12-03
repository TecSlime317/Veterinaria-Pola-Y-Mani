<?php
// awa123691: Muestra los datos de una mascota y sus citas asociadas.
require_once __DIR__ . '/funcionesMascota.php';

// Lee y valida el ID enviado por el listado de mascotas.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    mostrarMensajeMascota('ID no válido', 'Se requiere un ID de mascota válido.', 400);
}

try {
    // Obtiene el registro principal de la mascota.
    $mascota = obtenerMascotaPorId((int) $id);
    if ($mascota === null) {
        mostrarMensajeMascota('No encontrada', 'No se encontró una mascota con ese ID.', 404);
    }

    // Consulta las citas que tienen como llave foránea el ID de esta mascota.
    $conexion = Database::getinstancia()->getConnection();
    $consulta = $conexion->prepare(
        'SELECT C.ID_Cita, C.Fecha, C.Hora, C.Estado
         FROM cita AS C
         WHERE C.ID_Mascota = ?
         ORDER BY C.Fecha, C.Hora, C.ID_Cita'
    );
    $consulta->bind_param('i', $id);
    $consulta->execute();
    $citas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    $consulta->close();
} catch (mysqli_sql_exception $error) {
    error_log('Error al consultar la mascota: ' . $error->getMessage());
    mostrarMensajeMascota('No se pudo consultar', 'Ocurrió un error al consultar la información de la mascota.', 500);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información de mascota - Veterinaria Pola y Maní</title>
    <link rel="stylesheet" href="../../css/index.css">
</head>
<body>
<!-- Presenta la ficha vertical y el historial de citas relacionados con la mascota. -->
<main class="contenedor">
    <header class="encabezado"><h1>Información de la mascota</h1></header>
    <div class="tabla-contenedor">
        <!-- Cada fila muestra una propiedad de la mascota escapada para su despliegue seguro. -->
        <table class="tabla-datos"><tbody>
            <tr><th>ID</th><td><?= escaparMascota($mascota['ID_Mascota']) ?></td></tr>
            <tr><th>ID del dueño</th><td><?= escaparMascota($mascota['ID_Dueno']) ?></td></tr>
            <tr><th>Nombre</th><td><?= escaparMascota($mascota['Nombre']) ?></td></tr>
            <tr><th>Género</th><td><?= escaparMascota($mascota['Genero']) ?></td></tr>
            <tr><th>Especie</th><td><?= escaparMascota($mascota['Especie']) ?></td></tr>
            <tr><th>Raza</th><td><?= escaparMascota($mascota['Raza']) ?></td></tr>
            <tr><th>Peso</th><td><?= escaparMascota($mascota['Peso']) ?></td></tr>
            <tr><th>Fecha de nacimiento</th><td><?= escaparMascota($mascota['FechaDeNacimiento']) ?></td></tr>
            <tr><th>Estado</th><td><?= escaparMascota($mascota['Estado']) ?></td></tr>
        </tbody></table>
    </div>

    <h2>Citas asociadas</h2>
    <div class="tabla-contenedor">
        <table class="tabla-datos"><thead><tr><th>ID</th><th>Fecha</th><th>Hora</th><th>Estado</th></tr></thead><tbody>
        <?php if (count($citas) === 0): ?>
            <tr class="fila-mensaje"><td colspan="4">Esta mascota no tiene citas registradas.</td></tr>
        <?php else: foreach ($citas as $cita): ?>
            <tr>
                <td><?= escaparMascota($cita['ID_Cita']) ?></td>
                <td><?= escaparMascota($cita['Fecha']) ?></td>
                <td><?= escaparMascota($cita['Hora']) ?></td>
                <td><?= escaparMascota($cita['Estado']) ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody></table>
    </div>

    <div class="acciones-formulario"><a class="boton boton-secundario" href="../../html/mascota/IndexMascota.html">Volver</a></div>
</main>
</body>
</html>
