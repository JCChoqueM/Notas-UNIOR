import { activarCierres, aplicarColoresMateria, post, toast } from './modules/comun.js';

activarCierres();
aplicarColoresMateria();

const formLote = document.querySelector('#form-notas-lote');
const dlgSolicitud = document.querySelector('#dlg-solicitar-rectificacion');
const formSolicitud = document.querySelector('#form-solicitar-rectificacion');

function parsearComponente(raw) {
  const txt = String(raw ?? '').trim();
  if (txt === '') return { ok: true, val: null };
  if (!/^\d+$/.test(txt)) return { ok: false, val: null };
  const n = Number(txt);
  if (n < 0 || n > 100) return { ok: false, val: null };
  return { ok: true, val: n };
}

function resumenComponentes(p1Raw, p2Raw, efRaw) {
  const r1 = parsearComponente(p1Raw);
  const r2 = parsearComponente(p2Raw);
  const r3 = parsearComponente(efRaw);
  if (!r1.ok || !r2.ok || !r3.ok) {
    return { valid: false, llenos: 0, final: null, puntos: 0, peso: 0 };
  }
  let llenos = 0;
  let puntos = 0;
  let peso = 0;
  if (r1.val !== null) { llenos++; puntos += (r1.val * 35) / 100; peso += 35; }
  if (r2.val !== null) { llenos++; puntos += (r2.val * 35) / 100; peso += 35; }
  if (r3.val !== null) { llenos++; puntos += (r3.val * 30) / 100; peso += 30; }
  const final = llenos === 3 ? Math.round(puntos) : null;
  return {
    valid: true,
    llenos,
    final,
    puntos: Math.round(puntos * 10) / 10,
    peso,
  };
}

function actualizarCeldaFinal(fila, info) {
  const celdaFinal = fila.querySelector('.js-nota-final');
  const celdaRes = fila.querySelector('.js-nota-resultado');
  if (!celdaFinal) return;

  if (!info.valid || info.llenos === 0) {
    celdaFinal.textContent = '—';
    celdaFinal.classList.remove('aprobada', 'reprobada');
    if (celdaRes) celdaRes.textContent = info.valid ? 'Sin evaluar' : 'Valor inválido';
    return;
  }

  if (info.final === null) {
    celdaFinal.textContent = info.puntos.toFixed(1);
    celdaFinal.classList.remove('aprobada', 'reprobada');
    if (celdaRes) celdaRes.textContent = `de ${info.peso} pts (${info.llenos}/3)`;
    return;
  }

  const aprobado = info.final >= 51;
  celdaFinal.textContent = String(info.final);
  celdaFinal.classList.toggle('aprobada', aprobado);
  celdaFinal.classList.toggle('reprobada', !aprobado);
  if (celdaRes) celdaRes.textContent = aprobado ? 'Aprobado' : 'Reprobado';
}

