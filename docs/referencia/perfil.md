**UNIVERSIDAD PRIVADA DE ORURO**

**UNIOR**

**CARRERA DE INGENIERÍA DE SISTEMAS**


**PERFIL DE PROYECTO**

**DE**

**INVESTIGACIÓN / GRADO**

**Implementación de un sistema web de notas para mejorar el acceso
oportuno a las calificaciones de estudiantes de Ingeniería de Sistemas
de la UNIOR**

Modalidad:

**Trabajo Dirigido**

Presentado por:

**JULIO CESAR CHOQUE MAMANI**

Tutor / Director:

Pendiente de designación institucional

Oruro - Bolivia

2026

**PÁGINA DE APROBACIÓN**

**Título del trabajo:**

Implementación de un sistema web de notas para mejorar el acceso
oportuno a las calificaciones de estudiantes de Ingeniería de Sistemas
de la UNIOR

**Modalidad:**

Trabajo Dirigido

**Autor(es):**

Julio Cesar Choque Mamani

**Tutor / Director:**

Pendiente de designación institucional

**Aprobación:**

\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

Firma del Tutor / Director

Fecha: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

# ÍNDICE DE CONTENIDOS

CAPÍTULO I. GENERALIDADES 5

1.1. Introducción 5

1.2. Planteamiento del problema 6

1.3. Objetivos 8

1.4. Hipótesis (según modalidad) 9

1.5. Justificación 12

1.6. Alcances / Delimitación 14

1.7. Contribución esperada 16

CAPÍTULO II. MARCO DE REFERENCIA 17

2.1. Antecedentes de la investigación / Estado del arte 17

2.2. Marco histórico 18

2.3. Marco conceptual 18

2.4. Marco teórico 19

2.5. Marco tecnológico / Tecnologías y herramientas 22

2.6. Marco normativo 23

CAPÍTULO III. MARCO METODOLÓGICO 27

3.1. Tipo de investigación 27

3.2. Diseño de la investigación / Métodos 27

3.3. Metodología de desarrollo de software / Gestión del proyecto 28

3.4. Población y muestra 29

3.5. Técnicas e instrumentos de recolección de información 29

3.6. Procedimiento, análisis de datos y matriz metodológica 30

TEMARIO TENTATIVO DEL TRABAJO FINAL 32

CRONOGRAMA 33

PRESUPUESTO 34

REFERENCIAS BIBLIOGRÁFICAS 35

ANEXOS 40

Anexo A. Cuestionario de acceso a las calificaciones 40

Anexo B. Escala de usabilidad SUS 41

Anexo C. Guía de entrevista semiestructurada 42

Anexo D. Modelo de solicitud de autorización y consentimiento 43

Anexo E. Lista inicial de pruebas funcionales 44

Anexo F. Matriz de consistencia 45  
Anexo G. Horarios y oferta de asignaturas – Gestión II/2026 47

# ÍNDICE DE TABLAS

Tabla 1. Matriz de Operacionalización de Variables 10

Tabla 2. Matriz Metodológica 31

Tabla 3. Cronograma de Actividades del Proyecto 33

Tabla 4. Presupuesto Detallado del Proyecto 34

Tabla 5. Matriz de Consistencia 45

# ÍNDICE DE FIGURAS / GRÁFICOS

Figura G1. Horario del primer módulo – Gestión II/2026 47  
Figura G2. Horario del segundo módulo – Gestión II/2026 48  
Figura G3. Horario del tercer módulo – Gestión II/2026 49

# LISTA DE ABREVIATURAS Y ACRÓNIMOS

| **Abreviatura / Acrónimo** | **Significado**                                                             |
|----------------------------|-----------------------------------------------------------------------------|
| API                        | Application Programming Interface                                           |
| ATT                        | Autoridad de Regulación y Fiscalización de Telecomunicaciones y Transportes |
| Bs                         | Bolivianos (moneda de Bolivia)                                              |
| CSS                        | Cascading Style Sheets                                                      |
| Est.                       | Estudiante                                                                  |
| HTML                       | HyperText Markup Language                                                   |
| IEC                        | International Electrotechnical Commission                                   |
| ISO                        | International Organization for Standardization                              |
| MDN                        | Mozilla Developer Network (MDN Web Docs)                                    |
| MVC                        | Model-View-Controller (modelo-vista-controlador)                            |
| Obj.                       | Objetivo específico                                                         |
| OCDE                       | Organización para la Cooperación y el Desarrollo Económicos                 |
| PF                         | Prueba funcional (código de los casos del Anexo E)                          |
| PHP                        | PHP: Hypertext Preprocessor                                                 |
| Resp.                      | Responsable                                                                 |
| RUP                        | Rational Unified Process                                                    |
| SQL                        | Structured Query Language                                                   |
| SUS                        | System Usability Scale                                                      |
| TALL                       | Tailwind CSS, Alpine.js, Laravel y Livewire                                 |
| TIC                        | Tecnologías de la Información y la Comunicación                             |
| UML                        | Unified Modeling Language (lenguaje unificado de modelado)                  |
| UNIOR                      | Universidad Privada de Oruro                                                |
| UWE                        | UML-based Web Engineering                                                   |
| XP                         | Extreme Programming                                                         |

# CAPÍTULO I. GENERALIDADES

## 1.1. Introducción

Las calificaciones son información académica relevante para los
estudiantes de educación superior, porque les permiten conocer su
desempeño y planificar la continuidad de sus estudios. La literatura
sobre retroalimentación en educación superior indica que recibir
información oportuna sobre el propio desempeño puede favorecer la
motivación, el aprendizaje y el rendimiento, y que la oportunidad de esa
información sigue siendo un desafío (Williams, 2024). El mismo autor
advierte que “un área que los estudiantes señalan de forma constante
como problemática es la oportunidad de la retroalimentación” (Williams,
2024, p. 477, traducción propia).

Williams (2024) desarrolla este punto en su apartado sobre el momento de
la retroalimentación:

> Para que la retroalimentación sea un recurso de aprendizaje eficaz,
> los estudiantes necesitan saber cómo se han desempeñado y qué
> requieren para mejorar antes de pasar a su siguiente tarea. El momento
> en que se ofrece la retroalimentación es, por tanto, una consideración
> crítica para los docentes y un factor que puede influir
> considerablemente en la eficacia de su entrega. (Williams, 2024, p.
> 484, traducción propia)

En la carrera de Ingeniería de Sistemas de la Universidad Privada de
Oruro (UNIOR), organizada por módulos de corta duración, conocer la
calificación al concluir cada módulo es especialmente importante para
que el estudiante dé seguimiento a su avance. Sin embargo, la carrera no
dispone actualmente de un canal oficial y remoto para consultar las
calificaciones, lo que puede generar demoras e incertidumbre.

Las instituciones de educación superior administran una gran cantidad de
datos académicos, y la forma en que los organizan y los ponen a
disposición influye en la calidad del servicio que ofrecen. Las
tecnologías de la información y la comunicación (TIC) han convertido a
las aplicaciones web en un medio habitual para consultar información
desde cualquier lugar y a cualquier hora, sin instalar programas
adicionales ni depender de la presencia física. En Bolivia, a diciembre
de 2025 la penetración del internet móvil alcanzó 98 líneas con acceso a
internet por cada 100 habitantes (Autoridad de Regulación y
Fiscalización de Telecomunicaciones y Transportes \[ATT\], 2026); la
cifra cuenta líneas y no personas, porque un mismo usuario puede tener
más de una, pero indica que servicios de este tipo pueden llegar a la
mayoría de los estudiantes. Entre las funciones de estas aplicaciones
figura la gestión y consulta de calificaciones, de modo que quien
registra las notas y quien las consulta trabajen sobre un mismo canal.

El presente Trabajo Dirigido propone implementar un sistema web de notas
para mejorar el acceso oportuno de los estudiantes de la carrera a sus
calificaciones. El sistema apoyará el registro, la gestión y la consulta
de las notas, bajo una arquitectura cliente-servidor con control de
acceso por roles, y su efecto se evaluará mediante una medición del
acceso oportuno antes y otra después de su puesta en funcionamiento.

El perfil se organiza en tres capítulos. En el Capítulo I se presentan
las generalidades: el planteamiento del problema, los objetivos, la
operacionalización de variables, la justificación, los alcances y la
contribución esperada. En el Capítulo II se reúne el marco de
referencia, con los antecedentes, el marco conceptual, el marco teórico,
el tecnológico y el normativo. En el Capítulo III se expone el marco
metodológico: el tipo y diseño de la investigación, la metodología de
desarrollo del software, la población, las técnicas e instrumentos de
recolección de datos y el procedimiento de análisis. Al final se
incluyen el temario tentativo, el cronograma, el presupuesto, las
referencias bibliográficas y los anexos, entre ellos la matriz de
consistencia.

## 1.2. Planteamiento del problema

### 1.2.1. Identificación del problema (técnica del embudo)

Contexto mundial. La transformación digital de los servicios académicos
ha impulsado el uso de plataformas en línea para que estudiantes,
docentes y personal administrativo accedan a la información
institucional. Una revisión sistemática de 2023 reporta que esta
transformación en las instituciones de educación superior se asocia con
nuevos servicios educativos, una mejor administración académica y
procesos administrativos más eficientes, y clasifica en seis categorías
(ambientales, estratégicas, organizacionales, tecnológicas, de personas
y culturales) las barreras que dificultan su implementación (Gkrimpizi
et al., 2023). En Indonesia, Minor (2023) desarrolló para la Universidad
Bina Nusantara una aplicación web, construida con PHP y MySQL, en la que
los estudiantes universitarios consultan sus calificaciones con su
cuenta institucional, como alternativa a compartir las notas en hojas de
Excel, una práctica que, según el autor, puede generar competencia no
saludable y problemas de privacidad; esto muestra una alternativa
digital y segura frente a la difusión informal de las notas. En la
carrera de estudio, en cambio, esa alternativa digital todavía no está
disponible.

Contexto continental. En América Latina, Adriano y Guapi (2023)
implementaron un sistema web académico, desarrollado con software libre,
para gestionar matrículas, calificaciones, docentes y estudiantes en un
instituto de Ecuador. Este antecedente evidencia que las soluciones web
ya se aplican a procesos académicos en la región, entre ellos el
registro de calificaciones. Hasta ahora, la carrera de estudio no cuenta
con un canal de este tipo.

Contexto nacional. En Bolivia, Ramos (2021) y Ramírez (2022) documentan
que, en instituciones educativas de El Alto, el seguimiento académico y
el registro de notas se llevaban de forma manual, y ambos proponen
sistemas web para resolverlo. La situación guarda parecido con la de la
carrera de estudio, donde la entrega de notas también se apoya en medios
manuales e informales; la diferencia es que se trata de una carrera de
una universidad privada de Oruro y que el problema se centra en el
acceso del estudiante a su nota y no en su registro. En la revisión
preliminar de cinco antecedentes publicados entre 2021 y 2024 (Adriano y
Guapi, 2023; Bermejo y Llatas, 2021; Ramírez, 2022; Ramos, 2021; Soto,
2024), ninguno mide ese acceso en una carrera universitaria.

Problema. En la carrera de Ingeniería de Sistemas de la UNIOR, las
asignaturas se organizan en módulos con una oferta académica y un
calendario definidos. Los horarios de la Gestión II/2026 (Anexo G,
Figuras G1 a G3) muestran tres módulos consecutivos: el primero ofertó
17 grupos de clase entre el 2.º y el 9.º semestre; el segundo, 18 grupos
entre el 1.º y el 8.º; y el tercero, 13 grupos entre el 2.º y el 8.º. El
margen entre el cierre de un módulo y el inicio del siguiente es muy
corto: el primer módulo concluyó el sábado 12 de septiembre y el segundo
comenzó el lunes 14 de septiembre, sin ningún día hábil intermedio; el
segundo concluyó el sábado 31 de octubre y el tercero comenzó el martes
3 de noviembre, con solo el lunes 2 de noviembre de por medio. Con esa
secuencia, cualquier demora en comunicar las notas hace que el
estudiante inicie el módulo siguiente sin conocer su resultado. Como
estimación preliminar, las notas de un módulo suelen conocerse entre 3 y
7 días hábiles después de su cierre. Esta cifra proviene de la
experiencia del autor como estudiante de la carrera y se confirmará en
el diagnóstico. Las notas llegan por canales diversos: el docente en
clase, grupos de mensajería o consulta en oficinas. Los horarios no
contienen fechas de publicación de calificaciones ni registros de
consultas, por lo que esta cifra es una estimación de partida y no una
medición institucional.

Para establecer la línea base verificada, el Objetivo 1 prevé tres
acciones durante los dos primeros meses de ejecución: revisar las fechas
de cierre de cada módulo y de publicación oficial de las calificaciones
en los registros de la Dirección de Carrera; aplicar la medición previa
mediante el cuestionario de acceso (Anexo A); y realizar entrevistas
semiestructuradas a la Dirección, secretaría y docentes (Anexo C). Los
horarios de la Gestión II/2026 (Anexo G, Figuras G1 a G3) se utilizan en
este perfil para describir la secuencia de módulos, el margen entre
ellos y las asignaturas ofertadas; no permiten calcular la demora de
publicación de notas ni el volumen de consultas. En consecuencia, la
estimación de 3 a 7 días hábiles, basada en la experiencia del autor
como estudiante de la carrera, es el valor de partida del perfil, y su
valor verificado se determinará durante el diagnóstico mediante
registros oficiales y respuestas de los participantes.

Causas. De manera preliminar, la situación se relaciona con tres
factores. Primero, no se dispone de un canal institucional único para
consultar las calificaciones ni se ha identificado un procedimiento con
plazos definidos para publicarlas al concluir cada módulo. Segundo, la
comunicación depende de la presencia del estudiante en clase o de su
desplazamiento hasta las oficinas, lo que dificulta el acceso a quienes
no pueden asistir. Tercero, cuando la información se comparte por grupos
de WhatsApp, la consulta depende de que el estudiante tenga dispositivo,
conexión y pertenencia al grupo. Estos factores se contrastarán durante
el diagnóstico.

Consecuencias. Si esta situación continúa, los estudiantes podrían
mantener la incertidumbre sobre sus calificaciones, hacer consultas
repetidas o desplazarse únicamente para conocer una nota y, en ciertos
casos, recibir la información cuando ya deban inscribirse en el módulo
siguiente. Además, la comunicación por medios no institucionales
dificulta que el estudiante identifique cuál es la calificación oficial.
Todo ello puede afectar la planificación de su avance académico y
aumentar las consultas que debe atender el personal de la carrera.

