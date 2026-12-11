# Estética LU · Expediente E1 (Fase 1 · Análisis + Fase 2 · Diseño)

Proyecto 04 · Citas para un consultorio o barbería (Intermedio) — Estética LU, estética unisex.

---

## 1. Análisis

### 1.1 Problema y usuarios

Estética LU es una estética unisex pequeña que hoy agenda sus citas en una libreta y por WhatsApp. Eso provoca empalmes (dos clientes a la misma hora), citas olvidadas y que nadie sepa con certeza cuánto dejó cada servicio en el mes. El sistema permitirá al personal registrar sus servicios con duración y precio, guardar a sus clientes y agendar citas que el propio sistema revisa para que no se encimen. Cada cita tiene un estado (pendiente, atendida o cancelada), hay una agenda del día y un resumen de ingresos por servicio. Lo usa el personal de la estética (estilista o dueña) desde la computadora del mostrador o desde su celular; cada cuenta ve solo su propia agenda.

### 1.2 Historias de usuario

★ = cubre un requisito mínimo del curso.

**H1 ★ Cuenta y sesión** — Como estilista, quiero crear mi cuenta, iniciar sesión y cerrarla para que solo yo vea y maneje la agenda de mi estética.
- Si el correo ya está registrado, muestra "Ese correo ya tiene una cuenta" y no crea otra; la contraseña se guarda con password_hash y con una contraseña incorrecta no entra.
- Sin sesión, cualquier página privada me manda a login.php; el botón "Salir" cierra la sesión y me regresa al login.

**H2 ★ Uso desde internet y celular** — Como dueña, quiero abrir el sistema desde internet en mi celular para revisar la agenda aunque no esté en la estética.
- El sistema funciona en su dirección pública de DomCloud con HTTPS.
- Todas las páginas se leen bien en un celular de 360 px (sin barra horizontal) y en escritorio.

**H3 Servicios** — Como estilista, quiero dar de alta, editar y desactivar los servicios con su duración y precio para agendar con datos reales.
- La duración (10 a 480 minutos) y el precio (0 o más) se validan en el servidor y muestran el error junto al campo.
- Un servicio que ya tiene citas no se borra: se desactiva y deja de aparecer al agendar, pero las citas viejas lo conservan.

**H4 Clientes** — Como estilista, quiero registrar, editar y borrar clientes con su teléfono y notas para tener sus datos a la mano.
- El nombre es obligatorio; teléfono y correo son opcionales, pero si se escriben deben tener un formato válido.
- Un cliente con citas no se puede borrar y el sistema lo explica con un mensaje.

**H5 ★ Agendar sin empalmes** — Como estilista, quiero agendar una cita eligiendo cliente, servicio, fecha y hora para organizar mi día.
- La hora de fin se calcula sola con la duración del servicio y se guarda el precio del momento.
- Si la cita se encima con otra que no está cancelada, no se guarda y el mensaje dice con qué cita choca y a qué hora.

**H6 ★ Editar y borrar citas** — Como estilista, quiero editar o borrar una cita para corregir errores de captura.
- Al editar se vuelve a revisar el empalme, sin contar la misma cita.
- Borrar solo funciona por POST y después de confirmar "¿Seguro que quieres borrar esta cita?".

**H7 Estados de la cita** — Como estilista, quiero marcar una cita como atendida o cancelada para llevar el control real del día.
- Solo se aceptan los estados pendiente, atendida y cancelada (el servidor rechaza cualquier otro valor).
- Una cita cancelada libera su horario: se puede agendar otra en ese hueco.

**H8 Agenda del día** — Como estilista, quiero ver la agenda de un día ordenada por hora para saber a quién atiendo y a qué hora.
- Por defecto muestra el día de hoy y puedo cambiar de fecha o ir al día anterior y siguiente.
- Si no hay citas muestra "No hay citas para este día" y un botón para agendar.

