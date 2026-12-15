# Prompts para continuar

El sistema usa el MVC propio de SchoolTask (PHP, MySQL, Sass, Vite), Docker y Git. No usa Laravel.

## Antes de abrir el chat (una sola vez, en tu equipo)

Necesitas Git (con nombre y correo configurados) y zip. Docker lo necesitas para arrancar el sistema.

1. Crea una carpeta nueva y descomprime ahí `continuar.zip` y, junto al script, `fotos.zip`:
   ```bash
   mkdir -p ~/Proyectos/Notas-UNIOR && cd ~/Proyectos/Notas-UNIOR
   unzip ~/Descargas/continuar.zip
   cp ~/Descargas/fotos.zip .
   bash crear-notas.sh
   ```
2. Eso crea `Notas/` (con Git y las fotos en `database/seeders/fotos/`) y `Notas.zip`.
3. Arranca la base heredada, para cerrar la Fase 0:
   ```bash
   cd Notas
   cp .env.example .env
   sed -i "s/^DB_PASS=.*/DB_PASS=$(head -c 16 /dev/urandom | od -An -tx1 | tr -d ' \n')/" .env
   sed -i "s/^MYSQL_ROOT_PASSWORD=.*/MYSQL_ROOT_PASSWORD=$(head -c 16 /dev/urandom | od -An -tx1 | tr -d ' \n')/" .env
   docker compose up -d --build
   ```
   Abre http://localhost:8082. Las fotos no van en Git ni en el zip del chat.

## Prompt 1: empezar o continuar (adjunta Notas.zip)

```
Continuamos el sistema web de notas UNIOR. Adjunto Notas.zip.

1. Descomprime y lee primero docs/PLAN.md y docs/ESTADO.md, y revisa git log.
   Consulta docs/referencia/ solo en lo que necesites.
2. Trabaja únicamente en la Fase {{N}} del plan.
3. Todo el proyecto vive en Notas/. Es el MVC propio de SchoolTask: sin Laravel.
   Retira el código viejo (tareas, partes, tutores) fase por fase, cuando su
   reemplazo funcione.
4. Decisiones D2 a D7: {{"acepto las propuestas" o los cambios}}.
5. El proyecto debe arrancar con Docker. Escribe las pruebas de la fase con el
   código PF del Anexo E (PHPUnit) y ejecútalas. Si no puedes ejecutar algo (por
   ejemplo Docker), dilo claramente y dame los comandos para comprobarlo yo.
6. Usa Git: commits pequeños y descriptivos en español. No reescribas la
   historia ni subas .env, vendor, node_modules o fotos.
7. No agregues funciones fuera del alcance. Si falta un dato o el perfil y el
   plan se contradicen, pregúntame antes de decidir.
8. Al terminar, aplica el Prompt 2 de docs/PROMPTS.md.
```

## Prompt 2: terminar la sesión

```
Cierra la sesión para continuar en otro chat:

1. Actualiza docs/ESTADO.md: hecho, pendiente, siguiente fase, errores
   conocidos, resultado real de las pruebas (pasan, fallan o no se
   ejecutaron), comandos para levantar con Docker y decisiones nuevas.
2. Actualiza docs/PLAN.md solo si cambió alguna decisión.
3. Haz commit de todo y confirma que git status queda limpio.
4. Genera Notas.zip con la carpeta Notas/ completa, incluidos .git, vendor/,
   composer.lock, package-lock.json y .env.example. Excluye node_modules,
   .env, logs, caché, respaldos, public/build, fotos y otros .zip.
5. Comprueba que el zip se descomprime bien y entrégamelo con git log
   --oneline de esta sesión, un resumen de cinco líneas como máximo y el
   prompt exacto para el siguiente chat.
```

Si el chat se alarga, pide el Prompt 2 antes de terminar la fase.
Para actualizar tu carpeta, descomprime el nuevo Notas.zip junto a la anterior
(conserva tu `.env` y tus fotos) y revisa `git log`.
