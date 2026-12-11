// Formulario de cita: muestra la hora de fin mientras eliges servicio y hora.
// Es solo una ayuda visual: la hora de fin que se guarda la calcula PHP (cita_form.php).
const servicio = document.getElementById('servicio_id');
const inicio   = document.getElementById('hora_inicio');
const aviso    = document.getElementById('hora-fin');

function mostrarFin() {
    const opcion = servicio.selectedOptions[0];
    const minutos = Number(opcion?.dataset.duracion || 0);
    if (!minutos || !inicio.value) {
        aviso.textContent = '';
        return;
    }
    const [h, m] = inicio.value.split(':').map(Number);
    const total = h * 60 + m + minutos;
    if (total >= 24 * 60) {
        aviso.textContent = 'La cita terminaría después de medianoche.';
        return;
    }
    const fin = String(Math.floor(total / 60)).padStart(2, '0') + ':' + String(total % 60).padStart(2, '0');
    aviso.textContent = `Termina a las ${fin}.`;
}

servicio.addEventListener('change', mostrarFin);
inicio.addEventListener('input', mostrarFin);
mostrarFin();
