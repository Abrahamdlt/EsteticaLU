# estética·LU — Agenda de citas sin empalmes

Sistema web para **Estética LU**, una estética unisex: el personal registra sus servicios (con duración y precio), sus clientes y agenda citas que el sistema revisa para que no se encimen.

Proyecto integrador del extraordinario de **Desarrollo de Aplicaciones Web** · Proyecto 04 · Citas (Intermedio).

> Estado: **Fase 4 terminada (iteraciones 1, 2 y 3 + reto)**: CRUD con empalmes, cuentas con aislamiento, búsqueda con filtros, API JSON con página que la consume con fetch, resumen mensual y semana con huecos libres.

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
| `registro.php` | Crear cuenta: contraseña con `password_hash`, correo único (H1) |
| `login.php` | Iniciar sesión con `password_verify` y `session_regenerate_id` (H1) |
| `salir.php` | Cerrar sesión (solo POST) (H1) |
| `index.php` | Agenda del día: citas ordenadas por hora, cambiar de día, marcar atendida o cancelada (H8) |
| `semana.php` | **Reto:** la semana con las citas y los huecos libres de 10:00 a 20:00; cada hueco lleva a agendar |
| `citas.php` | Citas con búsqueda (cliente o servicio) y filtros de estado y fechas (H6, H9) |
| `explorar.php` + `js/explorar.js` | Filtra las citas mientras escribes, sin recargar: `fetch` a `api.php` (H11) |
| `api.php` | Mis citas en JSON: 200 con datos, 401 sin sesión, 405 si no es GET (H11) |
| `resumen.php` | Resumen del mes: citas por estado e ingresos por servicio con `COUNT`/`SUM` y `GROUP BY` (H10) |
| `cita_form.php` | Agendar o editar una cita: calcula la hora de fin y rechaza empalmes (H5, H6) |
| `cita_borrar.php` | Confirma y borra una cita (solo POST) (H6) |
| `cita_estado.php` | Cambia el estado: pendiente, atendida o cancelada (solo POST) (H7) |
| `servicios.php`, `servicio_form.php`, `servicio_estado.php`, `servicio_borrar.php` | CRUD de servicios; un servicio con citas se desactiva en vez de borrarse (H3) |
| `clientes.php`, `cliente_form.php`, `cliente_borrar.php` | CRUD de clientes con búsqueda por nombre o teléfono; uno con citas no se borra (H4) |
| `partes/busqueda.php` | Filtros y consulta de citas que comparten `citas.php` y `api.php` |
| `db.sql` | Crea las 4 tablas desde cero: usuarios, servicios, clientes, citas |
| `conexion.ejemplo.php` | Plantilla de `conexion.php` (sin datos reales) |
| `partes/arranque.php` | Zona horaria y sesión con cookie segura (todas las páginas) |
| `partes/sesion.php` | Guardia: primera línea de cada página privada; sin sesión → `login.php`; da `$usuarioId` (H1, H12) |
| `partes/citas.php` | Reglas de las citas: `buscar_empalme()` y `huecos_libres()` |
| `partes/validacion.php` | Lectura y validación de campos en el servidor |
| `partes/ayudas.php` | `e()` para escapar la salida, avisos, redirecciones y formatos (fechas, horas, dinero) |
| `partes/cabecera.php`, `partes/pie.php`, `partes/tarjeta_cita.php` | Piezas comunes de las páginas |
| `css/estilos.css` | Guía de estilo: Morado LU #7F2DA4, Playfair Display + Inter |
| `js/cita_form.js` | Muestra la hora de fin mientras se llena la cita |
| `docs/` | Expediente: análisis, diseño y bitácora de IA |

## Publicación

- Sitio: https://esteticalu.domcloud.dev
- Repositorio: https://github.com/Abrahamdlt/EsteticaLU
