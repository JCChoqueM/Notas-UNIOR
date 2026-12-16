# Plan: Sistema web de notas UNIOR (sobre la base de SchoolTask)

Estado: **plan, sin programar**. Fuente de requisitos: el perfil de Julio Cesar Choque Mamani (apartados 1.3, 1.6, 2.5, 3.3 y Anexos E y G).

## 1. Qué debe cumplir el software

- Módulos: usuarios y roles, registro de notas por materia y módulo, consulta del estudiante y reportes.
- Roles: estudiante, docente y administrativo. Contraseñas con hash, cierre de sesión y cada estudiante ve solo sus notas.
- Flujo: el docente carga en borrador (1.er parcial 35%, 2.do parcial 35% y examen final 30%), se valida rango e inscripción y el docente publica directamente (los cuadros vacíos al publicar se consideran abandono con nota 0); Coordinación realiza rectificaciones posteriores con motivo y auditoría.
- Rectificación: solo usuario autorizado, con motivo, usuario, fecha, valor anterior y nuevo, sin borrar el original.
- Tecnología: PHP con MVC propio, MySQL, Sass, Vite y Docker. Adaptable a teléfono.
- Aceptación: 100 % de pruebas críticas y de control de acceso, al menos 90 % del total, SUS de 68 o más.
- **Fuera de alcance:** asistencia, pagos, inscripción en línea, integración con otros sistemas y certificados legalizados.

## 2. Decisiones (valor propuesto; confirmar D2 a D7 antes de la Fase 1)

| # | Decisión | Propuesta |
|---|---|---|
| D1 | Framework | **Decidido: se mantiene el MVC propio de SchoolTask. Sin Laravel.** |
| D2 | Escala de notas | Entero de 0 a 100, aprobado con 51. **El perfil no lo define.** En configuración. |
| D3 | Qué nota se registra | Tres componentes ponderados por materia y módulo: 1.er parcial (35%), 2.do parcial (35%) y examen final (30%), calculando la nota final entera (0–100). |
| D4 | Quién publica y rectifica | El docente publica directamente sus actas; el administrativo (Coordinación) realiza rectificaciones posteriores con motivo y auditoría. |
| D5 | Acceso | Correo o código de estudiante. Sin registro público: las cuentas las crea el administrativo. |
| D6 | Correo SMTP | No obligatorio. El administrativo restablece contraseñas y se obliga a cambiarlas al entrar. |
| D7 | Datos de demostración | Personas ficticias (2 docentes y 6 estudiantes de 8.º semestre, más 1 administrativo); materias, turnos y fechas reales de 8.º semestre del Anexo G para demostración ágil, con botón de reinicio en panel administrativo. |

El perfil todavía nombra Laravel: corregirlo (sección 10).

## 3. Reutilización

| Parte actual | Acción | En el sistema nuevo |
|---|---|---|
| `Router`, `ActiveRecord`, `includes/` (sesión, CSRF, CSP) | Reutilizar | Base del sistema |
| `Usuario` (ya tiene `rol`), `ConPassword` | Adaptar | Una tabla `usuarios` para los tres roles |
| `IntentoLogin` (5 intentos, 30 s) | Reutilizar | Igual |
| `LoginController`, `PerfilController` | Adaptar | Sin registro público |
| Vistas PHP: layout, sidebar, barra, alertas, login, perfil | Adaptar | Menú según rol, avatar con foto |
| `src/scss`, `vite.config.js`, plugin SCSS | Reutilizar | `_tarjeta-tarea` pasa a tarjeta de materia |
| `src/js/app.js`, `modules/comun.js` | Reutilizar | Sin cambios de fondo |
| `materias.js`, `tutelados.js` | Adaptar | Gestión de materias y usuarios |
| `Materia`, `MateriaController` | Adaptar | Con semestre, sin materias escolares |
| Aprobar o devolver partes, `Historial` | Reaprovechar la idea | Validar u observar notas, auditoría |
| `docker/`, `docker-compose.yml`, respaldos | Adaptar | Nombres nuevos |
| Tareas, partes, nivel Personal, vínculos, invitaciones, registro y correo de confirmación | **Eliminar** | Fuera del alcance |

El código viejo se retira fase por fase, cuando su reemplazo funcione.

## 4. Modelo de datos

| Tabla | Campos principales |
|---|---|
| `usuarios` | nombre, email, codigo, password, rol, semestre, foto, activo, debe_cambiar_password |
| `materias` | nombre, semestre, color |
| `modulos` | gestion, numero, fecha_inicio, fecha_fin |
| `ofertas` | materia_id, modulo_id, docente_id (puede ser nulo), turno, hora_inicio, hora_fin, aula, fecha_cierre |
| `inscripciones` | oferta_id, estudiante_id (par único) |
| `notas` | inscripcion_id (único), valor, estado, observacion, cargada_por, enviada_en, validada_por, publicada_en, primera_vista_en |
| `auditoria_notas` | nota_id, usuario_id, accion, valor_anterior, valor_nuevo, motivo, created_at (solo se inserta) |

Estados de la nota:

`borrador` → `enviada` → `publicada`, y desde `enviada` → `observada` → `enviada`.

- El docente edita solo en `borrador` u `observada`, y solo en sus ofertas.
- El estudiante ve solo `publicada`.
- Una nota publicada cambia únicamente por rectificación, con motivo obligatorio, dentro de una transacción.

