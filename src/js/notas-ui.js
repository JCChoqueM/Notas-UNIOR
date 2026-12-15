import { aplicarColoresMateria, post, toast } from './modules/comun.js';

aplicarColoresMateria();

document.addEventListener('click', async (e) => {
  if (e.target.closest('[data-accion="imprimir"]')) {
    window.print();
    return;
  }

  const btnReiniciar = e.target.closest('#btn-reiniciar-bd');
  if (btnReiniciar) {
    if (!window.confirm('¿Reiniciar toda la base de datos a los datos de demostración de 8.º semestre? Se perderán los cambios recientes.')) {
      return;
    }
    btnReiniciar.disabled = true;
    const res = await post('/api/admin/reiniciar-bd', {});
    btnReiniciar.disabled = false;
    toast(res.mensaje, !res.ok);
    if (res.ok) {
      setTimeout(() => location.reload(), 700);
    }
  }
});