Aporte. Ante esta situación, el Trabajo Dirigido implementará un sistema
web de notas con arquitectura cliente-servidor y control de acceso por
roles. Los estudiantes consultarán sus calificaciones mediante una
cuenta personal y un navegador con conexión a internet. El sistema
también contemplará el registro de notas por usuarios autorizados y la
generación de reportes. Para evaluar su efecto, se compararán las
mediciones del acceso oportuno antes y después de su puesta en
funcionamiento, mediante un diseño preexperimental de un solo grupo y
sin grupo de control.

### 1.2.2. Formulación del problema

¿En qué medida la implementación de un sistema web de notas mejora el
acceso oportuno a las calificaciones de los estudiantes de Ingeniería de
Sistemas de la UNIOR?

De esta pregunta general se derivan las siguientes preguntas
específicas:

1.  ¿Cómo es el proceso actual de entrega de notas y cuál es el acceso
    de los estudiantes a sus calificaciones?

2.  ¿Qué requerimientos funcionales, de arquitectura y de seguridad debe
    cumplir el sistema para estudiantes, docentes y administrativos,
    incluido el acceso remoto y las reglas de registro y rectificación
    de calificaciones?

3.  ¿Cómo desarrollar los módulos de usuarios y roles, registro de
    notas, consulta del estudiante y reportes, con control de integridad
    y trazabilidad de las calificaciones?

4.  ¿El sistema implementado cumple los criterios de aceptación
    definidos (pruebas funcionales y de control de acceso) y es usable
    para los estudiantes?

5.  ¿Cómo cambia el acceso oportuno a las calificaciones después de
    implementar el sistema?

## 1.3. Objetivos

Este apartado presenta el objetivo general (1.3.1), los objetivos
específicos (1.3.2) y los criterios de aceptación con los que se
verificará el sistema (1.3.3).

### 1.3.1. Objetivo general

Implementar, con la metodología Scrum, un sistema web de notas con
arquitectura cliente-servidor, control de acceso por roles y
trazabilidad de las calificaciones, para mejorar el acceso oportuno a
las calificaciones de los estudiantes de Ingeniería de Sistemas de la
UNIOR.

### 1.3.2. Objetivos específicos

1.  Diagnosticar el proceso actual de entrega de notas y medir el acceso
    oportuno de los estudiantes a sus calificaciones (pre-test).

2.  Diseñar el sistema según los requerimientos de estudiantes, docentes
    y administrativos, definiendo la arquitectura web cliente-servidor
    con patrón modelo-vista-controlador (MVC), la seguridad de acceso
    por roles, las reglas de registro y rectificación de calificaciones
    y el acceso remoto.

3.  Desarrollar los módulos de usuarios y roles, registro de notas,
    consulta del estudiante y reportes, aplicando la metodología Scrum e
    incorporando validación de datos, control de integridad y registro
    de auditoría de los cambios en las calificaciones.

4.  Implementar el sistema en la carrera y validarlo mediante pruebas
    funcionales, pruebas de control de acceso y la escala de usabilidad
    SUS, según los criterios de aceptación del sistema definidos en el
    apartado 1.3.3.

5.  Medir de nuevo el acceso oportuno a las calificaciones (post-test) y
    compararlo con el obtenido antes de la implementación.

### 1.3.3. Criterios de aceptación del sistema

El sistema se considerará aceptado cuando cumpla los criterios
siguientes, que podrán ajustarse con la Dirección de Carrera durante el
levantamiento de requerimientos:

> a\) Funcionalidad: se aprueba el 100 % de las pruebas funcionales
> críticas (inicio de sesión, registro de notas, validación de rango,
> consulta individual y reportes) y al menos el 90 % del total de casos
> de la lista de pruebas (Anexo E).
>
> b\) Seguridad de acceso: se aprueba el 100 % de los casos de control
> de acceso (rechazo de credenciales incorrectas, restricción por roles,
> imposibilidad de consultar notas de otro estudiante y cierre de
> sesión).
>
> c\) Integridad y trazabilidad: las notas que ve el estudiante
> coinciden con el registro oficial validado en el 100 % de los casos
> verificados, y toda rectificación de una calificación queda registrada
> con usuario, fecha, valor anterior y valor nuevo.
>
> d\) Usabilidad: el puntaje SUS promedio alcanza al menos 68 puntos,
> valor que Lewis (2018) reporta como promedio de la escala.

## 1.4. Hipótesis (según modalidad)

### 1.4.1. Formulación de la hipótesis

No aplica para esta modalidad. Según la guía institucional de la
carrera, en el Trabajo Dirigido la hipótesis puede omitirse. El trabajo
se orienta por el objetivo general y los objetivos específicos (apartado
1.3) y por la comparación descriptiva del acceso oportuno a las
calificaciones antes y después de implementar el sistema, mediante un
diseño preexperimental de un solo grupo (apartado 1.6.1). Por ello, los
resultados describirán los cambios observados y no contrastarán una
hipótesis estadística.

### 1.4.2. Estructura de las variables

El estudio tiene dos variables. La variable dependiente es el acceso
oportuno a las calificaciones: corresponde al problema observado y es la
variable principal del estudio. La variable independiente es el sistema
web de notas, que corresponde al aporte que se implementará.

### 1.4.3. Conceptualización de variables

El acceso oportuno a las calificaciones se entiende como la posibilidad
de que el estudiante conozca su nota oficial de forma rápida, directa y
sin esfuerzo innecesario (definición operativa propia a partir de Wang y
Strong, 1996). El sistema web de notas se entiende como una aplicación
accesible desde un navegador que permite registrar, procesar y consultar
calificaciones mediante usuarios y roles (Bourgeois et al., 2019;
Virginia Information Technologies Agency, s. f.). Las dimensiones e
indicadores de cada variable se detallan en la Tabla 1.

### 1.4.4. Matriz de operacionalización de variables

Sus definiciones conceptuales, dimensiones, indicadores e instrumentos
se presentan en la Tabla 1. Para evitar confundir la publicación
institucional con el momento en que el estudiante consulta su nota, se
registrarán por separado la fecha de cierre del módulo, la fecha de
publicación oficial y la fecha en que el estudiante conoció la
calificación. La tasa de acceso oportuno se calculará contrastando la
fecha de conocimiento de la nota con el plazo formal establecido por la
UNIOR; si no existe un plazo documentado, se utilizará como referencia
operativa la fecha de inicio del módulo siguiente y se declarará
expresamente este criterio. La oferta de asignaturas y las fechas de los
módulos se documentan en el Anexo G (Figuras G1 a G3), pero no
constituyen datos de publicación de notas.

**Tabla 1**

*Matriz de Operacionalización de Variables*

<table style="width:100%;">
<colgroup>
<col style="width: 24%" />
<col style="width: 20%" />
<col style="width: 18%" />
<col style="width: 18%" />
<col style="width: 17%" />
</colgroup>
<thead>
<tr class="header">
<th><strong>Variable</strong></th>
<th><strong>Definición conceptual</strong></th>
<th><strong>Dimensiones</strong></th>
<th><strong>Indicadores</strong></th>
<th><strong>Técnicas / Instrumentos</strong></th>
</tr>
</thead>
<tbody>
<tr class="odd">
<td>Variable independiente:<br />
Sistema web de notas</td>
<td>Aplicación accesible desde un navegador que permite registrar,
procesar y consultar calificaciones mediante usuarios y roles (Bourgeois
et al., 2019; Virginia Information Technologies Agency, s. f.).</td>
<td>1. Funcionalidad<br />
2. Seguridad y trazabilidad<br />
3. Usabilidad</td>
<td>1.1 Módulos implementados (usuarios y roles, registro de notas,
consulta y reportes)<br />
1.2 Porcentaje de requerimientos cumplidos<br />
1.3 Porcentaje de pruebas funcionales aprobadas<br />
2.1 Porcentaje de casos de control de acceso aprobados<br />
2.2 Porcentaje de cambios de calificación con registro de
auditoría<br />
3.1 Puntaje SUS (0 a 100)</td>
<td>1.1 a 1.3 Lista de pruebas funcionales (Anexo E)<br />
2.1 y 2.2 Pruebas de control de acceso y trazabilidad (Anexo E)<br />
3.1 Escala SUS (Anexo B)</td>
</tr>
<tr class="even">
<td>Variable dependiente:<br />
Acceso oportuno a las calificaciones</td>
<td>Posibilidad de que el estudiante conozca su nota oficial de forma
rápida, directa y sin esfuerzo innecesario (definición operativa propia
a partir de Wang y Strong, 1996).</td>
<td>1. Tiempo<br />
2. Esfuerzo<br />
3. Certidumbre</td>
<td>1.1 Brecha de publicación: días hábiles entre la fecha de cierre del
módulo y la fecha de publicación oficial de la nota.<br />
1.2 Tiempo de acceso del estudiante: días hábiles entre la fecha de
cierre del módulo y la fecha en que el estudiante conoció la nota
oficial.<br />
1.3 Tasa de acceso oportuno: porcentaje de estudiantes que conocieron su
nota dentro del plazo formal vigente; si no existe plazo documentado, se
usará como referencia la fecha de inicio del módulo siguiente,
identificando este criterio como operativo.<br />
2.1 Consultas por canales formales por módulo (oficina, secretaría o
docente en horario de atención).<br />
2.2 Consultas por canales informales por módulo (compañeros, grupos de
mensajería y mensajes directos).<br />
2.3 Desplazamientos a la universidad realizados únicamente para conocer
la nota.<br />
3.1 Certidumbre sobre la calificación oficial: promedio de los ítems 5 y
6 en escala Likert de 1 a 5, con inversión del ítem 6.</td>
<td>1.1 Ficha de revisión documental: fecha de cierre y fecha de
publicación oficial según registros de la carrera.<br />
1.2 Cuestionario (Anexo A, ítems 1 y 11): fecha o rango declarado en que
el estudiante conoció su nota; contrastar con registros cuando sea
posible.<br />
1.3 Cuestionario (Anexo A, ítems 1 y 11) contrastado con el plazo
institucional o con la fecha de inicio del módulo siguiente.<br />
2.1 y 2.2 Cuestionario (Anexo A, ítem 3), diferenciando consultas
formales e informales.<br />
2.3 Cuestionario (Anexo A, ítem 4).<br />
3.1 Cuestionario (Anexo A, ítems 5 y 6), escala Likert.</td>
</tr>
</tbody>
</table>

*Nota.* El acceso oportuno se mide antes (pre-test) y después
(post-test) de la implementación.

## 1.5. Justificación

### 1.5.1. Justificación teórica

El estudio se justifica teóricamente porque, en la revisión preliminar
de antecedentes realizada para este perfil, se identificaron
investigaciones sobre sistemas web de gestión académica y de
calificaciones en instituciones educativas de Bolivia, Perú y Ecuador.
Sin embargo, no se encontró un estudio que evalúe los cambios en el
acceso de estudiantes universitarios a sus calificaciones considerando
el tiempo, el esfuerzo y la certidumbre. Esta diferencia delimita el
aporte del trabajo. Además, se empleará una definición operativa de
acceso oportuno a las calificaciones, elaborada para este estudio a
partir de los criterios de calidad de la información propuestos por Wang
y Strong (1996).

### 1.5.2. Justificación técnica

Se empleará una arquitectura web cliente-servidor bajo el patrón
modelo-vista-controlador (MVC), con base de datos relacional y la
metodología Scrum. Así, el sistema será accesible desde cualquier
dispositivo con navegador, sin instalar software adicional, y podrá
mantenerse y ampliarse de forma ordenada. El navegador actuará como
cliente y el servidor ejecutará la lógica de negocio y concentrará el
almacenamiento de las calificaciones, lo que permite aplicar en un solo
lugar las reglas de registro, el control de acceso y el registro de
cambios. El acceso con usuario propio y roles diferenciados (estudiante,
docente y administrativo) responde a las dependencias de presencia y de
dispositivo identificadas en el problema. Las tecnologías previstas
(PHP, Laravel y MySQL, entre otras) pueden usarse sin costo de licencia
en un proyecto de este tipo y cuentan con amplia documentación oficial
(Docker Inc., s. f.; Oracle Corporation, s. f.; PHP Group, s. f.). La
documentación de Laravel lo describe como un framework que “proporciona
una estructura y un punto de partida para crear su aplicación” (Laravel,
s. f., traducción propia).

### 1.5.3. Justificación social

El estudio se justifica socialmente porque beneficiará principalmente a
los estudiantes activos de la carrera, quienes podrán consultar sus
calificaciones mediante una cuenta personal y sin depender de la
presencia física de otra persona. También beneficiará a los docentes, al
ofrecerles un medio organizado para registrar las notas, y al personal
administrativo, al facilitar la atención de consultas. Los horarios del
Anexo G (Figuras G1 a G3) muestran que la oferta de la Gestión II/2026
abarca del 1.º al 9.º semestre en tres módulos (48 grupos de clase en
total), por lo que los beneficiarios potenciales son los estudiantes de
todos esos semestres; la cifra exacta de estudiantes se tomará de la
nómina oficial y los registros de inscripción que proporcione la
Dirección de Carrera.

### 1.5.4. Justificación práctica

El estudio se justifica en la práctica porque implementa un sistema web
de notas para atender el problema de acceso a las calificaciones,
mediante un canal institucional de consulta con cuenta personal. Los
cambios observados se evaluarán comparando el acceso antes y después de
la puesta en funcionamiento, de modo que la Dirección de Carrera cuente
con datos para decidir si mantiene, ajusta o amplía el sistema.

### 1.5.5. Justificación económica

