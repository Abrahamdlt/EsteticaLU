// Página Explorar (explorar.php · H11).
// Pide las citas a api.php y las pinta sin recargar la página (AJAX).
// Cada búsqueda repite el mismo ciclo: 1 · pedir (fetch) → 2 · revisar (res.ok) → 3 · convertir (res.json()) → 4 · pintar (DOM)

const lista       = document.getElementById('lista');
const estado      = document.getElementById('estado');
const campoQ      = document.getElementById('q');
const campoEstado = document.getElementById('filtro-estado');

const ESTADOS = { pendiente: 'Pendiente', atendida: 'Atendida', cancelada: 'Cancelada' };

// '2026-12-15' → '15/12/2026'
function fechaCorta(fecha) {
    const [a, m, d] = fecha.split('-');
    return `${d}/${m}/${a}`;
}

// 250 → '$250.00'
function dinero(monto) {
    return '$' + monto.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// Un elemento con su clase y su texto. textContent pone TEXTO, nunca HTML:
// es el e() de JavaScript (un cliente llamado <script> se ve como letras, no se ejecuta).
function crear(etiqueta, clase, texto) {
    const el = document.createElement(etiqueta);
    if (clase) el.className = clase;
    if (texto !== undefined) el.textContent = texto;
    return el;
}

// Una cita del JSON → una fila con las mismas clases que partes/tarjeta_cita.php
function crearFila(c) {
    const fila = crear('li', `fila tarjeta fila--${c.estado}`);

    const hora = crear('div', 'fila__hora');
    hora.append(crear('span', 'fila__inicio', c.hora_inicio), crear('span', 'fila__fin', c.hora_fin));

    const info = crear('div', 'fila__principal');
    info.append(crear('h2', 'fila__titulo', c.cliente));
    const meta = [fechaCorta(c.fecha), c.servicio, dinero(c.precio)];
    if (c.telefono) meta.push(c.telefono);
    info.append(crear('p', 'fila__meta', meta.join(' · ')));
    if (c.notas) info.append(crear('p', 'fila__nota', c.notas));
    info.append(crear('span', `insignia insignia--${c.estado}`, ESTADOS[c.estado] ?? c.estado));

    const acciones = crear('div', 'fila__acciones');
    const editar = crear('a', 'boton boton--secundario boton--chico', 'Editar');
    editar.href = 'cita_form.php?id=' + Number(c.id);
    editar.setAttribute('aria-label', `Editar la cita de ${c.cliente}`);
    const dia = crear('a', 'boton boton--secundario boton--chico', 'Ver el día');
    dia.href = 'index.php?fecha=' + encodeURIComponent(c.fecha);
    acciones.append(editar, dia);

    fila.append(hora, info, acciones);
    return fila;
}

// 4 · Pintar: distingue "no tienes citas" de "tu búsqueda no encontró nada"
function pintar(datos) {
    lista.replaceChildren();
    const buscando = datos.filtros.q !== '' || datos.filtros.estado !== '';
    if (datos.total === 0) {
        estado.textContent = buscando ? 'Sin resultados para tu búsqueda.' : 'Aún no tienes citas registradas.';
        return;
    }
    const s = datos.total === 1 ? '' : 's';
    estado.textContent = `${datos.total} cita${s} ` + (buscando ? `encontrada${s}` : `registrada${s}`);
    datos.citas.forEach(c => lista.append(crearFila(c)));
}

// El ciclo completo. Nunca deja la pantalla en blanco: sin sesión, sin red o con error, lo dice.
let ultima = 0;   // número de la petición más reciente
async function cargarCitas() {
    // URLSearchParams arma "q=ana&estado=pendiente" y codifica acentos y símbolos (%, &, espacios)
    const params = new URLSearchParams({ q: campoQ.value.trim(), estado: campoEstado.value });
    const esta = ++ultima;
    estado.textContent = 'Cargando citas…';

    try {
        const res = await fetch('api.php?' + params);           // 1 · pedir (viaja la cookie de sesión)
        if (esta !== ultima) return;                            // ya se pidió otra búsqueda: esta llegó tarde

        if (res.status === 401) {                               // 2 · revisar: fetch NO falla con un 401
            lista.replaceChildren();
            estado.textContent = 'Tu sesión terminó. ';
            const enlace = crear('a', '', 'Inicia sesión de nuevo');
            enlace.href = 'login.php';
            estado.append(enlace);
            return;
        }
        if (!res.ok) {                                          // 500 u otro: se revisa ANTES de res.json()
            throw new Error('La API respondió ' + res.status);
        }

        const datos = await res.json();                         // 3 · convertir (JSON → objeto)
        if (esta !== ultima) return;
        pintar(datos);                                          // 4 · pintar
    } catch (error) {
        if (esta !== ultima) return;
        console.error(error);                                   // sin red, servidor caído o JSON roto
        lista.replaceChildren();
        estado.textContent = 'No se pudieron cargar las citas. Intenta de nuevo más tarde.';
    }
}

// Buscar mientras escribes: espera 300 ms a que dejes de teclear antes de pedir (debounce)
let espera;
campoQ.addEventListener('input', () => {
    clearTimeout(espera);
    espera = setTimeout(cargarCitas, 300);
});
campoEstado.addEventListener('change', cargarCitas);
document.getElementById('filtros').addEventListener('submit', e => e.preventDefault());

cargarCitas();                                                  // primera carga
