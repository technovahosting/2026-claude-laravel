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

## Revisa lo que hizo

- ¿Usó `Task::create()` con datos validados, o le pasó `$request->all()` sin más? Lo segundo es un riesgo.
- ¿Los campos que guarda están todos en `#[Fillable]`? Si falta uno, se ignora sin avisar.
- ¿Creó o editó alguna migración? No debía. Mira `git status`.
- ¿Los botones de marcar y borrar son formularios con `@csrf` y `@method`? Un enlace común no puede borrar.
- ¿Hace una consulta dentro de un `@foreach`? Eso multiplica las consultas. Se ve con más de una tabla.
- Pruébalo: crea tres tareas, marca una, borra otra. Míralas también con `tinker`.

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