El estudio se justifica económicamente porque puede reducir
desplazamientos realizados únicamente para consultar calificaciones y el
tiempo que el personal administrativo dedica a responder consultas. El
presupuesto de este perfil (Tabla 4) se compone de dos partes: Bs 8.000,
que corresponden a la valoración de 400 horas de trabajo del estudiante
a Bs 20 por hora, y Bs 1.936 de gastos de operación (Bs 150 de material
de oficina, impresión y encuadernación; Bs 900 de internet, hosting y
dominio durante seis meses; Bs 150 de transporte y viáticos; y Bs 736 de
imprevistos, equivalentes al 8 % de los costos directos). La suma de
ambas partes da un costo referencial de ejecución de Bs 9.936. El costo
operativo recurrente estimado para internet, hosting y dominio es de Bs
150 mensuales. No se atribuye un ahorro monetario concreto antes de
contar con datos de diagnóstico. La estimación se realizará con la
siguiente expresión: ahorro por módulo = (desplazamientos evitados ×
costo promedio de transporte) + (consultas presenciales evitadas ×
minutos de atención por consulta × costo por hora del personal
administrativo). El cuestionario (Anexo A) permitirá estimar consultas y
desplazamientos; las entrevistas (Anexo C) permitirán estimar el tiempo
de atención. Los horarios del Anexo G (Figuras G1 a G3) no se utilizarán
para calcular ahorros, pues únicamente informan sobre asignaturas,
turnos y fechas de los módulos.

### 1.5.6. Justificación metodológica

El estudio se justifica metodológicamente porque se elaborará un
cuestionario propio de acceso a las calificaciones (Anexo A), con las
mismas preguntas centrales para la medición previa y la posterior. Tres
expertos lo revisarán y se probará en una prueba piloto. Otras carreras
podrán reutilizarlo para medir el acceso de sus estudiantes a las notas.

### 1.5.7. Justificación legal

El estudio se justifica legalmente porque el Reglamento General de
Universidades Privadas dispone que estas permitan a sus estudiantes
seguir su historial académico, semestral o anual, por la página web de
la institución o con un ejemplar impreso, “sin costo para el estudiante”
(Decreto Supremo N.° 1433, 2012, art. 55, par. IV); el sistema aporta a
ese fin el acceso en línea. La misma norma exige que los registros de
calificaciones de cada asignatura o módulo estén firmados por el docente
y la autoridad académica, foliados y con medidas de seguridad (Decreto
Supremo N.° 1433, 2012, art. 54). Este decreto es anterior a 2016 y se
cita por su vigencia jurídica actual; su aplicación se articula con la
normativa emitida entre 2016 y 2026 y con los reglamentos internos de la
UNIOR (apartado 2.6).

En consecuencia, el sistema se plantea como un canal de gestión y
consulta coherente con el registro oficial y no como su sustituto. La
fuente de verdad seguirá siendo el registro validado por la autoridad
competente. El sistema solo mostrará notas cargadas por usuarios
autorizados y validadas según las reglas del apartado 1.6.1.

En cuanto a la confidencialidad, la Constitución Política del Estado
reconoce el derecho a la privacidad e intimidad (art. 21, num. 2) y
regula la Acción de Protección de Privacidad (arts. 130 y 131)
(Constitución Política del Estado, 2009). En la revisión normativa
realizada para este perfil no se identificó una ley integral de
protección de datos personales. Por esa razón, el sistema aplicará como
medidas de confidencialidad el acceso con cuenta personal, la
autorización por roles y la restricción para que cada estudiante
consulte solo sus propias notas. Durante el desarrollo se usarán datos
de prueba o anonimizados. El alcance normativo se limita a la consulta y
gestión de calificaciones de los estudiantes de la carrera; no abarca la
emisión de certificados de notas legalizados, y el reglamento interno de
la UNIOR sobre evaluación y publicación de calificaciones, que se
solicitará a la Dirección de Carrera, prevalecerá sobre las definiciones
operativas de este perfil.

## 1.6. Alcances / Delimitación

### 1.6.1. Delimitación temática

El trabajo incluirá los módulos de usuarios y roles, registro de notas
por materia y módulo para docentes, consulta de calificaciones para
estudiantes y generación de reportes. No incluirá el control de
asistencia, los pagos ni la inscripción en línea. Tampoco contemplará la
integración automática con otros sistemas de la universidad; cualquier
integración futura dependerá de la autorización institucional, de la
disponibilidad de interfaces y de la aprobación de la Dirección de
Carrera.

Arquitectura y seguridad. El sistema tendrá una arquitectura web
cliente-servidor bajo el patrón MVC, con base de datos relacional. La
seguridad de acceso comprenderá autenticación con cuenta personal,
autorización por roles (estudiante, docente y administrativo),
almacenamiento de las contraseñas mediante hash, cierre de sesión y la
restricción para que cada estudiante consulte únicamente sus propias
calificaciones.

Reglas de registro y rectificación de calificaciones. El flujo previsto
es el siguiente: el docente carga las notas de su materia y módulo; el
sistema valida el rango permitido y que el estudiante pertenezca a la
materia; la autoridad académica o el usuario administrativo que la
carrera designe valida la nota, y solo entonces queda visible para el
estudiante; el estudiante consulta únicamente sus notas publicadas; y
toda rectificación posterior la realiza un usuario autorizado, con
indicación del motivo, y queda registrada con usuario, fecha, valor
anterior y valor nuevo, sin borrar la nota original. El registro
oficial, firmado y foliado, seguirá siendo la fuente de verdad. El flujo
definitivo se ajustará con las entrevistas del diagnóstico y con el
reglamento interno de la UNIOR, y el cumplimiento del sistema se
verificará con los criterios de aceptación del apartado 1.3.3.

La evaluación de los cambios se realizará mediante un diseño
preexperimental de un solo grupo, con medición antes y después de la
implementación y sin grupo de control. De ahí que los resultados
permitirán describir cambios observados, pero no demostrar por sí solos
una relación causal definitiva.

### 1.6.2. Delimitación temporal

El trabajo se ejecutará durante seis meses, de enero a junio de 2027,
como programación referencial (Tabla 3), cuya articulación con los
sprints se explica en el apartado 3.3. Los horarios disponibles de la
Gestión II/2026 muestran tres módulos consecutivos: primer módulo
(Figura G1), del 27 de julio al 12 de septiembre de 2026 para la mayoría
de las asignaturas; la asignatura Taller de Grado figura con fecha de
finalización 23 de diciembre de 2026; segundo módulo (Figura G2), del 14
de septiembre al 31 de octubre de 2026; y tercer módulo (Figura G3), del
3 de noviembre al 21 de diciembre de 2026. En el Anexo G se incorporan
los horarios que identifican las asignaturas ofertadas en cada periodo.
Esta información sirve como antecedente para comprender la organización
modular de la carrera, pero no sustituye el calendario académico de 2027
ni acredita fechas de publicación de calificaciones. Las fechas
efectivas de ejecución y las mediciones deberán coordinarse con el
calendario 2027 que apruebe la Dirección de Carrera. La medición previa
se realizará con información del módulo o módulos concluidos antes de la
implementación; la posterior se aplicará cuando al menos un módulo haya
concluido con el sistema en funcionamiento.

### 1.6.3. Delimitación geográfica / espacial

El estudio se realizará en la carrera de Ingeniería de Sistemas de la
Universidad Privada de Oruro (UNIOR), en la ciudad de Oruro,
departamento de Oruro, Bolivia.

### 1.6.4. Delimitación social

La unidad principal de estudio estará conformada por los estudiantes
activos de la carrera de Ingeniería de Sistemas de la UNIOR que acepten
participar voluntariamente y que puedan responder el cuestionario en las
mediciones previa y posterior. Los docentes y el personal administrativo
intervendrán como usuarios autorizados del sistema y como fuentes de
información para el levantamiento de requerimientos; no formarán parte
del grupo en el que se medirá el acceso oportuno a las calificaciones.
La cantidad de estudiantes participantes se determinará a partir de la
nómina oficial proporcionada por la Dirección de Carrera y de los
criterios de participación que se establezcan.

Por tanto, los resultados corresponden a este contexto (carrera, periodo
y participantes) y no pueden extrapolarse automáticamente a otros
lugares, grupos o periodos.

### 1.6.5. Limitaciones

El trabajo está sujeto a las siguientes limitaciones. Primero, el diseño
preexperimental de un solo grupo, sin grupo de control, no permite
descartar otras explicaciones de los cambios observados. Segundo, la
medición posterior solo es posible si al menos un módulo concluye con el
sistema ya en funcionamiento, por lo que la implementación depende del
calendario de módulos de la carrera. Tercero, el acceso a los
estudiantes, la nómina oficial y la aplicación de los cuestionarios
dependen de la autorización de la Dirección de Carrera y de la
participación voluntaria de los estudiantes. Cuarto, el desarrollo, la
implementación y las mediciones estarán a cargo de una sola persona en
un plazo de seis meses.

Medidas de control. Para mitigar las limitaciones del diseño se
aplicarán las siguientes: primero, se usará el mismo cuestionario, con
las mismas preguntas centrales, en ambas mediciones, y las respuestas de
cada participante se parearán mediante un código anónimo, de modo que se
comparen las mismas personas; segundo, el tiempo de publicación de las
notas se tomará de los registros oficiales de la carrera, además de lo
declarado por el estudiante, para reducir la dependencia de su memoria;
tercero, se registrará cualquier cambio ajeno al sistema que pueda
afectar el acceso a las notas (cambios de docentes, de calendario de
módulos o de canales de comunicación) para discutirlo junto con los
resultados; y cuarto, la medición posterior abarcará más de un módulo
cuando el calendario lo permita, a fin de observar si el cambio se
mantiene. Para reducir el sesgo de selección y de participación
voluntaria, se invitará a todos los estudiantes activos de la nómina
oficial y no solo a un grupo; se informará la cantidad de invitados, de
participantes iniciales y de respuestas completas; y se comparará a los
participantes con la nómina según el semestre para señalar posibles
diferencias. Si la tasa de respuesta o la composición por semestre no es
adecuada, se declarará como limitación y los resultados se interpretarán
como exploratorios. Dado que el autor también es estudiante de la
carrera, las conclusiones se apoyarán en los instrumentos y no en su
percepción personal.

## 1.7. Contribución esperada

Contribución teórica:

El trabajo aportará evidencia, en una carrera universitaria de Oruro,
sobre cómo cambia el acceso del estudiante a su calificación en tiempo,
esfuerzo y certidumbre tras implementar un sistema web de notas. Con
ello busca llenar el vacío identificado en los antecedentes revisados
(Adriano y Guapi, 2023; Bermejo y Llatas, 2021; Ramírez, 2022; Ramos,
2021; Soto, 2024). Además, propone una definición operativa propia de
acceso oportuno a las calificaciones, apoyada en la noción de
oportunidad de la información de Wang y Strong (1996), que otros
estudios podrán discutir y refinar. Por su diseño preexperimental, la
evidencia será exploratoria: indicará un posible efecto del sistema, no
una relación causal comprobada.

Contribución académica:

El trabajo quedará como antecedente y referencia para futuros trabajos
de la carrera sobre gestión académica y sistemas web. Dejará
documentados el levantamiento de requerimientos, el diseño, el
desarrollo por sprints y la validación del sistema. También dejará
instrumentos que otras carreras podrán adaptar: el cuestionario de
acceso a las calificaciones (Anexo A), la guía de entrevista (Anexo C) y
la lista de pruebas funcionales (Anexo E).

Contribución social y práctica:

La carrera contará con una herramienta funcional que ofrecerá a los
estudiantes un canal oficial y remoto para consultar sus calificaciones,
con la expectativa de reducir la incertidumbre y los desplazamientos, y
que ordenará el registro de notas a cargo de los docentes. Los
resultados de la medición previa y posterior permitirán a la Dirección
de Carrera decidir con datos si mantiene, ajusta o amplía el sistema.

# CAPÍTULO II. MARCO DE REFERENCIA

## 2.1. Antecedentes de la investigación / Estado del arte

Se revisaron cinco estudios de 2021 a 2024 sobre sistemas web de gestión
de notas: dos nacionales y tres internacionales (Adriano y Guapi, 2023;
Bermejo y Llatas, 2021; Ramírez, 2022; Ramos, 2021; Soto, 2024). Todos
son de colegios o institutos; ninguno mide el acceso del estudiante a su
nota.

### 2.1.1. Antecedentes nacionales

Ramos (2021), en su proyecto de grado “Diseño e implementación de un
sistema y aplicativo web para el control y seguimiento académico. Caso:
ICEI TECH”, desarrolló un sistema para un instituto técnico de El Alto
cuyos procesos académicos se hacían de forma manual: planificación de
carreras y módulos, inscripción, notas, historiales y certificados.
Empleó Scrum, el stack TALL (Tailwind CSS, Alpine.js, Laravel y
Livewire) y MySQL, además de una aplicación móvil en Flutter, y evaluó
la calidad con la norma ISO 9126 y la seguridad con ISO 27002. El
resumen no reporta datos de tiempo, acceso ni satisfacción. Aporta al
presente trabajo porque corresponde a una institución con carreras y
módulos, y usa MySQL y Scrum.

Ramírez (2022), en su proyecto de grado “Sistema de información
seguimiento académico basado en tecnologías web. Caso: Instituto Técnico
Integrado San Antonio de Padua (INSTEIN)”, buscó resolver el manejo
manual y desorganizado de la matriculación, la inscripción, el registro
de notas y el seguimiento académico de un instituto. Aplicó SCRUM-UWE
con PHP, MySQL, el framework CodeIgniter y el patrón
modelo-vista-controlador (MVC), y evaluó la calidad con la familia de
normas ISO 25000. Concluyó que el sistema cumplió los objetivos y los
requerimientos, sin presentar cifras en su resumen. Constituye un
antecedente directo del uso de PHP, MySQL y MVC en un sistema académico
boliviano.

### 2.1.2. Antecedentes internacionales

Bermejo y Llatas (2021), en su tesis “Sistema web para la mejora del
rendimiento académico en la Asociación Educativa San Francisco de Asís
Ovalo Bolognesi N.° 0674”, determinaron la influencia de un sistema web
en el rendimiento académico. Usaron un diseño preexperimental con pre y
post test, con fichas de registro validadas por juicio de tres expertos.
Los estudiantes aprobados pasaron de 55,6 % a 99,42 % y las tareas
cumplidas de 39,13 % a 97,52 %, con diferencias significativas según la
prueba de Wilcoxon (p = 0,000). Desarrollaron el sistema con Scrum, PHP,
Laravel, Vue.js y MySQL, y eligieron Scrum por juicio de expertos frente
a Kanban y Extreme Programming (XP). Ofrece un modelo de medición antes
y después, aunque mide rendimiento y no acceso a las notas.

