<?php
// awa123691: Funciones compartidas para las operaciones de mascotas.
require_once __DIR__ . '/../conexion.php';

function escaparMascota($valor)
{
    // Los valores vacíos se representan con un guion y el resto se convierte a texto seguro para HTML.
    if ($valor === null || $valor === '') {
        return '—';
    }

    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function valorCampoMascota($valor)
{
    // Escapa los valores que se vuelven a colocar dentro de los atributos value de los formularios.
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function obtenerMascotaPorId(int $id): ?array
{
    // Prepara una consulta parametrizada para evitar que el ID recibido se interprete como SQL.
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
    // Comprueba la llave foránea antes de permitir el registro o la modificación de una mascota.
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
    // Obtiene y limpia cada campo enviado por el formulario.
    $idDuenoTexto = trim($_POST['ID_Dueno'] ?? '');
    $nombre = trim($_POST['Nombre'] ?? '');
    $genero = trim($_POST['Genero'] ?? '');
    $especie = trim($_POST['Especie'] ?? '');
    $raza = trim($_POST['Raza'] ?? '');
    $pesoTexto = trim($_POST['Peso'] ?? '');
    $fechaNacimiento = trim($_POST['FechaDeNacimiento'] ?? '');
    $estado = trim($_POST['Estado'] ?? '');
    $estado = ucfirst(strtolower($estado));

    // Valida el ID del dueño y rechaza valores que no sean enteros positivos.
    $idDueno = filter_var($idDuenoTexto, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($idDueno === false) {
        mostrarMensajeMascota('ID de dueño no válido', 'El ID del dueño debe ser un número entero mayor que cero.', 400);
    }

    // Revisa los datos obligatorios antes de preparar la consulta.
    if ($nombre === '' || $genero === '' || $especie === '' || $fechaNacimiento === '') {
        mostrarMensajeMascota('Faltan datos', 'El dueño, el nombre, el género, la especie y la fecha de nacimiento son obligatorios.', 400);
    }

    // El peso debe ser numérico y no puede ser negativo.
    $peso = filter_var($pesoTexto, FILTER_VALIDATE_FLOAT);
    if ($peso === false || $peso < 0) {
        mostrarMensajeMascota('Peso no válido', 'El peso debe ser un número mayor o igual que cero.', 400);
    }

    // Verifica el formato de fecha y evita fechas de nacimiento futuras.
    $fecha = DateTime::createFromFormat('Y-m-d', $fechaNacimiento);
    if (!$fecha || $fecha->format('Y-m-d') !== $fechaNacimiento || $fecha > new DateTime('today')) {
        mostrarMensajeMascota('Fecha no válida', 'La fecha de nacimiento debe ser una fecha válida y no puede ser futura.', 400);
    }

    // Activo es el estado predeterminado cuando el formulario no envía uno.
    if ($estado === '') {
        $estado = 'Activo';
    }

    // Limita el estado a los dos valores admitidos por la interfaz.
    if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
        mostrarMensajeMascota('Estado no válido', 'El estado debe ser Activo o Inactivo.', 400);
    }

    // Impide asociar la mascota con un dueño que no exista.
    if (!duenoExiste((int) $idDueno)) {
        mostrarMensajeMascota('Dueño no encontrado', 'No existe un dueño con el ID indicado.', 404);
    }

    // Devuelve tipos normalizados y convierte campos opcionales vacíos en NULL.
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
    // Asigna el código HTTP solicitado y presenta una página compartida de estado o error.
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
