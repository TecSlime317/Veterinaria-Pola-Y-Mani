<?php
// awa123691: Recibe el formulario de actualización y guarda los cambios de una mascota.
require_once __DIR__ . '/funcionesMascota.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Impide llamadas directas con métodos distintos de POST.
    mostrarMensajeMascota('Método no permitido', 'Esta página solo recibe datos desde el formulario de actualización.', 405);
}

// Recupera y valida el identificador de la mascota que se va a cambiar.
$id = filter_input(INPUT_POST, 'ID_Mascota', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    mostrarMensajeMascota('ID no válido', 'Se requiere un ID de mascota válido.', 400);
}

$mascota = leerDatosFormularioMascota();

try {
    // Comprueba que el registro aún exista antes de ejecutar UPDATE.
    if (obtenerMascotaPorId((int) $id) === null) {
        mostrarMensajeMascota('No encontrada', 'No se encontró una mascota con ese ID.', 404);
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conexion = Database::getinstancia()->getConnection();

    $consulta = $conexion->prepare(
        'UPDATE mascota
         SET ID_Dueno = ?, Nombre = ?, Genero = ?, Especie = ?, Raza = ?, Peso = ?, FechaDeNacimiento = ?, Estado = ?
         WHERE ID_Mascota = ?'
    );
    $consulta->bind_param(
        'issssdssi',
        $mascota['ID_Dueno'],
        $mascota['Nombre'],
        $mascota['Genero'],
        $mascota['Especie'],
        $mascota['Raza'],
        $mascota['Peso'],
        $mascota['FechaDeNacimiento'],
        $mascota['Estado'],
        $id
    );
    $consulta->execute();
    $consulta->close();

    header('Location: ../../html/mascota/IndexMascota.html', true, 303);
    exit;
} catch (mysqli_sql_exception $error) {
    error_log('Error al actualizar la mascota: ' . $error->getMessage());
    mostrarMensajeMascota('No se pudo actualizar', 'Ocurrió un error al guardar los cambios de la mascota.', 500);
}