Soto (2024), en su tesis “Aplicativo web para el control de notas de los
estudiantes del Colegio Nacional de Imperial, Cañete, 2023”, determinó
si un aplicativo web mejoraba el control de notas de un colegio que las
manejaba en hojas de Excel dispersas. Con un diseño preexperimental y 40
registros de notas, halló que el tiempo de registro mejoró 70,14 %, el
de búsqueda de notas 79,39 % y el de emisión de libretas 97,74 %. Usó la
metodología RUP. Es el antecedente más cercano a la dimensión tiempo del
presente trabajo, aunque mide el proceso del colegio y no la experiencia
del estudiante.

Adriano y Guapi (2023), en su artículo “Influencia del código abierto y
su simplicidad en el desarrollo de sistemas web académicos”,
implementaron con software libre un sistema para gestionar matrículas,
notas, docentes y estudiantes en un instituto de unos 600 usuarios.
Aplicaron Scrum, PHP con Laravel, arquitectura MVC y MySQL, y
comprobaron el sistema con pruebas unitarias y de integración: 229
pruebas pasadas con 584 aserciones. Estimaron que soporta unos 300
usuarios simultáneos. Sirve como referencia tecnológica de PHP, MVC y
MySQL, sin evaluar el acceso del estudiante.

### 2.1.3. Vacío identificado

En conjunto, los cinco antecedentes muestran que los sistemas web de
notas mejoran procesos o rendimiento en instituciones educativas de
Bolivia, Perú y Ecuador (Adriano y Guapi, 2023; Bermejo y Llatas, 2021;
Ramírez, 2022; Ramos, 2021; Soto, 2024). Sin embargo, son estudios de
colegios e institutos, y ninguno mide cómo cambia el acceso del
estudiante a su nota, en tiempo, esfuerzo y certidumbre, en una carrera
universitaria. En las búsquedas realizadas en repositorios no se
encontraron estudios de este tipo en universidades privadas bolivianas.
Ese es el vacío que aborda el presente trabajo.

## 2.2. Marco histórico

No aplica. El trabajo desarrolla un sistema web para una carrera
concreta y compara el acceso a las notas antes y después de su uso; no
estudia la evolución histórica de un fenómeno. Los conceptos necesarios
se tratan en los marcos conceptual, teórico, tecnológico y normativo.

## 2.3. Marco conceptual

Se definen a continuación, en orden alfabético, los términos técnicos y
las siglas que aparecen en el capítulo.

Acceso oportuno: en este trabajo, el acceso del estudiante a su nota en
el momento en que la necesita, valorado en tiempo, esfuerzo y
certidumbre (definición operativa del trabajo, apartado 2.4.1).

API (Application Programming Interface o interfaz de programación de
aplicaciones): conjunto de reglas, funciones y métodos mediante los
cuales una aplicación puede solicitar servicios o intercambiar
información con otro componente de software (PHP Group, s. f.).

Contenedor: entorno aislado que empaqueta una aplicación con todo lo
necesario para ejecutarla (Docker Inc., s. f.).

Framework: marco de trabajo que ofrece una estructura y un punto de
partida para crear una aplicación (Laravel, s. f.).

ISO/IEC 25010: norma que define el modelo de calidad del producto de
software (International Organization for Standardization y International
Electrotechnical Commission \[ISO/IEC\], 2023); la edición vigente es la
de 2023 (apartado 2.6.3).

Laravel: framework de aplicaciones web para PHP, que ofrece una
estructura para crear la aplicación (Laravel, s. f.).

MVC (modelo-vista-controlador): patrón de diseño de software que separa
la lógica de negocio de su presentación (MDN Web Docs, 2026).

Oportunidad (*timeliness*): grado en que la antigüedad de los datos es
adecuada para la tarea que se tiene entre manos (Wang y Strong, 1996).

Sass: lenguaje de hojas de estilo que se compila a CSS (Sass Team, s.
f.).

Scrum: marco de trabajo para desarrollar, entregar y mantener productos
complejos (Schwaber y Sutherland, 2020).

Sistema de información: conjunto de componentes interrelacionados que
recopilan, procesan, almacenan y distribuyen información para apoyar la
toma de decisiones y el control (Bourgeois et al., 2019).

SQL (*Structured Query Language*): lenguaje estandarizado más común para
acceder a bases de datos (Oracle Corporation, s. f.).

SUS (*System Usability Scale*): cuestionario de diez ítems que mide la
usabilidad percibida de un sistema, con puntaje de 0 a 100 (Brooke,
1996; Lewis, 2018).

Vite: herramienta de frontend que gestiona y empaqueta los recursos de
una aplicación web (Vite, s. f.).

## 2.4. Marco teórico

Este marco sostiene las dos variables del trabajo: el acceso oportuno a
las notas (variable dependiente) y el sistema web que lo facilita
(variable independiente). Cada subtítulo cierra con la postura adoptada.

### 2.4.1. Éxito de un sistema de información y oportunidad de la información (variable dependiente)

DeLone y McLean (2003) proponen un modelo para medir el éxito de los
sistemas de información. Lo actualizaron diez años después de su versión
original, a partir de los estudios que lo aplicaron y lo cuestionaron, y
lo organizan en dimensiones como la calidad de la información, la
calidad del sistema, la calidad del servicio, el uso, la satisfacción
del usuario y los beneficios netos. Para este trabajo importa que la
calidad de la información y la satisfacción del usuario son parte de lo
que hace exitoso a un sistema. Los mismos autores revisaron en 2016 los
fundamentos y las tendencias de la medición del éxito de los sistemas de
información y mantienen su modelo como marco organizador de esa revisión
(DeLone y McLean, 2016).

Wang y Strong (1996) estudian qué significa calidad de datos para
quienes los usan y la agrupan en cuatro categorías: intrínseca,
contextual, de representación y de accesibilidad. Dentro de la categoría
contextual definen la oportunidad (*timeliness*) como “el grado en que
la antigüedad de los datos es adecuada para la tarea que se tiene entre
manos” (Wang y Strong, 1996, p. 32, traducción propia). Es decir, una
nota es oportuna cuando está disponible a tiempo para lo que el
estudiante necesita hacer con ella.

La norma ISO/IEC 25012 (2008) coincide en lo esencial: su modelo de
calidad de datos incluye 15 características, entre ellas la actualidad,
que pide que los datos estén suficientemente al día para la decisión o
el proceso al que sirven.

De las fuentes presentadas, el presente trabajo se adhiere a Wang y
Strong (1996) para definir la oportunidad, porque su definición se
centra en el uso que el usuario da al dato, y usa a DeLone y McLean
(2003, 2016) como marco general para situar al sistema como un sistema
de información cuyo éxito se mide también por la satisfacción del
usuario. Para la variable dependiente, “acceso oportuno” se entiende en
este trabajo como el acceso del estudiante a su nota en el momento en
que la necesita, valorado en tres dimensiones: tiempo, esfuerzo y
certidumbre. La certidumbre se medirá mediante la percepción declarada
por el estudiante sobre si conoce con claridad su calificación oficial y
si confía en que la información consultada es completa y corresponde al
registro institucional. Esta operacionalización es propia y se apoya en
la dimensión de calidad contextual y accesibilidad de la información
planteada por Wang y Strong (1996).

Vigencia de las fuentes. Tres obras de este apartado son anteriores a
2016 y se conservan porque son indispensables y su validez conceptual
sigue vigente. DeLone y McLean (2003) es la versión del modelo que los
mismos autores siguen empleando como marco en su revisión de 2016
(DeLone y McLean, 2016). Wang y Strong (1996) es la fuente de la
definición de oportunidad y de las cuatro categorías de calidad de datos
con las que se define la variable dependiente, y una revisión de 2025 de
marcos de calidad de datos mantiene la oportunidad entre las dimensiones
centrales, junto con la exactitud, la completitud y la consistencia
(Miller et al., 2025). La norma ISO/IEC 25012:2008 es la edición vigente
de esa norma: ISO la revisó y la confirmó en 2025 (ISO/IEC, 2008).

### 2.4.2. Sistemas de información y gestión académica (variable independiente)

Bourgeois et al. (2019) reúnen en su capítulo inicial varias
definiciones de sistema de información. Una de ellas lo define
técnicamente como un conjunto de componentes interrelacionados que
recopilan, procesan, almacenan y distribuyen información para apoyar la
toma de decisiones y el control; otra lo describe como una combinación
de hardware, software y redes de telecomunicaciones que las personas
construyen y usan para recopilar, crear y distribuir datos útiles,
generalmente en entornos organizacionales (Bourgeois et al., 2019). Los
mismos autores identifican cinco componentes: hardware, software, datos,
personas y procesos.

Los antecedentes del apartado 2.1 muestran la aplicación de estas ideas
a la gestión académica: sistemas que automatizan la inscripción, el
registro de notas y el seguimiento del estudiante (Adriano y Guapi,
2023; Ramírez, 2022; Ramos, 2021). En este trabajo, un sistema de
gestión académica se entiende como una aplicación de información que
organiza y administra datos y procesos vinculados con la trayectoria del
estudiante, tales como inscripción, asignaturas, docentes,
calificaciones e historial académico. Esta definición operativa
sintetiza las funciones descritas en los antecedentes revisados y no se
presenta como una cita textual de un autor.

De las definiciones presentadas, el presente trabajo se adhiere a la
definición técnica, porque enfatiza que el sistema apoya la toma de
decisiones y el control, y en este caso el estudiante usa su nota para
decidir sobre su estudio (Bourgeois et al., 2019). Los cinco componentes
de Bourgeois et al. (2019) sirven para describir el sistema que se
desarrollará. Las definiciones se toman de la obra de Bourgeois et al.
(2019), que es el documento efectivamente consultado; no se atribuye a
los autores originales de esas definiciones una consulta directa.

### 2.4.3. Arquitectura web y patrón MVC (variable independiente)

El patrón modelo-vista-controlador (MVC) tiene su origen en los informes
redactados por Reenskaug (1979), obra anterior a 2016 que se cita
únicamente para reconocer ese origen; su definición y su aplicación
actuales se apoyan en fuentes de 2016 a 2026. La documentación de
Mozilla lo define así: “MVC (modelo-vista-controlador) es un patrón del
diseño de software que se usa comúnmente para implementar interfaces de
usuario, datos y lógica de control. Enfatiza una separación entre la
lógica de negocio del software y su visualización” (MDN Web Docs, 2026,
traducción propia). Sommerville (2016) lo incluye entre los patrones
arquitectónicos y describe sus tres componentes: el modelo gestiona los
datos del sistema y las operaciones sobre ellos, la vista define y
gestiona cómo se presentan los datos al usuario, y el controlador
gestiona la interacción del usuario y la traslada a la vista y al
modelo.

El patrón se usa en los antecedentes: Ramírez (2022) lo aplicó con PHP,
MySQL y CodeIgniter, y Adriano y Guapi (2023) lo aplicó con Laravel y
una arquitectura en capas en un sistema de matrículas y notas. En la
arquitectura cliente-servidor, el navegador del usuario actúa como
cliente y solicita recursos o servicios al servidor, que procesa la
petición y devuelve una respuesta (Sommerville, 2016); este modelo
permite centralizar la lógica de negocio y el almacenamiento de datos en
el servidor. Para este proyecto, el navegador presentará la interfaz y
el servidor ejecutará Laravel y se conectará con MySQL.

El presente trabajo adopta MVC mediante el framework Laravel, que ofrece
una estructura y un punto de partida para crear la aplicación (Laravel,
s. f.), porque separa el acceso a datos, la lógica y la presentación, y
facilita el mantenimiento y las pruebas del sistema. Además, Laravel es
el framework empleado en Ramos (2021), Bermejo y Llatas (2021) y Adriano
y Guapi (2023), lo que permite comparar resultados y tecnología.

### 2.4.4. Usabilidad y escala SUS (variable independiente)

La usabilidad percibida de un sistema suele medirse con la escala SUS
(*System Usability Scale*), creada por Brooke (1996) para obtener, en
poco tiempo, una medida de la percepción subjetiva que tienen los
usuarios del sistema. Lewis (2018) la describe como un cuestionario
estandarizado de amplio uso, con diez ítems de cinco puntos y tono
positivo y negativo alternado, y recomienda considerarla cuando se
necesita medir usabilidad percibida. Su puntaje va de 0 a 100, y Lewis
reporta un promedio cercano a 68 en los datos que dieron origen a su
escala de calificación. En el ámbito educativo, Vlachogianni y Tselios
(2022) revisaron 104 estudios que evaluaron tecnologías educativas con
la escala SUS y reportan un puntaje medio de 70,09, con una desviación
estándar de 12,98; en los sitios web universitarios el promedio fue de
63,82, con una desviación estándar de 16,52.

De las fuentes presentadas, el presente trabajo se adhiere a Lewis
(2018), porque es una revisión amplia de la escala y recomienda usarla
cuando se necesita medir usabilidad percibida, lo cual respalda el
Objetivo 4 del perfil, que valida el sistema con la escala SUS. Brooke
(1996) se mantiene como fuente original de la escala, que debe citarse
al usarla. Es una obra anterior a 2016, pero su vigencia conceptual se
mantiene: las revisiones posteriores citadas (Lewis, 2018; Vlachogianni
y Tselios, 2022) siguen tomando la escala de Brooke como instrumento de
referencia. Los valores de referencia de Vlachogianni y Tselios (2022)
permiten situar el puntaje que se obtenga frente al de otras tecnologías
educativas.

## 2.5. Marco tecnológico / Tecnologías y herramientas

El sistema se construirá con PHP y el framework Laravel bajo el patrón
MVC, MySQL como base de datos, HTML, CSS y JavaScript en el frontend,
Sass y Vite para gestionar los estilos y los scripts, y Docker para el
entorno. Cada elección se justifica a continuación; las herramientas de
apoyo se tratan al final de forma breve.

### 2.5.1. Lenguaje y framework: PHP y Laravel

Según la documentación oficial, PHP es “un lenguaje de scripting de
propósito general, de código abierto y ampliamente utilizado,
especialmente adecuado para el desarrollo web y que puede incrustarse en
HTML” (PHP Group, s. f., traducción propia). El código se ejecuta en el
servidor y al navegador solo llega el HTML generado, lo que oculta la
lógica al usuario. Se elige PHP porque es el lenguaje de los
antecedentes nacionales (Ramírez, 2022) y de Adriano y Guapi (2023) y
Bermejo y Llatas (2021), lo que permite comparar resultados y
tecnología. Sobre PHP se usa Laravel, descrito por su documentación
oficial como un framework web que “proporciona una estructura y un punto
de partida para crear su aplicación” (Laravel, s. f., traducción
propia). Se elige porque resuelve tareas comunes de un sistema web, como
la autenticación, el enrutamiento y las sesiones, y porque es el
framework de Ramos (2021), Bermejo y Llatas (2021) y Adriano y Guapi
(2023). Su uso con el patrón MVC se justifica en el apartado 2.4.3.

