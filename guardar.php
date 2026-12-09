
<?php

$idSolicitud = bin2hex(random_bytes(8));
$inicioSolicitud = microtime(true);

// Funcion para registrar las etapas de una solicitud
function registrarEtapa(
    string $id,
    string $etapa,
    float $inicio
): void {
    $tiempoMs = round((microtime(true) - $inicio) * 1000, 2);

    $mensaje = date('c')
        . " | solicitud=$id"
        . " | etapa=$etapa"
        . " | transcurrido_ms=$tiempoMs"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        'C:/xampp/inventario-logs/eventos.log'
    );
}

require_once __DIR__ . '/config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Traza de recepcion
registrarEtapa($idSolicitud, 'recepcion', $inicioSolicitud);

// Obtener los datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$cantidad = $_POST['cantidad'] ?? '';

if ($nombre === '' || $cantidad === '') {
    header('Location: index.php?estado=incompleto');
    exit;
}

// Validar cantidad
if (!is_numeric($cantidad) || $cantidad < 0) {

    $mensaje = date('c')
        . " | WARNING | solicitud=$idSolicitud"
        . " | Registro rechazado: cantidad invalida"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        'C:/xampp/inventario-logs/eventos.log'
    );

    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

// Traza de validacion correcta
registrarEtapa($idSolicitud, 'validacion_correcta', $inicioSolicitud);

// Guardar en la base de datos
$sentencia = $conexion->prepare(
    'INSERT INTO productos (nombre, cantidad)
     VALUES (:nombre, :cantidad)'
);

// Traza de inicio de insercion
registrarEtapa($idSolicitud, 'inicio_insercion', $inicioSolicitud);

$sentencia->execute([
    'nombre' => $nombre,
    'cantidad' => (int) $cantidad
]);

// Traza de fin de insercion
registrarEtapa($idSolicitud, 'fin_insercion', $inicioSolicitud);

// Registrar eventos exitosos
$mensaje = date('c')
    . " | INFO | solicitud=$idSolicitud"
    . " | Producto registrado correctamente"
    . PHP_EOL;

error_log(
    $mensaje,
    3,
    'C:/xampp/inventario-logs/eventos.log'
);

// Traza de envio de redireccion
registrarEtapa($idSolicitud, 'envio_redireccion', $inicioSolicitud);

header('Location: index.php?estado=guardado');
exit;
