import { aplicarColoresMateria, post, toast } from './modules/comun.js';

aplicarColoresMateria();

document.querySelectorAll('.color-swatch[data-color]').forEach((btn) => {
  btn.style.backgroundColor = btn.dataset.color;
});

const form = document.querySelector('#form-materia');
const colorInput = document.querySelector('#m-color');
const btnCancelar = document.querySelector('#btn-cancelar-materia');
const tituloForm = document.querySelector('#titulo-form-materia');

function seleccionarColor(hex) {
  if (colorInput) colorInput.value = hex;
  document.querySelectorAll('.color-swatch').forEach((b) => {
    b.classList.toggle('activo', b.dataset.color?.toLowerCase() === hex.toLowerCase());
  });
}

document.addEventListener('click', async (e) => {
  const swatch = e.target.closest('.color-swatch');
  if (swatch) {
    seleccionarColor(swatch.dataset.color || '#9e0b0f');
    return;
  }

  const btnEditar = e.target.closest('.js-editar-materia');
  if (btnEditar) {
    document.querySelector('#m-id').value = btnEditar.dataset.id || '';
    document.querySelector('#m-nombre').value = btnEditar.dataset.nombre || '';
    document.querySelector('#m-semestre').value = btnEditar.dataset.semestre || '1';
    seleccionarColor(btnEditar.dataset.color || '#9e0b0f');
    tituloForm.textContent = 'Editar materia';
    btnCancelar.hidden = false;
    window.scrollTo({ top: 0, behavior: 'smooth' });
    return;
  }

  const btnEliminar = e.target.closest('.js-eliminar-materia');
  if (btnEliminar) {
    if (!window.confirm(`¿Eliminar la materia "${btnEliminar.dataset.nombre}"?`)) return;
    const res = await post('/api/admin/materia/eliminar', { id: btnEliminar.dataset.id });
    toast(res.mensaje, !res.ok);
    if (res.ok) setTimeout(() => location.reload(), 500);
  }
});

colorInput?.addEventListener('input', () => seleccionarColor(colorInput.value));

btnCancelar?.addEventListener('click', () => {
  form.reset();
  document.querySelector('#m-id').value = '';
  seleccionarColor('#9e0b0f');
  tituloForm.textContent = 'Nueva materia';
  btnCancelar.hidden = true;
});

form?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const id = document.querySelector('#m-id').value;
  const url = id ? '/api/admin/materia/actualizar' : '/api/admin/materia';
  const res = await post(url, new FormData(form));
  toast(res.mensaje, !res.ok);
  if (res.ok) setTimeout(() => location.reload(), 500);
});
