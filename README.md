# Curso: Laravel 13 con un agente

**Versión web, más cómoda de leer:** <https://technovahosting.github.io/2026-claude-laravel/>

Curso práctico en español para aprender **Laravel 13** (PHP) trabajando con un **agente de IA** (Claude Code).
El agente escribe buena parte del código. Tú decides qué se hace, lo revisas y lo pruebas.

Es para quien ya programa algo de PHP pero no conoce el Laravel de hoy. No hace falta haber usado un agente.

## Leerlo como página

Abre `index.html` en el navegador: tiene todas las lecciones, **narración guiada** (te lee la página en voz alta),
música de fondo opcional y un temporizador de estudio. Funciona sin internet.

Cada lección está partida en **capítulos de unos 4 minutos**. Cada capítulo se puede escuchar con la
narración grabada y termina con un examen de 3 preguntas: el capítulo siguiente se abre al acertarlas todas.
Si fallas una, el botón «Repasar» te lleva a la parte que lo explica.

## Por qué aprenderlo ahora

- **Laravel 13** salió el 17 de marzo de 2026. Pide PHP 8.3 o más nuevo. Cambia poco respecto a la versión 12, así que lo que aprendas dura.
- **Laravel AI SDK** (paquete `laravel/ai`): una sola forma de usar modelos de IA desde tu aplicación, con agentes, herramientas y pruebas simuladas.
- **Laravel Boost** (paquete `laravel/boost`): un servidor MCP que le da al agente datos reales de tu proyecto: la base de datos, los errores y la documentación de la versión exacta que usas.
- Laravel tiene **convenciones fijas**: cada cosa va en un lugar conocido. Por eso un agente acierta más con Laravel que con un proyecto sin reglas.

## La idea en una frase

Tú pides una cosa pequeña, el agente la escribe, tú la **revisas** con una lista corta y la **pruebas**. Después, la siguiente.

```
pedido pequeño → el agente escribe → tú lees el cambio → php artisan test → commit
```

## Lecciones

| # | Lección | Qué aprendes | Tiempo |
|---|---|---|---|
| 1 | [Instalación y estructura](01-instalacion-y-estructura.md) | Crear el proyecto, conocer las carpetas y conectar el agente con Laravel Boost | 3 h |
| 2 | [Rutas y controladores](02-rutas-y-controladores.md) | Cómo llega una dirección a tu código | 4 h |
| 3 | [Vistas: Blade o Inertia](03-vistas-blade-o-inertia.md) | Mostrar páginas y cuándo conviene cada opción | 3,5 h |
| 4 | [Eloquent y migraciones](04-eloquent-y-migraciones.md) | Tablas, modelos y consultas | 3,5 h |
| 5 | [Validación](05-validacion.md) | Reglas, mensajes y Form Requests | 3 h |
| 6 | [Autenticación](06-autenticacion.md) | Registro e inicio de sesión con los kits de inicio | 4 h |
| 7 | [Pruebas](07-pruebas.md) | Comprobar con Pest lo que hizo el agente | 3,5 h |
| 8 | [IA, colas y despliegue](08-ia-colas-y-despliegue.md) | Laravel AI SDK, trabajos en cola, tareas programadas y publicar | 3,5 h |

Además: [ruta semana a semana](ruta.md), [ejercicios](ejercicios/README.md), [chuleta](chuleta.md),
[recursos](recursos.md) y [progreso](progreso.md).

## Carga horaria

**40 horas en 5 semanas: 8 horas por semana.** De cada 10 horas, 7 son de práctica.

| Semana | Lecciones | Lectura | Práctica | Repaso | Total |
|---|---|---|---|---|---|
| 1 | 1 y 2 | 1,5 h | 5,5 h | 1 h | 8 h |
| 2 | 3 y 4 | 1,5 h | 5,5 h | 1 h | 8 h |
| 3 | 5 y 6 | 1,5 h | 5,5 h | 1 h | 8 h |
| 4 | 7 y 8 | 2 h | 5 h | 1 h | 8 h |
| 5 | Proyecto final | 0 h | 7 h | 1 h | 8 h |
| **Total** | | **6,5 h** | **28,5 h** | **5 h** | **40 h** |

Cómo se usa ese tiempo:

- **Sesiones de 30 a 45 minutos.** Ocho horas son unas 12 sesiones de 40 minutos: dos por día, seis días. El botón «Estudiar» tiene bloques de 30 y 40 minutos.
- **Más hacer que leer.** Lee la lección una vez (15 a 20 minutos) y pasa a la práctica. Vuelve al texto solo cuando te trabes.
- **Repaso sin mirar.** Cada lección termina con preguntas. Respóndelas de memoria al día siguiente y otra vez a la semana. Recordar cuesta más que releer, y por eso se queda.
- **Si tienes menos tiempo:** 4 horas por semana en 10 semanas da el mismo resultado. Menos de 3 sesiones por semana no: se olvida entre una y otra.

El detalle por día está en la [ruta](ruta.md).

## Qué hay en el repositorio

| Archivo o carpeta | Qué es |
|---|---|
| `01-…md` a `08-…md` | Las lecciones |
| `ruta.md` | El plan semana a semana |
| `ejercicios/` | Código real y pequeño de cada lección, en las mismas rutas que usa Laravel |
| `chuleta.md` | Órdenes de artisan y conceptos, para tener a la vista |
| `recursos.md` | Documentación oficial |
| `progreso.md` | Casillas por semana |
| `practica/` | Aquí creas tu proyecto. No se sube al repositorio |

## Empezar en 15 minutos

1. Lee la [lección 1](01-instalacion-y-estructura.md) hasta «Ejemplo mínimo».
2. Instala PHP, Composer y el instalador de Laravel como indica.
3. Crea el proyecto y ábrelo en el navegador:

```
laravel new tareas
cd tareas
npm install && npm run build
composer run dev
```

Si ves la página de bienvenida en `http://localhost:8000`, ya tienes Laravel funcionando.

## Estado

Primera versión (diciembre de 2026). Las órdenes y los nombres de paquetes se comprobaron contra la documentación
oficial de Laravel 13. El código de `ejercicios/` pasó la revisión de sintaxis de PHP, pero **no se ejecutó dentro
de una aplicación Laravel real**: si algo no coincide con tu versión, manda la documentación.
