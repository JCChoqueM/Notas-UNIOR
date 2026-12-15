import { aplicarColoresMateria, post, toast } from './modules/comun.js';

aplicarColoresMateria();

const formLote = document.querySelector('#form-notas-lote');

function calcularFinal(p1Raw, p2Raw, efRaw) {
  const entero = (v) => /^\d+$/.test(String(v ?? '').trim()) ? Number(v) : NaN;
  const p1 = entero(p1Raw);
  const p2 = entero(p2Raw);
  const ef = entero(efRaw);
  if ([p1, p2, ef].some((n) => Number.isNaN(n) || n < 0 || n > 100)) {
    return null;
  }
  return Math.round((p1 * 35 + p2 * 35 + ef * 30) / 100);
}

document.addEventListener('input', (e) => {
  if (!e.target.matches('.js-p1, .js-p2, .js-ef')) return;
  const fila = e.target.closest('tr');
  if (!fila) return;
  const p1 = fila.querySelector('.js-p1')?.value;
  const p2 = fila.querySelector('.js-p2')?.value;
  const ef = fila.querySelector('.js-ef')?.value;
  const celdaFinal = fila.querySelector('.js-nota-final');
  if (!celdaFinal) return;
  const final = calcularFinal(p1, p2, ef);
  celdaFinal.textContent = final === null ? '—' : String(final);
});

document.addEventListener('click', async (e) => {
  const btnGuardar = e.target.closest('.js-guardar-nota');
  if (btnGuardar) {
    const insId = btnGuardar.dataset.inscripcionId;
    const fila = btnGuardar.closest('tr');
    const p1 = fila?.querySelector('.js-p1')?.value ?? '';
    const p2 = fila?.querySelector('.js-p2')?.value ?? '';
    const ef = fila?.querySelector('.js-ef')?.value ?? '';

    btnGuardar.disabled = true;
    const res = await post('/api/docente/nota', {
      inscripcion_id: insId,
      parcial_1: p1,
      parcial_2: p2,
      examen_final: ef,
    });
    btnGuardar.disabled = false;
    toast(res.mensaje, !res.ok);

    if (res.ok && res.nota) {
      const celdaFinal = fila.querySelector('.js-nota-final');
      if (celdaFinal) {
        celdaFinal.textContent = String(res.nota.valor);
      }
      const badge = fila.querySelector('.js-estado-badge');
      if (badge) {
        badge.textContent = res.nota.estado === 'observada' ? 'Observada' : 'Borrador';
        badge.className = 'est js-estado-badge ' + (res.nota.estado === 'observada' ? 'est-devuelta' : 'est-pendiente');
      }
    }
    return;
  }

  const btnEnviar = e.target.closest('#btn-enviar-validacion');
  if (btnEnviar) {
    if (!window.confirm('¿Enviar todas las notas en borrador u observadas a validación? No podrás editarlas mientras estén en revisión.')) {
      return;
    }
    btnEnviar.disabled = true;
    const res = await post('/api/docente/enviar', {
      oferta_id: btnEnviar.dataset.ofertaId,
    });
    btnEnviar.disabled = false;
    toast(res.mensaje, !res.ok);
    if (res.ok) {
      setTimeout(() => location.reload(), 600);
    }
  }
});

if (formLote) {
  formLote.addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(formLote);
    fd.set('oferta_id', formLote.dataset.ofertaId || '');
    const res = await post('/api/docente/notas-lote', fd);
    toast(res.mensaje, !res.ok);
    if (res.ok) {
      setTimeout(() => location.reload(), 600);
    }
  });
}
