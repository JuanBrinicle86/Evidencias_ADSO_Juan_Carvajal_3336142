<?php

declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

$navegacion = ['index.php' => 'Inicio', 'catalogo.php' => 'Catálogo', 'contacto.php' => 'Contacto'];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | String Store</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<header class="cabecera">
    <div class="contenedor barra">
        <a class="marca" href="index.php">String<span> Store</span></a>
        <nav aria-label="Navegación principal">
            <?php foreach ($navegacion as $ruta => $etiqueta) : ?>
                <a href="<?= e($ruta) ?>"<?= $pagina === $ruta ? ' aria-current="page"' : '' ?>><?= e($etiqueta) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
