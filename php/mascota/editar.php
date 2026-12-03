<?php
// awa123691: Carga los datos actuales y presenta el formulario de edición.
require_once __DIR__ . '/funcionesMascota.php';

// Valida el ID recibido en la URL antes de consultar la base de datos.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$mascota = null;

if ($id === false || $id === null) {
    mostrarMensajeMascota('ID no válido', 'Se requiere un ID de mascota válido.', 400);
}

try {
    // Recupera la mascota por su llave primaria y rechaza IDs inexistentes.
    $mascota = obtenerMascotaPorId((int) $id);
    if ($mascota === null) {
        mostrarMensajeMascota('No encontrada', 'No se encontró una mascota con ese ID.', 404);
    }
} catch (mysqli_sql_exception $error) {
    error_log('Error al consultar la mascota para actualizarla: ' . $error->getMessage());
    mostrarMensajeMascota('No se pudo consultar', 'Ocurrió un error al consultar la información de la mascota.', 500);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar mascota - Veterinaria Pola y Maní</title>
    <link rel="stylesheet" href="../../css/index.css">
</head>
<body>
<!-- Estructura principal del formulario con los datos actuales precargados. -->
<main class="contenedor contenedor-angosto">
    <header class="encabezado"><h1>Actualizar mascota</h1></header>

    <form class="formulario" action="actualizarMascota.php" method="post">
        <!-- El ID se muestra solo para identificar el registro y no se puede modificar. -->
        <div class="campo">
            <label for="idMascota">ID *</label>
            <input type="text" id="idMascota" name="ID_Mascota" value="<?= valorCampoMascota($mascota['ID_Mascota']) ?>" readonly>
        </div>
        <div class="campo">
            <label for="idDueno">ID del dueño</label>
            <input type="number" id="idDueno" name="ID_Dueno" value="<?= valorCampoMascota($mascota['ID_Dueno']) ?>" min="1" required>
        </div>
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="Nombre" value="<?= valorCampoMascota($mascota['Nombre']) ?>" maxlength="100" required>
        </div>
        <div class="campo">
            <label for="genero">Género</label>
            <select id="genero" name="Genero" required>
                <option value="Macho" <?= $mascota['Genero'] === 'Macho' ? 'selected' : '' ?>>Macho</option>
                <option value="Hembra" <?= $mascota['Genero'] === 'Hembra' ? 'selected' : '' ?>>Hembra</option>
            </select>
        </div>
        <div class="campo">
            <label for="especie">Especie</label>
            <input type="text" id="especie" name="Especie" value="<?= valorCampoMascota($mascota['Especie']) ?>" maxlength="50" required>
        </div>
        <div class="campo">
            <label for="raza">Raza</label>
            <input type="text" id="raza" name="Raza" value="<?= valorCampoMascota($mascota['Raza']) ?>" maxlength="100">
        </div>
        <div class="campo">
            <label for="peso">Peso (kg)</label>
            <input type="number" id="peso" name="Peso" value="<?= valorCampoMascota($mascota['Peso']) ?>" min="0" step="0.01" required>
        </div>
        <div class="campo">
            <label for="fecha">Fecha de nacimiento</label>
            <input type="date" id="fecha" name="FechaDeNacimiento" value="<?= valorCampoMascota($mascota['FechaDeNacimiento']) ?>" required>
        </div>
        <div class="campo">
            <label for="estado">Estado</label>
            <select id="estado" name="Estado" required>
                <option value="Activo" <?= strtolower(trim((string) $mascota['Estado'])) === 'inactivo' ? '' : 'selected' ?>>Activo</option>
                <option value="Inactivo" <?= strtolower(trim((string) $mascota['Estado'])) === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
            </select>
        </div>

        <p class="nota">* El ID se muestra para identificar la mascota, pero no puede cambiarse.</p>
        <div class="acciones-formulario">
            <a class="boton boton-secundario" href="../../html/mascota/IndexMascota.html">Cancelar</a>
            <button class="boton" type="submit">Confirmar</button>
        </div>
    </form>
</main>
</body>
</html>
