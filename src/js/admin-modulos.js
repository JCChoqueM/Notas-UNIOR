import { aplicarColoresMateria, post, toast } from './modules/comun.js';

aplicarColoresMateria();

const formModulo = document.querySelector('#form-modulo');
const formOferta = document.querySelector('#form-oferta');
const btnCancelar = document.querySelector('#btn-cancelar-oferta');
const tituloOferta = document.querySelector('#titulo-form-oferta');

formModulo?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const res = await post('/api/admin/modulo', new FormData(formModulo));
  toast(res.mensaje, !res.ok);
  if (res.ok) setTimeout(() => location.reload(), 500);
});

formOferta?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const id = document.querySelector('#of-id').value;
  const url = id ? '/api/admin/oferta/actualizar' : '/api/admin/oferta';
  const res = await post(url, new FormData(formOferta));
  toast(res.mensaje, !res.ok);
  if (res.ok) setTimeout(() => location.reload(), 500);
});

btnCancelar?.addEventListener('click', () => {
  formOferta.reset();
  document.querySelector('#of-id').value = '';
  tituloOferta.textContent = 'Nueva oferta de materia';
  btnCancelar.hidden = true;
});

document.addEventListener('click', async (e) => {
  const btnDelMod = e.target.closest('.js-eliminar-modulo');
  if (btnDelMod) {
    if (!window.confirm('¿Eliminar este módulo?')) return;
    const res = await post('/api/admin/modulo/eliminar', { id: btnDelMod.dataset.id });
    toast(res.mensaje, !res.ok);
    if (res.ok) setTimeout(() => location.reload(), 500);
    return;
  }

  const btnEditOf = e.target.closest('.js-editar-oferta');
  if (btnEditOf) {
    document.querySelector('#of-id').value = btnEditOf.dataset.id || '';
    document.querySelector('#of-materia').value = btnEditOf.dataset.materia || '';
    document.querySelector('#of-modulo').value = btnEditOf.dataset.modulo || '';
    document.querySelector('#of-docente').value = btnEditOf.dataset.docente || '';
    document.querySelector('#of-turno').value = btnEditOf.dataset.turno || 'MAÑANA';
    document.querySelector('#of-hi').value = btnEditOf.dataset.hi || '19:00';
    document.querySelector('#of-hf').value = btnEditOf.dataset.hf || '20:30';
    document.querySelector('#of-aula').value = btnEditOf.dataset.aula || '';
    document.querySelector('#of-cierre').value = btnEditOf.dataset.cierre || '';
    tituloOferta.textContent = 'Editar oferta de materia';
    btnCancelar.hidden = false;
    window.scrollTo({ top: 0, behavior: 'smooth' });
    return;
  }

  const btnDelOf = e.target.closest('.js-eliminar-oferta');
  if (btnDelOf) {
    if (!window.confirm('¿Eliminar esta oferta?')) return;
    const res = await post('/api/admin/oferta/eliminar', { id: btnDelOf.dataset.id });
    toast(res.mensaje, !res.ok);
    if (res.ok) setTimeout(() => location.reload(), 500);
  }
});
