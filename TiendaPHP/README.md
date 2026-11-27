# String Store

Tienda ficticia en español para una demostración académica de PHP. La página de inicio presenta instrumentos destacados y el catálogo agrupa nueve instrumentos con fotografías y precios de referencia en pesos colombianos (COP). El enlace Comprar de cada ficha abre la solicitud simulada con el código del instrumento.

## Requisitos y ejecución

Se verificó con PHP 8.5.9 CLI y las extensiones `mbstring` y `filter`. Se requiere un navegador y el puerto local 8000 disponible.

Desde la carpeta de la aplicación, ejecuta:

```powershell
php -S 127.0.0.1:8000 -t public
```

Abre [String Store](http://127.0.0.1:8000/) y detén el servidor con Ctrl+C cuando termines. El servidor integrado se usa para desarrollo local.

## Estructura

- `public/` es la raíz pública y contiene las tres páginas, la hoja de estilos y las fotografías locales en `assets/images/`.
- `includes/productos.php` contiene el catálogo que comparten las páginas.
- `includes/funciones.php` contiene la validación, el escape de HTML, el formato de precios y las fichas con fotografías.
- `includes/header.php` e `includes/footer.php` definen la estructura común.

## Formulario de demostración

Puedes solicitar un código como `GTR-001`. PHP valida los cuatro campos y confirma el instrumento seleccionado cuando la solicitud es válida. La demostración no envía ni almacena información, ni realiza compras o pagos. Actualizar la página después del envío puede repetir el POST.

## Fotografías

Las nueve fotografías suministradas para la entrega local usan los nombres registrados en el catálogo. Cuatro son WebP (`.webp`) y cinco son JPEG (`.jpg`). La procedencia, atribución y autorización de reutilización pública están pendientes de confirmación antes de publicar.
