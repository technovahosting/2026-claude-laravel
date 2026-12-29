# Curso de Laravel 13 con un agente — guía para Claude

Curso en español para aprender Laravel 13 (PHP) trabajando con un agente de IA (Claude Code): el agente
escribe, la persona revisa y prueba. Para quien ya programa algo de PHP y no conoce el Laravel actual.

- Responder y escribir el contenido en español, con frases cortas y sin dar nada por sabido.
- **El repositorio es público.** No escribir datos personales, nombres de personas, correos, rutas del equipo
  ni claves en ningún archivo, ni en los mensajes de commit.

## Cómo está hecho

| Fuente | Qué es |
|---|---|
| `README.md` | Inicio, con la sección **Carga horaria** |
| `01-…md` a `08-…md` | Lecciones (Markdown) |
| `ruta.md` | Plan semana a semana y tiempo de cada lección |
| `chuleta.md`, `recursos.md`, `progreso.md` | Órdenes y conceptos, documentación oficial, casillas por semana |
| `ejercicios/` | Código PHP y Blade de las lecciones, en las mismas rutas que un proyecto Laravel. `ejercicios/README.md` es el texto de la página «Ejercicios» |
| `generar_html.py` | Plantilla, estilos y menú; une todo en `index.html` (un solo archivo generado: no se edita a mano) |
| `voz.js`, `narracion.js` | Narración guiada (atrás, pausa, adelante). Usa el audio grabado de `audio/` si existe y el texto no cambió; si no, la voz del navegador |
| `generar_audio.py`, `audio/` | Graba la narración con edge-tts (envía el texto de las lecciones a ese servicio). Voz `es-MX-DaliaNeural`. Si cambia un texto narrado: `python generar_audio.py` y subir `audio/` (caché en `.cache-voz/`, que no se sube) |
| `capitulos.py`, `capitulos.js`, `examenes.json` | Capítulos de unos 5 minutos: cada lección se parte donde tenga `<!-- capitulo -->` (`leccion2`, `leccion2-2`…). Cada capítulo lleva arriba «Escuchar el capítulo» y «Música de fondo», y al final el examen de `examenes.json` (3 preguntas con `repaso`: título de la parte que lo explica). El siguiente capítulo no se abre hasta acertarlas todas. `capitulos.js` es el mismo archivo en todos los cursos |
| `musica.js`, `musica/` | Música opcional: pistas libres (CC BY 4.0, ver `musica/CREDITOS.md`), música generada o YouTube |
| `estudio.js` | Temporizador de estudio (botón «Estudiar»): bloques de 10 a 40 minutos |
| `practica/` | Donde cada quien crea su proyecto Laravel. No se versiona |

## Reglas

- Capítulos: de 4 a 6 minutos narrados (`generar_html.py` avisa si uno se sale). Si uno pasa de 6, agregar una marca `<!-- capitulo -->`
  antes de un `##` y escribir el examen del capítulo nuevo en `examenes.json`. Cada `repaso` debe ser el comienzo
  de un título de ese capítulo. Probar en Chrome sin ventana: candado, repaso al fallar, desbloqueo y audio grabado.
- Después de cambiar un `.md` o un archivo de `ejercicios/`: `python generar_html.py` y subir también `index.html`
  (`pip install -r requirements.txt` la primera vez).
- Añadir una página: agregarla a `PAGINAS`. Añadir un archivo de ejercicio: agregarlo a `EJERCICIOS`
  (el generador se detiene si hay un archivo en `ejercicios/` que no está en la lista).
- Cada lección tiene las mismas partes, en este orden: qué es, ejemplo mínimo, pídeselo al agente, revisa lo
  que hizo, listo cuando…, repaso sin mirar. La primera línea da el tiempo de lectura y de práctica.
- **La carga horaria está en tres lugares** que deben coincidir: la tabla de `README.md`, las dos tablas de
  `ruta.md` y la primera línea de cada lección. Total actual: 40 horas en 5 semanas (6,5 de lectura, 28,5 de
  práctica, 5 de repaso).
- **No inventar API.** Antes de escribir una versión, una orden de instalación, un nombre de paquete, de clase
  o de método, comprobarlo en la documentación oficial (`laravel.com/docs/13.x`). Lo que no se pueda confirmar
  se escribe como «compruébalo en la documentación». El AI SDK, Boost y los kits de inicio cambian rápido.
- El código de `ejercicios/` es material de estudio: corto, legible, con comentarios en español e
  identificadores en inglés (las convenciones de Laravel dependen del plural en inglés). Comprobar la sintaxis
  con `php -l`. No convertirlo en una aplicación completa ni agregar `vendor/`.
- Ningún ejercicio ni prueba llama a un proveedor de IA real: se usa `fake()`.
- La página viene de la misma plantilla que los otros cursos de esta serie (mismos guiones, claves de guardado
  `laravel-…`; las casillas y las notas se guardan en `laravel-curso`). Probar en celular, en modo oscuro y con
  Chrome sin ventana (`--headless=new --dump-dom`; `index.html?guion` devuelve el guion de la narración).
- Solo música con licencia libre en `musica/`.

## Pendiente

- El código de `ejercicios/` pasó `php -l` con PHP 8.1, pero no se ejecutó dentro de una aplicación Laravel 13
  real. Al probarlo, corregir lo que no coincida y quitar este aviso (también en `README.md` y
  `ejercicios/README.md`).
- Sin comprobar en la documentación: las opciones exactas que pregunta `laravel new` (si existe «sin kit de
  inicio» y cómo se elige Pest o PHPUnit) y las opciones de `composer install` para el servidor.

## Perfil del estudiante (`perfil.js`)

`perfil.js` es el mismo archivo en todos los cursos (cuántica, Docker, Agentes, Laravel, Next.js, Rust e inglés).
La primera vez pregunta nombre, correo y trato (masculino, femenino o neutro) y lo guarda **solo en el
navegador** (`localStorage` "cursos-perfil", compartido por todos los cursos del sitio); no se envía a ningún lado.
`capitulos.js` lo usa para hablar al estudiante por su nombre ("¡Capítulo aprobado, David!") y para el botón
"Mi progreso" (resumen para copiar o enviar al correo o por WhatsApp). La narración grabada no dice el nombre:
es la misma para todos. Si se cambia `perfil.js`, copiarlo igual a todos los cursos.