**H9 ★ Búsqueda con filtros** — Como estilista, quiero buscar citas por nombre de cliente o servicio y filtrar por estado y por fechas para encontrar una cita rápido.
- Distingue "Sin resultados para tu búsqueda" de "Aún no tienes citas registradas".
- Textos con comillas (O'Brien) o con % se buscan como letras y no rompen la consulta.

**H10 ★ Resumen de ingresos** — Como dueña, quiero ver cuántas citas atendidas y cuánto dinero dejó cada servicio en un mes para saber qué servicio conviene más.
- Usa COUNT y SUM con GROUP BY por servicio, contando solo las citas atendidas del mes elegido.
- Muestra el total del mes y, si no hubo citas atendidas, lo dice con un mensaje.

**H11 ★ Consulta sin recargar (API)** — Como estilista, quiero una página que cargue y filtre mis citas mientras escribo, sin recargar, para consultarlas rápido desde el celular.
- api.php responde mis citas en JSON y, sin sesión, responde 401 con un mensaje en JSON.
- La página usa fetch, pinta con textContent y muestra un aviso si no hay red o el servidor falla.

**H12 ★ Privacidad y seguridad** — Como estilista, quiero que otra cuenta no pueda ver ni modificar mis clientes ni mis citas para proteger los datos de mis clientes.
- Con otra cuenta, abrir cita_form.php?id=(una cita mía) muestra "Cita no encontrada"; toda consulta lleva AND usuario_id = ?.
- Un cliente llamado `<script>alert(1)</script>` se ve como texto; todas las consultas son preparadas.

**Reto (opcional, +5)** — Como estilista, quiero ver la semana con los huecos libres de cada día para ofrecer horarios a quien llama por teléfono.
- Los huecos se calculan en PHP con el horario de la estética (10:00 a 20:00) y las citas no canceladas.
- Cada hueco libre lleva a agendar con la fecha y hora ya llenas.

### 1.3 Requisitos mínimos cubiertos

| Requisito | Historias |
|---|---|
| Base de datos (≥ 3 tablas, 1:N, db.sql) | H3, H4, H5 |
| CRUD (borrar por POST con confirmación) | H5, H6 (y H3, H4) |
| Usuarios (registro, login, guardia, salir) | H1 |
| Aislamiento (AND usuario_id = ?) | H12 |
| Búsqueda (texto + filtro) | H9 |
| API JSON + fetch | H11 |
| Resumen (GROUP BY) | H10 |
| Seguridad (preparadas, escape, validación servidor) | H12, H3, H4 |
| Interfaz responsiva con marca | H2 |
| Publicación (DomCloud + GitHub) | H2 |

### 1.4 Fuera del alcance

- Que los clientes reserven por su cuenta desde internet (solo el personal agenda).
- Cobros o pagos en línea; el precio se registra, pero el cobro es en el local.
- Recordatorios automáticos por WhatsApp, SMS o correo.
- Varias sucursales o varios estilistas compartiendo una misma agenda.
- Inventario de productos (tintes, shampoo) y venta de productos.
- Comisiones, nómina o facturación electrónica.

---

## 2. Diseño

### 2.1 Entidades y campos

**usuarios** — el personal que usa el sistema

| Campo | Tipo | NULL | Por qué |
|---|---|---|---|
| id | INT UNSIGNED, PK, AUTO_INCREMENT | No | Identifica la cuenta |
| nombre | VARCHAR(100) | No | Se muestra en el saludo |
| correo | VARCHAR(150), UNIQUE | No | Es el usuario del login; no puede repetirse |
| contrasena | VARCHAR(255) | No | Guarda el resultado de password_hash |
| creado | DATETIME | No | Fecha de registro (automática) |

**servicios** — lo que ofrece la estética

| Campo | Tipo | NULL | Por qué |
|---|---|---|---|
| id | INT UNSIGNED, PK | No | Identifica el servicio |
| usuario_id | INT UNSIGNED, FK → usuarios | No | Cada cuenta tiene su catálogo |
| nombre | VARCHAR(80) | No | "Corte dama", "Tinte", "Manicure"… (no se repite en la misma cuenta) |
| duracion_min | SMALLINT UNSIGNED | No | Minutos; con esto se calcula la hora de fin (10 a 480) |
| precio | DECIMAL(8,2) | No | Dinero exacto, sin redondeos de FLOAT (0 o más) |
| activo | TINYINT(1) | No | 0 = ya no se ofrece; se oculta en vez de borrarse |

**clientes** — las personas que se atienden

| Campo | Tipo | NULL | Por qué |
|---|---|---|---|
| id | INT UNSIGNED, PK | No | Identifica al cliente |
| usuario_id | INT UNSIGNED, FK → usuarios | No | Cada cuenta ve solo a sus clientes |
| nombre | VARCHAR(100) | No | Dato mínimo para agendar |
| telefono | VARCHAR(20) | Sí | Opcional; texto porque puede llevar lada o espacios |
| correo | VARCHAR(150) | Sí | Opcional |
| notas | VARCHAR(255) | Sí | Alergias o preferencias |
| creado | DATETIME | No | Fecha de alta (automática) |

**citas** — entidad principal

| Campo | Tipo | NULL | Por qué |
|---|---|---|---|
| id | INT UNSIGNED, PK | No | Identifica la cita |
| usuario_id | INT UNSIGNED, FK → usuarios | No | Aislamiento: AND usuario_id = ? |
| cliente_id | INT UNSIGNED, FK → clientes | No | A quién se atiende |
| servicio_id | INT UNSIGNED, FK → servicios | No | Qué servicio se hace |
| fecha | DATE | No | Día de la cita |
| hora_inicio | TIME | No | Hora en que empieza |
| hora_fin | TIME | No | inicio + duración; se guarda para revisar empalmes con una sola consulta |
| precio | DECIMAL(8,2) | No | Precio del momento: si el servicio sube después, la cita no cambia |
| estado | ENUM('pendiente','atendida','cancelada') | No | Empieza en pendiente |
| notas | VARCHAR(255) | Sí | Indicaciones de la cita |
| creado | DATETIME | No | Fecha de captura (automática) |

### 2.2 Relaciones y qué pasa al borrar

| Relación | Tipo | Al borrar | Por qué |
|---|---|---|---|
| usuarios → servicios | 1:N | CASCADE | Si se elimina la cuenta, su catálogo ya no sirve a nadie |
| usuarios → clientes | 1:N | CASCADE | Los clientes pertenecen a esa cuenta |
| usuarios → citas | 1:N | CASCADE | Igual: la agenda es de esa cuenta |
| clientes → citas | 1:N | RESTRICT | No se pierde el historial: un cliente con citas no se borra |
| servicios → citas | 1:N | RESTRICT | Un servicio ya agendado no se borra; se desactiva (activo = 0) |

Regla de empalme (la revisa PHP antes de guardar): una cita nueva de inicio I y fin F choca con otra del mismo usuario y la misma fecha, no cancelada, si `hora_inicio < F AND hora_fin > I`. Así, 10:45–11:30 sí cabe después de 10:00–10:45, pero 10:30–11:15 no.

### 2.3 Diagrama ER

```mermaid
erDiagram
    USUARIOS ||--o{ SERVICIOS : "ofrece"
    USUARIOS ||--o{ CLIENTES  : "atiende"
    USUARIOS ||--o{ CITAS     : "agenda"
    CLIENTES ||--o{ CITAS     : "tiene"
    SERVICIOS ||--o{ CITAS    : "se agenda en"

    USUARIOS {
        int id PK
        varchar nombre
        varchar correo UK
        varchar contrasena
        datetime creado
    }
    SERVICIOS {
        int id PK
        int usuario_id FK
        varchar nombre
        smallint duracion_min
        decimal precio
        tinyint activo
    }
    CLIENTES {
        int id PK
        int usuario_id FK
        varchar nombre
        varchar telefono
        varchar correo
        varchar notas
        datetime creado
    }
    CITAS {
        int id PK
        int usuario_id FK
        int cliente_id FK
        int servicio_id FK
        date fecha
        time hora_inicio
        time hora_fin
        decimal precio
        enum estado
        varchar notas
        datetime creado
    }
```

### 2.4 db.sql

El script completo está en el archivo db.sql del repositorio (CREATE TABLE con utf8mb4, llaves foráneas, CHECK de duración, precio y horas).

Prueba en MySQL 8.4 local (10-dic):

| Prueba | Resultado |
|---|---|
| Ejecutar db.sql desde cero | ✓ 4 tablas creadas |
| Insertar usuario, servicio, cliente (O'Brien) y cita | ✓ |
| Correo repetido | ✓ Rechazado (UNIQUE) |
| Servicio de 5 minutos / precio negativo | ✓ Rechazados (CHECK) |
| Cita con hora de fin antes del inicio | ✓ Rechazada (CHECK) |
| Cita con cliente que no existe | ✓ Rechazada (llave foránea) |
| Consulta de empalme: 10:30–11:15 contra 10:00–10:45 | ✓ Choca |
| Consulta de empalme: 10:45–11:30 contra 10:00–10:45 | ✓ No choca |
| Borrar cliente o servicio con citas | ✓ Rechazado (RESTRICT) |
| Borrar usuario | ✓ Se borran sus servicios, clientes y citas (CASCADE) |

### 2.5 Mapa de pantallas

Páginas públicas
- **login.php** — correo y contraseña. Botón "Entrar" → index.php. Enlace "Crear cuenta" → registro.php.
- **registro.php** — nombre, correo, contraseña y confirmación. "Crear cuenta" → index.php (ya con sesión). Enlace "Ya tengo cuenta" → login.php.

Páginas privadas (todas con guardia de sesión y el mismo menú: Agenda · Citas · Explorar · Clientes · Servicios · Resumen · Salir)
- **index.php · Agenda del día** — citas del día ordenadas por hora, con cliente, servicio, horario y estado. Flechas día anterior/siguiente y selector de fecha. En cada cita: "Atendida", "Cancelar" (POST a cita_estado.php) y "Editar" → cita_form.php?id=. Botón "Nueva cita" → cita_form.php.
- **citas.php · Todas las citas** — buscador (cliente o servicio) + filtros de estado y rango de fechas. Cada tarjeta: "Editar" → cita_form.php?id=, "Borrar" → cita_borrar.php?id=.
- **cita_form.php · Nueva / editar cita** — cliente, servicio (solo activos), fecha, hora de inicio y notas; muestra la hora de fin calculada. "Guardar" revisa empalmes → index.php del día de la cita con mensaje de éxito; si choca, se queda con el error.
- **cita_borrar.php** — muestra la cita y pregunta "¿Seguro?". "Sí, borrar" (POST) → citas.php con mensaje. "No" → citas.php.
- **cita_estado.php** — solo recibe POST (pendiente/atendida/cancelada) y regresa a la página anterior con mensaje.
- **clientes.php** — lista con búsqueda por nombre. "Nuevo cliente" / "Editar" → cliente_form.php; "Borrar" → cliente_borrar.php (POST con confirmación; si tiene citas, muestra el aviso).
- **servicios.php** — lista con duración, precio y si está activo. "Nuevo servicio" / "Editar" → servicio_form.php; "Desactivar/Activar" por POST.
- **resumen.php** — selector de mes; tabla por servicio con número de citas atendidas e ingresos (GROUP BY) y el total del mes.
- **explorar.php** — buscador sin botón que llama a api.php con fetch y pinta las citas sin recargar.
- **api.php** — no es una pantalla: responde JSON (200 con citas, 401 sin sesión, 405 si no es GET).
- **semana.php (reto)** — 7 columnas con las citas y los huecos libres de 10:00 a 20:00; cada hueco → cita_form.php con fecha y hora llenas.
- **salir.php** — cierra la sesión → login.php.

### 2.6 Guía de estilo

**Logotipo de texto:** estética·LU — "estética" en Inter 500, el punto medio y "LU" en Playfair Display 700 color acento.

**Colores**

| Uso | Nombre | Código |
|---|---|---|
| Acento: botones primarios, enlace activo, foco | Morado LU | #7F2DA4 |
| Acento al pasar el mouse | Morado profundo | #64207F |
| Fondo de selección e insignias suaves | Lavanda | #F3E8F8 |
| Fondo de la página | Blanco rosado | #FBF8FC |
| Tarjetas y formularios | Blanco | #FFFFFF |
| Texto principal | Ciruela oscuro | #2B2230 |
| Texto secundario | Gris malva | #6B5F72 |
| Bordes | Malva claro | #E5DCEA |
| Éxito / atendida | Verde | #1E7B4F |
| Error / borrar | Rojo | #B42318 |
| Aviso / pendiente | Ámbar oscuro | #8A5A00 |

Contrastes (WCAG AA mínimo 4.5:1): blanco sobre Morado LU 7.5:1 · texto principal sobre fondo 14:1 · texto secundario sobre fondo 5.7:1 · blanco sobre verde 5.2:1 · blanco sobre rojo 6.5:1 · ámbar sobre blanco 5.9:1. El morado se usa solo en lo accionable (botones primarios, enlaces activos, foco), no como decoración.

**Tipografías** (Google Fonts)
- Títulos: Playfair Display 600/700 — h1 2rem, h2 1.5rem, h3 1.2rem.
- Texto, formularios, tablas y botones: Inter 400/500/600 — 1rem (16 px), interlineado 1.6.

**Componentes**
- Botón primario: fondo #7F2DA4, texto blanco Inter 600, esquinas de 10 px, relleno 0.7rem 1.2rem; al pasar el mouse #64207F.
- Botón secundario: fondo transparente, borde 1.5 px #7F2DA4 y texto #7F2DA4.
- Botón de peligro (borrar): fondo #B42318 y texto blanco; siempre lleva a una confirmación.
- Tarjeta: fondo blanco, borde 1 px #E5DCEA, esquinas de 14 px, sombra suave 0 2px 8px rgba(43,34,48,.06).
- Insignias de estado: pendiente (ámbar), atendida (verde), cancelada (gris malva con texto tachado).
- Mensajes: caja con borde izquierdo de 4 px — éxito en verde sobre #E8F5EE, error en rojo sobre #FDECEA — y se anuncian con role="status" o role="alert".
- Formularios: etiqueta arriba del campo, error en rojo debajo del campo, campos de 44 px de alto para el dedo.
- Foco visible: contorno de 3 px #7F2DA4 con separación de 2 px en todo lo que se puede enfocar.
- Movimiento: animaciones cortas (máx. 200 ms) y desactivadas con prefers-reduced-motion.
- Diseño responsivo: una columna en celular; a partir de 768 px, menú horizontal y tarjetas en rejilla.
