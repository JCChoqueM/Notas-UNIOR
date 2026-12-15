import { aplicarColoresMateria, post, toast } from './modules/comun.js';

aplicarColoresMateria();

const formLote = document.querySelector('#form-notas-lote');

document.addEventListener('click', async (e) => {
  const btnGuardar = e.target.closest('.js-guardar-nota');
  if (btnGuardar) {
    const insId = btnGuardar.dataset.inscripcionId;
    const fila = btnGuardar.closest('tr');
    const input = fila?.querySelector('.input-nota');
    if (!input) return;

    btnGuardar.disabled = true;
    const res = await post('/api/docente/nota', {
      inscripcion_id: insId,
      valor: input.value,
    });
    btnGuardar.disabled = false;
    toast(res.mensaje, !res.ok);

    if (res.ok && res.nota) {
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
