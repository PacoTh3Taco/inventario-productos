<?php
require_once __DIR__ . '/../src/validaciones.php';

$casos = [

    ["Nombre valido: Teclado", "Teclado", true],
    ["Nombre vacio", "", false],
    ["Nombre con espacios", "   ", false],
    ["Nombre valido: Mouse", "Mouse", true],

];

$casoscantidad = [

    ["Cantidad valida (mayor a cero): 1", 1, true],
    ["Cantidad valida (mayor a cero): 50", 50, true],
    ["Cantidad invalida (cero no permitido): 0", 0, false],
    ["Cantidad invalida (negativo no permitido): -3", -3, false],
];



$correctas = 0;
$fallidas = 0;

foreach ($casos as [$descripcion, $entrada, $esperado]) {
    $obtenido = validarNombreProducto($entrada);    

    if ($obtenido === $esperado) {
        echo "OK - $descripcion\n";
        $correctas++;
    } else {
        echo "FAIL - $descripcion\n";
        echo " Esperado: " . var_export($esperado, true) . "\n";
        echo " Obtenido: " . var_export($obtenido, true) . "\n";
        $fallidas++;
    }
}

foreach ($casoscantidad as [$descripcion, $entrada, $esperado]) {
    $obtenido = validarCantidadProducto($entrada);    

    if ($obtenido === $esperado) {
        echo "OK - $descripcion\n";
        $correctas++;
    } else {
        echo "FAIL - $descripcion\n";
        echo " Esperado: " . var_export($esperado, true) . "\n";
        echo " Obtenido: " . var_export($obtenido, true) . "\n";
        $fallidas++;
    }
}
$total = count($casos) + count($casoscantidad);

echo "\n--RESUMEN--\n";
echo "Total: " . $total . "\n";
echo "Correctas: $correctas\n";
echo "Fallidas: $fallidas\n";

exit($fallidas > 0 ? 1 : 0);