### 2.5.2. Base de datos: MySQL y SQL

El manual de MySQL (Oracle Corporation, s. f.) lo describe como un
sistema de gestión de bases de datos relacional, que almacena los datos
en tablas separadas, y de código abierto; su lenguaje es SQL
(*Structured Query Language*), “el lenguaje estandarizado más común para
acceder a bases de datos” (Oracle Corporation, s. f., traducción
propia). Se elige MySQL porque las notas, los estudiantes, los módulos y
las carreras se relacionan entre sí, y porque es la base usada en Ramos
(2021), Ramírez (2022), Bermejo y Llatas (2021) y Adriano y Guapi
(2023).

### 2.5.3. Frontend: HTML, CSS, JavaScript, Sass y Vite

El frontend usa HTML para la estructura, CSS para el diseño y JavaScript
para la interacción. Sass es “un lenguaje de hojas de estilo que se
compila a CSS” que permite usar variables, reglas anidadas, mixins y
funciones (Sass Team, s. f., traducción propia). Se usa para mantener
ordenados los estilos del sistema. Vite es una herramienta de frontend
que surgió para resolver la lentitud de arranque y de actualización de
las herramientas anteriores (Vite, s. f.); en este trabajo solo gestiona
los recursos del frontend (compilación de Sass y empaquetado de
JavaScript) y no reemplaza a Laravel, que sigue generando las páginas en
el servidor.

### 2.5.4. Entorno: Docker

Docker es “una plataforma abierta para desarrollar, distribuir y
ejecutar aplicaciones” que permite empaquetar una aplicación en un
entorno aislado llamado contenedor, con todo lo necesario para
ejecutarla (Docker Inc., s. f., traducción propia). Se elige para que
PHP, MySQL y el servidor web funcionen igual en cualquier computadora y
se evite el problema de “en mi equipo sí funciona”.

### 2.5.5. Herramientas de apoyo

Postman: permite enviar solicitudes a una API, agruparlas en colecciones
y realizar pruebas (Postman Inc., s. f.). Se usa para probar las rutas
del sistema sin pasar por la interfaz.

MySQL Workbench: herramienta oficial de MySQL que incluye diseño y
modelado de bases de datos, editor SQL y administración (Oracle
Corporation, 2026). Se usa para diseñar el modelo de datos.

TablePlus: cliente nativo para bases de datos relacionales, entre ellas
MySQL, disponible para Windows, macOS y Linux (TablePlus, s. f.). Se usa
para consultar y revisar los datos durante el desarrollo.

## 2.6. Marco normativo

El sistema maneja datos personales y calificaciones de estudiantes, por
lo que se consideran la protección constitucional de la privacidad, el
reglamento nacional de universidades privadas, que incluye las
modalidades de graduación, y una norma internacional de calidad de
software. Bolivia no cuenta con una ley integral de protección de datos
personales; la protección se apoya en la Constitución y en normas
dispersas. Las normas anteriores a 2016 que se citan en este apartado
(Constitución Política del Estado, 2009; Ley N.° 164, 2011; Decreto
Supremo N.° 1433, 2012) se incluyen por su vigencia jurídica actual en
el Estado Plurinacional de Bolivia y no por su fecha de emisión; su
aplicación se articula con la normativa y la reglamentación emitidas
entre 2016 y 2026: la Ley N.° 1080 (2018), los decretos de 2017 y 2025
sobre gobierno electrónico y software libre (apartado 2.6.2), la norma
ISO/IEC 25010:2023 (apartado 2.6.3) y los reglamentos internos de la
UNIOR (apartado 2.6.5).

### 2.6.1. Constitución Política del Estado

El artículo 21, numeral 2, reconoce a las personas el derecho a la
privacidad, intimidad, honra, honor, propia imagen y dignidad
(Constitución Política del Estado, 2009, art. 21). Asimismo, los
artículos 130 y 131 regulan la Acción de Protección de Privacidad para
quien esté impedido de conocer, objetar u obtener la eliminación o
rectificación de datos registrados en archivos o bancos de datos
públicos o privados (Constitución Política del Estado, 2009, arts.
130-131). En el sistema, esto se traduce en controles de autenticación,
autorización por roles y restricción para que cada estudiante solo
consulte sus propias notas.

### 2.6.2. Normativa de telecomunicaciones, ciudadanía digital y software libre

La Ley N.° 164, de 8 de agosto de 2011, regula las telecomunicaciones,
las tecnologías de información y comunicación y aspectos relacionados
con servicios y redes (Ley N.° 164, 2011). La Ley N.° 1080, de 11 de
julio de 2018, regula la ciudadanía digital en el ámbito de aplicación
previsto por dicha norma (Ley N.° 1080, 2018). No se las considera
fundamento directo de la gestión académica ni se afirma que impongan a
una universidad privada un procedimiento específico de publicación de
notas. Su aplicación concreta deberá ser revisada por la asesoría
jurídica de la universidad si el sistema se integra con plataformas
institucionales o utiliza mecanismos de ciudadanía digital.

Entre 2017 y 2025, el Estado desarrolló su política de gobierno
electrónico y de software libre y estándares abiertos, cuya priorización
se estableció mediante la Ley N.° 164 (Decreto Supremo N.° 5322, 2025,
anexo). El Decreto Supremo N.° 3251 (2017) aprobó el Plan de
Implementación de Gobierno Electrónico y el Plan de Implementación de
Software Libre y Estándares Abiertos, aplicables a todos los niveles de
gobierno. Posteriormente, el Decreto Supremo N.° 5322 (2025) aprobó un
nuevo plan de software libre y estándares abiertos, y el Decreto Supremo
N.° 5468 (2025) actualizó el plan de gobierno electrónico hasta 2028.
Estos planes rigen para las entidades públicas y no obligan directamente
a una universidad privada; se toman como marco de referencia porque el
sistema se construirá con tecnologías libres (apartado 2.5).

### 2.6.3. Norma de calidad: ISO/IEC 25010:2023

La norma ISO/IEC 25010 define el modelo de calidad de un producto de
software (ISO/IEC, 2023). Su edición de 2023 reemplazó a la de 2011 e
introduce cambios como la incorporación de *safety* como característica,
el cambio de *usability* a *interaction capability* y de *portability* a
*flexibility* (Arc42, s. f.). El presente trabajo toma esta norma como
referencia de calidad, en especial de la capacidad de interacción, que
se mide con el SUS (apartado 2.4.4). Los antecedentes nacionales usaron
versiones anteriores de la familia: ISO 9126 (Ramos, 2021) e ISO 25000
(Ramírez, 2022).

### 2.6.4. Reglamento General de Universidades Privadas y modalidades de graduación

El Reglamento General de Universidades Privadas, aprobado por el Decreto
Supremo N.° 1433 del 12 de diciembre de 2012, exige que cada universidad
privada cuente con un Reglamento de Graduación que defina, como mínimo,
las modalidades de graduación, sus requisitos y sus plazos (Decreto
Supremo N.° 1433, 2012, arts. 8 y 17). Para el nivel de Licenciatura, el
Ministerio de Educación reconoce cinco modalidades: tesis, proyecto de
grado, examen de grado, trabajo dirigido y graduación por excelencia.
Las cuatro primeras tienen una carga horaria de 400 horas académicas, y
la graduación por excelencia exige un promedio superior a 90 sobre 100,
haber aprobado todas las asignaturas en primera instancia y no haber
reprobado ni abandonado ninguna (Decreto Supremo N.° 1433, 2012, art.
58). Para el nivel de Técnico Superior las modalidades son monografía,
pasantía, proyecto de grado, examen de grado y graduación por excelencia
(Decreto Supremo N.° 1433, 2012, art. 58).

El Reglamento define el trabajo dirigido como un trabajo sistemático y
metódico que trata un problema práctico o un tema específico en una
institución o empresa, pública o privada, acreditada en el área, y que
plantea una propuesta de intervención aplicable (Decreto Supremo N.°
1433, 2012, glosario). Esta es la modalidad del presente trabajo, que
implementa un sistema web para atender una necesidad concreta de la
carrera. La universidad designa un docente guía o tutor, que no integra
el tribunal examinador (Decreto Supremo N.° 1433, 2012, arts. 58 y 59).
La defensa de grado de Licenciatura es pública ante un tribunal de cinco
examinadores: dos internos, dos de la universidad pública del
departamento y uno designado por el Ministerio de Educación (Decreto
Supremo N.° 1433, 2012, art. 59).

Otras disposiciones se relacionan con el sistema. Las universidades
deben mantener registros de calificaciones de cada asignatura o módulo,
firmados por el docente y la autoridad académica, foliados y con medidas
de seguridad (Decreto Supremo N.° 1433, 2012, art. 54). También
establece que las universidades permitirán que el estudiante siga su
historial académico, semestral o anual, por la página web de la
institución o con un ejemplar impreso, sin costo (Decreto Supremo N.°
1433, 2012, art. 55, par. IV). El sistema propuesto responde a este
segundo punto al ofrecer el seguimiento en línea, y deberá ser coherente
con el registro oficial de notas. El Decreto Supremo N.° 1433 se
mantiene vigente y sus disposiciones se concretan en los reglamentos
internos de cada universidad (apartado 2.6.5).

### 2.6.5. Reglamento de la universidad

La aplicación del sistema deberá adecuarse al Reglamento interno de
UNIOR sobre evaluación, registro y publicación de calificaciones y al
Reglamento de Graduación vigente para la modalidad de Trabajo Dirigido.
El Reglamento General de Universidades Privadas dispone que cada
universidad privada cuente, como mínimo, con un Reglamento Estudiantil,
que incluye un sistema de seguimiento académico y evaluación, y con un
Reglamento de Graduación; que sus reglamentos internos y sus
modificaciones sean aprobados mediante Resolución Ministerial, se
actualicen sin contravenir ese reglamento general y sean de conocimiento
de la comunidad universitaria (Decreto Supremo N.° 1433, 2012, arts. 8,
11, 17 y 56). Por ello, los reglamentos internos de la UNIOR vigentes
durante la ejecución del trabajo son el instrumento que concreta, para
la carrera, las disposiciones generales de ese decreto y prevalecen
sobre las definiciones operativas de este perfil. Los reglamentos de la
UNIOR no fueron proporcionados para esta versión del perfil; por ello,
antes de la aprobación definitiva, la Dirección de Carrera deberá
facilitar sus versiones vigentes y se incorporarán los artículos y
procedimientos aplicables. Mientras tanto, el diseño considera como
fuente oficial de las calificaciones los registros académicos validados
por la autoridad competente.

# CAPÍTULO III. MARCO METODOLÓGICO

## 3.1. Tipo de investigación

El trabajo es de tipo aplicado, porque se orienta a resolver una
necesidad concreta mediante una solución tecnológica; la investigación
aplicada se dirige principalmente a un objetivo práctico específico
(Organización para la Cooperación y el Desarrollo Económicos \[OCDE\],
2015). Esta fuente es anterior a 2016, pero se conserva porque el Manual
de Frascati 2015 es el estándar internacional que define la
investigación aplicada y, a la fecha de redacción de este perfil, no se
identificó una edición posterior. El enfoque es cuantitativo: se miden
el tiempo, el esfuerzo y la certidumbre con que los estudiantes conocen
sus notas, antes y después de la puesta en funcionamiento del sistema,
para comparar ambas mediciones (Hernández-Sampieri y Mendoza Torres,
2018).

Esta elección es coherente con la modalidad de Trabajo Dirigido, que
trata un problema práctico y plantea una propuesta de intervención
aplicable (Decreto Supremo N.° 1433, 2012, glosario), y con la medición
del acceso oportuno antes y después de la intervención.

## 3.2. Diseño de la investigación / Métodos

El diseño es preexperimental, con enfoque cuantitativo, y consiste en
medir el acceso antes (pre-test) y después (post-test) de implementar el
sistema en un solo grupo, sin grupo de control ni asignación aleatoria
(Hernández-Sampieri y Mendoza Torres, 2018). Se elige este diseño y no
el cuasiexperimental o el experimental propiamente dicho porque falta el
grupo de control: aunque se mide antes y después, solo se trabaja con un
grupo. En estos diseños se manipula la variable independiente (el
sistema), pero el control sobre otras influencias es mínimo
(Hernández-Sampieri y Mendoza Torres, 2018). Por ello, la diferencia
entre ambas mediciones indica un posible efecto del sistema, pero no
descarta otras explicaciones, como cambios en la gestión docente o en el
calendario del semestre.

El trabajo combina dos líneas. La primera es el desarrollo del sistema,
que sigue la metodología Scrum (apartado 3.3). La segunda es el
seguimiento del acceso oportuno a las calificaciones, que se mide con un
cuestionario en dos momentos: antes, con una medición previa que
pregunta por los dos últimos módulos cursados, y después, en los módulos
con el sistema en uso. Se emplea el método analítico para descomponer el
proceso actual de entrega de notas en sus pasos, identificar sus
componentes y reconocer los puntos críticos que deben atenderse mediante
el sistema.

Limitaciones del diseño: la muestra es por conveniencia y pequeña; no
hay grupo de control; la medición previa depende de la memoria de los
participantes; el autor es también estudiante de la carrera, lo que
puede sesgar su observación; y los resultados valen solo para esta
carrera (véase también el apartado 1.6.5).

## 3.3. Metodología de desarrollo de software / Gestión del proyecto

Se adopta Scrum, un marco de trabajo para desarrollar, entregar y
mantener productos complejos mediante entregas parciales en ciclos
cortos llamados sprints (Schwaber y Sutherland, 2020). Se elige porque
permite validar cada avance con los usuarios antes de seguir, lo que
reduce el riesgo de construir un sistema que no responda a la necesidad,
y porque Scrum es la metodología más repetida en los antecedentes
(Adriano y Guapi, 2023; Bermejo y Llatas, 2021; Ramos, 2021), lo que
facilita comparar. Su uso es obligatorio en los proyectos de software y
Trabajo Dirigido, según la guía de la carrera.

