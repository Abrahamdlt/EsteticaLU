# estética·LU — Agenda de citas sin empalmes

**Estética LU** es una estética unisex pequeña que agendaba sus citas en una libreta y por WhatsApp: había empalmes (dos clientes a la misma hora), citas olvidadas y nadie sabía cuánto dejaba cada servicio. Este sistema web deja al personal registrar sus **servicios** (con duración y precio), sus **clientes** y agendar **citas** que el propio sistema revisa para que **no se encimen**. Cada cuenta ve solo su propia agenda.

Proyecto integrador del extraordinario de **Desarrollo de Aplicaciones Web** · Proyecto 04 · Citas (nivel Intermedio, con el reto).

- **Sitio publicado:** https://esteticalu.domcloud.dev
- **Repositorio:** https://github.com/Abrahamdlt/EsteticaLU

![Agenda del día](docs/capturas/agenda.png)

## Cuentas de prueba

El sitio ya tiene datos de demostración en dos cuentas, para probar también que una cuenta no ve los datos de la otra:

| Cuenta | Correo | Qué tiene |
|---|---|---|
| Lucía Ramos | `lucia@ejemplo.test` | La estética completa: 10 servicios, 12 clientes y 39 citas (noviembre y diciembre de 2026) |
| Mario Gómez | `mario@ejemplo.test` | Otra cuenta: 3 servicios, 4 clientes y 6 citas |

> Las contraseñas se entregan junto con el expediente (no se publican en el repositorio). También puedes **crear tu propia cuenta** en el sitio.

## Funciones

| Función | Página | Historia |
|---|---|---|
| Crear cuenta, iniciar y cerrar sesión; las páginas privadas piden sesión | `registro.php`, `login.php`, `salir.php` | H1 |
| Funciona en celular y escritorio, publicado en DomCloud con HTTPS | todas | H2 |
| Servicios con duración y precio; uno con citas se desactiva en vez de borrarse | `servicios.php` | H3 |
| Clientes con teléfono y notas, con búsqueda; uno con citas no se borra | `clientes.php` | H4 |
| **Agendar sin empalmes:** la hora de fin se calcula sola y el sistema dice con qué cita chocaría | `cita_form.php` | H5 |
| Editar y borrar citas (borrar pide confirmación y solo funciona por POST) | `cita_form.php`, `cita_borrar.php` | H6 |
| Estados pendiente, atendida y cancelada; cancelar libera el horario | `cita_estado.php` | H7 |
| Agenda del día con cambio de fecha | `index.php` | H8 |
| Buscar citas por cliente o servicio, con filtros de estado y fechas | `citas.php` | H9 |
| Resumen del mes: ingresos por servicio con `COUNT`, `SUM` y `GROUP BY` | `resumen.php` | H10 |
| API JSON privada y una página que la usa con `fetch` sin recargar | `api.php`, `explorar.php` | H11 |
| Cada cuenta ve y modifica solo sus datos (`AND usuario_id = ?`), sin XSS | todas | H12 |
| **Reto:** la semana con los horarios libres de 10:00 a 20:00, calculados en PHP | `semana.php` | Reto |

### Capturas

| Agendar: rechaza el empalme | Semana con horarios libres (reto) |
|---|---|
| ![Empalme](docs/capturas/empalme.png) | ![Semana](docs/capturas/semana.png) |
| **Resumen del mes** | **Explorar: filtra mientras escribes** |
| ![Resumen](docs/capturas/resumen.png) | ![Explorar](docs/capturas/explorar.png) |
| **Búsqueda con filtros** | **En el celular** |
| ![Búsqueda](docs/capturas/busqueda.png) | ![Celular](docs/capturas/celular.png) |

## Tecnologías

PHP 8 sin frameworks ni Composer · MySQL con `mysqli` y **consultas preparadas siempre** · HTML, CSS y JavaScript puro (sin librerías) · Google Fonts (Playfair Display e Inter) · DomCloud · Git y GitHub.

Seguridad: contraseñas con `password_hash`/`password_verify`, `session_regenerate_id` al entrar, cookie de sesión `HttpOnly`, `Secure` y `SameSite=Lax`, salida con `htmlspecialchars` (PHP) y `textContent` (JS), validación en el servidor y borrados solo por POST.

## Instalación en local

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
5. Crea una cuenta en `registro.php`, agrega servicios y clientes, y agenda.

### Publicación en DomCloud

La receta del sitio clona el repo, crea la base, arma `conexion.php` con las variables de DomCloud (la contraseña nunca queda escrita) y corre `db.sql`:

