import { activarCierres, aplicarColoresMateria, esc, get, post, toast } from './modules/comun.js';

activarCierres();
aplicarColoresMateria();

const dlgObservar = document.querySelector('#dlg-observar');
const formObservar = document.querySelector('#form-observar');
const dlgRectificar = document.querySelector('#dlg-rectificar');
const formRectificar = document.querySelector('#form-rectificar');
const dlgAuditoria = document.querySelector('#dlg-auditoria');
const listaAuditoria = document.querySelector('#lista-auditoria');

document.addEventListener('click', async (e) => {
  const btnValidarOferta = e.target.closest('.js-validar-oferta');
  if (btnValidarOferta) {
    if (!window.confirm('¿Validar y publicar todas las notas enviadas de esta materia?')) return;
    btnValidarOferta.disabled = true;
    const res = await post('/api/admin/oferta/validar', { oferta_id: btnValidarOferta.dataset.ofertaId });
    btnValidarOferta.disabled = false;
    toast(res.mensaje, !res.ok);
    if (res.ok) setTimeout(() => location.reload(), 500);
    return;
  }

  const btnValidarNota = e.target.closest('.js-validar-nota');
  if (btnValidarNota) {
    btnValidarNota.disabled = true;
    const res = await post('/api/admin/nota/validar', { nota_id: btnValidarNota.dataset.id });
    btnValidarNota.disabled = false;
    toast(res.mensaje, !res.ok);
    if (res.ok) setTimeout(() => location.reload(), 500);
    return;
  }

  const btnObservar = e.target.closest('.js-observar-nota');
  if (btnObservar) {
    formObservar.reset();
    document.querySelector('#obs-nota-id').value = btnObservar.dataset.id || '';
    document.querySelector('#obs-estudiante').textContent = btnObservar.dataset.estudiante || '';
    dlgObservar.showModal();
    return;
  }

  const btnRectificar = e.target.closest('.js-rectificar-nota');
  if (btnRectificar) {
    formRectificar.reset();
    document.querySelector('#rec-nota-id').value = btnRectificar.dataset.id || '';
    document.querySelector('#rec-estudiante').textContent = btnRectificar.dataset.estudiante || '';
    document.querySelector('#rec-materia').textContent = btnRectificar.dataset.materia || '';
    document.querySelector('#rec-actual').textContent = btnRectificar.dataset.valor || '';
    document.querySelector('#rec-p1').value = btnRectificar.dataset.p1 || '';
    document.querySelector('#rec-p2').value = btnRectificar.dataset.p2 || '';
    document.querySelector('#rec-ef').value = btnRectificar.dataset.ef || '';
    document.querySelector('#rec-preview').textContent = btnRectificar.dataset.valor || '—';
    dlgRectificar.showModal();
    return;
  }

  const btnHist = e.target.closest('.js-historial-nota');
  if (btnHist) {
    listaAuditoria.innerHTML = '<li class="hist-cargando">Cargando auditoría...</li>';
    dlgAuditoria.showModal();
    const { historial = [] } = await get('/api/admin/nota/historial?nota_id=' + encodeURIComponent(btnHist.dataset.id));
    listaAuditoria.innerHTML = historial.length
      ? historial.map((h) => `
          <li>
            <span class="hist-linea">
              <strong>${esc(h.usuario_nombre)}</strong> (${esc(h.accion)})
              ${h.valor_anterior !== null ? `${esc(h.valor_anterior)} → ` : ''}<strong>${esc(h.valor_nuevo)}</strong>
              ${h.motivo ? `<br><small>Motivo: ${esc(h.motivo)}</small>` : ''}
            </span>
            <small>${esc(h.created_at)}</small>
          </li>`).join('')
      : '<li class="hist-vacio">Sin movimientos registrados.</li>';
  }
});

formObservar?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const res = await post('/api/admin/nota/observar', new FormData(formObservar));
  toast(res.mensaje, !res.ok);
  if (res.ok) {
    dlgObservar.close();
    setTimeout(() => location.reload(), 500);
  }
});

formRectificar?.addEventListener('input', () => {
  const p1 = Number(document.querySelector('#rec-p1')?.value);
  const p2 = Number(document.querySelector('#rec-p2')?.value);
  const ef = Number(document.querySelector('#rec-ef')?.value);
  const prev = document.querySelector('#rec-preview');
  if (!prev) return;
  if ([p1, p2, ef].some((n) => Number.isNaN(n) || n < 0 || n > 100)) {
    prev.textContent = '—';
    return;
  }
  prev.textContent = String(Math.round((p1 * 35 + p2 * 35 + ef * 30) / 100));
});

formRectificar?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const res = await post('/api/admin/nota/rectificar', new FormData(formRectificar));
  toast(res.mensaje, !res.ok);
  if (res.ok) {
    dlgRectificar.close();
    setTimeout(() => location.reload(), 500);
  }
});
