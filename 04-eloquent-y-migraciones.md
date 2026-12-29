# 4. Eloquent y migraciones

**Tiempo:** 3 horas 30 minutos (45 minutos de lectura, 2 horas 45 minutos de práctica).
**Al terminar tendrás:** la tabla de tareas, su modelo y la aplicación guardando datos de verdad.

## Qué es

Una **migración** es un archivo que describe un cambio en la base de datos: crear una tabla, agregar una
columna. Las migraciones se guardan en `database/migrations/` y se aplican en orden. Así la estructura de la
base de datos queda escrita en el repositorio, igual que el código. Otra persona ejecuta una orden y tiene
las mismas tablas.

**Eloquent** es la forma en que Laravel habla con la base de datos. Cada tabla tiene un **modelo**: una clase
en `app/Models/`. Una fila de la tabla es un objeto de esa clase.

| Tabla | Modelo | Una fila |
|---|---|---|
| `tasks` | `Task` | `$task` |
| `users` | `User` | `$user` |

Laravel deduce el nombre de la tabla: el modelo en singular, la tabla en plural y en minúsculas.

## Ejemplo mínimo

Crea el modelo con su migración y su fábrica (la fábrica se usa en las pruebas):

```
php artisan make:model Task -mf
```

Abre la migración nueva en `database/migrations/` y define las columnas:

```php
Schema::create('tasks', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('notes')->nullable();
    $table->date('due_on')->nullable();
    $table->boolean('done')->default(false);
    $table->timestamps();
});
```

`nullable()` permite dejar la columna vacía. `timestamps()` crea `created_at` y `updated_at`, que Laravel
llena solo.

Aplícala:

```
php artisan migrate
```

Ahora el modelo, en `app/Models/Task.php`:

```php
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'notes', 'due_on', 'done'])]
class Task extends Model
{
    protected function casts(): array
    {
        return [
            'done' => 'boolean',
            'due_on' => 'date',
        ];
    }
}
```

`#[Fillable]` es la lista de campos que se pueden llenar de una vez con `Task::create([...])`. Es una
protección: si un formulario trae un campo que no está en la lista, se ignora. En Laravel 13 se escribe como
atributo. En código más antiguo lo verás como `protected $fillable = [...]`: hace lo mismo.

### Probar con tinker

`tinker` es una consola para hablar con tu aplicación:

```
php artisan tinker
```

Escribe una línea por vez:

```php
use App\Models\Task;

Task::create(['title' => 'Comprar pan']);     // crear
Task::all();                                   // todas
Task::where('done', false)->get();             // las pendientes
$task = Task::find(1);                         // buscar por id
$task->update(['done' => true]);               // cambiar
Task::latest()->first();                       // la más nueva
$task->delete();                               // borrar
```

### Órdenes de migración

| Orden | Qué hace |
|---|---|
| `php artisan migrate` | Aplica las migraciones pendientes |
| `php artisan migrate:status` | Muestra cuáles se aplicaron |
| `php artisan migrate:rollback` | Deshace el último grupo |
| `php artisan migrate:fresh` | **Borra todas las tablas** y las crea de nuevo. Solo en tu equipo |
| `php artisan make:migration add_priority_to_tasks_table` | Crea una migración nueva |

Regla: una migración que ya se subió al repositorio **no se edita**. Para cambiar la tabla se crea otra migración.

### En el controlador

```php
public function index()
{
    return view('tasks.index', ['tasks' => Task::latest()->get()]);
}

public function update(Task $task)
{
    $task->update(['done' => ! $task->done]);

    return redirect()->route('tasks.index');
}
```

En `update`, el parámetro `Task $task` hace que Laravel busque la tarea con el id de la dirección. Si no
existe, responde 404 solo.

Eso se llama **vincular el modelo a la ruta**, y tiene una condición: el nombre del parámetro debe coincidir
con el de la dirección. La ruta dice `{task}` y el método recibe `$task`. Si el método recibiera `$tarea`,
Laravel no sabría qué buscar y te daría una tarea vacía, sin error. Es un fallo silencioso que cuesta
encontrar.

Lo mismo se puede hacer a mano con `Task::findOrFail($id)`: busca por id y, si no existe, responde 404. En
cambio `Task::find($id)` devuelve `null` cuando no la encuentra, y el error aparece más abajo, en una línea
que no tiene la culpa.

Si al abrir la página ves un error que dice que la tabla `tasks` no existe, lo más probable es que no
ejecutaste `php artisan migrate`.

