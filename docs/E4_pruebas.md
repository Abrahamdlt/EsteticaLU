# Estética LU · Expediente E4 (Fase 5 · Pruebas)

Proyecto 04 · Citas — Estética LU, estética unisex.

## 5.1 Cómo se probó

- **Dónde:** en el sitio publicado https://esteticalu.domcloud.dev (no solo en local), el 10 de diciembre de 2026.
- **Con qué cuentas:** dos cuentas de prueba, **Lucía Ramos** (lucia@ejemplo.test) y **Mario Gómez** (mario@ejemplo.test), para probar el aislamiento entre cuentas.
- **Cómo:** el plan se generó con el Prompt 5 y se ejecutó con un script que llena los formularios igual que el navegador (mismas peticiones GET y POST, con su cookie de sesión) y anota el resultado real de cada paso. Antes se corrió en local con la base vacía.
- **Resultado:** **24 de 24 pruebas correctas (✓)**.

Cubre lo que pide el Prompt 5: datos válidos e inválidos, aislamiento entre dos cuentas, XSS (`<script>`), comillas en textos (O'Brien), sesión cerrada y la API sin sesión (401).

## 5.2 Plan de pruebas ejecutado

| # | Historia | Prueba | Pasos | Resultado esperado | Resultado real | ✓/✗ |
|---|---|---|---|---|---|---|
| 1 | H1 | Sesión cerrada: página privada | Abrir index.php sin sesión | Redirige a login.php | 303 → login.php | ✓ |
| 2 | H1 | Registro con contraseña corta | Registrarse con contraseña de 5 caracteres | No crea la cuenta: "al menos 8 caracteres" | Revisa los campos marcados. / La contraseña necesita al menos 8 caracteres. | ✓ |
| 3 | H1 | Registro válido | Registrarse con nombre, correo y contraseña válidos | Crea la cuenta y entra con sesión iniciada | 303 → servicios.php: Cuenta creada. Empieza agregando tus servicios. | ✓ |
| 4 | H1 | Registro con correo repetido (en mayúsculas) | Registrarse otra vez con el mismo correo en MAYÚSCULAS | "Ese correo ya tiene una cuenta" | Revisa los campos marcados. / Ese correo ya tiene una cuenta. ¿Quieres iniciar sesión? | ✓ |
| 5 | H1 | Login con datos incorrectos | Entrar con contraseña mala y con correo inexistente | Mismo mensaje en ambos: "Correo o contraseña incorrectos" | Correo o contraseña incorrectos. \| Correo o contraseña incorrectos. | ✓ |
| 6 | H3 | Servicio con datos inválidos | Guardar servicio de 5 min y precio -10 | No se guarda; error en duración y precio | Revisa los campos marcados. / La duración va de 10 a 480 minutos. / Escribe el precio con números (por ejemplo 250 o 250.50). | ✓ |
| 7 | H3 | Servicios válidos | Agregar Corte dama (45 min, $250), Tinte completo (120 min, $850), Manicure (40 min, $180) | Aparecen en la lista con duración y precio | 3 servicios; muestra "2 h" y "$850.00" | ✓ |
| 8 | H4 | Cliente con comillas (O'Brien) y acentos | Agregar a Ana O'Brien y a Sofía Hernández | Se guardan y se muestran igual | Ana O'Brien, Sofía Hernández | ✓ |
| 9 | H12 | XSS en el nombre del cliente | Agregar un cliente llamado `<script>alert(1)</script>` con notas `<b>negrita</b>` | Se ve como texto; el HTML no se ejecuta | Sale escapado (`&lt;script&gt;…`), no se ejecuta | ✓ |
| 10 | H5 | Agendar cita válida | Ana · Corte dama · 2026-12-14 10:00 | Se guarda; fin calculado 10:45; precio del momento | Cita agendada: 10:00 a 10:45. | ✓ |
| 11 | H5 | Cita que se empalma | Sofía · Manicure · 2026-12-14 10:30 (choca con 10:00–10:45) | No se guarda y dice con qué cita choca | No se guardó la cita: revisa los campos marcados. / Se empalma con la cita de Ana O'Brien (Corte dama) de 10:00 a 10:45. | ✓ |
| 12 | H5 | Cita que solo se toca con otra | Sofía · Manicure · 2026-12-14 10:45 (justo cuando termina la anterior) | Se guarda (tocarse no es empalmarse) | Cita agendada: 10:45 a 11:25. | ✓ |
| 13 | H5 | Cita que termina después de medianoche | Tinte (120 min) a las 23:00 | No se guarda: "después de medianoche" | No se guardó la cita: revisa los campos marcados. / La cita terminaría después de medianoche; elige una hora más temprana. | ✓ |
| 14 | H7 | Cancelar libera el horario; reactivar revisa empalmes | Cancelar la cita de 10:00, agendar otra a las 10:00 y reactivar la cancelada | La nueva se guarda; la reactivación se rechaza por empalme | Cita agendada: 10:00 a 10:45. \| No se puede reactivar. Se empalma con la cita de Sofía Hernández (Corte dama) de 10:00 a 10:45. | ✓ |
| 15 | H6 | Borrar cita: GET pregunta, POST borra | Abrir cita_borrar.php?id= (GET) y luego confirmar (POST) | GET no borra (pide confirmación); POST borra | GET: pide confirmación y no borra \| POST: Cita borrada. | ✓ |
| 16 | H4 | Borrar cliente con citas y sin citas | Borrar a Ana (tiene citas) y al cliente `<script>` (sin citas) | Ana no se borra (RESTRICT); el otro sí | Este cliente tiene citas registradas y no se puede borrar. \| Cliente borrado. | ✓ |
| 17 | H9 | Búsqueda con texto, % y filtros | Buscar "sofía", "zzz", "%" y estado pendiente del día | "sofía" encuentra; "zzz" y "%" → "Sin resultados" (el % no es comodín) | sofía: 1 cita encontrada. \| zzz: Sin resultados para tu búsqueda. \| %: Sin resultados para tu búsqueda. \| pendientes 2026-12-14: 1 cita encontrada. | ✓ |
| 18 | H10 | Resumen de ingresos del mes | Marcar atendidas las 2 citas (Corte $250 + Manicure $180) y abrir el resumen | Ingresos $430.00 y una fila por servicio | Ingresos: $430.00; filas: 2 | ✓ |
| 19 | H11 | API: sin sesión, método y con sesión | Pedir api.php sin sesión, con POST y con sesión (?q=ana) | 401 JSON; 405 con POST; 200 con solo mis citas | 401 application/json \| POST 405 \| 200: total 1, cliente Ana O'Brien | ✓ |
| 20 | H12 | Otra cuenta cambia el ?id= de la URL | Con la cuenta de Mario abrir cita, cliente y servicio de Lucía por su id | Siempre "no encontrado" | Cita no encontrada. / Cliente no encontrado. / Servicio no encontrado. | ✓ |
| 21 | H12 | Otra cuenta manda POST con ids ajenos | Mario intenta borrar, cancelar, editar y borrar datos de Lucía por POST | Nada cambia en la cuenta de Lucía | Los datos de Lucía siguen intactos | ✓ |
| 22 | H12 | Agendar con cliente/servicio de otra cuenta | Mario agenda con el cliente y servicio de Lucía; luego con los suyos a la misma hora que Lucía | Rechaza los ajenos; con los suyos se guarda (los empalmes son por cuenta) | Elige un cliente de la lista. / Elige un servicio de la lista. \| propios: Cita agendada: 10:00 a 10:30. | ✓ |
| 23 | H1 | Cerrar sesión | Pedir salir.php por GET, luego por POST, y abrir index.php | GET → 405; POST cierra sesión; index.php → login | GET 405 \| POST → login.php \| index → login.php | ✓ |
| 24 | Reto | Semana con huecos libres | Ver la semana del 2026-12-14 (citas 10:00–10:45 y 10:45–11:25) | Primer hueco desde 11:25 hasta 20:00 | 11:25–20:00 | ✓ |

Además, se revisó a mano que todas las páginas se lean bien en un celular de 375 px (sin barra horizontal) y en escritorio.

## 5.3 Fallas encontradas y corregidas

| # | Dónde | Qué pasaba (✗) | Corrección | Evidencia |
|---|---|---|---|---|
| 1 | Menú (Fase 3) | En el celular el menú se cortaba y no se notaba que se podía deslizar | El menú baja a una segunda línea (`flex-wrap`) | commit 11aa9cd |
| 2 | Menú (Fase 3) | El lector de pantalla decía «Próximamente» en lugar del nombre de la opción | El nombre queda visible y «(próximamente)» va como texto oculto | commit 11aa9cd |
| 3 | Agendar cita (iteración 1) | El mensaje de empalme salía repetido arriba y junto al campo | Arriba un aviso general; el detalle del choque junto a la hora | commit 174ae4b |
| 4 | Plan de pruebas | La prueba 16 marcó ✗ en el primer ensayo local | Era un error del script de pruebas (no decodificaba `&lt;` y `&gt;`), no de la app; se corrigió el script y la prueba pasó | — |

## 5.4 Prueba con un usuario real

Mi hermana usó el sistema unos 7 minutos, sin ayuda, el 10 de diciembre de 2026.

| Persona | Fecha | Lo que no entendió | Mejora hecha |
|---|---|---|---|
| Mi hermana | 10-dic-2026 | En general le pareció **intuitiva**; lo único que le resultó **confuso fue la página Semana** | Corregido y publicado (ver abajo), commit f0b8bd4 |

**Qué la hacía confusa y qué se cambió en semana.php:**

| Antes | Después |
|---|---|
| La página no explicaba para qué servía | Un recuadro al inicio explica que sirve para encontrar a qué hora cabe una cita nueva, con una leyenda de colores |
| Citas y huecos libres se veían parecidos | Las citas ocupadas van en bloques grises con borde a la izquierda; los horarios libres, en recuadros punteados |
| El rótulo "Libre:" no decía que se podía tocar | "Horarios libres · toca uno para agendar", y cada hueco dice "+ Agendar" |
| Un día sin citas o lleno no decía nada claro | "Citas ocupadas: Ninguna." y "Día lleno: no quedan horarios libres." |
