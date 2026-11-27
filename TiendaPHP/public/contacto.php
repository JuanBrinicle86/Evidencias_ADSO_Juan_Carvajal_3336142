<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/funciones.php';
$productos = require __DIR__ . '/../includes/productos.php';
$titulo = 'Contacto';
$pagina = 'contacto.php';
$valores = ['nombre' => '', 'correo' => '', 'codigo' => '', 'mensaje' => ''];
$errores = [];
$producto = null;
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($metodo === 'POST') {
    [$valores, $errores, $producto] = validar_consulta($_POST, $productos);
} elseif ($metodo === 'GET') {
    $prefill = $_GET['producto'] ?? null;
    if (is_string($prefill) && buscar_producto($productos, $prefill) !== null) {
        $valores['codigo'] = $prefill;
    }
} else {
    http_response_code(405);
    header('Allow: GET, POST');
}

$campos = [
    'nombre' => ['Nombre completo', 'text', 80],
    'correo' => ['Correo electrónico', 'email', 254],
    'codigo' => ['Código del instrumento', 'text', null],
    'mensaje' => ['Mensaje', null, 500],
];

require __DIR__ . '/../includes/header.php';
?>
<main class="contenedor contacto">
    <div class="intro">
        <h1>Solicitud de compra</h1>
        <p>Completa el formulario para simular una solicitud de compra de un instrumento del catálogo.</p>
    </div>
    <?php if ($metodo !== 'GET' && $metodo !== 'POST') : ?>
        <p>Método de solicitud no permitido. <a href="contacto.php">Abrir el formulario</a></p>
    <?php elseif ($metodo === 'POST' && $errores === [] && $producto !== null) : ?>
        <section class="panel confirmacion">
            <h2>Solicitud procesada correctamente.</h2>
            <p>Esta es una demostración académica: no se ha realizado ninguna compra ni se ha enviado o almacenado información.</p>
            <p><?= e($producto['nombre']) ?> · <span class="codigo"><?= e($valores['codigo']) ?></span></p>
            <a href="catalogo.php">Volver al catálogo</a>
        </section>
    <?php else : ?>
        <form class="panel formulario" action="contacto.php" method="post">
            <?php foreach ($campos as $campo => [$etiqueta, $tipo, $maximo]) : ?>
                <?php
                $error = $errores[$campo] ?? null;
                $referencias = $campo === 'codigo' ? ['ejemplo-codigo'] : [];
                if ($error !== null) {
                    $referencias[] = 'error-' . $campo;
                }
                ?>
                <div class="campo">
                    <label for="<?= e($campo) ?>"><?= e($etiqueta) ?></label>
                    <?php if ($campo === 'codigo') : ?>
                        <p class="ayuda" id="ejemplo-codigo">Ejemplo: GTR-001</p>
                    <?php endif; ?>
                    <?php if ($tipo === null) : ?>
                        <textarea id="<?= e($campo) ?>" name="<?= e($campo) ?>" rows="5"
                                  maxlength="<?= e((string) $maximo) ?>" required
                            <?php if ($error !== null) : ?>
                                  aria-invalid="true" aria-describedby="error-<?= e($campo) ?>"
                            <?php endif; ?>
                        ><?= e($valores[$campo]) ?></textarea>
                    <?php else : ?>
                        <input id="<?= e($campo) ?>" name="<?= e($campo) ?>" type="<?= e($tipo) ?>"
                               value="<?= e($valores[$campo]) ?>" required
                            <?php if ($maximo !== null) : ?>
                               maxlength="<?= e((string) $maximo) ?>"
                            <?php endif; ?>
                            <?php if ($error !== null) : ?>
                               aria-invalid="true"
                            <?php endif; ?>
                            <?php if ($referencias !== []) : ?>
                               aria-describedby="<?= e(implode(' ', $referencias)) ?>"
                            <?php endif; ?>
                        >
                    <?php endif; ?>
                    <?php if ($error !== null) : ?>
                        <p class="error" id="error-<?= e($campo) ?>"><?= e($error) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <button class="boton" type="submit">Enviar solicitud</button>
        </form>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
