# Ejercicios

Código real y pequeño que acompaña las lecciones. Juntos forman una aplicación de **lista de tareas**.

Cada archivo está en la **misma ruta** que tiene en un proyecto Laravel. Por ejemplo,
`ejercicios/app/Models/Task.php` va en `app/Models/Task.php` de tu proyecto.

## Cómo usarlos

1. **Primero escribe tú** el «ejemplo mínimo» de la lección.
2. **Después pídele al agente** la parte más larga.
3. **Al final compara** lo que quedó con el archivo de esta carpeta. No tiene que ser igual. Tiene que pasar la lista de «revisa lo que hizo».

No copies la carpeta entera de una vez: copiar no enseña. Úsala como respuesta para comparar.

## Qué archivo va con qué lección

| Lección | Archivos |
|---|---|
| 2. Rutas y controladores | `routes/web.php`, `app/Http/Controllers/TaskController.php` |
| 3. Vistas | `resources/views/layouts/app.blade.php`, `resources/views/tasks/index.blade.php`, `resources/views/tasks/create.blade.php` |
| 4. Eloquent y migraciones | `database/migrations/2026_01_01_000000_create_tasks_table.php`, `app/Models/Task.php`, `database/factories/TaskFactory.php` |
| 5. Validación | `app/Http/Requests/StoreTaskRequest.php` |
| 7. Pruebas | `tests/Feature/TaskTest.php` |
| 8. IA, colas y despliegue | `app/Ai/Agents/TaskCoach.php`, `tests/Feature/TaskCoachTest.php`, `app/Jobs/LogPendingTasks.php`, `routes/console.php` |

La lección 6 no tiene archivos propios: su código depende del kit de inicio que elijas.

## Ejercicios extra

Para cada uno: pídeselo al agente, revísalo con la lista de la lección y escribe una prueba.

- [ ] Agregar a las tareas una prioridad (`baja`, `media`, `alta`) con migración nueva, validación `in:` y un filtro en la lista
- [ ] Página para editar el título y las notas de una tarea (`edit` y `update`), con su Form Request
- [ ] Paginar la lista de diez en diez
- [ ] Mostrar primero las tareas con fecha límite más cercana
- [ ] Una orden propia de artisan que borre las tareas hechas hace más de 30 días, y programarla una vez por semana
- [ ] Darle al agente `TaskCoach` una herramienta que cuente las tareas vencidas (`php artisan make:tool`)

## Estado de este código

Los archivos PHP pasaron la revisión de sintaxis (`php -l`). No se ejecutaron dentro de una aplicación Laravel
real. Los nombres de clases, métodos y órdenes se tomaron de la documentación de Laravel 13. Si algo no
coincide con tu versión, la documentación tiene razón: avisa con un «issue» en el repositorio.
