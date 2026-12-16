# Estado del proyecto

## Hecho
- Fase 0: plan, base MVC de SchoolTask, Docker y Git.
- Fase 1 (Sprint 1): esquema SQL UNIOR (`schooltask.sql`), configuración de escala 0–100 (aprobado con 51), autenticación por correo o código sin registro público, bloqueo por intentos fallidos, cambio obligatorio de contraseña tras creación/restablecimiento, control de roles (`estudiante`, `docente`, `administrativo`), gestión de usuarios, perfil con foto JPG/PNG/WebP (o iniciales) y estilos adaptables.
- Fase 2 (Sprint 2): CRUD de materias (con semestre y color), módulos y ofertas (con detección de choques horarios por docente), inscripciones manuales y por CSV, carga de notas por docente (`borrador`/`observada` → `enviada`), bandeja de validación/observación administrativa y seeder del Anexo G (`database/seeders/seed.php`: 49 usuarios, 43 materias, 3 módulos II/2026, 48 ofertas sin choques, Auditoría de Sistemas sin docente, Taller de Grado cierra 2026-12-23, notas en los 4 estados y rectificación).
- Fase 3 (Sprint 3): consulta individual del estudiante (`/mis-calificaciones`), filtros por gestión y módulo, registro automático de `primera_vista_en` e historial imprimible.
- Fase 4 (Sprint 4): rectificación transaccional con motivo obligatorio conservando `valor_original` y trazabilidad en `auditoria_notas`, los 4 reportes administrativos (Acta, Historial, Estado de publicación con días hábiles, Auditoría) en pantalla, CSV e imprimible, y suite completa en PHPUnit (`tests/NotasUniorTest.php` con PF-01 a PF-14 y pruebas extra de control de acceso).
- Fase 5 (Sprint 5): retiro del código legado de SchoolTask (tareas, partes, tutores, tutelados, vínculos, invitaciones, registro público y correo SMTP), identidad visual institucional UNIOR (`public/img/logo-unior-white.webp`), compilación de assets con Vite (`npm run build`), actualización de `docker/respaldo.sh`, listado de `credenciales-demo.txt`, actualización de `docs/referencia/perfil.md` (sin menciones a Laravel fuera de antecedentes) y revisión de interfaz móvil.
- Ajuste para demostración (8.º semestre y parciales 35/35/30):
  - Ponderación de notas en `parcial_1` (35%), `parcial_2` (35%) y `examen_final` (30%) con cálculo automático de la nota final entera (0–100) en registro, publicación, rectificación, consulta del estudiante, impresión y reportes CSV.
  - Seeder enfocado exclusivamente en **8.º semestre** (1 administrativo, 2 docentes, 6 estudiantes, 6 materias/ofertas de 8.º semestre, 12 notas publicadas, 1 rectificada, borradores listos para publicar en 1 clic y materias sin cargar).
  - Publicación directa por el docente (`POST /api/docente/publicar`) con registro automático de **abandono (0)** para estudiantes cuyos tres cuadros permanezcan vacíos al momento de publicar; Coordinación conserva rectificaciones con motivo y auditoría.
  - Retroalimentación visual reforzada en navegación lateral (conteo de publicadas/inscritos, estado por materia y nota final al completar los 3 componentes), tarjetas de estudiante (componentes 1P/2P/EF destacados y Nota Final prominente) y vista docente.
  - Botón **Reiniciar BD a datos por defecto** en `/admin` (`POST /api/admin/reiniciar-bd`) protegido por rol administrativo y CSRF.
  - Menú desplegable de materias en la barra lateral para **docente** y **estudiante**.

## Pendiente
- Revisión manual en teléfono y aplicación de encuesta SUS y mediciones pre/post en la carrera (ver sección 10 de `docs/PLAN.md`).
- Confirmación final con Dirección de Carrera de la escala/nota de aprobación (D2) y formato de los 4 reportes.

## Siguiente
- Despliegue / validación con Dirección de Carrera y recolección de métricas SUS y pre/post.

## Errores conocidos
- Ninguno reportado tras la verificación de rutas HTTP (200 OK en los tres roles), compilación con Vite y suite PHPUnit.

## Pruebas
- `docker exec schooltask_php ./vendor/bin/phpunit --testdox`: **22 pruebas, 288 aserciones, 100 % en verde** (PF-01 a PF-14 + control de acceso + seeder 8.º semestre sin choques + reinicio de BD por administrativo + consistencia de docentes/alumnos/desplegables + acceso rápido en login).
- Compilación de estilos y scripts (`docker exec schooltask_php npm run build`): correcta (`public/build/`).
- Verificación HTTP en vivo (`http://localhost:8082`): inicio de sesión y carga sin errores PHP en vistas de administrativo, docente (incluyendo parciales) y estudiante.

## Comandos útiles
- Levantar entorno: `docker compose up -d --build`
- Cargar esquema SQL: `docker exec -i -e MYSQL_PWD=<root> schooltask_mysql mysql -uroot schooltask < schooltask.sql`
- Poblar datos de demostración: `docker exec schooltask_php php /var/www/html/database/seeders/seed.php` (o usar el botón **Reiniciar BD a datos por defecto** en `/admin`)
  - Administrativo: `admin@demo.test` (`ADM-01`) / `unior2026`
  - Docentes (8.º semestre): `marcelo.vargas@demo.test` / `unior2026`, `patricia.colque@demo.test` / `unior2026`
  - Estudiantes (8.º semestre): `EST-001`..`EST-006` / `unior2026`
- Ejecutar pruebas: `docker exec schooltask_php ./vendor/bin/phpunit`
- Compilar producción: `docker exec schooltask_php npm run prod` (o `npm run dev` en desarrollo)
- Respaldo de BD: `bash docker/respaldo.sh`

## Bitácora
| Fecha | Fase | Qué se hizo | Pruebas |
|---|---|---|---|
| 14/12/2026 | 0 | Plan y paquete de continuación (MVC propio) | No aplica |
| 14/12/2026 | 1–5 | Implementación completa UNIOR Notas, seeder Anexo G, retiro legado y suite PF-01..PF-14 | PHPUnit: 19/19 OK (126 aserciones) |
| 15/12/2026 | Cierre | Logo UNIOR, limpieza de `Materia`, actualización de `docs/referencia/perfil.md` (sin Laravel fuera de antecedentes), verificación HTTP y cierre Git | PHPUnit: 21/21 OK (587 aserciones); Vite build OK |
| 15/12/2026 | Demo | Parciales 35/35/30, seeder 8.º semestre, publicación directa del docente, abandono por cuadros vacíos, retroalimentación en vistas/navegación y reiniciar BD | PHPUnit OK; Vite build OK |
