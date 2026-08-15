<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conexion = new mysqli(
    'localhost',
    'root',
    '',
    'seguridad_web'
);

$conexion->set_charset('utf8mb4');

$buscar = $_GET['buscar'] ?? '';

$sql = "
    SELECT
        id,
        CONVERT(nombre USING utf8mb4)
            COLLATE utf8mb4_unicode_ci AS nombre,
        CONVERT(descripcion USING utf8mb4)
            COLLATE utf8mb4_unicode_ci AS descripcion,
        CONVERT(CAST(precio AS CHAR) USING utf8mb4)
            COLLATE utf8mb4_unicode_ci AS informacion
    FROM productos
    WHERE nombre = '$buscar'
";

try {
    $resultado = $conexion->query($sql);
} catch (mysqli_sql_exception $error) {
    echo '<h3>Error en la consulta</h3>';
    echo '<pre>' . htmlspecialchars($error->getMessage()) . '</pre>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Laboratorio SQL</title>
</head>

<body>
    <h1>Búsqueda de productos</h1>
    <form method="GET"> <label for="buscar">Nombre del producto:</label> <input id="buscar" name="buscar" type="text" value="<?= htmlspecialchars($buscar, ENT_QUOTES, 'UTF-8') ?>"> <button type="submit">Buscar</button> </form>
    <h2>Resultados</h2>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Información</th>
            </tr>
        </thead>
        <tbody> <?php while ($fila = $resultado->fetch_assoc()): ?> <tr>
                    <td><?= htmlspecialchars((string) $fila['id']) ?></td>
                    <td><?= htmlspecialchars($fila['nombre']) ?></td>
                    <td><?= htmlspecialchars($fila['descripcion']) ?></td>
                    <td><?= htmlspecialchars($fila['informacion']) ?></td>
                </tr> <?php endwhile; ?> </tbody>
    </table>
</body>

</html>