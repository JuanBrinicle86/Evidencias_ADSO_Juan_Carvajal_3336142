<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/funciones.php';
$productos = require __DIR__ . '/../includes/productos.php';
$titulo = 'Inicio';
$pagina = 'index.php';
require __DIR__ . '/../includes/header.php';
?>
<main class="contenedor">
    <section class="hero">
        <div>
            <p class="subtitulo">Guitarras, bajos e instrumentos de cuerda.</p>
            <h1>Tu música. Tu estilo. <span>Tu sonido.</span></h1>
            <p>Descubre nuestra selección de instrumentos de cuerda para músicos que buscan carácter, versatilidad y una excelente relación calidad-precio. Desde tus primeros acordes hasta el escenario.</p>
            <a class="boton" href="catalogo.php">Explorar catálogo</a>
        </div>
        <div class="hero-arte"><?php ilustrar_guitarra(); ?></div>
    </section>
    <section class="seccion" aria-labelledby="destacados">
        <h2 id="destacados">Instrumentos destacados</h2>
        <div class="rejilla">
            <?php foreach (['GTR-003', 'BSS-001', 'STR-001'] as $codigo) : ?>
                <?php mostrar_tarjeta($codigo, $productos[$codigo]); ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