Responsabilidades de Scrum. Product Owner: representante de la Dirección
de Carrera o autoridad académica que designe formalmente la UNIOR; su
identidad se definirá en la reunión de inicio. Scrum Master: el
estudiante desarrollador asumirá inicialmente la facilitación y
seguimiento del marco de trabajo, salvo que la carrera disponga otra
asignación. Equipo de desarrollo: el estudiante. Estas asignaciones son
una adaptación operativa para un proyecto individual y deberán validarse
con la Dirección de Carrera. Scrum define las responsabilidades de
Product Owner, Scrum Master y Developers, y no exige que correspondan a
cargos institucionales específicos (Schwaber y Sutherland, 2020).

Sprints previstos, de dos semanas cada uno (seis sprints, 12 semanas de
desarrollo en total):

> Sprint 0. Requerimientos, historias de usuario, modelo de datos y
> prototipos de pantalla (Objetivo 2). Segunda mitad del mes 2 (fase 3
> de la Tabla 3).
>
> Sprint 1. Usuarios, roles y autenticación (Objetivo 3). Primera mitad
> del mes 3 (fase 4).
>
> Sprint 2. Registro de notas por materia y módulo, a cargo del docente
> (Objetivo 3). Segunda mitad del mes 3 (fase 4).
>
> Sprint 3. Consulta de calificaciones por el estudiante (Objetivo 3).
> Primera mitad del mes 4 (fase 4).
>
> Sprint 4. Reportes y pruebas funcionales (Objetivos 3 y 4). Segunda
> mitad del mes 4 (fase 4).
>
> Sprint 5. Implementación en la carrera, ajustes y validación con la
> escala SUS (Objetivo 4). Segunda mitad del mes 5 (fases 5 y 6).

Articulación con el cronograma de seis meses (Tabla 3). Cada sprint dura
dos semanas, de modo que los seis sprints suman 12 semanas; el
cronograma abarca unas 24 semanas (seis meses de cuatro semanas), y las
semanas restantes corresponden a actividades que anteceden o siguen a
los sprints. Antes de los sprints se ubican la revisión bibliográfica,
el diagnóstico del proceso actual y la medición previa (fases 1 y 2,
meses 1 y 2). El Sprint 0 ocupa la segunda mitad del mes 2 y, junto con
la validación de los prototipos y el refinamiento del Product Backlog
hasta el inicio del mes 3, completa la fase 3.

Los Sprints 1 a 4 corresponden al desarrollo (fase 4, meses 3 y 4); la
primera mitad del mes 5 queda como margen para incorporar las
correcciones surgidas de las revisiones de sprint y para capacitar a los
usuarios (fase 5). El Sprint 5 ocupa la segunda mitad del mes 5 e
incluye la implementación en la carrera y la validación con la escala
SUS. Las pruebas funcionales se preparan y se aplican por módulo desde
el Sprint 4 y se ejecutan de forma completa, junto con la escala SUS, en
la fase 6 (meses 5 y 6). Después de los sprints, el mes 6 se dedica al
cierre de las pruebas y de la validación SUS, a la medición posterior y
su comparación con la medición previa (fase 7) y a la redacción del
informe final (fase 8, que comienza en el mes 5). Estas ubicaciones son
referenciales y se ajustarán al calendario académico 2027 que apruebe la
Dirección de Carrera.

Durante el desarrollo se usarán datos de prueba; las calificaciones
reales se cargarán solo con la autorización de la carrera y manteniendo
el registro oficial como fuente de verdad (apartado 2.6.4).

## 3.4. Población y muestra

Población. La población de referencia estará constituida por los
estudiantes activos de la carrera de Ingeniería de Sistemas de la UNIOR
durante el periodo de ejecución. El tamaño poblacional (N) y la
distribución por semestre se solicitarán oficialmente a la Dirección de
Carrera antes de aplicar el cuestionario. Los docentes y el personal
administrativo serán usuarios del sistema y participarán en el
levantamiento de requerimientos y validación, pero no integrarán la
población del seguimiento del acceso. La unidad de análisis es el
estudiante: en cada medición responde sobre el acceso a las notas de los
módulos considerados (los dos últimos cursados en la medición previa y
los módulos con el sistema en uso en la posterior).

Muestra. Se empleará un muestreo no probabilístico por conveniencia,
integrado por los estudiantes activos que acepten participar
voluntariamente y que puedan responder tanto la medición previa como la
posterior. El número final de participantes (n) se establecerá después
de recibir la nómina oficial y convocar a los estudiantes; se informará
la cantidad de invitados, participantes iniciales y respuestas
completas. Este procedimiento se utiliza cuando la selección depende de
la disponibilidad y aceptación de los participantes, por lo que los
resultados no se generalizarán estadísticamente a toda la población
(Hernández-Sampieri y Mendoza Torres, 2018). Como referencia práctica
para un cuestionario, se procurará contar con al menos 30 participantes,
idealmente cerca de 40, previendo que algunos no completen ambas
mediciones; si no se alcanza esa cifra, se declarará como limitación.

Consideraciones éticas. La participación es voluntaria y se pide
consentimiento informado (Anexo D). El cuestionario pregunta por
tiempos, canales y percepciones, no por las calificaciones individuales,
y las respuestas se reportan de forma agrupada. Las aplicaciones se
harán con autorización de la Dirección de Carrera, en horarios acordados
con los participantes y en un ambiente sin interrupciones.

## 3.5. Técnicas e instrumentos de recolección de información

> Entrevista: para conocer el proceso actual y los requerimientos, con
> una guía semiestructurada (Anexo C) dirigida a la Dirección de
> Carrera, personal de secretaría o administración académica y docentes
> que registran calificaciones (Objetivos 1 y 2).
>
> Revisión documental: para reunir las fechas de cierre y de publicación
> de las notas de los dos últimos módulos (Objetivo 1) y los reglamentos
> y formatos de registro de notas (Objetivo 2), con una ficha de
> revisión (Objetivos 1 y 2).
>
> Encuesta: cuestionario de acceso a las calificaciones (Anexo A),
> aplicado antes y después: días transcurridos hasta conocer la nota,
> canal por el que la conoció, veces que debió consultar, certidumbre
> percibida (escala Likert de 1 a 5) y motivos por los que no la conoció
> a tiempo. El instrumento será revisado por tres expertos en
> metodología, sistemas o gestión académica y se realizará una prueba
> piloto con un pequeño grupo de estudiantes que no forme parte de la
> muestra definitiva. Se ajustará la redacción según las observaciones y
> se documentarán los cambios (Objetivos 1 y 5).
>
> Escala SUS: cuestionario de diez ítems que mide la usabilidad
> percibida, con puntaje de 0 a 100 (Brooke, 1996; Lewis, 2018); la
> versión de trabajo está en el Anexo B. Se interpreta con el promedio
> de referencia de Lewis (2018) y los valores de referencia para
> tecnologías educativas de Vlachogianni y Tselios (2022) (Objetivo 4).
>
> Lista de pruebas funcionales: casos de prueba derivados de los
> requerimientos de cada módulo, para verificar que el sistema hace lo
> que debe; la lista inicial está en el Anexo E (Objetivos 3 y 4).

Relación con las variables. Cada variable se mide con sus propios
instrumentos, sin duplicarlos: el acceso oportuno a las calificaciones
(variable dependiente) se mide con el cuestionario de acceso y, para la
brecha de publicación oficial (indicador 1.1), con la ficha de revisión
documental de los registros de la carrera; y el sistema web de notas
(variable independiente) con la lista de pruebas funcionales
(funcionalidad) y la escala SUS (usabilidad). La entrevista no mide
ninguna variable y la revisión documental solo mide el indicador 1.1;
ambas sirven además para diagnosticar el proceso actual y levantar los
requerimientos del sistema, por lo que el enfoque sigue siendo
cuantitativo. Todas las mediciones del acceso se hacen en el mismo grupo
de estudiantes.

## 3.6. Procedimiento, análisis de datos y matriz metodológica

Procedimiento. (1) Obtener la autorización de la carrera. (2) Elaborar y
validar los instrumentos. (3) Diagnosticar el proceso actual y aplicar
la medición previa. (4) Relevar requerimientos y diseñar el sistema
(Sprint 0). (5) Desarrollar los módulos por sprints. (6) Implementar el
sistema y capacitar a los usuarios. (7) Aplicar las pruebas funcionales
y la escala SUS. (8) Aplicar la medición posterior y comparar. (9)
Elaborar las conclusiones y el informe final.

Análisis de datos. Se usa estadística descriptiva (frecuencias,
porcentajes, promedios y medianas) en una hoja de cálculo. Para cada
dimensión del acceso oportuno (tiempo, esfuerzo y certidumbre) se
comparan los valores de antes y después, se calcula la diferencia y la
variación porcentual entre ambas mediciones (lo que responde a en qué
medida cambió el acceso) y se presentan en tablas y gráficos. El puntaje
SUS se calcula por participante y en promedio. Las pruebas funcionales
se resumen como porcentaje de casos aprobados, y las entrevistas se
agrupan por categorías. No se aplican pruebas de significancia, porque
el trabajo se limita a una comparación descriptiva. La Tabla 2 relaciona
cada objetivo con su técnica, instrumento, fuente y análisis.

**Tabla 2**

*Matriz Metodológica*

| **Objetivo específico**                                             | **Técnica**                               | **Instrumento**                                                        | **Fuente**                                                    | **Análisis**                                                |
|---------------------------------------------------------------------|-------------------------------------------|------------------------------------------------------------------------|---------------------------------------------------------------|-------------------------------------------------------------|
| 1\. Diagnosticar el proceso actual y medir el acceso (pre-test)     | Entrevista; revisión documental; encuesta | Guía de entrevista; ficha de revisión; cuestionario de acceso (previo) | Dirección y registros de la carrera; estudiantes              | Categorías; promedios y porcentajes                         |
| 2\. Diseñar el sistema según los requerimientos                     | Entrevista; revisión documental           | Guía de entrevista; ficha de revisión                                  | Dirección, docentes y administrativos; reglamentos y formatos | Lista priorizada de requerimientos (Product Backlog)        |
| 3\. Desarrollar los módulos del sistema                             | Desarrollo por sprints                    | Product Backlog; Sprint Backlog; repositorio de código                 | Equipo de desarrollo                                          | Cumplimiento por sprint                                     |
| 4\. Implementar y validar el sistema                                | Pruebas funcionales; encuesta             | Lista de pruebas funcionales; escala SUS                               | Sistema; usuarios                                             | Porcentaje de casos aprobados; puntaje SUS                  |
| 5\. Medir el acceso después (post-test) y compararlo con el inicial | Encuesta (posterior)                      | Cuestionario de acceso (posterior)                                     | Estudiantes                                                   | Comparación descriptiva antes y después (tablas y gráficos) |

# TEMARIO TENTATIVO DEL TRABAJO FINAL

> Capítulo I. Generalidades. Introducción, planteamiento del problema,
> objetivos, operacionalización de variables, justificación, alcances y
> contribución esperada.
>
> Capítulo II. Marco de referencia. Antecedentes y marcos conceptual,
> teórico, tecnológico y normativo.
>
> Capítulo III. Marco metodológico. Tipo y diseño, metodología Scrum,
> participantes, instrumentos y procedimiento.
>
> Capítulo IV. Diagnóstico. Proceso actual de entrega de notas y
> medición previa del acceso (Objetivo 1).
>
> Capítulo V. Análisis y diseño del sistema. Requerimientos, historias
> de usuario, casos de uso, modelo de datos, arquitectura y prototipos
> (Objetivo 2).
>
> Capítulo VI. Desarrollo e implementación. Sprints, módulos construidos
> y despliegue (Objetivos 3 y 4).
>
> Capítulo VII. Validación y resultados. Pruebas funcionales, SUS, y
> comparación del acceso antes y después (Objetivos 4 y 5).
>
> Capítulo VIII. Conclusiones y recomendaciones. Conclusiones por
> objetivo, limitaciones y recomendaciones.
>
> Referencias bibliográficas y anexos.

# CRONOGRAMA

**Tabla 3**

*Cronograma de Actividades del Proyecto*

| **Actividad / Fase**                                                   | **Mes 1** | **Mes 2** | **Mes 3** | **Mes 4** | **Mes 5** | **Mes 6** | **Resp.** | **%** |
|------------------------------------------------------------------------|-----------|-----------|-----------|-----------|-----------|-----------|-----------|-------|
| 1\. Revisión bibliográfica y antecedentes                              | X         |           |           |           |           |           | Est.      |       |
| 2\. Diagnóstico del proceso actual y medición previa (Obj. 1)          | X         | X         |           |           |           |           | Est.      |       |
| 3\. Análisis de requerimientos y diseño del sistema (Obj. 2; Sprint 0) |           | X         | X         |           |           |           | Est.      |       |
| 4\. Desarrollo por sprints (Obj. 3; Sprints 1 a 4)                     |           |           | X         | X         |           |           | Est.      |       |
| 5\. Implementación y capacitación de usuarios (Obj. 4; Sprint 5)       |           |           |           |           | X         |           | Est.      |       |
| 6\. Pruebas funcionales y validación con SUS (Obj. 4; Sprint 5)        |           |           |           |           | X         | X         | Est.      |       |
| 7\. Medición posterior y comparación (Obj. 5)                          |           |           |           |           |           | X         | Est.      |       |
| 8\. Redacción del informe final y entrega                              |           |           |           |           | X         | X         | Est.      |       |

*Nota.* X = actividad programada. Resp. = responsable (Est. =
estudiante). El porcentaje de avance se completará durante la ejecución.
Los meses se cuentan desde enero de 2027; las fechas efectivas deberán
adecuarse al calendario académico y a la autorización institucional. Los
Sprints 0 a 5 (apartado 3.3) se ubican en las actividades 3 a 6.

# PRESUPUESTO

**Tabla 4**

*Presupuesto Detallado del Proyecto*