## 5. Pantallas

- **Estudiante:** mis calificaciones (filtro por gestión y módulo), historial imprimible, perfil.
- **Docente:** mis materias, lista de inscritos con carga de notas (1P/2P/EF), publicación directa (marcando vacíos como abandono con 0) y retroalimentación en tarjetas y barra lateral.
- **Administrativo:** usuarios, materias, módulos y ofertas, inscripciones (manual y CSV), rectificaciones y auditoría, reportes.
- **Reportes** (CSV y vista para imprimir; el perfil no los especifica, confirmar con la carrera):
  1. Acta por materia y módulo.
  2. Historial por estudiante.
  3. Estado de publicación por módulo, con días hábiles entre cierre y publicación (indicador 1.1).
  4. Auditoría de cambios.

`primera_vista_en` es un apoyo opcional: no reemplaza el cuestionario del Anexo A.

## 6. Seguridad

Comprobación de rol (`exigirRol`) y de propiedad del registro en cada controlador (no basta ocultar botones), CSRF, validación en servidor, restricción `CHECK` de 0 a 100, mensaje genérico en el login, sesión regenerada, usuarios inactivos sin acceso, fotos solo JPG, PNG o WebP con tamaño limitado.

## 7. Datos de demostración

Del Anexo G: gestión II/2026, 3 módulos y 48 ofertas (17, 18 y 13). Auditoría de Sistemas queda sin docente. Taller de Grado cierra el 23/12/2026.

Fotos: 18 personas distintas (se descartan copias repetidas). No viajan en el zip: van en `database/seeders/fotos/` de tu equipo y, si falta una, se muestran las iniciales. Los horarios están en `docs/referencia/horarios.csv`.

| Docentes (con foto) | Estudiantes (con foto) |
|---|---|
| docente-01 Marcelo Vargas | estudiante-01 Diego Mamani |
| docente-02 Álvaro Quispe | estudiante-02 Kevin Choque |
| docente-03 Sergio Rojas | estudiante-03 Rodrigo Apaza |
| docente-04 Daniel Ticona | estudiante-04 Camila Flores |
| docente-05 Patricia Colque | estudiante-05 Noelia Huanca |
| docente-06 Verónica Salinas | estudiante-06 Daniela Cruz |
| docente-07 Lucía Arancibia | estudiante-07 Valeria Nina |
| docente-08 Carla Montaño | estudiante-08 Andrea Poma |
| | estudiante-09 Fabiola Zurita |
| | estudiante-10 Mariana Condori |

Además: 1 administrativo y unos 30 estudiantes sin foto (iniciales). Correos `@demo.test`. Con 8 docentes se cubren las 48 ofertas sin choques de horario (comprobarlo en el seeder). Debe haber notas en los cuatro estados y al menos una rectificación.

## Carpeta, Docker y Git

```
Notas/
  controllers/ models/ views/ includes/ src/ public/   estructura actual
  docker/  docker-compose.yml
  tests/                          PHPUnit
  docs/                           PLAN, ESTADO, PROMPTS y referencia/
  database/seeders/fotos/         fuera de Git
```

- **Docker:** `docker compose up -d --build` desde la Fase 0 (arranca la base heredada).
- **Git:** rama `main`, commits pequeños en español y etiqueta `fase-N` al cerrar cada fase. Fuera del repositorio: `.env`, `vendor/`, `node_modules/`, fotos y respaldos.

## 8. Fases (alineadas con los sprints del apartado 3.3)

| Fase | Sprint | Entrega | Listo cuando |
|---|---|---|---|
| 0 | Sprint 0 | Plan, decisiones, carpeta `Notas/`, base de SchoolTask y Git | Arranca con Docker y `vendor/` disponible |
| 1 | Sprint 1 | `docker compose up` funcionando, estilos portados, login, roles, usuarios, perfil | PF-01, 02, 03, 04, 11 |
| 2 | Sprint 2 | Materias, módulos, ofertas, inscripciones, carga, validación, seeders | PF-05, 06, 13 |
| 3 | Sprint 3 | Consulta del estudiante | PF-07, 08, 14 |
| 4 | Sprint 4 | Rectificación, auditoría, reportes, pruebas completas | PF-09, 10 y PF-01 a 14 en verde |
| 5 | Sprint 5 | Ajustes, teléfono, manual, despliegue, respaldo | PF-12; preparado para aplicar SUS |

## 9. Pruebas

Cada caso del Anexo E será una prueba automática con su código en PHPUnit (`test_pf01_...`). PF-12 se revisa además a mano en teléfono. PF-14 en desarrollo se comprueba contra datos de prueba; con datos reales se coteja con el registro firmado.

Pruebas extra de acceso: docente que intenta editar una oferta ajena, docente que intenta publicar, estudiante que abre reportes, usuario inactivo.

## 10. Para revisar en el perfil y con la carrera

1. Falta definir la escala y la nota de aprobación (D2).
2. Falta definir qué reportes se necesitan.
3. Se dice "autoridad académica o usuario administrativo": conviene fijar quién valida.
4. No cargar notas reales sin autorización (Anexo D).
5. La medición previa debe hacerse **antes** de que los estudiantes usen el sistema, o se pierde el pre-test.
6. Quitar Laravel del perfil en 1.5.2, 2.3, 2.4.3, 2.5, presupuesto y referencias. En los antecedentes se queda, porque describe trabajos de otros.
