<?php
// awa123691: Recibe el formulario de registro y guarda una mascota nueva.
require_once __DIR__ . '/funcionesMascota.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // El endpoint solo acepta el envío del formulario de registro.
    mostrarMensajeMascota('Método no permitido', 'Esta página solo recibe datos desde el formulario de registro.', 405);
}

$mascota = leerDatosFormularioMascota();

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conexion = Database::getinstancia()->getConnection();

    $consulta = $conexion->prepare(
        'INSERT INTO mascota
            (ID_Dueno, Nombre, Genero, Especie, Raza, Peso, FechaDeNacimiento, Estado)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $consulta->bind_param(
        'issssdss',
        $mascota['ID_Dueno'],
        $mascota['Nombre'],
        $mascota['Genero'],
        $mascota['Especie'],
        $mascota['Raza'],
        $mascota['Peso'],
        $mascota['FechaDeNacimiento'],
        $mascota['Estado']
    );
    $consulta->execute();
    $consulta->close();

    header('Location: ../../html/mascota/IndexMascota.html', true, 303);
    exit;
} catch (mysqli_sql_exception $error) {
    error_log('Error al registrar la mascota: ' . $error->getMessage());
    mostrarMensajeMascota('No se pudo registrar', 'Ocurrió un error al guardar la mascota.', 500);
}
