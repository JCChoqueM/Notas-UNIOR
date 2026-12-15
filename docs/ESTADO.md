# Estado del proyecto

## Hecho
- Fase 0 (plan): análisis, PLAN.md y decisión D1 = MVC propio de SchoolTask, sin Laravel.
- Paquete de continuación corregido: `crear-notas.sh` ya no instala Laravel.

## Pendiente
- Ejecutar `bash crear-notas.sh` (crea `Notas/` con la base de SchoolTask, `.env.example`, `.gitignore`, Git y `Notas.zip`).
- Comprobar en tu equipo que `docker compose up -d --build` arranca la base heredada (cierra la Fase 0).
- Confirmar D2 a D7 (PLAN.md, sección 2) antes de la Fase 1.

## Siguiente
- Fase 1 (Sprint 1).

## Notas
- `esquema.sql` se copia como `schooltask.sql`, que es el nombre que espera `docker-compose.yml`.
- Las fotos no van en Git. Se copian a `Notas/database/seeders/fotos/`.
- Horarios en `docs/referencia/horarios.csv`.

## Bitácora
| Fecha | Fase | Qué se hizo | Pruebas |
|---|---|---|---|
| 14/12/2026 | 0 | Plan y paquete de continuación (MVC propio) | No aplica |
