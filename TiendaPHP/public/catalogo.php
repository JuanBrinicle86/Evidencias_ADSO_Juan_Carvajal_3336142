<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/funciones.php';
$productos = require __DIR__ . '/../includes/productos.php';
$categorias = [];
foreach ($productos as $codigo => $producto) {
    $categorias[$producto['categoria']][$codigo] = $producto;
}

$titulo = 'Catálogo';
$pagina = 'catalogo.php';
require __DIR__ . '/../includes/header.php';
?>
<main class="contenedor">
    <div class="intro">
        <h1>Catálogo</h1>
        <p>Encuentra el instrumento que define tu sonido. Explora nuestra selección de guitarras, bajos e instrumentos de cuerda, pensada para diferentes estilos, niveles y presupuestos.</p>
        <p class="ayuda">Precios de referencia expresados en pesos colombianos (COP).</p>
    </div>
    <?php foreach ($categorias as $categoria => $grupo) : ?>
        <section class="seccion">
            <h2><?= e($categoria) ?></h2>
            <div class="rejilla">
                <?php foreach ($grupo as $codigo => $producto) : ?>
                    <?php mostrar_tarjeta($codigo, $producto); ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
