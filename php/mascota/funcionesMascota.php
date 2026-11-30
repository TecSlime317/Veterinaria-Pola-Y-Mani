<?php
// awa123691: Funciones compartidas para las operaciones de mascotas.
require_once __DIR__ . '/../conexion.php';

function escaparMascota($valor)
{
    if ($valor === null || $valor === '') {
        return '—';
    }

    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function valorCampoMascota($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function obtenerMascotaPorId(int $id): ?array
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conexion = Database::getinstancia()->getConnection();

    $consulta = $conexion->prepare(
        'SELECT ID_Mascota, ID_Dueno, Nombre, Genero, Especie, Raza, Peso, FechaDeNacimiento, Estado
         FROM mascota
         WHERE ID_Mascota = ?'
    );
    $consulta->bind_param('i', $id);
    $consulta->execute();
    $mascota = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    return $mascota;
}

function duenoExiste(int $id): bool
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conexion = Database::getinstancia()->getConnection();

    $consulta = $conexion->prepare('SELECT 1 FROM dueno WHERE ID_Dueno = ?');
    $consulta->bind_param('i', $id);
    $consulta->execute();
    $existe = $consulta->get_result()->fetch_assoc() !== null;
    $consulta->close();

    return $existe;
}

function leerDatosFormularioMascota(): array
{
    $idDuenoTexto = trim($_POST['ID_Dueno'] ?? '');
    $nombre = trim($_POST['Nombre'] ?? '');
    $genero = trim($_POST['Genero'] ?? '');
    $especie = trim($_POST['Especie'] ?? '');
    $raza = trim($_POST['Raza'] ?? '');
    $pesoTexto = trim($_POST['Peso'] ?? '');
    $fechaNacimiento = trim($_POST['FechaDeNacimiento'] ?? '');
    $estado = trim($_POST['Estado'] ?? '');
    $estado = ucfirst(strtolower($estado));

    $idDueno = filter_var($idDuenoTexto, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($idDueno === false) {
        mostrarMensajeMascota('ID de dueño no válido', 'El ID del dueño debe ser un número entero mayor que cero.', 400);
    }

    if ($nombre === '' || $genero === '' || $especie === '' || $fechaNacimiento === '') {
        mostrarMensajeMascota('Faltan datos', 'El dueño, el nombre, el género, la especie y la fecha de nacimiento son obligatorios.', 400);
    }

    $peso = filter_var($pesoTexto, FILTER_VALIDATE_FLOAT);
    if ($peso === false || $peso < 0) {
        mostrarMensajeMascota('Peso no válido', 'El peso debe ser un número mayor o igual que cero.', 400);
    }

    $fecha = DateTime::createFromFormat('Y-m-d', $fechaNacimiento);
    if (!$fecha || $fecha->format('Y-m-d') !== $fechaNacimiento || $fecha > new DateTime('today')) {
        mostrarMensajeMascota('Fecha no válida', 'La fecha de nacimiento debe ser una fecha válida y no puede ser futura.', 400);
    }

    if ($estado === '') {
        $estado = 'Activo';
    }

    if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
        mostrarMensajeMascota('Estado no válido', 'El estado debe ser Activo o Inactivo.', 400);
    }

    if (!duenoExiste((int) $idDueno)) {
        mostrarMensajeMascota('Dueño no encontrado', 'No existe un dueño con el ID indicado.', 404);
    }

    return [
        'ID_Dueno' => (int) $idDueno,
        'Nombre' => $nombre,
        'Genero' => $genero,
        'Especie' => $especie,
        'Raza' => ($raza === '' ? null : $raza),
        'Peso' => $peso,
        'FechaDeNacimiento' => $fechaNacimiento,
        'Estado' => $estado
    ];
}

function mostrarMensajeMascota(string $titulo, string $mensaje, int $codigoHttp)
{
    http_response_code($codigoHttp);
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escaparMascota($titulo) ?> - Veterinaria Pola y Maní</title>
    <link rel="stylesheet" href="../../css/index.css">
</head>
<body>
    <main class="contenedor contenedor-angosto">
        <header class="encabezado">
            <h1><?= escaparMascota($titulo) ?></h1>
        </header>
        <p class="fila-mensaje" role="alert"><?= escaparMascota($mensaje) ?></p>
        <div class="acciones-formulario">
            <a class="boton boton-secundario" href="../../html/mascota/IndexMascota.html">Volver al listado</a>
        </div>
    </main>
</body>
</html>
    <?php
    exit;
}
