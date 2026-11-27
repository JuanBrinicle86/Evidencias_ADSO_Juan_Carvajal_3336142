# String Store

Tienda ficticia en español para una demostración académica de PHP. La página de inicio presenta instrumentos destacados y el catálogo agrupa nueve instrumentos con fotografías y precios de referencia en pesos colombianos (COP). El enlace Comprar de cada ficha abre la solicitud simulada con el código del instrumento.

## Demostración en línea

La aplicación se encuentra desplegada y disponible públicamente mediante HTTPS.

**Acceder a String Store:** [https://stringstore.alwaysdata.net/](https://stringstore.alwaysdata.net/)

No se requiere instalar PHP, descargar el código fuente ni realizar configuraciones adicionales para utilizar la aplicación desde el navegador.

## Requisitos para ejecución local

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

El catálogo incorpora nueve fotografías provenientes de una biblioteca de imágenes gratuitas. Cuatro utilizan el formato WebP (`.webp`) y cinco el formato JPEG (`.jpg`).

Las imágenes se utilizan exclusivamente con fines académicos y sin propósito comercial.
