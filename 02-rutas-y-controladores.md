# 2. Rutas y controladores

**Tiempo:** 4 horas (45 minutos de lectura, 3 horas 15 minutos de práctica).
**Al terminar tendrás:** las direcciones de la aplicación de tareas y el controlador que las atiende.

## Qué es

Una **ruta** une una dirección con el código que la responde. «Cuando alguien pida `/tasks`, ejecuta esto».
Las rutas de las páginas están en `routes/web.php`.

Cada ruta tiene un **verbo**. Los navegadores usan sobre todo dos:

| Verbo | Para qué | Ejemplo |
|---|---|---|
| `GET` | Pedir una página. No cambia nada | Ver la lista de tareas |
| `POST` | Enviar un formulario que crea algo | Guardar una tarea |
| `PUT` o `PATCH` | Cambiar algo que existe | Marcar una tarea como hecha |
| `DELETE` | Borrar | Borrar una tarea |

Un **controlador** es una clase que agrupa las respuestas de un mismo tema. En lugar de escribir todo dentro
de `routes/web.php`, cada ruta llama a un método del controlador. Los controladores viven en
`app/Http/Controllers/`.

> En este curso los nombres del código van en inglés (`Task`, `tasks`). Laravel deduce nombres solo: del modelo `Task` saca la tabla `tasks`. Esas reglas están pensadas para el inglés.

## Ejemplo mínimo

Escribe esto a mano en `routes/web.php`, debajo de lo que ya hay:

```php
use Illuminate\Support\Facades\Route;

Route::get('/hola', function () {
    return 'Hola desde Laravel';
});

Route::get('/saludo/{nombre}', function (string $nombre) {
    return "Hola, {$nombre}";
});
```

Abre `http://localhost:8000/hola` y `http://localhost:8000/saludo/Ana`. Lo que va entre llaves es un
**parámetro**: llega a la función como argumento.

Ahora un controlador. Créalo con artisan:

```
php artisan make:controller TaskController
```

Abre `app/Http/Controllers/TaskController.php` y agrega un método:

```php
public function index()
{
    return 'Aquí irá la lista de tareas';
}
```

Y la ruta que lo llama:

```php
use App\Http\Controllers\TaskController;

Route::get('/tasks', [TaskController::class, 'index']);
```

Mira todas las rutas de tu aplicación:

```
php artisan route:list
```

### Rutas de recurso

Casi todo lo que se guarda necesita las mismas siete acciones. Laravel las crea con una línea:

```php
Route::resource('tasks', TaskController::class);
```

| Verbo | Dirección | Método | Para qué |
|---|---|---|---|
| GET | `/tasks` | `index` | Lista |
| GET | `/tasks/create` | `create` | Formulario para crear |
| POST | `/tasks` | `store` | Guardar |
| GET | `/tasks/{task}` | `show` | Ver una |
| GET | `/tasks/{task}/edit` | `edit` | Formulario para cambiar |
| PUT o PATCH | `/tasks/{task}` | `update` | Cambiar |
| DELETE | `/tasks/{task}` | `destroy` | Borrar |

Cada ruta recibe además un **nombre**: `tasks.index`, `tasks.store`… En las páginas se escribe
`route('tasks.index')` en lugar de la dirección. Si un día cambias la dirección, los enlaces siguen funcionando.

Con `->only([...])` te quedas solo con las que usas. El código completo está en
[ejercicios/routes/web.php](ejercicios/routes/web.php) y
[ejercicios/app/Http/Controllers/TaskController.php](ejercicios/app/Http/Controllers/TaskController.php).

### Novedad de Laravel 13: atributos

Un **atributo** de PHP es una etiqueta que se escribe encima de una clase o de un método, entre `#[` y `]`.
Laravel 13 permite declarar con atributos cosas que antes iban en otro lugar. Por ejemplo, exigir inicio de
sesión en todo un controlador:

```php
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth')]
class TaskController extends Controller
{
    // ...
}
```

Lo usarás en la lección 6.

<!-- capitulo -->

## Pídeselo al agente

Antes haz un commit, para poder comparar.

```
Convierte TaskController en un controlador de recurso para tareas. Usa solo las acciones
index, create, store, update y destroy. Todavía no hay modelo ni base de datos: que cada
método devuelva un texto corto que diga qué hará. Registra las rutas con Route::resource
y only(). Quita la ruta /tasks que escribí a mano. Busca en la documentación de Laravel 13
con Boost antes de escribir. Al terminar ejecuta php artisan route:list y muéstrame el resultado.
```

Fíjate en la forma del pedido: **qué** quieres, **qué no** quieres todavía, **cómo comprobarlo**.

## Revisa lo que hizo

- `git diff`: ¿cambió solo `routes/web.php` y `TaskController.php`? Si tocó otro archivo, pregúntale por qué.
- `php artisan route:list`: ¿aparecen exactamente cinco rutas `tasks.*`? ¿Ninguna repetida?
- ¿Cada ruta apunta a un método que existe en el controlador?
- ¿Inventó algo que no pediste (un modelo, una vista, un paquete)?
- Abre `/tasks` y `/tasks/create` en el navegador. ¿Responden?
- Las de `POST`, `PATCH` y `DELETE` no se pueden abrir escribiendo la dirección. Se prueban con formularios (lección 3) o con pruebas (lección 7).

## Listo cuando…

- `php artisan route:list` muestra tus rutas y sabes leer cada columna.
- Puedes explicar la diferencia entre `GET` y `POST` con un ejemplo.
- Sabes qué método del controlador atiende `POST /tasks`.
- Hiciste commit del resultado.

## Repaso sin mirar

1. ¿En qué archivo están las rutas de las páginas?
2. ¿Qué siete métodos tiene un controlador de recurso?
3. ¿Para qué sirve el nombre de una ruta?
4. ¿Con qué orden se crea un controlador?
5. ¿Qué verbo se usa para borrar?

Siguiente: [3. Vistas: Blade o Inertia](03-vistas-blade-o-inertia.md)
