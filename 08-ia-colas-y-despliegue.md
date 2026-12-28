# 8. IA, colas y despliegue

**Tiempo:** 3 horas 30 minutos (1 hora 15 minutos de lectura, 2 horas 15 minutos de práctica).
**Al terminar tendrás:** una función con IA probada sin gastar, un trabajo en segundo plano, una tarea
programada y la lista para publicar.

Esta lección tiene tres partes. La primera es la más nueva. Las otras dos son breves: lo justo para saber
que existen y dónde seguir.

## Parte 1: Laravel AI SDK

### Qué es

Hasta aquí el agente te ayudó **a programar**. Ahora es al revés: tu **aplicación** usa un modelo de IA para
darle algo a la persona. Por ejemplo: resumir un texto, clasificar un mensaje, sugerir qué tarea hacer primero.

El **Laravel AI SDK** es el paquete oficial para eso. Llegó con Laravel 13. Se llama `laravel/ai`. Da una sola
forma de escribir el código, sin importar el proveedor: Anthropic, OpenAI, Gemini y otros. Sirve para texto,
agentes con herramientas, imágenes, audio y búsqueda por significado. Aquí verás solo lo primero.

En el SDK, un **agente** es una clase de PHP con tres cosas: sus **instrucciones** (qué papel cumple), sus
**herramientas** opcionales (funciones tuyas que puede llamar) y, si quieres, la **forma de la respuesta**.

> Usar un proveedor de IA cuesta dinero por cada llamada y envía tus datos a ese proveedor. No mandes datos personales sin necesidad. La clave va en `.env`, nunca en el código.

### Ejemplo mínimo

Instalar (órdenes de la documentación):

```
composer require laravel/ai
php artisan vendor:publish --provider="Laravel\Ai\AiServiceProvider"
php artisan migrate
```

Eso crea `config/ai.php` y dos tablas para guardar conversaciones. En `.env` va la clave del proveedor que uses:

```
ANTHROPIC_API_KEY=
```

Crea un agente con salida estructurada:

```
php artisan make:agent TaskCoach --structured
```

Queda en `app/Ai/Agents/TaskCoach.php`:

```php
class TaskCoach implements Agent, HasStructuredOutput
{
    use Promptable;

    public function instructions(): Stringable|string
    {
        return 'Recibes una lista de tareas pendientes. Elige cuál conviene hacer primero '
            .'y explica por qué en una frase corta. Elige solo entre las tareas de la lista.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'first' => $schema->string()->required(),
            'reason' => $schema->string()->required(),
        ];
    }
}
```

`schema` define la forma exacta de la respuesta. Sin eso recibes un párrafo libre. Con eso recibes dos datos
con nombre, que tu código puede usar.

Usarlo desde un controlador:

```php
use App\Ai\Agents\TaskCoach;

$lista = $request->user()->tasks()->where('done', false)->pluck('title')->implode("\n");

$response = (new TaskCoach)->prompt($lista);

$response['first'];    // la tarea elegida
$response['reason'];   // el motivo
```

### Probarlo sin llamar al proveedor

Esto es lo más importante de la parte 1. `fake()` reemplaza al modelo por respuestas que tú escribes:

```php
use App\Ai\Agents\TaskCoach;
use Laravel\Ai\Prompts\AgentPrompt;

test('el agente devuelve la tarea elegida y el motivo', function () {
    TaskCoach::fake([
        ['first' => 'Pagar la luz', 'reason' => 'Vence hoy.'],
    ])->preventStrayPrompts();

    $response = (new TaskCoach)->prompt("- Pagar la luz (vence hoy)\n- Ordenar el escritorio");

    expect($response['first'])->toBe('Pagar la luz');

    TaskCoach::assertPrompted(fn (AgentPrompt $prompt) => $prompt->contains('Pagar la luz'));
});
```

