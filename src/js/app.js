const mobileMenu = document.querySelector('#mobile-menu');
const cerrarMenuBtn = document.querySelector('#cerrar-menu');
const sidebar = document.querySelector('.sidebar');
const backdrop = document.querySelector('#sidebar-backdrop');

function abrirMenu() {
  if (!sidebar) return;
  sidebar.classList.add('mostrar');
  backdrop?.classList.add('mostrar');
  document.body.classList.add('menu-abierto');
  mobileMenu?.setAttribute('aria-expanded', 'true');
}

function cerrarMenu() {
  if (!sidebar) return;
  sidebar.classList.remove('mostrar');
  backdrop?.classList.remove('mostrar');
  document.body.classList.remove('menu-abierto');
  mobileMenu?.setAttribute('aria-expanded', 'false');
}

if (mobileMenu) {
  mobileMenu.addEventListener('click', abrirMenu);
}
if (cerrarMenuBtn) {
  cerrarMenuBtn.addEventListener('click', cerrarMenu);
}
if (backdrop) {
  backdrop.addEventListener('click', cerrarMenu);
}
sidebar?.querySelectorAll('.sidebar-nav a').forEach((enlace) => {
  enlace.addEventListener('click', cerrarMenu);
});

// Colores de materias y acordeón desplegable en la barra lateral (docente / estudiante)
sidebar?.querySelectorAll('.sidebar-sublista [data-color]').forEach((el) => {
  const c = el.dataset.color || '';
  if (/^#[0-9a-f]{6}$/i.test(c)) {
    el.style.setProperty('--materia-color', c);
  }
});

document.addEventListener('click', (e) => {
  const toggleBtn = e.target.closest('[data-toggle-sublista]');
  if (!toggleBtn) return;
  const grupo = toggleBtn.closest('.sidebar-grupo');
  const sublista = grupo?.querySelector('.sidebar-sublista');
  if (!grupo || !sublista) return;
  const abrir = !grupo.classList.contains('abierto');
  grupo.classList.toggle('abierto', abrir);
  toggleBtn.setAttribute('aria-expanded', String(abrir));
  sublista.hidden = !abrir;
});

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && sidebar?.classList.contains('mostrar')) {
    cerrarMenu();
  }
});

window.addEventListener('resize', () => {
  if (window.innerWidth >= 768) {
    cerrarMenu();
  }
});

// Mostrar / ocultar contraseñas en cualquier formulario que tenga .btn-ver-pass
document.addEventListener('click', (e) => {
  const btn = e.target.closest('.btn-ver-pass');
  if (!btn) return;
  const input = btn.closest('.campo-pass')?.querySelector('input');
  if (!input) return;
  const ver = input.type === 'password';
  input.type = ver ? 'text' : 'password';
  btn.setAttribute('aria-pressed', String(ver));
  btn.setAttribute('aria-label', ver ? 'Ocultar contraseña' : 'Ver contraseña');
});

// Autocompletado de usuarios demo en la pantalla de inicio de sesión
document.addEventListener('click', (e) => {
  const demoBtn = e.target.closest('[data-demo-user]');
  if (!demoBtn) return;

  const form = document.querySelector('.auth-pagina.login form');
  const inputIdent = document.querySelector('#identificador');
  const inputPass = document.querySelector('#password');
  const autoSubmit = document.querySelector('#demo-auto-submit');
  if (!form || !inputIdent || !inputPass) return;

  inputIdent.value = demoBtn.dataset.demoUser || '';
  inputPass.value = demoBtn.dataset.demoPass || '';

  document.querySelectorAll('[data-demo-user].activo').forEach((b) => b.classList.remove('activo'));
  demoBtn.classList.add('activo');

  [inputIdent, inputPass].forEach((el) => {
    el.classList.remove('campo-autocompletado');
    void el.offsetWidth;
    el.classList.add('campo-autocompletado');
  });

  if (autoSubmit?.checked) {
    form.requestSubmit ? form.requestSubmit() : form.submit();
  } else {
    form.querySelector('input[type="submit"]')?.focus();
  }
});
