# Generar códigos QR en Laravel y descargarlos en PDF

Proyecto de ejemplo en Laravel para crear códigos QR de texto, URL, WhatsApp, email y WiFi,
personalizarlos (tamaño, colores, margen y logo en el centro), guardarlos en SQLite y descargarlos
en PNG, SVG o PDF. También genera una hoja A4 con varios QR en cuadrícula, lista para imprimir etiquetas.

Usa [endroid/qr-code](https://github.com/endroid/qr-code) (con GD, sin Imagick) para generar los QR
y [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf) para los PDF.

## Características

- Cinco tipos de QR: texto, URL, WhatsApp (número + mensaje), email (destinatario, asunto y mensaje) y WiFi (SSID, contraseña, cifrado y red oculta).
- Diseño personalizable: tamaño (100–1000 px), color del QR, color de fondo, margen y logo opcional en el centro.
- Vista previa en vivo del QR mientras rellenas el formulario, antes de guardarlo.
- Listado de QR guardados con miniaturas, buscador, paginación, editar y eliminar.
- Descarga de cada QR en PNG y SVG.
- Descarga en PDF de un QR individual con su título.
- PDF en hoja A4 con los QR seleccionados en cuadrícula de 2, 3 o 4 columnas, para imprimir etiquetas.
- Seeder con 5 QR de ejemplo (uno con logo).
- Interfaz en español con Blade y Bootstrap 5 (por CDN, sin compilar nada).
- Tests de Feature: crear QR, vista previa, descargas PNG/SVG, PDF individual y PDF múltiple.

## Requisitos

- PHP 8.3 o superior (lo exige Laravel 13) con las extensiones GD y SQLite (`pdo_sqlite`)
- Composer
- Extensión SQLite

## Instalación

1. Clona el repositorio:
   ```bash
   git clone https://github.com/Baulcode/generar-codigo-qr-laravel-pdf.git
   ```
2. Entra en la carpeta:
   ```bash
   cd generar-codigo-qr-laravel-pdf
   ```
3. Instala las dependencias:
   ```bash
   composer install
   ```
4. Crea el archivo de entorno:
   ```bash
   cp .env.example .env
   ```
5. Genera la clave de la aplicación:
   ```bash
   php artisan key:generate
   ```
6. Crea la base de datos SQLite (si no existe):
   ```bash
   touch database/database.sqlite
   ```
7. Ejecuta las migraciones y carga los QR de ejemplo:
   ```bash
   php artisan migrate --seed
   ```
8. Arranca el servidor:
   ```bash
   php artisan serve
   ```
9. Abre http://127.0.0.1:8000 en el navegador.

No hace falta usuario ni contraseña: la aplicación no tiene login.

Para ejecutar los tests: `php artisan test`

## Uso

- **Mis códigos QR** (`/codigos`): listado con miniatura, título, tipo y contenido de cada QR.
  Busca por título, contenido o tipo; descarga en PNG, SVG o PDF; edita o elimina.
  Marca varios QR, elige el número de columnas y pulsa **PDF con los seleccionados (A4)** para obtener la hoja de etiquetas.
- **Nuevo QR** (`/codigos/create`): elige el tipo, rellena sus datos y ajusta el diseño.
  La vista previa de la derecha se actualiza al momento. Si subes un logo, el QR usa corrección de errores alta para seguir siendo legible.
- **Detalle** (`/codigos/{id}`): el QR a tamaño real, sus datos y los botones de descarga.

Los logos se guardan en `storage/app/private/logos`.

## Artículos relacionados

| Artículos relacionados | |
|---|---|
| [Cómo generar archivos PDF en Laravel con DomPDF: instalación y ejemplos prácticos paso a paso](https://www.baulphp.com/blog/generar-pdf-laravel-dompdf/) | [Códigos QR con PHP y PHPQRCODE](https://www.baulphp.com/blog/codigos-qr-con-php-y-phpqrcode/) |
| [Descargar códigos QR con PHP](https://www.baulphp.com/download/descargar-codigos-qr-con-php/) | [Reducir borde de código QR con PHP](https://www.baulphp.com/blog/reducir-borde-de-codigo-qr-con-php/) |
| [Image not found or type unknown en DOMPDF](https://www.baulphp.com/blog/image-not-found-or-type-unknown-en-dompdf/) | [Forzar descarga DOMPDF PHP](https://www.baulphp.com/blog/forzar-descarga-dompdf-php/) |
| [WhatsApp en tu web: Paso a paso como integrarlo](https://www.baulphp.com/blog/whatsapp-en-tu-web-paso-a-paso-como-integrarlo/) | [Cargar imagen en Laravel 11](https://www.baulphp.com/blog/cargar-imagen-en-laravel-11/) |

## Licencia

Este proyecto se distribuye bajo la licencia [MIT](https://opensource.org/licenses/MIT).