```yaml
source: https://github.com/Abrahamdlt/EsteticaLU
features:
  - mysql
  - ssl
nginx:
  root: public_html
  fastcgi: on
commands:
  - cp conexion.ejemplo.php conexion.php
  - sed -ri "s|new mysqli\(.*\);|new mysqli(\"localhost\", \"$USERNAME\", \"${MYPASSWD:-$PASSWORD}\", \"$DATABASE\");|" conexion.php
  - mysql -h localhost -u "$USERNAME" -p"${MYPASSWD:-$PASSWORD}" "$DATABASE" < db.sql
```

Para actualizar el sitio después de un `git push`: *Deploy → Add a deployment task* con `git pull` (sin volver a correr `db.sql`, que borraría los datos).

## Base de datos

4 tablas relacionadas (`db.sql`): **usuarios** 1─N **servicios**, **clientes** y **citas**; **clientes** 1─N **citas**; **servicios** 1─N **citas**. Al borrar una cuenta se borran sus datos (`CASCADE`); un cliente o servicio con citas no se puede borrar (`RESTRICT`). Las reglas se prueban también en la base: `CHECK` de duración (10–480 min), precio (≥ 0) y horas (fin > inicio).

Regla de empalme: una cita nueva de inicio I y fin F choca con otra del mismo usuario y día, no cancelada, si `hora_inicio < F AND hora_fin > I`.

## Estructura

| Archivo / carpeta | Qué es |
|---|---|
| `index.php` | Agenda del día |
| `semana.php` | Reto: semana con horarios libres |
| `citas.php`, `cita_form.php`, `cita_borrar.php`, `cita_estado.php` | Citas: lista con búsqueda, agendar/editar, borrar, cambiar estado |
| `servicios.php`, `servicio_form.php`, `servicio_estado.php`, `servicio_borrar.php` | CRUD de servicios |
| `clientes.php`, `cliente_form.php`, `cliente_borrar.php` | CRUD de clientes |
| `resumen.php` | Resumen del mes |
| `api.php`, `explorar.php`, `js/explorar.js` | API JSON y la página que la consume con `fetch` |
| `registro.php`, `login.php`, `salir.php` | Cuentas |
| `partes/arranque.php`, `partes/sesion.php` | Sesión y guardia de las páginas privadas |
| `partes/citas.php` | Reglas: `buscar_empalme()` y `huecos_libres()` |
| `partes/busqueda.php` | Filtros y consulta de citas (la comparten `citas.php` y `api.php`) |
| `partes/validacion.php`, `partes/ayudas.php` | Validación en el servidor; `e()`, avisos y formatos |
| `partes/cabecera.php`, `partes/pie.php`, `partes/tarjeta_cita.php` | Piezas comunes de las páginas |
| `css/estilos.css` | Guía de estilo: Morado LU `#7F2DA4`, Playfair Display + Inter, contraste AA |
| `js/cita_form.js` | Muestra la hora de fin mientras se llena la cita |
| `db.sql`, `conexion.ejemplo.php` | Base de datos y plantilla de conexión |
| `docs/` | Expediente: análisis y diseño (E1), pruebas (E4), bitácora de IA y capturas |

## Pruebas

24 pruebas ejecutadas en el sitio publicado, **24/24 correctas**: datos válidos e inválidos, empalmes, aislamiento entre dos cuentas (cambiando el `?id=` de la URL y mandando POST con ids ajenos), XSS, comillas (O'Brien), sesión cerrada y la API sin sesión (401). Detalle en [docs/E4_pruebas.md](docs/E4_pruebas.md).

## Cómo usé la IA

Usé **Claude** como compañero en todas las fases, con las reglas del curso: PHP sin frameworks, consultas preparadas, nada de pegar contraseñas ni `conexion.php`, y no entregar código que no pueda explicar. Cada interacción importante está en la [bitácora de IA](docs/Bitacora_IA_EsteticaLU.docx) con lo que acepté, cambié o rechacé.

- **Análisis y diseño (Prompts 1 y 2):** me ayudó con las historias de usuario, el modelo de datos y la guía de estilo. Cambié el color que propuso por el Morado LU `#7F2DA4`, rechacé una tabla aparte de estilistas que no necesitaba y decidí guardar `hora_fin` y el precio del momento en cada cita.
- **Construcción (Prompt 3, una historia a la vez):** cada historia con su commit `F4: …`. Le pedí, por ejemplo, que reactivar una cita cancelada volviera a revisar empalmes y que el login diera el mismo mensaje si el correo no existe.
- **Revisión de seguridad (Prompt 4):** después de cada iteración se revisaron consultas preparadas, escape de la salida, ids ajenos en la URL y borrados por GET.
- **Pruebas (Prompt 5):** el plan de 24 pruebas se ejecutó con un script contra el sitio publicado, con dos cuentas.
- **Lo que corregí yo al probar:** el menú que se cortaba en el celular, el lector de pantalla que leía «Próximamente», un mensaje de empalme repetido y la página Semana, que a mi hermana le pareció confusa al probar el sistema.
