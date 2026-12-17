# Ruta y carga horaria

**40 horas en 5 semanas.** Ocho horas por semana, en sesiones de 30 a 45 minutos.

## Reparto por semana

| Semana | Lecciones | Lectura | Práctica | Repaso | Total |
|---|---|---|---|---|---|
| 1 | 1 y 2 | 1,5 h | 5,5 h | 1 h | 8 h |
| 2 | 3 y 4 | 1,5 h | 5,5 h | 1 h | 8 h |
| 3 | 5 y 6 | 1,5 h | 5,5 h | 1 h | 8 h |
| 4 | 7 y 8 | 2 h | 5 h | 1 h | 8 h |
| 5 | Proyecto final | 0 h | 7 h | 1 h | 8 h |
| **Total** | | **6,5 h** | **28,5 h** | **5 h** | **40 h** |

## Tiempo de cada lección

| Lección | Lectura | Práctica | Total |
|---|---|---|---|
| 1. Instalación y estructura | 45 min | 2 h 15 min | 3 h |
| 2. Rutas y controladores | 45 min | 3 h 15 min | 4 h |
| 3. Vistas: Blade o Inertia | 45 min | 2 h 45 min | 3 h 30 min |
| 4. Eloquent y migraciones | 45 min | 2 h 45 min | 3 h 30 min |
| 5. Validación | 30 min | 2 h 30 min | 3 h |
| 6. Autenticación | 1 h | 3 h | 4 h |
| 7. Pruebas | 45 min | 2 h 45 min | 3 h 30 min |
| 8. IA, colas y despliegue | 1 h 15 min | 2 h 15 min | 3 h 30 min |
| Proyecto final | | 7 h | 7 h |
| Repaso (1 h por semana) | | | 5 h |

## Cómo estudiar

- **Una sesión dura 30 a 45 minutos.** Después, 5 a 10 minutos de descanso lejos de la pantalla.
- **Dos sesiones por día, seis días.** Es mejor que un sábado entero: lo que se reparte se recuerda más.
- **Lee poco y haz mucho.** La lectura de una lección cabe en una sesión. El resto es teclado.
- **Escribe a mano el primer ejemplo.** El «ejemplo mínimo» lo tecleas tú. Recién después le pides al agente.
- **Repaso sin mirar.** Tapa la lección y responde las preguntas del final. Lo que no salga, lo marcas y lo vuelves a intentar dos días después.
- **Un commit por paso que funciona.** Así, si el agente rompe algo, vuelves atrás sin perder nada.

## Semana 1: el proyecto y el camino de una petición

| Día | Sesión 1 | Sesión 2 |
|---|---|---|
| 1 | Leer la lección 1 | Instalar PHP, Composer y el instalador |
| 2 | Crear el proyecto `tareas` y recorrer las carpetas | Instalar Laravel Boost y hacer la primera pregunta al agente |
| 3 | Leer la lección 2 | Teclear las tres rutas del ejemplo |
| 4 | Crear el controlador a mano | Pedir al agente el controlador de recurso |
| 5 | Revisar lo que hizo con la lista | `php artisan route:list` y probar cada ruta |
| 6 | Repaso sin mirar de las lecciones 1 y 2 | Sesión libre: lo que quedó pendiente |

## Semana 2: páginas y datos

| Día | Sesión 1 | Sesión 2 |
|---|---|---|
| 1 | Leer la lección 3 | Teclear la plantilla base y la lista |
| 2 | Pedir al agente el formulario | Revisarlo: `@csrf`, escapado, enlaces con `route()` |
| 3 | Leer la lección 4 | Escribir la migración y el modelo a mano |
| 4 | Jugar con `php artisan tinker`: crear, buscar, cambiar, borrar | Pedir al agente que conecte el controlador con el modelo |
| 5 | Revisar con la lista | Agregar una columna con una migración nueva |
| 6 | Repaso sin mirar de las lecciones 3 y 4, y otra vez las de la semana 1 | Sesión libre |

## Semana 3: datos que entran y personas que entran

| Día | Sesión 1 | Sesión 2 |
|---|---|---|
| 1 | Leer la lección 5 | Validar en el controlador con `$request->validate()` |
| 2 | Pasar las reglas a un Form Request | Probar a mano: título vacío, fecha vieja, texto larguísimo |
| 3 | Leer la lección 6 | Crear `tareas2` con un kit de inicio y recorrerlo |
| 4 | Pedir al agente que pase las tareas al proyecto nuevo | Revisar: rutas protegidas con `auth` |
| 5 | Hacer que cada persona vea solo sus tareas | Probar con dos usuarios |
| 6 | Repaso sin mirar de las lecciones 5 y 6, y las de la semana 2 | Sesión libre |

## Semana 4: confianza y lo nuevo

| Día | Sesión 1 | Sesión 2 |
|---|---|---|
| 1 | Leer la lección 7 | Escribir a mano la primera prueba |
| 2 | Pedir al agente las pruebas que faltan | Romper el código a propósito: ¿alguna prueba lo nota? |
| 3 | Leer la lección 8, parte de IA | Instalar `laravel/ai` y crear el agente `TaskCoach` |
| 4 | Probar el agente con `fake()` | Leer colas y tareas programadas, y crear el trabajo |
| 5 | Leer despliegue y hacer la lista de publicación | Ejecutar `php artisan optimize` y `php artisan test` |
| 6 | Repaso sin mirar de las lecciones 7 y 8, y las de la semana 3 | Sesión libre |

## Semana 5: proyecto final

Un proyecto propio y pequeño, de principio a fin, con el mismo método. Ideas: gastos del mes, turnos de un
consultorio, inventario de un almacén, biblioteca de una escuela.

| Día | Qué hacer |
|---|---|
| 1 | Escribir en media página qué hace y qué **no** hace. Crear el proyecto con kit de inicio y Boost |
| 2 | Migraciones y modelos (dos tablas relacionadas como mucho) |
| 3 | Rutas, controlador y vistas de la primera tabla, con validación |
| 4 | La segunda tabla y su relación con la primera |
| 5 | Pruebas de lo importante. Una función con el AI SDK, probada con `fake()` |
| 6 | Lista de despliegue, repaso general sin mirar y anotar qué aprendiste en [progreso](progreso.md) |

Lleva la cuenta en [progreso](progreso.md).