| **N°** | **Descripción / Concepto**                                                          | **Cantidad**       | **Costo unitario** | **Total** |
|--------|-------------------------------------------------------------------------------------|--------------------|--------------------|-----------|
|        | **1. RECURSOS HUMANOS**                                                             |                    |                    |           |
| 1.1    | Horas de trabajo del estudiante (investigación y desarrollo)                        | 400 h              | Bs 20/h            | Bs 8.000  |
| 1.2    | Asesoría / tutorías especializadas (si aplica)                                      | Según tutoría      | Bs 0\*             | Bs 0\*    |
|        | **2. MATERIALES Y EQUIPOS**                                                         |                    |                    |           |
| 2.1    | Equipo de cómputo / laptop (uso o depreciación)                                     | 1 equipo existente | Bs 0\*             | Bs 0\*    |
| 2.2    | Software y licencias (herramientas libres: PHP, Laravel, MySQL, Sass, Vite, Docker) | —                  | Bs 0               | Bs 0      |
| 2.3    | Material de oficina / impresión / encuadernación                                    | 1 lote             | Bs 150             | Bs 150    |
|        | **3. SERVICIOS**                                                                    |                    |                    |           |
| 3.1    | Internet, hosting y dominio                                                         | 6 meses            | Bs 150/mes         | Bs 900    |
| 3.2    | Transporte / viáticos (visitas a la universidad)                                    | 1 lote             | Bs 150             | Bs 150    |
| 3.3    | Otros servicios (especificar)                                                       | —                  | Bs 0               | Bs 0      |
|        | **4. IMPREVISTOS (5-10%)**                                                          | 8 %                | ---                | Bs 736    |
|        | **TOTAL GENERAL**                                                                   | ---                | ---                | Bs 9.936  |

*Nota.* Montos referenciales en bolivianos (Bs), sujetos a cotización y
disponibilidad de recursos. El valor de Bs 20 por hora representa una
valoración estimada del trabajo del estudiante, no necesariamente un
desembolso en efectivo. Los conceptos marcados con costo cero suponen
que el equipo y las herramientas ya están disponibles. El imprevisto se
estimó aproximadamente en 8% de los costos directos.

Fuente de financiamiento: recursos propios del estudiante y, cuando
corresponda, recursos tecnológicos institucionales autorizados. La
disponibilidad de estos aportes deberá confirmarse antes de la
ejecución.

# REFERENCIAS BIBLIOGRÁFICAS

Adriano Escudero, W. G., y Guapi Cuji, D. A. (2023). Influencia del
código abierto y su simplicidad en el desarrollo de sistemas web
académicos. *Revista Científica y Tecnológica UPSE, 10*(1), 10–18.
https://doi.org/10.26423/rctu.v10i1.730

Arc42. (s. f.). *Update on ISO 25010, version 2023*. arc42 Quality
Model. https://quality.arc42.org/articles/iso-25010-update-2023

Autoridad de Regulación y Fiscalización de Telecomunicaciones y
Transportes. (2026). *Estado de situación de las telecomunicaciones en
Bolivia: gestión 2025*.
https://www.att.gob.bo/sites/default/files/archivos_listados_pdf/2026-09-21/Boletin%20ANUAL%20AUDITADO%202025%20SC.pdf

Bermejo Aponte, P. C., y Llatas Fernández, L. M. (2021). *Sistema web
para la mejora del rendimiento académico en la Asociación Educativa San
Francisco de Asís Ovalo Bolognesi N.° 0674* \[Tesis de grado,
Universidad César Vallejo\]. https://core.ac.uk/download/483442241.pdf

Bourgeois, D. T., Smith, J. L., Wang, S., y Mortati, J. (2019).
*Sistemas de información para los negocios y más allá*. LibreTexts.
https://espanol.libretexts.org/Bookshelves/Vocacional/Sistemas_de_Informacion_para_los_Negocios_y_Mas_Alla\_(Bourgeois)\_(Edicion_2019)

Brooke, J. (1996). SUS: A quick and dirty usability scale. En P. W.
Jordan, B. Thomas, B. A. Weerdmeester y I. L. McClelland (Eds.),
*Usability evaluation in industry* (pp. 189–194). Taylor & Francis.

Constitución Política del Estado. (2009). Gaceta Oficial del Estado
Plurinacional de Bolivia.
https://www.gacetaoficialdebolivia.gob.bo/normas/verGratis_gob/154183

Decreto Supremo N.° 1433. (2012, 12 de diciembre). *Reglamento General
de Universidades Privadas* \[Reglamento general y reglamentos
específicos de universidades privadas\]. Ministerio de Educación.
https://www.minedu.gob.bo/files/publicaciones/vesfp/dgesu/REGLAMENTO-U-PRIVADAS.pdf

Decreto Supremo N.° 3251. (2017, 12 de julio). Aprueba el Plan de
Implementación de Gobierno Electrónico y el Plan de Implementación de
Software Libre y Estándares Abiertos. Gaceta Oficial del Estado
Plurinacional de Bolivia. https://www.lexivox.org/norms/BO-DS-N3251.html

Decreto Supremo N.° 5322. (2025, 23 de enero). Aprueba el nuevo Plan de
Implementación de Software Libre y Estándares Abiertos \[Anexo\].
Agencia de Gobierno Electrónico y Tecnologías de Información y
Comunicación.
https://agetic.gob.bo/wp-content/uploads/2025/01/ANEXO-DS-5322.pdf

Decreto Supremo N.° 5468. (2025, 1 de octubre). Aprueba la actualización
del Plan de Implementación de Gobierno Electrónico 2025-2028. Gaceta
Oficial del Estado Plurinacional de Bolivia.
https://www.lexivox.org/norms/BO-DS-N5468.xhtml

DeLone, W. H., y McLean, E. R. (2003). The DeLone and McLean model of
information systems success: A ten-year update. *Journal of Management
Information Systems, 19*(4), 9–30.
https://doi.org/10.1080/07421222.2003.11045748

DeLone, W. H., y McLean, E. R. (2016). Information systems success
measurement. *Foundations and Trends® in Information Systems, 2*(1),
1–116. https://doi.org/10.1561/2900000005

Docker Inc. (s. f.). *What is Docker?*
https://docs.docker.com/get-started/docker-overview/

Gkrimpizi, T., Peristeras, V., y Magnisalis, I. (2023). Classification
of barriers to digital transformation in higher education institutions:
Systematic literature review. *Education Sciences, 13*(7), Artículo 746.
https://doi.org/10.3390/educsci13070746

Hernández-Sampieri, R., y Mendoza Torres, C. P. (2018). *Metodología de
la investigación: Las rutas cuantitativa, cualitativa y mixta*.
McGraw-Hill Education.

International Organization for Standardization y International
Electrotechnical Commission. (2008). *Software engineering — Software
product Quality Requirements and Evaluation (SQuaRE) — Data quality
model* (ISO/IEC 25012:2008). https://www.iso.org/standard/35736.html

International Organization for Standardization y International
Electrotechnical Commission. (2023). *Systems and software engineering —
Systems and software Quality Requirements and Evaluation (SQuaRE) —
Product quality model* (ISO/IEC 25010:2023).
https://www.iso.org/standard/78176.html

Laravel. (s. f.). *Installation* (versión 13.x). Laravel documentation.
https://laravel.com/docs/13.x/installation

Lewis, J. R. (2018). The System Usability Scale: Past, present, and
future. *International Journal of Human–Computer Interaction, 34*(7),
577–590. https://doi.org/10.1080/10447318.2018.1455307

Ley N.° 164. (2011, 8 de agosto). Ley General de Telecomunicaciones,
Tecnologías de Información y Comunicación. Gaceta Oficial del Estado
Plurinacional de Bolivia. https://www.lexivox.org/norms/BO-L-N164.html

Ley N.° 1080. (2018, 11 de julio). Ley de Ciudadanía Digital. Gaceta
Oficial del Estado Plurinacional de Bolivia.
https://web.senado.gob.bo/sites/default/files/LEY%20N%C2%B01080-2018.PDF

MDN Web Docs. (2026). *MVC*. Mozilla.
https://developer.mozilla.org/en-US/docs/Glossary/MVC

Miller, R., Chan, S. H. M., Whelan, H., y Gregório, J. (2025). A
comparison of data quality frameworks: A review. *Big Data and Cognitive
Computing, 9*(4), Artículo 93. https://doi.org/10.3390/bdcc9040093

Minor, K. A. (2023). Web application for providing score access to
facilitating students’ performance. *Journal of Students’ Research in
Computer Science, 4*(2), 199–214.
https://doi.org/10.31599/jsrcs.v4i2.2714

Oracle Corporation. (s. f.). *MySQL 8.4 reference manual: What is
MySQL?* https://dev.mysql.com/doc/refman/8.4/en/what-is-mysql.html

Oracle Corporation. (2026). *MySQL Workbench manual*.
https://dev.mysql.com/doc/workbench/en/

Organización para la Cooperación y el Desarrollo Económicos. (2015).
*Frascati manual 2015: Guidelines for collecting and reporting data on
research and experimental development*. OECD Publishing.
https://doi.org/10.1787/9789264239012-en

PHP Group. (s. f.). *What is PHP?* PHP Manual.
https://www.php.net/manual/en/intro-whatis.php

Postman Inc. (s. f.). *Postman documentation*.
https://learning.postman.com/docs/getting-started/introduction/

Ramírez Mendoza, N. M. (2022). *Sistema de información seguimiento
académico basado en tecnologías web. Caso: Instituto Técnico Integrado
San Antonio de Padua (INSTEIN)* \[Proyecto de grado, Universidad Pública
de El Alto\]. Repositorio Institucional UPEA.
http://repositorio.upea.bo/jspui/handle/123456789/1048

Ramos Nina, E. (2021). *Diseño e implementación de un sistema y
aplicativo web para el control y seguimiento académico. Caso: ICEI TECH*
\[Proyecto de grado, Universidad Pública de El Alto\]. Repositorio
Institucional UPEA.
https://repositorio.upea.bo/jspui/bitstream/123456789/1287/1/PG-0319%20EDWIN%20RAMOS%20NINA.pdf

Reenskaug, T. (1979). *The original MVC reports*. Universidad de Oslo.
https://duo.uio.no/handle/10852/9621

Sass Team. (s. f.). *Sass documentation*.
https://sass-lang.com/documentation/

Schwaber, K., y Sutherland, J. (2020). *La Guía Scrum*.
https://scrumguides.org/scrum-guide.html

Sommerville, I. (2016). *Software engineering* (10.ª ed.). Pearson.

Soto Zenteno, L. M. (2024). *Aplicativo web para el control de notas de
los estudiantes del Colegio Nacional de Imperial, Cañete, 2023* \[Tesis
de grado, Universidad Nacional de Cañete\].
https://gestion-repo.undc.edu.pe/items/74e0feaa-2bee-439a-8079-6905953a78f9

TablePlus. (s. f.). *TablePlus*. https://tableplus.com/

Virginia Information Technologies Agency. (s. f.). *Web application*. En
COV ITRM glossary.
https://www.vita.virginia.gov/policy--governance/glossary/cov-itrm-glossary/w/web-application.html

Vite. (s. f.). *Why Vite*. https://vite.dev/guide/why

Vlachogianni, P., y Tselios, N. (2022). Perceived usability evaluation
of educational technology using the System Usability Scale (SUS): A
systematic review. *Journal of Research on Technology in Education,
54*(3), 392–409. https://doi.org/10.1080/15391523.2020.1867938

Wang, R. Y., y Strong, D. M. (1996). Beyond accuracy: What data quality
means to data consumers. *Journal of Management Information Systems,
12*(4), 5–33. https://doi.org/10.1080/07421222.1996.11518099

Williams, A. (2024). Delivering effective student feedback in higher
education: An evaluation of the challenges and best practice.
*International Journal of Research in Education and Science, 10*(2),
473–501. https://doi.org/10.46328/ijres.3404

# ANEXOS

## Anexo A. Cuestionario de acceso a las calificaciones

Objetivo: recopilar información sobre el tiempo, los canales, el
esfuerzo y la certidumbre con que los estudiantes conocen sus
calificaciones. La versión previa pregunta por los dos últimos módulos
cursados; la versión posterior pregunta por los módulos gestionados con
el sistema. No se solicitan notas concretas ni contraseñas.

Consentimiento: su participación es voluntaria. Las respuestas se
analizarán de forma agrupada y se utilizarán únicamente con fines
académicos. Puede dejar de participar sin consecuencia académica. Marque
una opción por pregunta, salvo que se indique lo contrario.

Datos generales: semestre que cursa: \_\_\_\_\_\_\_\_\_\_. Código
anónimo del participante: \_\_\_\_\_\_\_\_\_\_. Fecha:
\_\_\_\_/\_\_\_\_/\_\_\_\_.

| **Pregunta**                                                                                                                                                                   | **Opciones de respuesta**                                                                                                                                          |
|--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|--------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| 1\. ¿Cuántos días hábiles transcurrieron desde el cierre del módulo hasta que conoció su calificación oficial?                                                                 | 0–1 día / 2–3 días / 4–7 días / 8–14 días / Más de 14 días / Aún no la conozco                                                                                     |
| 2\. ¿Por qué medio conoció la calificación?                                                                                                                                    | Sistema institucional / Docente en clase / Grupo de WhatsApp / Consulta presencial / Mensaje directo / Otro / Aún no la conozco                                    |
| 3\. ¿Cuántas veces tuvo que consultar para conocer su calificación? (a) a la carrera, secretaría o docente; (b) a compañeros, grupos de mensajería u otros medios no oficiales | Escriba un número entero en cada caso (0 si ninguna): (a) \_\_\_\_\_\_ veces; (b) \_\_\_\_\_\_ veces                                                               |
| 4\. ¿Tuvo que desplazarse físicamente a la universidad para conocer la nota?                                                                                                   | Sí / No                                                                                                                                                            |
| 5\. ¿La información que recibió fue clara y correspondía a su calificación oficial?                                                                                            | 1 Muy en desacuerdo / 2 En desacuerdo / 3 Ni de acuerdo ni en desacuerdo / 4 De acuerdo / 5 Muy de acuerdo                                                         |
| 6\. ¿Tuvo incertidumbre sobre si la calificación que recibió era definitiva y correcta?                                                                                        | 1 Ninguna / 2 Baja / 3 Moderada / 4 Alta / 5 Muy alta                                                                                                              |
| 7\. ¿Pudo consultar la calificación cuando la necesitó, sin depender de la presencia de otra persona?                                                                          | 1 Nunca / 2 Casi nunca / 3 A veces / 4 Casi siempre / 5 Siempre                                                                                                    |
| 8\. Si no conoció la nota oportunamente, ¿cuál fue el principal motivo?                                                                                                        | No se publicó / No asistí a clases / No estaba en el grupo de mensajería / No pude acudir a oficinas / No tenía acceso a internet o dispositivo / Otro / No aplica |
| 9\. ¿Qué dificultad encontró al consultar su calificación?                                                                                                                     | Respuesta abierta: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_                                            |
| 10\. En general, ¿qué tan satisfecho está con el proceso de consulta de calificaciones?                                                                                        | 1 Muy insatisfecho / 2 Insatisfecho / 3 Neutral / 4 Satisfecho / 5 Muy satisfecho                                                                                  |
| 11\. Si recuerda, indique la fecha en que conoció la calificación oficial. Si no la recuerda, marque «No recuerda».                                                            | Fecha: \_\_\_\_ / \_\_\_\_ / \_\_\_\_\_\_ No recuerda: \_\_\_\_                                                                                                    |

