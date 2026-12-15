import { aplicarColoresMateria } from './modules/comun.js';

aplicarColoresMateria();

document.addEventListener('click', (e) => {
  if (e.target.closest('[data-accion="imprimir"]')) {
    window.print();
  }
});