document.addEventListener('input', (e) => {
  if (!e.target.matches('.js-p1, .js-p2, .js-ef')) return;
  const fila = e.target.closest('tr');
  if (!fila) return;
  const p1 = fila.querySelector('.js-p1')?.value;
  const p2 = fila.querySelector('.js-p2')?.value;
  const ef = fila.querySelector('.js-ef')?.value;
  actualizarCeldaFinal(fila, resumenComponentes(p1, p2, ef));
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
      actualizarCeldaFinal(fila, resumenComponentes(res.nota.parcial_1, res.nota.parcial_2, res.nota.examen_final));
      const badge = fila.querySelector('.js-estado-badge');
      if (badge) {
        const llenos = Number(res.nota.componentes_llenos ?? 0);
        if (res.nota.estado === 'publicada') {
          badge.textContent = llenos === 3 ? 'Publicada' : `Parcial (${llenos}/3)`;
          badge.className = 'est js-estado-badge ' + (llenos === 3 ? 'est-aprobada' : 'est-hecha');
        } else if (res.nota.estado === 'observada') {
          badge.textContent = 'Observada';
          badge.className = 'est js-estado-badge est-devuelta';
        } else {
          badge.textContent = llenos > 0 && llenos < 3 ? `Borrador (${llenos}/3)` : 'Borrador';
          badge.className = 'est js-estado-badge est-pendiente';
        }
      }
    }
    return;
  }

  const btnParciales = e.target.closest('#btn-publicar-parciales');
  if (btnParciales) {
    btnParciales.disabled = true;
    const fd = formLote ? new FormData(formLote) : new FormData();
    fd.set('oferta_id', btnParciales.dataset.ofertaId || '');
    const res = await post('/api/docente/publicar-parciales', fd);
    btnParciales.disabled = false;
    toast(res.mensaje, !res.ok);
    if (res.ok) {
      setTimeout(() => location.reload(), 600);
    }
    return;
  }

  const btnPublicar = e.target.closest('#btn-publicar-notas');
  if (btnPublicar) {
    let vacios = 0;
    let incompletos = 0;
    if (formLote) {
      formLote.querySelectorAll('tbody tr').forEach((fila) => {
        const ip1 = fila.querySelector('.js-p1');
        const ip2 = fila.querySelector('.js-p2');
        const ief = fila.querySelector('.js-ef');
        if (!ip1 || !ip2 || !ief) return;
        const c1 = ip1.value.trim() !== '';
        const c2 = ip2.value.trim() !== '';
        const c3 = ief.value.trim() !== '';
        if (!c1 && !c2 && !c3) vacios++;
        else if (!(c1 && c2 && c3)) incompletos++;
      });
    }
    const detalles = [];
    if (vacios > 0) detalles.push(`${vacios} estudiante(s) sin notas se marcarán como ABANDONO (0)`);
    if (incompletos > 0) detalles.push(`${incompletos} estudiante(s) con parciales faltantes recibirán 0 en las evaluaciones sin rendir`);
    const yaEntregada = btnPublicar.dataset.entregada === '1';
    const aviso = detalles.length > 0
      ? `Al entregar el acta final: ${detalles.join(' y ')}. ¿Deseas continuar?`
      : (yaEntregada
        ? '¿Guardar y actualizar el acta final entregada?'
        : '¿Entregar el acta final? Las notas quedarán publicadas y tendrás 7 días para editarlas directamente antes de requerir rectificación de Coordinación.');
    if (!window.confirm(aviso)) {
      return;
    }
    btnPublicar.disabled = true;
    const fd = formLote ? new FormData(formLote) : new FormData();
    fd.set('oferta_id', btnPublicar.dataset.ofertaId || '');
    const res = await post('/api/docente/publicar', fd);
    btnPublicar.disabled = false;
    toast(res.mensaje, !res.ok);
    if (res.ok) {
      setTimeout(() => location.reload(), 600);
    }
    return;
  }

  const btnSol = e.target.closest('.js-solicitar-rectificacion');
  if (btnSol && dlgSolicitud && formSolicitud) {
    formSolicitud.reset();
    document.querySelector('#sol-nota-id').value = btnSol.dataset.notaId || '';
    document.querySelector('#sol-estudiante').textContent = btnSol.dataset.estudiante || '';
    document.querySelector('#sol-actual').textContent = btnSol.dataset.valor || '0';
    document.querySelector('#sol-p1').value = btnSol.dataset.p1 || '0';
    document.querySelector('#sol-p2').value = btnSol.dataset.p2 || '0';
    document.querySelector('#sol-ef').value = btnSol.dataset.ef || '0';
    document.querySelector('#sol-preview').textContent = btnSol.dataset.valor || '—';
    dlgSolicitud.showModal();
  }
});

formSolicitud?.addEventListener('input', () => {
  const info = resumenComponentes(
    document.querySelector('#sol-p1')?.value,
    document.querySelector('#sol-p2')?.value,
    document.querySelector('#sol-ef')?.value
  );
  const prev = document.querySelector('#sol-preview');
  if (prev) {
    prev.textContent = info.final !== null ? String(info.final) : '—';
  }
});

formSolicitud?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const res = await post('/api/docente/solicitar-rectificacion', new FormData(formSolicitud));
  toast(res.mensaje, !res.ok);
  if (res.ok) {
    dlgSolicitud.close();
    setTimeout(() => location.reload(), 600);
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