Nota de aplicación: mantener las mismas preguntas centrales en la
medición previa y posterior. En la medición posterior, añadir una
pregunta de uso: “¿Consultó su calificación mediante el sistema web?”
(Sí / No). No comparar participantes distintos como si fueran las mismas
personas; identificar respuestas pareadas mediante el código anónimo.

## Anexo B. Escala de usabilidad SUS

Se utilizará la System Usability Scale (SUS), instrumento estandarizado
de diez ítems (Brooke, 1996). El Anexo B presenta una versión de trabajo
en español para revisión; antes de aplicarla, la Dirección de Carrera
deberá aprobar la traducción y se realizará una comprobación de
comprensión en la prueba piloto. No se afirmará que esta redacción
constituye una adaptación validada si no se dispone de la fuente de
validación correspondiente. Los participantes responderán de 1
(totalmente en desacuerdo) a 5 (totalmente de acuerdo).

Ítems de referencia para la aplicación (versión de trabajo en español
basada en Brooke, 1996):

| **N.º** | **Enunciado**                                                                                    |
|---------|--------------------------------------------------------------------------------------------------|
| 1       | Creo que me gustaría utilizar este sistema con frecuencia.                                       |
| 2       | Encontré el sistema innecesariamente complejo.                                                   |
| 3       | Pensé que el sistema era fácil de utilizar.                                                      |
| 4       | Creo que necesitaría ayuda de una persona con conocimientos técnicos para utilizar este sistema. |
| 5       | Encontré que las distintas funciones del sistema estaban bien integradas.                        |
| 6       | Pensé que había demasiada inconsistencia en el sistema.                                          |
| 7       | Imagino que la mayoría de las personas aprendería a utilizar este sistema rápidamente.           |
| 8       | Encontré el sistema muy incómodo de utilizar.                                                    |
| 9       | Me sentí muy seguro utilizando el sistema.                                                       |
| 10      | Necesité aprender muchas cosas antes de poder utilizar el sistema.                               |

Cálculo: para los ítems impares se resta 1 a la respuesta; para los
pares se resta la respuesta a 5. Se suman los diez valores ajustados y
el resultado se multiplica por 2,5 (Brooke, 1996). El puntaje final
oscila entre 0 y 100. No representa un porcentaje. Se reportará el
promedio y la dispersión de los puntajes, además de la interpretación
descriptiva con Lewis (2018) y Vlachogianni y Tselios (2022).

## Anexo C. Guía de entrevista semiestructurada

Dirigida a: Dirección de Carrera, personal administrativo o secretaría
académica y docentes que registran calificaciones.

| **N.º** | **Pregunta**                                                                                                                        |
|---------|-------------------------------------------------------------------------------------------------------------------------------------|
| 1       | Describa el procedimiento que se sigue desde el cierre de un módulo hasta que la calificación queda registrada oficialmente.        |
| 2       | ¿Quién recibe, revisa, valida y autoriza las calificaciones?                                                                        |
| 3       | ¿Qué medios se utilizan actualmente para comunicar las notas a los estudiantes?                                                     |
| 4       | ¿Cuánto tiempo suele transcurrir entre el cierre del módulo y la disponibilidad de las notas? ¿Existe un plazo formal?              |
| 5       | ¿Qué problemas o consultas se presentan con mayor frecuencia, cuántas se atienden por módulo y cuánto tiempo toma atender cada una? |
| 6       | ¿Qué documentos o registros se consideran la fuente oficial de las calificaciones?                                                  |
| 7       | ¿Qué información debe registrar un docente y qué reportes necesita la administración?                                               |
| 8       | ¿Qué perfiles de usuario deberían acceder al sistema y qué permisos tendría cada uno?                                               |
| 9       | ¿Qué medidas deben aplicarse para proteger la confidencialidad e integridad de las calificaciones?                                  |
| 10      | ¿Qué condiciones técnicas e institucionales deben cumplirse para implementar el sistema?                                            |
| 11      | ¿Qué restricciones, reglamentos o procedimientos internos debe respetar el proyecto?                                                |
| 12      | ¿Qué criterios permitirían considerar que el sistema cumple su propósito?                                                           |

Registro de entrevista: código del entrevistado: \_\_\_\_\_\_\_\_;
función: \_\_\_\_\_\_\_\_; fecha: \_\_\_\_\_\_\_\_; duración:
\_\_\_\_\_\_\_\_; consentimiento: Sí / No. Observaciones y acuerdos:
\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_.

## Anexo D. Modelo de solicitud de autorización y consentimiento

SOLICITUD DE AUTORIZACIÓN INSTITUCIONAL

Oruro, \_\_\_\_ de \_\_\_\_\_\_\_\_\_\_ de 2027

Señor(a): Dirección de Carrera de Ingeniería de Sistemas – UNIOR

Ref.: Solicitud de autorización para diagnóstico, levantamiento de
requerimientos y validación de un sistema web de consulta y gestión de
notas.

Por medio de la presente solicito autorización para realizar
entrevistas, aplicar cuestionarios voluntarios a estudiantes y usuarios
académicos, revisar los procedimientos y formatos institucionales
pertinentes y efectuar una implementación piloto del sistema propuesto.
La utilización de datos reales de calificaciones quedará condicionada a
la autorización expresa de la autoridad competente. En las pruebas se
priorizarán datos ficticios o anonimizados. Se respetará la
confidencialidad de la información y los resultados se presentarán de
forma agrupada.

Atentamente,

Julio Cesar Choque Mamani  
Estudiante – Ingeniería de Sistemas  
Firma: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

CONSENTIMIENTO INFORMADO DEL PARTICIPANTE

He sido informado(a) sobre el objetivo académico del estudio, las
actividades que se me solicitarán y el carácter voluntario de mi
participación. Comprendo que no se recogerá mi contraseña ni se
publicará mi calificación individual; mis respuestas serán identificadas
mediante un código y se presentarán de forma agrupada. Puedo retirarme
sin sanción ni efecto sobre mi situación académica.

Acepto participar: Sí \_\_\_\_ No \_\_\_\_ Código: \_\_\_\_\_\_\_\_\_\_
Fecha: \_\_\_\_\_\_\_\_\_\_

Firma del participante (si corresponde):
\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

## Anexo E. Lista inicial de pruebas funcionales

| **Código** | **Módulo**               | **Condición / entrada**                                                   | **Resultado esperado**                                                                                 |
|------------|--------------------------|---------------------------------------------------------------------------|--------------------------------------------------------------------------------------------------------|
| PF-01      | Inicio de sesión         | Credenciales válidas                                                      | El usuario accede al panel correspondiente a su rol.                                                   |
| PF-02      | Autenticación            | Contraseña incorrecta                                                     | El sistema rechaza el acceso y muestra un mensaje sin revelar información sensible.                    |
| PF-03      | Control de roles         | Estudiante intenta abrir una función administrativa                       | El sistema deniega el acceso.                                                                          |
| PF-04      | Gestión de usuarios      | Administrador registra un usuario con datos válidos                       | El usuario queda registrado con rol asignado.                                                          |
| PF-05      | Registro de notas        | Docente registra notas de una materia y módulo autorizado                 | Las notas se guardan y quedan asociadas a materia, módulo y estudiante.                                |
| PF-06      | Validación de notas      | Se introduce una nota fuera del rango permitido                           | El sistema impide guardar el valor y comunica el error.                                                |
| PF-07      | Consulta individual      | Estudiante consulta sus calificaciones                                    | Se muestran únicamente sus propias calificaciones autorizadas.                                         |
| PF-08      | Privacidad               | Estudiante modifica el identificador de consulta para acceder a otra nota | El sistema impide consultar información de otro estudiante.                                            |
| PF-09      | Reportes                 | Usuario administrativo genera reporte autorizado                          | El sistema presenta datos consistentes con los registros almacenados.                                  |
| PF-10      | Trazabilidad             | Usuario autorizado modifica una calificación                              | El sistema registra usuario, fecha, motivo, valor anterior y valor nuevo, y conserva la nota original. |
| PF-11      | Sesión                   | Usuario cierra sesión                                                     | La sesión finaliza y las páginas protegidas requieren autenticación.                                   |
| PF-12      | Interfaz adaptable       | Acceso desde computadora y teléfono con navegador                         | La interfaz mantiene legibilidad y permite completar las operaciones principales.                      |
| PF-13      | Validación y publicación | Docente carga una nota que aún no fue validada por la autoridad           | La nota no es visible para el estudiante hasta que se valida.                                          |
| PF-14      | Integridad               | Se compara la nota que ve el estudiante con el registro oficial validado  | Los valores coinciden en el 100 % de los casos verificados.                                            |

Registro de ejecución: fecha: \_\_\_\_\_\_\_\_; versión:
\_\_\_\_\_\_\_\_; responsable: \_\_\_\_\_\_\_\_; resultado: Aprobado /
Rechazado; evidencia: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_;
observaciones: \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_.

Criterio de aceptación: una prueba se considera aprobada cuando el
resultado observado coincide con el resultado esperado. Los defectos
encontrados se registrarán y corregirán antes de la validación final.

## Anexo F. Matriz de consistencia

La matriz resume el problema, los objetivos y las variables del trabajo
con las mismas palabras del título.

**Tabla 5**

*Matriz de Consistencia*

| **Nivel**    | **Problema**                                                                                                                                                                                                                | **Objetivo**                                                                                                                                                                                                                                                                                      | **Variable**                                                                           | **Dimensiones**                                                                        |
|--------------|-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|----------------------------------------------------------------------------------------|----------------------------------------------------------------------------------------|
| General      | ¿En qué medida la implementación de un sistema web de notas mejora el acceso oportuno a las calificaciones de los estudiantes de Ingeniería de Sistemas de la UNIOR?                                                        | Implementar, con la metodología Scrum, un sistema web de notas con arquitectura cliente-servidor, control de acceso por roles y trazabilidad de las calificaciones, para mejorar el acceso oportuno a las calificaciones de los estudiantes de Ingeniería de Sistemas de la UNIOR.                | Independiente: sistema web de notas. Dependiente: acceso oportuno a las calificaciones | Funcionalidad, seguridad y trazabilidad, y usabilidad; tiempo, esfuerzo y certidumbre  |
| Específico 1 | ¿Cómo es el proceso actual de entrega de notas y cuál es el acceso de los estudiantes a sus calificaciones?                                                                                                                 | Diagnosticar el proceso actual de entrega de notas y medir el acceso oportuno de los estudiantes a sus calificaciones (pre-test).                                                                                                                                                                 | Acceso oportuno a las calificaciones                                                   | Tiempo, esfuerzo y certidumbre (medición previa)                                       |
| Específico 2 | ¿Qué requerimientos funcionales, de arquitectura y de seguridad debe cumplir el sistema para estudiantes, docentes y administrativos, incluido el acceso remoto y las reglas de registro y rectificación de calificaciones? | Diseñar el sistema según los requerimientos de estudiantes, docentes y administrativos, definiendo la arquitectura web cliente-servidor con patrón modelo-vista-controlador (MVC), la seguridad de acceso por roles, las reglas de registro y rectificación de calificaciones y el acceso remoto. | Sistema web de notas                                                                   | Funcionalidad (requerimientos); seguridad (reglas de acceso, registro y rectificación) |
| Específico 3 | ¿Cómo desarrollar los módulos de usuarios y roles, registro de notas, consulta del estudiante y reportes, con control de integridad y trazabilidad de las calificaciones?                                                   | Desarrollar los módulos de usuarios y roles, registro de notas, consulta del estudiante y reportes, aplicando la metodología Scrum e incorporando validación de datos, control de integridad y registro de auditoría de los cambios en las calificaciones.                                        | Sistema web de notas                                                                   | Funcionalidad (módulos implementados); trazabilidad (auditoría de cambios)             |
| Específico 4 | ¿El sistema implementado cumple los criterios de aceptación definidos (pruebas funcionales y de control de acceso) y es usable para los estudiantes?                                                                        | Implementar el sistema en la carrera y validarlo mediante pruebas funcionales, pruebas de control de acceso y la escala de usabilidad SUS, según los criterios de aceptación del apartado 1.3.3.                                                                                                  | Sistema web de notas                                                                   | Funcionalidad (requerimientos y pruebas); seguridad; usabilidad (puntaje SUS)          |
| Específico 5 | ¿Cómo cambia el acceso oportuno a las calificaciones después de implementar el sistema?                                                                                                                                     | Medir de nuevo el acceso oportuno a las calificaciones (post-test) y compararlo con el obtenido antes de la implementación.                                                                                                                                                                       | Acceso oportuno a las calificaciones                                                   | Tiempo, esfuerzo y certidumbre (medición posterior)                                    |

**ANEXO G. HORARIOS Y OFERTA DE ASIGNATURAS – GESTIÓN II/2026**

Los siguientes horarios (Figuras G1 a G3) se incorporan como evidencia
documental de la oferta de asignaturas, turnos, docentes y fechas
programadas para los tres módulos de la Gestión II/2026. Su finalidad es
describir la organización modular de la carrera. No contienen
información sobre publicación de calificaciones, número de estudiantes
inscritos ni cantidad de consultas; por tanto, no se utilizan como
fuente para esos indicadores.

Figura G1. Horario del primer módulo – Gestión II/2026. La mayoría de
las asignaturas finaliza el 12 de septiembre; Taller de Grado figura
hasta el 23 de diciembre de 2026.


*Nota.* En el horario original, la casilla de docente de Auditoría de
Sistemas (octavo semestre, turno noche, 20:30–22:00) figura sin
asignación. Se conserva tal como aparece en la fuente, porque los
horarios se incluyen únicamente para contextualizar la estructura
modular de la carrera.

Figura G3. Horario del tercer módulo – Gestión II/2026 (3 de noviembre
al 21 de diciembre de 2026).