La prueba no gasta, no necesita internet y da siempre lo mismo. Comprueba **tu** código: qué le envías al
agente y qué haces con la respuesta. No comprueba si el modelo responde bien: eso se mira a mano, con casos
reales.

El código está en [ejercicios/app/Ai/Agents/TaskCoach.php](ejercicios/app/Ai/Agents/TaskCoach.php) y
[ejercicios/tests/Feature/TaskCoachTest.php](ejercicios/tests/Feature/TaskCoachTest.php).

Lo que queda para después, todo en la página del AI SDK: herramientas (`php artisan make:tool`), respuestas
que se van mostrando mientras llegan (`stream`), conversaciones que se recuerdan, aprobación humana antes de
que una herramienta actúe, y cambio automático de proveedor si uno falla. El SDK cambia rápido: antes de usar
algo, compruébalo en [la documentación](https://laravel.com/docs/13.x/ai-sdk).

<!-- capitulo -->

## Parte 2: colas y tareas programadas

### Qué es

Una **cola** es una lista de trabajos pendientes que se hacen **después**, fuera de la petición. Enviar un
correo o llamar a un modelo de IA puede tardar varios segundos. En lugar de hacer esperar a la persona, la
aplicación anota el trabajo y responde enseguida. Otro proceso, el **trabajador**, lo hace.

Una **tarea programada** es algo que se ejecuta solo a cierta hora: todos los días a las ocho, cada cinco minutos.

### Ejemplo mínimo

```
php artisan make:job LogPendingTasks
```

Queda en `app/Jobs/`. Lo que hace va en el método `handle`:

```php
#[Tries(3)]
class LogPendingTasks implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $pendientes = Task::where('done', false)->count();

        Log::info("Tareas pendientes: {$pendientes}");
    }
}
```

`#[Tries(3)]` es otro atributo de Laravel 13: si falla, se intenta hasta tres veces.

Enviarlo a la cola:

```php
LogPendingTasks::dispatch();
```

En un proyecto nuevo la cola se guarda en la base de datos (conexión `database`). Se cambia con
`QUEUE_CONNECTION` en `.env`. El trabajador se arranca con `php artisan queue:work`. En tu equipo,
`composer run dev` ya lo arranca.

Las tareas programadas se escriben en `routes/console.php`:

```php
use App\Jobs\LogPendingTasks;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new LogPendingTasks)->dailyAt('08:00');
```

| Orden | Qué hace |
|---|---|
| `php artisan queue:work` | Arranca el trabajador de colas |
| `php artisan queue:failed` | Lista los trabajos que fallaron |
| `php artisan queue:retry all` | Vuelve a intentar todos los que fallaron |
| `php artisan schedule:list` | Muestra las tareas programadas y cuándo toca cada una |
| `php artisan schedule:work` | En tu equipo: revisa cada minuto mientras esté abierto |

En el servidor, las tareas programadas necesitan una sola línea de cron que llama a Laravel cada minuto:

```
* * * * * cd /ruta-de-tu-proyecto && php artisan schedule:run >> /dev/null 2>&1
```

El AI SDK usa las colas: `(new TaskCoach)->queue($lista)` hace la llamada al modelo en segundo plano.

<!-- capitulo -->

## Parte 3: despliegue

### Qué es

**Desplegar** es poner la aplicación en un servidor para que otros la usen. Hay tres caminos:

| Camino | Qué es | Para quién |
|---|---|---|
| Laravel Cloud | Plataforma oficial: ella maneja servidores, base de datos y colas | Quien no quiere administrar servidores |
| Laravel Forge | Herramienta oficial que prepara y administra **tu** servidor | Quien quiere su propio servidor sin configurarlo a mano |
| Servidor propio | Tú instalas PHP y el servidor web (la documentación trae ejemplos con Nginx y FrankenPHP) | Quien ya sabe administrar servidores |

### Lista mínima

- El servidor tiene PHP 8.3 o más nuevo y las extensiones que pide la documentación.
- El servidor web apunta a la carpeta `public/`, no a la raíz del proyecto.
- En el `.env` del servidor: `APP_ENV=production` y `APP_DEBUG=false`. Con `APP_DEBUG=true` un error muestra tus claves a cualquiera.
- El `.env` se crea en el servidor. No viaja en el repositorio.
- Instalar los paquetes sin los de desarrollo. Lo habitual es `composer install --no-dev --optimize-autoloader`; la página de despliegue no lo detalla, así que compruébalo en la documentación de Composer.
- Compilar estilos y JavaScript: `npm run build`.
- Aplicar las migraciones: `php artisan migrate --force`.
- Guardar en caché la configuración, las rutas y las vistas: `php artisan optimize`.
- Reiniciar los procesos que siguen corriendo con el código viejo, como el trabajador de colas: `php artisan reload`.
- Un programa que vuelva a arrancar el trabajador si se cae (la documentación de colas explica Supervisor).
- La línea de cron de las tareas programadas.
- La dirección `/up` responde 200 si la aplicación arrancó bien. Sirve para vigilarla.

> Después de `php artisan optimize`, la configuración queda guardada y el archivo `.env` ya no se lee en cada petición. Si cambias el `.env`, vuelve a ejecutar la orden.

<!-- capitulo -->

## Pídeselo al agente

```
Instala el Laravel AI SDK siguiendo la documentación de Laravel 13 (búscala con Boost).
Crea el agente TaskCoach con salida estructurada: recibe la lista de tareas pendientes del
usuario y devuelve first (la tarea a hacer primero) y reason (una frase). Agrega la ruta
GET /tasks/coach, protegida con auth, que muestre el resultado en una vista. Si el usuario
no tiene tareas pendientes, no llames al agente: muestra un mensaje. Escribe pruebas con
TaskCoach::fake() y preventStrayPrompts(): una con tareas y otra sin tareas, que compruebe
con assertNeverPrompted() que no se llamó. No pongas ninguna clave en el código ni en las
pruebas. No ejecutes nada que llame al proveedor real.
```

## Revisa lo que hizo

- `git diff`: ¿aparece alguna clave? Busca `sk-` y `API_KEY=` seguidos de un valor. Solo debe haber nombres de variables.
- ¿`.env` sigue fuera del repositorio? `git status` no debe mostrarlo.
- ¿Las pruebas usan `fake()`? Ejecútalas sin internet: deben pasar igual.
- ¿Qué datos le envía al modelo? Solo los títulos de las tareas del usuario que inició sesión. Nada de correos ni de tareas ajenas.
- ¿Qué pasa si el proveedor falla o tarda? La página no debe mostrar un error crudo.
- ¿Las clases y los métodos que usó existen? Compara con la página del AI SDK. Un agente puede inventar un método que suena bien.
- ¿La ruta `/tasks/coach` está **antes** de las rutas de recurso o tiene un nombre que no choque con `/tasks/{task}`? Mira `php artisan route:list`.

## Listo cuando…

- La prueba del agente pasa sin internet.
- Enviaste un trabajo a la cola y viste su línea en `storage/logs/laravel.log`.
- `php artisan schedule:list` muestra tu tarea programada.
- `php artisan optimize` y `php artisan test` terminan bien, y después ejecutaste `php artisan optimize:clear` para seguir trabajando.
- Puedes recitar cinco puntos de la lista de despliegue.

## Repaso sin mirar

1. ¿Qué tres cosas tiene un agente del AI SDK?
2. ¿Qué comprueba una prueba con `fake()` y qué no comprueba?
3. ¿Para qué sirve una cola? Da un ejemplo.
4. ¿En qué archivo se escriben las tareas programadas?
5. ¿Por qué `APP_DEBUG` debe ser `false` en el servidor?

Terminaste las lecciones. Sigue el proyecto final de la [ruta](ruta.md) y marca tu [progreso](progreso.md).
