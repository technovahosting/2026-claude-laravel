# 6. Autenticación con los kits de inicio

**Tiempo:** 4 horas (1 hora de lectura, 3 horas de práctica).
**Al terminar tendrás:** una aplicación con registro e inicio de sesión, donde cada persona ve solo sus tareas.

## Qué es

**Autenticación** es saber quién es la persona: registro, inicio de sesión, cierre de sesión, recuperar la
contraseña. **Autorización** es otra cosa: decidir qué puede hacer esa persona.

Piensa en un edificio de oficinas. En la entrada muestras tu credencial y el guardia te deja pasar: eso es
autenticación. Ya adentro, tu tarjeta abre la puerta de tu oficina pero no la de la gerencia: eso es
autorización. Una aplicación necesita las dos. Que alguien haya entrado no quiere decir que pueda tocarlo
todo.

Escribir la autenticación a mano es largo y es fácil dejar un agujero. Laravel ofrece **kits de inicio**:
proyectos nuevos que ya traen todo eso hecho, con sus páginas.

| Kit | Páginas hechas con | Para quién |
|---|---|---|
| Livewire | Blade, Livewire 4 y Flux UI | Quien quiere seguir en PHP |
| React | Inertia 3, React 19, TypeScript, Tailwind y shadcn/ui | Quien quiere React |
| Vue | Inertia 3 y Vue 3 | Quien quiere Vue |
| Svelte | Inertia 3 y Svelte 5 | Quien quiere Svelte |

Los cuatro usan por debajo **Laravel Fortify**, que da inicio de sesión, registro, recuperación de contraseña,
verificación de correo y autenticación en dos pasos. Al crear el proyecto también se puede elegir una variante
con **WorkOS AuthKit**, un servicio externo que agrega inicio de sesión con cuentas de Google o Microsoft y
llaves de acceso.

El kit se elige **al crear el proyecto**. No se agrega después con una orden. Por eso en esta lección creas
un proyecto nuevo y pasas ahí lo que hiciste.

El código que trae el kit queda dentro de tu proyecto: son tus archivos y puedes cambiarlos. Pero la parte
delicada, la de comprobar contraseñas y manejar sesiones, ya la escribieron y revisaron muchas personas. Lo
sensato es no tocarla y construir tu aplicación alrededor.

