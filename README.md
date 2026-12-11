# estética·LU — Agenda de citas sin empalmes

Sistema web para **Estética LU**, una estética unisex: el personal registra sus servicios (con duración y precio), sus clientes y agenda citas que el sistema revisa para que no se encimen.

Proyecto integrador del extraordinario de **Desarrollo de Aplicaciones Web** · Proyecto 04 · Citas (Intermedio).

> Estado: **Fase 3 · esqueleto publicado** (conexión a la base, estructura y guía de estilo aplicada).

## Tecnologías

PHP 8 sin frameworks · MySQL con mysqli y consultas preparadas · HTML, CSS y JavaScript puro · DomCloud · Git y GitHub.

## Instalación local

1. Clona el repositorio:
   ```bash
   git clone https://github.com/Abrahamdlt/EsteticaLU.git
   cd EsteticaLU
   ```
2. Crea la base y sus tablas:
   ```bash
   mysql -u root -p -e "CREATE DATABASE estetica_lu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
   mysql -u root -p estetica_lu < db.sql
   ```
3. Copia `conexion.ejemplo.php` como `conexion.php` y pon tu usuario y contraseña de MySQL. `conexion.php` está en `.gitignore`: **nunca se sube**.
4. Levanta el servidor y abre http://localhost:8000:
   ```bash
   php -S localhost:8000
   ```
   La página de inicio debe decir **Conexión correcta** y que la base tiene 4 tablas.

## Estructura

| Archivo / carpeta | Qué es |
|---|---|
| `index.php` | Inicio: comprueba la conexión y cuenta las tablas (en la iteración 1 será la agenda del día) |
| `db.sql` | Crea las 4 tablas desde cero: usuarios, servicios, clientes, citas |
| `conexion.ejemplo.php` | Plantilla de `conexion.php` (sin datos reales) |
| `partes/cabecera.php`, `partes/pie.php` | Cabecera con logotipo y menú, y pie, comunes a todas las páginas |
| `partes/ayudas.php` | `e()` para escapar la salida y `recurso()` para css/js |
| `css/estilos.css` | Guía de estilo: Morado LU #7F2DA4, Playfair Display + Inter |
| `js/` | JavaScript de las páginas (desde la iteración 3) |
| `docs/` | Expediente: análisis, diseño y bitácora de IA |

## Publicación

- Sitio: https://esteticalu.domcloud.dev
- Repositorio: https://github.com/Abrahamdlt/EsteticaLU
