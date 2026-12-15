import { activarCierres, post, toast } from './modules/comun.js';

activarCierres();

const dlgUsuario = document.querySelector('#dlg-usuario');
const formUsuario = document.querySelector('#form-usuario');
const dlgReset = document.querySelector('#dlg-reset-pass');
const formReset = document.querySelector('#form-reset-pass');
const rolSelect = document.querySelector('#u-rol');
const grupoSemestre = document.querySelector('#grupo-semestre');
const grupoActivo = document.querySelector('#grupo-activo');
const grupoPass = document.querySelector('#grupo-password');

function actualizarCamposRol() {
  if (!rolSelect || !grupoSemestre) return;
  grupoSemestre.hidden = rolSelect.value !== 'estudiante';
}

rolSelect?.addEventListener('change', actualizarCamposRol);

document.querySelector('#btn-nuevo-usuario')?.addEventListener('click', () => {
  formUsuario.reset();
  document.querySelector('#u-id').value = '';
  document.querySelector('#dlg-usuario-titulo').textContent = 'Nuevo usuario';
  grupoActivo.hidden = true;
  grupoPass.hidden = false;
  document.querySelector('#u-password').required = true;
  actualizarCamposRol();
  dlgUsuario.showModal();
});

document.addEventListener('click', (e) => {
  const btnEditar = e.target.closest('.js-editar-usuario');
  if (btnEditar) {
    document.querySelector('#u-id').value = btnEditar.dataset.id || '';
    document.querySelector('#u-nombre').value = btnEditar.dataset.nombre || '';
    document.querySelector('#u-email').value = btnEditar.dataset.email || '';
    document.querySelector('#u-codigo').value = btnEditar.dataset.codigo || '';
    document.querySelector('#u-rol').value = btnEditar.dataset.rol || 'estudiante';
    document.querySelector('#u-semestre').value = btnEditar.dataset.semestre || '';
    document.querySelector('#u-activo').value = btnEditar.dataset.activo || '1';
    document.querySelector('#dlg-usuario-titulo').textContent = 'Editar usuario';
    grupoActivo.hidden = false;
    grupoPass.hidden = true;
    document.querySelector('#u-password').required = false;
    actualizarCamposRol();
    dlgUsuario.showModal();
    return;
  }

  const btnReset = e.target.closest('.js-reset-pass');
  if (btnReset) {
    formReset.reset();
    document.querySelector('#rp-id').value = btnReset.dataset.id || '';
    document.querySelector('#rp-nombre').textContent = btnReset.dataset.nombre || '';
    dlgReset.showModal();
  }
});

formUsuario?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const id = document.querySelector('#u-id').value;
  const url = id ? '/api/admin/usuario/actualizar' : '/api/admin/usuario';
  const res = await post(url, new FormData(formUsuario));
  toast(res.mensaje, !res.ok);
  if (res.ok) {
    dlgUsuario.close();
    setTimeout(() => location.reload(), 500);
  }
});

formReset?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const res = await post('/api/admin/usuario/password', new FormData(formReset));
  toast(res.mensaje, !res.ok);
  if (res.ok) {
    dlgReset.close();
    setTimeout(() => location.reload(), 500);
  }
});
