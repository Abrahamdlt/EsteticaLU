# Guion del video · Estética LU (5 a 7 minutos)

Lo que pide el docente: **el problema**, **un recorrido por las funciones** y **una prueba de aislamiento entre dos cuentas**. Pantalla + tu voz.

## Antes de grabar (5 minutos)

- [ ] Abre **dos navegadores distintos** (por ejemplo Chrome y Edge): uno para Lucía y otro para Mario. Así cada uno tiene su propia sesión.
- [ ] En **Chrome** entra a https://esteticalu.domcloud.dev con la cuenta de **Lucía** (`lucia@ejemplo.test`).
- [ ] En **Edge** entra con la cuenta de **Mario** (`mario@ejemplo.test`) y déjalo minimizado.
- [ ] Ten abierto en otra pestaña el repositorio https://github.com/Abrahamdlt/EsteticaLU (para el cierre).
- [ ] Cierra notificaciones (WhatsApp, correo) y pon el zoom del navegador al 110 % para que se lea bien.
- [ ] Ensaya una vez con el cronómetro: cada bloque tiene su tiempo.

## Guion

### 1 · El problema (0:00 – 0:45)
**Muestra:** la página de inicio (Agenda de hoy).
**Di:**
> "Hola, soy Abraham De la torre. Mi proyecto es Estética LU, una estética unisex que agendaba sus citas en una libreta y por WhatsApp. Eso causaba empalmes, dos clientes a la misma hora, citas olvidadas, y no se sabía cuánto dejaba cada servicio. Hice un sistema web en PHP y MySQL, publicado en DomCloud, donde el personal registra sus servicios, sus clientes y agenda citas que el sistema revisa para que no se encimen."

### 2 · Servicios y clientes (0:45 – 1:30)
**Muestra:** *Servicios* → la lista con duración y precio. Luego *Clientes* → escribe "ana" en el buscador.
**Di:**
> "Cada servicio tiene su duración y su precio; con la duración el sistema calcula a qué hora termina cada cita. Un servicio que ya tiene citas no se borra, se desactiva, para no perder el historial. Los clientes tienen teléfono y notas, por ejemplo alergias, y se pueden buscar."

### 3 · Agendar sin empalmes: la regla principal (1:30 – 2:45)
**Muestra:** *Agenda* → avanza al **viernes 11 de diciembre** → *Nueva cita* → Sofía Hernández · Manicure · 11/12/2026 · **10:30** → *Agendar*.
**Di:**
> "Mariana ya tiene una cita de 10:00 a 10:45. Si intento agendar a Sofía a las 10:30, el sistema no la guarda y me dice con qué cita choca."

**Luego:** cambia la hora a **11:20** → *Agendar*.
> "Andrés tiene un arreglo de barba de 11:00 a 11:20. Si pongo a Sofía a las 11:20, justo cuando él termina, sí cabe: tocarse no es empalmarse. La hora de fin, 12:00, la calcula el sistema con la duración del servicio."

**Luego** (en la agenda del día): toca **Atendida** en una cita y **Cancelar** en otra.
> "Cada cita tiene estado: pendiente, atendida o cancelada. Cancelar libera el horario."

### 4 · Semana con horarios libres, el reto (2:45 – 3:30)
**Muestra:** *Semana* → la semana del 14 de diciembre → toca un recuadro punteado **+ Agendar**.
**Di:**
> "Esta es la parte del reto: la semana completa con los horarios libres de 10 a 8, calculados en PHP. Si alguien llama por teléfono, veo dónde cabe y al tocar un horario me abre el formulario con la fecha y la hora ya puestas."

### 5 · Búsqueda, Explorar y Resumen (3:30 – 4:45)
**Muestra:** *Citas* → escribe "valeria" y filtra por estado *Atendida* → *Buscar*. Luego *Explorar* → escribe "corte" despacio. Luego *Resumen* (diciembre).
**Di:**
> "En Citas busco por cliente o servicio y filtro por estado y fechas. Explorar hace lo mismo pero mientras escribo, sin recargar: la página le pide los datos a mi api.php con fetch y los recibe en JSON. Y el resumen del mes me dice cuánto dejó cada servicio, solo con las citas atendidas, usando COUNT, SUM y GROUP BY."

### 6 · Prueba de aislamiento entre dos cuentas (4:45 – 6:00) ⭐
**Muestra (Chrome, Lucía):** en la *Agenda*, toca **Editar** en una cita. Señala la dirección: `cita_form.php?id=…`. **Copia la dirección.**
**Di:**
> "Ahora la prueba de seguridad. Estoy con la cuenta de Lucía y voy a copiar la dirección de una de sus citas. Fíjense en el número del final: es el id de la cita."

**Muestra (Edge, Mario):** su *Agenda* y *Citas* (son otros clientes). Pega la dirección copiada y da Enter.
> "Esta es otra cuenta, la de Mario: tiene sus propios clientes y no aparece nada de Lucía. Si pego la dirección de la cita de Lucía… el sistema dice 'Cita no encontrada'. Cambiar el número en la URL no sirve, porque cada consulta filtra por el usuario de la sesión con AND usuario_id = ?."

**Extra (si te sobra tiempo):** en Edge abre *Explorar* → solo salen las citas de Mario.

### 7 · Cierre (6:00 – 6:30)
**Muestra:** el repositorio en GitHub (la lista de commits).
**Di:**
> "El código está en GitHub con un commit por cada historia. Probé el sistema con 24 pruebas en el sitio publicado y todas pasaron. Usé IA en todas las fases y en la bitácora anoté qué acepté, qué cambié y por qué. Gracias."

## Si algo sale mal mientras grabas
- Si te trabas, **no pares**: haz una pausa de 2 segundos y repite la frase; luego lo recortas.
- Si una cita que necesitas ya no está (por ejemplo, la borraste ensayando), usa otro día de la semana: hay citas del 11 al 19 de diciembre.
- Si te pasas de 7 minutos, recorta el bloque 2 (servicios y clientes).
