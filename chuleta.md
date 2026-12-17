# Chuleta

Para tener a la vista mientras practicas.

## Empezar

| Orden | Qué hace |
|---|---|
| `laravel new nombre` | Crea un proyecto |
| `composer run dev` | Arranca servidor, colas y Vite |
| `npm install && npm run build` | Instala y compila estilos y JavaScript |
| `php artisan list` | Todas las órdenes |
| `php artisan help migrate` | Ayuda de una orden |
| `php artisan tinker` | Consola para probar código |

## Crear archivos

| Orden | Crea |
|---|---|
| `php artisan make:controller TaskController` | Un controlador |
| `php artisan make:controller TaskController --model=Task --resource --requests` | Controlador de recurso con sus Form Requests |
| `php artisan make:model Task -mf` | Modelo, migración y fábrica |
| `php artisan make:migration add_priority_to_tasks_table` | Una migración |
| `php artisan make:request StoreTaskRequest` | Un Form Request |
| `php artisan make:test TaskTest` | Una prueba en `tests/Feature` |
| `php artisan make:test TaskTest --unit` | Una prueba en `tests/Unit` |
| `php artisan make:job LogPendingTasks` | Un trabajo en cola |
| `php artisan make:agent TaskCoach --structured` | Un agente del AI SDK |
| `php artisan make:tool NombreDeLaHerramienta` | Una herramienta para un agente |

## Base de datos

| Orden | Qué hace |
|---|---|
| `php artisan migrate` | Aplica lo pendiente |
| `php artisan migrate:status` | Qué se aplicó |
| `php artisan migrate:rollback` | Deshace el último grupo |
| `php artisan migrate:fresh` | Borra todo y vuelve a crear. Solo en tu equipo |
| `php artisan migrate --force` | Aplica en el servidor sin preguntar |

## Mirar y comprobar

| Orden | Qué hace |
|---|---|
| `php artisan route:list` | Todas las rutas |
| `php artisan test` | Todas las pruebas |
| `php artisan test --testsuite=Feature --stop-on-failure` | Solo Feature, y para en la primera falla |
| `php artisan schedule:list` | Tareas programadas |
| `php artisan queue:work` | Arranca el trabajador de colas |
| `php artisan queue:failed` | Trabajos que fallaron |

## Agente e IA

| Orden | Qué hace |
|---|---|
| `composer require laravel/boost --dev` | Instala Laravel Boost |
| `php artisan boost:install` | Lo configura para tu agente |
| `php artisan boost:update` | Actualiza sus reglas |
| `claude mcp add -s local -t stdio laravel-boost php artisan boost:mcp` | Registra Boost en Claude Code a mano |
| `composer require laravel/ai` | Instala el Laravel AI SDK |

## Publicar

| Orden | Qué hace |
|---|---|
| `php artisan optimize` | Guarda en caché configuración, rutas y vistas |
| `php artisan optimize:clear` | Borra esas cachés |
| `php artisan reload` | Reinicia los procesos que siguen con el código viejo |

## Conceptos

| Palabra | En una frase |
|---|---|
| Ruta | Une una dirección y un verbo con el código que responde |
| Controlador | Clase que agrupa las respuestas de un tema |
| Middleware | Filtro por el que pasa la petición antes de llegar al controlador. Ejemplo: `auth` |
| Vista | La página. Con Blade, un archivo `.blade.php` |
| Blade | Plantillas de Laravel: HTML con marcas `@` y datos entre `{{ }}` |
| Inertia | Puente entre Laravel y React, Vue o Svelte |
| Livewire | Partes de página que cambian sin recargar, escritas en PHP |
| Modelo | Clase que representa una tabla. Una fila es un objeto |
| Eloquent | La forma de Laravel de leer y guardar con modelos |
| Migración | Archivo que describe un cambio en la base de datos |
| Fábrica | Crea registros de mentira para las pruebas |
| Form Request | Clase con las reglas de validación de un formulario |
| Atributo | Etiqueta `#[...]` encima de una clase o método. Laravel 13 los usa mucho |
| Kit de inicio | Proyecto nuevo que ya trae registro e inicio de sesión |
| Cola | Lista de trabajos que se hacen después, fuera de la petición |
| Artisan | La herramienta de órdenes de Laravel |
| `.env` | Datos propios de cada equipo. No se sube |
| MCP | Protocolo por el que un agente usa herramientas externas |
| Laravel Boost | Servidor MCP que le muestra tu proyecto al agente |
| Laravel AI SDK | Paquete para usar modelos de IA desde tu aplicación |

## El pedido al agente

Un buen pedido tiene cinco partes:

1. **Qué quieres**, en una cosa pequeña.
2. **Dónde**: archivos o nombres exactos.
3. **Qué no**: lo que no debe tocar ni instalar.
4. **De dónde saca la información**: «busca en la documentación con Boost».
5. **Cómo se comprueba**: «ejecuta `php artisan test` y muéstrame el resultado».

## La revisión

Antes de cada commit:

- [ ] Leí el `git diff` entero
- [ ] Solo cambió lo que pedí
- [ ] No hay claves ni contraseñas en el código
- [ ] Los datos del formulario pasan por validación
- [ ] Las páginas privadas piden inicio de sesión y comprueban el dueño
- [ ] Ejecuté yo `php artisan test` y terminó en verde