> Los kits cambian seguido. Las versiones de esta tabla son las de la documentación de Laravel 13 al escribir el curso. Compruébalas en [la página de kits de inicio](https://laravel.com/docs/13.x/starter-kits).

### Cómo recuerda la aplicación quién eres

Cuando inicias sesión, Laravel comprueba la contraseña y guarda en el servidor una **sesión**: una ficha que
dice «este visitante es el usuario 7». Al navegador le entrega una **cookie** con un número que identifica
esa ficha. En cada petición siguiente, el navegador envía la cookie y Laravel sabe quién eres sin volver a
pedir la contraseña. Al cerrar sesión, la ficha se borra.

La contraseña nunca se guarda tal cual. Se guarda un **hash**: el resultado de pasarla por una función que no
se puede deshacer. Al iniciar sesión, Laravel calcula el hash de lo que escribiste y lo compara. Si alguien
roba la base de datos, no encuentra las contraseñas. Por eso no existe «ver mi contraseña», solo
«cambiarla».
Lo mismo vale para ti como programador: nunca guardes una contraseña tal cual, ni la escribas en el
registro de errores.

Un detalle para cuando pruebes «olvidé mi contraseña»: la aplicación envía un correo con un enlace que vence
pasado un tiempo. En tu equipo ese correo no sale a internet. En un proyecto nuevo, el archivo `.env` trae
`MAIL_MAILER=log`, así que el mensaje completo queda escrito en `storage/logs/laravel.log`. Ábrelo, copia el
enlace y pégalo en el navegador. En el servidor tendrás que configurar un servicio de correo de verdad.

Cuando alguien sin sesión pide una página protegida, la aplicación lo manda a la página de entrada. Cuando
alguien con sesión pide algo que no le corresponde, responde **403**: prohibido.

<!-- capitulo -->

## Ejemplo mínimo

Crea el proyecto nuevo. Cuando pregunte por el kit, elige **Livewire** si quieres seguir con Blade, o
**React** si quieres probar Inertia (repasa la tabla de la lección 3).

```
laravel new tareas2
cd tareas2
npm install && npm run build
composer require laravel/boost --dev
php artisan boost:install
composer run dev
```

Abre `http://localhost:8000`, regístrate y entra. Ya funciona.

Recorre lo que trajo: `php artisan route:list` muestra las rutas nuevas, y la tabla `users` ya existe.

### Proteger rutas

El **middleware** `auth` es un filtro: si la persona no inició sesión, la manda a la página de entrada.

```php
Route::resource('tasks', TaskController::class)
    ->only(['index', 'create', 'store', 'update', 'destroy'])
    ->middleware('auth');
```

O con el atributo de Laravel 13, encima del controlador:

```php
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth')]
class TaskController extends Controller
```

### Quién es la persona

```php
$request->user();        // el usuario que inició sesión
$request->user()->id;    // su id
```

### Cada persona, sus tareas

Hace falta saber de quién es cada tarea. Una migración nueva agrega la columna:

```php
Schema::table('tasks', function (Blueprint $table) {
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
});
```

Si la tabla ya tiene tareas guardadas, esta migración falla: esas filas no tienen dueño. En tu equipo,
mientras aprendes, la salida simple es `php artisan migrate:fresh`, que borra todo y crea las tablas de nuevo.

En el modelo `User` se declara la relación «un usuario tiene muchas tareas»:

```php
public function tasks()
{
    return $this->hasMany(Task::class);
}
```

Y en el modelo `Task`, la relación al revés, «una tarea pertenece a un usuario»:

```php
public function user()
{
    return $this->belongsTo(User::class);
}
```

Con las dos relaciones puedes escribir `$user->tasks` para traer las tareas de una persona y `$task->user`
para saber de quién es una tarea. Laravel deduce la columna: como el método se llama `user`, busca
`user_id`.

Y el controlador trabaja siempre **a través del usuario**:

```php
public function index(Request $request)
{
    return view('tasks.index', [
        'tasks' => $request->user()->tasks()->latest()->get(),
    ]);
}

public function store(StoreTaskRequest $request)
{
    $request->user()->tasks()->create($request->validated());

    return redirect()->route('tasks.index');
}

public function destroy(Request $request, Task $task)
{
    abort_unless($task->user_id === $request->user()->id, 403);

    $task->delete();

    return redirect()->route('tasks.index');
}
```

Fíjate en `store`: `tasks()->create(...)` llena `user_id` solo, con el id del usuario de la relación. Por eso
`user_id` no tiene que venir del formulario. Si viniera, alguien podría cambiar ese campo oculto en el
navegador y crear tareas a nombre de otra persona.

La línea `abort_unless` es la autorización: si la tarea no es tuya, responde 403. Sin ella, cualquiera que
adivine un número en la dirección borra tareas ajenas. Para reglas más grandes Laravel tiene las **políticas**
(`php artisan make:policy`), que están en la página «Authorization» de la documentación.

## Pídeselo al agente

Este es un pedido más grande. Pídelo en dos partes y haz commit entre una y otra.

```
En este proyecto nuevo quiero la función de tareas que hice en ../tareas. Lee de ahí el
modelo Task, su migración, su fábrica, StoreTaskRequest, TaskController, las rutas y las
vistas. Tráelos a este proyecto adaptando las páginas al kit de inicio que tiene instalado
(mira con Boost qué paquetes hay). No copies nada de autenticación del proyecto viejo.
Todavía no relaciones las tareas con los usuarios. Al terminar ejecuta php artisan migrate
y php artisan route:list.
```

Después:

```
Ahora cada tarea pertenece a un usuario. Agrega user_id con una migración nueva, la relación
tasks() en User, protege todas las rutas de tareas con auth y haz que cada persona vea, cambie
y borre solo sus tareas. Si alguien intenta cambiar o borrar una tarea ajena, responde 403.
No agregues user_id a Fillable: que se asigne por la relación.
```

## Revisa lo que hizo

- Cierra la sesión y abre `/tasks`. ¿Te manda a la página de entrada?
- Crea dos usuarios (usa una ventana privada para el segundo). ¿Cada uno ve solo lo suyo?
- Con el segundo usuario, intenta borrar una tarea del primero. Una forma: copia el formulario de borrar y cambia el número. ¿Responde 403? La prueba de la lección 7 lo hace mejor.
- ¿`update` y `destroy` comprueban el dueño? Es lo que más se olvida.
- ¿`user_id` quedó fuera de `#[Fillable]` y de las reglas del formulario? Si se acepta desde el formulario, alguien puede crear tareas a nombre de otro.
- ¿Tocó archivos de autenticación del kit? No hacía falta. Pregúntale por qué.
- ¿Escribió alguna clave o contraseña en el código? Las claves van en `.env`.

## Listo cuando…

- Sin sesión no se ve ninguna página de tareas.
- Dos usuarios no se ven ni se tocan las tareas entre sí.
- Puedes explicar la diferencia entre autenticación y autorización con este ejemplo.

## Repaso sin mirar

1. ¿Qué diferencia hay entre autenticación y autorización?
2. ¿Por qué el kit de inicio se elige al crear el proyecto?
3. ¿Qué hace el middleware `auth`?
4. ¿Por qué `user_id` no debe llegar desde el formulario?
5. ¿Qué responde la aplicación si alguien intenta borrar una tarea ajena y qué línea lo logra?

Siguiente: [7. Pruebas](07-pruebas.md)
