# estética·LU — Agenda de citas sin empalmes

Sistema web para **Estética LU**, una estética unisex: el personal registra sus servicios (con duración y precio), sus clientes y agenda citas que el sistema revisa para que no se encimen.

Proyecto integrador del extraordinario de **Desarrollo de Aplicaciones Web** · Proyecto 04 · Citas (Intermedio).

> Estado: **Fase 4 · iteración 1 (CRUD)**: servicios, clientes y citas con revisión de empalmes, estados y agenda del día.
> Mientras no exista el login (iteración 2) todo se guarda en una cuenta temporal (la 1, que crea `db.sql`).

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
| `index.php` | Agenda del día: citas ordenadas por hora, cambiar de día, marcar atendida o cancelada (H8) |
| `citas.php` | Todas las citas (H6) |
| `cita_form.php` | Agendar o editar una cita: calcula la hora de fin y rechaza empalmes (H5, H6) |
| `cita_borrar.php` | Confirma y borra una cita (solo POST) (H6) |
| `cita_estado.php` | Cambia el estado: pendiente, atendida o cancelada (solo POST) (H7) |
| `servicios.php`, `servicio_form.php`, `servicio_estado.php`, `servicio_borrar.php` | CRUD de servicios; un servicio con citas se desactiva en vez de borrarse (H3) |
| `clientes.php`, `cliente_form.php`, `cliente_borrar.php` | CRUD de clientes; uno con citas no se borra (H4) |
| `db.sql` | Crea las 4 tablas desde cero: usuarios, servicios, clientes, citas |
| `conexion.ejemplo.php` | Plantilla de `conexion.php` (sin datos reales) |
| `partes/sesion.php` | Primera línea de cada página privada (en la iteración 2 será la guardia del login) |
| `partes/citas.php` | La regla de empalmes: `buscar_empalme()` |
| `partes/validacion.php` | Lectura y validación de campos en el servidor |
| `partes/ayudas.php` | `e()` para escapar la salida, avisos, redirecciones y formatos (fechas, horas, dinero) |
| `partes/cabecera.php`, `partes/pie.php`, `partes/tarjeta_cita.php` | Piezas comunes de las páginas |
| `css/estilos.css` | Guía de estilo: Morado LU #7F2DA4, Playfair Display + Inter |
| `js/cita_form.js` | Muestra la hora de fin mientras se llena la cita |
| `docs/` | Expediente: análisis, diseño y bitácora de IA |

## Publicación

- Sitio: https://esteticalu.domcloud.dev
- Repositorio: https://github.com/Abrahamdlt/EsteticaLU