El código completo está en [ejercicios/app/Models/Task.php](ejercicios/app/Models/Task.php) y en la migración
de [ejercicios](ejercicios/README.md).

<!-- capitulo -->

## Pídeselo al agente

```
Conecta TaskController con el modelo Task. index muestra las tareas, la más nueva primero.
store guarda una tarea con los datos del formulario (la validación la haremos después: por
ahora valida solo que el título no venga vacío). update cambia done al valor contrario.
destroy borra. Después de guardar, cambiar o borrar, redirige a tasks.index. Actualiza
tasks/index.blade.php para mostrar el título y dos botones: marcar hecha y borrar.
Antes de escribir, revisa el esquema de la tabla con Boost. No crees migraciones nuevas.
```

Dos frases del pedido merecen una explicación.

«Revisa el esquema de la tabla con Boost» hace que el agente mire las columnas reales: `title`, `notes`,
`due_on`, `done`. Sin eso puede suponer que la columna se llama `completed` o `is_done`, y el código falla
recién al probarlo.

«No crees migraciones nuevas» evita una costumbre de los agentes: cuando algo no coincide, cambian la base de
datos para que coincida con su código, en lugar de cambiar el código.

### Cómo es un botón de borrar bien hecho

```blade
<form method="POST" action="{{ route('tasks.destroy', $task) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Borrar</button>
</form>
```

Es un formulario y no un enlace. Un enlace siempre hace una petición `GET`, y una petición `GET` no debe
cambiar nada: el navegador, un buscador o una vista previa pueden abrirla solos. El formulario envía `POST`,
`@method('DELETE')` le dice a Laravel el verbo real, y `@csrf` prueba que el formulario salió de tu
aplicación. `route('tasks.destroy', $task)` arma la dirección con el id de la tarea.

## Revisa lo que hizo

- ¿Usó `Task::create()` con datos validados, o le pasó `$request->all()` sin más? Lo segundo es un riesgo.
- ¿Los campos que guarda están todos en `#[Fillable]`? Si falta uno, se ignora sin avisar.
- ¿Creó o editó alguna migración? No debía. Mira `git status`.
- ¿Los botones de marcar y borrar son formularios con `@csrf` y `@method`? Un enlace común no puede borrar.
- ¿Hace una consulta dentro de un `@foreach`? Eso multiplica las consultas. Se ve con más de una tabla.
- Pruébalo: crea tres tareas, marca una, borra otra. Míralas también con `tinker`.
- Reinicia el servidor y vuelve a abrir la lista. Si las tareas siguen ahí, se guardan en la base de datos y
  no en la memoria. Si desaparecen, el agente guardó en algún lugar provisional: pregúntale dónde.

### Errores que vas a ver

| Error | Causa más común |
|---|---|
| `419 Page Expired` | Al formulario le falta `@csrf` |
| `405 Method Not Allowed` | Al formulario de borrar o cambiar le falta `@method` |
| La tarea se guarda, pero sin notas | El campo `notes` no está en `#[Fillable]`, o el `name` del formulario es otro |
| La tabla `tasks` no existe | Falta ejecutar `php artisan migrate` |

Sobre las consultas dentro de un `@foreach`: si en la lista muestras el nombre del dueño de cada tarea, cada
vuelta del bucle hace una consulta más. Con cien tareas son ciento una consultas. Se arregla pidiendo los
datos relacionados de una vez, con `with()`. Lo verás cuando haya usuarios.

Antes de hacer commit, lee el `git diff` de `TaskController` de arriba abajo, método por método. Para cada
uno, pregúntate qué datos recibe, qué guarda y adónde redirige. Si en algún método no puedes responder,
pídele al agente que te lo explique en dos líneas. Lo que no entiendes hoy es lo que no vas a poder
arreglar la semana que viene, cuando falle.

## Listo cuando…

- Las tareas que creas en el navegador siguen ahí después de reiniciar el servidor.
- Agregaste una columna con una migración nueva, sin editar la primera.
- Sabes crear, buscar, cambiar y borrar desde `tinker`.

## Repaso sin mirar

1. ¿Para qué sirve una migración y por qué no se edita una ya compartida?
2. ¿Qué tabla usa el modelo `Task`?
3. ¿Qué protege `#[Fillable]`?
4. Escribe de memoria cómo traer las tareas pendientes.
5. ¿Qué orden borra todas las tablas y cuándo no hay que usarla?

Siguiente: [5. Validación](05-validacion.md)
