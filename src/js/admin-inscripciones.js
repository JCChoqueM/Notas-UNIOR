import { esc, post, toast } from './modules/comun.js';

const formManual = document.querySelector('#form-inscripcion-manual');
const formCsv = document.querySelector('#form-inscripcion-csv');
const csvResultado = document.querySelector('#csv-resultado');

formManual?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const res = await post('/api/admin/inscripcion', new FormData(formManual));
  toast(res.mensaje, !res.ok);
  if (res.ok) setTimeout(() => location.reload(), 500);
});

formCsv?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const res = await post('/api/admin/inscripcion/csv', new FormData(formCsv));
  toast(res.mensaje, !res.ok);
  if (csvResultado) {
    const errs = (res.errores || []).map((x) => `<li>${esc(x)}</li>`).join('');
    csvResultado.innerHTML = `<p>${esc(res.mensaje)}</p>${errs ? `<ul>${errs}</ul>` : ''}`;
  }
  if (res.ok && (res.inscritos || 0) > 0) {
    setTimeout(() => location.reload(), 900);
  }
});

document.addEventListener('click', async (e) => {
  const btn = e.target.closest('.js-retirar-inscripcion');
  if (!btn) return;
  if (!window.confirm('¿Retirar la inscripción de este estudiante?')) return;
  const res = await post('/api/admin/inscripcion/eliminar', { id: btn.dataset.id });
  toast(res.mensaje, !res.ok);
  if (res.ok) setTimeout(() => location.reload(), 500);
});
