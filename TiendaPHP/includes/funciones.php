<?php

declare(strict_types=1);

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatear_precio(int $precio): string
{
    return '$' . number_format($precio, 0, ',', '.') . ' COP';
}

function buscar_producto(array $productos, string $codigo): ?array
{
    return $productos[$codigo] ?? null;
}

function validar_consulta(array $entrada, array $productos): array
{
    $valores = [];
    $errores = [];
    $producto = null;
    $mensajes = [
        'nombre' => 'Escribe un nombre de 2 a 80 caracteres.',
        'correo' => 'Escribe un correo válido de hasta 254 caracteres.',
        'codigo' => 'Escribe un código del catálogo, por ejemplo GTR-001.',
        'mensaje' => 'Escribe un mensaje de 1 a 500 caracteres.',
    ];

    foreach ($mensajes as $campo => $mensajeError) {
        $dato = $entrada[$campo] ?? '';
        $valores[$campo] = '';
        if (!is_string($dato) || !mb_check_encoding($dato, 'UTF-8')) {
            $errores[$campo] = $mensajeError;
            continue;
        }

        $valores[$campo] = trim($dato);
        $valor = $valores[$campo];
        $valido = match ($campo) {
            'nombre' => mb_strlen($valor, 'UTF-8') >= 2 && mb_strlen($valor, 'UTF-8') <= 80,
            'correo' => mb_strlen($valor, 'UTF-8') <= 254 && filter_var($valor, FILTER_VALIDATE_EMAIL) !== false,
            'codigo' => ($producto = buscar_producto($productos, strtoupper($valor))) !== null,
            'mensaje' => $valor !== '' && mb_strlen($valor, 'UTF-8') <= 500,
        };

        if (!$valido) {
            $errores[$campo] = $mensajeError;
        }
    }

    $valores['codigo'] = strtoupper($valores['codigo']);
    return [$valores, $errores, $producto];
}

function ilustrar_guitarra(): void
{
    ?>
    <svg viewBox="0 0 200 120" aria-hidden="true" focusable="false" fill="none"
         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path class="guia" d="M16 96h168M16 24h168M36 12v96M164 12v96"/>
        <g transform="rotate(31 100 60)">
            <path d="M95 57V21l-4-5V7h18v9l-4 5v36"/>
            <path d="M95 53c-15-11-28-4-24 10 2 7-10 11-10 24 0 15 15 23 39 23s39-8 39-23c0-13-12-17-10-24 4-14-9-21-24-10"/>
            <circle cx="100" cy="72" r="10"/>
            <path d="M87 94h26M97 16v78m6-78v78M87 9h4m18 0h4m-26 6h4m18 0h4"/>
        </g>
    </svg>
    <?php
}

function mostrar_tarjeta(string $codigo, array $producto): void
{
    ?>
    <article class="tarjeta">
        <div class="foto-producto">
            <img src="assets/images/<?= e(rawurlencode($producto['imagen'])) ?>" alt="<?= e($producto['nombre']) ?>">
        </div>
        <div class="detalle">
            <p class="codigo"><?= e($codigo) ?></p>
            <h3><?= e($producto['nombre']) ?></h3>
            <p><?= e($producto['descripcion']) ?></p>
            <div class="tarjeta-pie">
                <strong><?= e(formatear_precio($producto['precio'])) ?></strong>
                <a href="contacto.php?producto=<?= e(rawurlencode($codigo)) ?>"
                   aria-label="Comprar <?= e($producto['nombre']) ?>">Comprar</a>
            </div>
        </div>
    </article>
    <?php
}
