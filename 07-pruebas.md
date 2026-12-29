# 7. Pruebas

**Tiempo:** 3 horas 30 minutos (45 minutos de lectura, 2 horas 45 minutos de práctica).
**Al terminar tendrás:** pruebas que comprueban solas lo que antes revisabas a mano.

## Qué es

Una **prueba** es código que usa tu aplicación y comprueba el resultado. «Pido `/tasks` y debe responder bien».
«Envío un título vacío y debe dar error».

Con un agente, las pruebas son tu principal control. El agente escribe rápido y a veces rompe algo que ya
funcionaba. Una orden de diez segundos te dice si todo sigue en pie.

Laravel viene preparado para dos herramientas: **Pest** y **PHPUnit**. Hacen lo mismo. Pest se escribe más
corto y es el que usa este curso. Cuál trae tu proyecto depende de lo que elegiste al crearlo: mira si
existe el archivo `tests/Pest.php`.

Hay dos carpetas:

| Carpeta | Qué prueba |
|---|---|
| `tests/Feature/` | La aplicación como la usa una persona: una petición y su respuesta. **La mayoría de tus pruebas van aquí** |
| `tests/Unit/` | Un pedazo de código suelto, sin arrancar Laravel |

Las pruebas usan su propia configuración (el archivo `phpunit.xml`). No tocan tus datos de trabajo si la base
de datos de pruebas está configurada aparte. Compruébalo en `phpunit.xml` antes de la primera ejecución.

## Ejemplo mínimo

Ejecuta las pruebas que ya trae el proyecto:

```
php artisan test
```

Crea una:

```
php artisan make:test TaskTest
```

Queda en `tests/Feature/TaskTest.php`. Escribe a mano:

```php
<?php

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

pest()->use(RefreshDatabase::class);

test('la lista muestra las tareas', function () {
    Task::factory()->create(['title' => 'Comprar pan']);

    $this->get('/tasks')
        ->assertOk()
        ->assertSee('Comprar pan');
});

test('el título es obligatorio', function () {
    $this->post('/tasks', ['title' => ''])
        ->assertSessionHasErrors('title');

    $this->assertDatabaseCount('tasks', 0);
});
```

Qué es cada cosa:

| Código | Qué hace |
|---|---|
| `RefreshDatabase` | Cada prueba empieza con la base de datos limpia |
| `Task::factory()->create()` | Crea una tarea de mentira con la fábrica |
| `$this->get('/tasks')` | Simula la petición. No hace falta el servidor encendido |
| `assertOk()` | La respuesta fue 200 |
| `assertSee('texto')` | La página contiene ese texto |
| `assertRedirect('/tasks')` | La respuesta redirige ahí |
| `assertSessionHasErrors('title')` | La validación rechazó ese campo |
| `assertDatabaseHas('tasks', [...])` | Existe una fila con esos datos |
| `assertForbidden()` | La respuesta fue 403 |
| `$this->actingAs($user)` | Hace la petición como ese usuario |

Casi toda prueba tiene tres pasos, en este orden. **Preparar**: crear los datos que hacen falta, como la
tarea con la fábrica. **Actuar**: hacer la petición. **Comprobar**: revisar la respuesta y la base de datos.
Si una prueba mezcla los pasos o hace varias acciones distintas, divídela en dos.

Cuando una prueba falla, `php artisan test` la marca en rojo y dice tres cosas: el nombre de la prueba, lo
que esperaba y lo que recibió, y el archivo con la línea donde falló. Lee esas tres cosas antes de tocar
nada. Por ejemplo, si esperaba 200 y recibió 302, la página redirigió: quizá a la entrada, porque la prueba
no inició sesión.

Si ya protegiste las rutas (lección 6), cada prueba necesita un usuario:

```php
use App\Models\User;

test('una persona no puede borrar la tarea de otra', function () {
    $duena = User::factory()->create();
    $otra = User::factory()->create();
    $task = $duena->tasks()->create(['title' => 'Mía']);

    $this->actingAs($otra)
        ->delete("/tasks/{$task->id}")
        ->assertForbidden();

    $this->assertDatabaseHas('tasks', ['id' => $task->id]);
});
```

Órdenes útiles:

```
php artisan test
php artisan test --testsuite=Feature --stop-on-failure
php artisan test --filter=TaskTest
```

`--filter` es una opción de Pest y de PHPUnit: artisan se la pasa tal cual.

El archivo completo, para el proyecto sin usuarios, está en
[ejercicios/tests/Feature/TaskTest.php](ejercicios/tests/Feature/TaskTest.php).

> Si tu proyecto usa PHPUnit, las mismas comprobaciones se escriben como métodos de una clase. La documentación muestra cada ejemplo en las dos formas.

<!-- capitulo -->

## Pídeselo al agente

```
Escribe pruebas de Feature con Pest para las tareas, en tests/Feature/TaskTest.php.
Casos: sin sesión, /tasks redirige a la entrada; un usuario ve sus tareas y no las de otro;
guardar con datos válidos crea la fila con su user_id; título vacío, fecha pasada y título
de más de 120 letras son rechazados y no crean nada; un usuario no puede cambiar ni borrar
una tarea ajena (403). Usa RefreshDatabase y las fábricas. No cambies el código de la
aplicación: si una prueba falla porque la aplicación está mal, dímelo y no la arregles.
Ejecuta php artisan test y muéstrame el resultado completo.
```

La última parte importa. Un agente apurado puede «arreglar» una prueba que falla cambiando la prueba.

Mira también cómo está armada la lista de casos. Hay un caso feliz (guardar con datos válidos) y muchos casos
malos. Es a propósito: el caso feliz lo pruebas tú sin querer cada vez que usas la aplicación. Los casos malos
casi nunca los pruebas a mano, y son los que un agente rompe sin darse cuenta.

### Cuando una prueba falla

Antes de pedir un arreglo, decide quién tiene la razón: la prueba o la aplicación.

1. Lee el nombre de la prueba. Dice lo que **debería** pasar.
2. Lee lo que esperaba y lo que recibió.
3. Pregúntate: ¿lo que esperaba la prueba es lo que tú quieres que haga la aplicación?

Si la respuesta es sí, la aplicación está mal: pide que se arregle el código y que la prueba quede igual. Si
la respuesta es no, la prueba está mal escrita: pide que se corrija la prueba y explica por qué. Nunca
aceptes un cambio en una prueba sin entender qué comprobaba antes.

### Pruebas que pasan por la razón equivocada

Una prueba en verde no siempre comprueba lo que dice. Dos casos frecuentes:

- La prueba espera un 403, pero se equivocó de dirección. La aplicación responde 404 y la prueba falla, y
  el agente «la arregla» esperando un 404. Ahora pasa, pero ya no prueba el permiso.
- La prueba comprueba que hubo un error de validación, pero no que la fila no se guardó. Agrega siempre
  `assertDatabaseCount` o `assertDatabaseMissing` en los casos malos.

Por eso, cuando el agente te muestre sus pruebas, léelas como lees el código: una por una. Pregúntate qué
haría falta romper en la aplicación para que cada prueba falle. Si no se te ocurre nada, esa prueba no
comprueba casi nada.

Una última costumbre: el nombre de cada prueba debe leerse como una frase que dice lo que la aplicación
hace. «una persona no puede borrar la tarea de otra» se entiende sin abrir el código. «test 3» o «prueba de
borrar» no dicen nada. Cuando dentro de unos meses una prueba falle, su nombre será lo primero que leas, y
te dirá qué regla de la aplicación se rompió. Pídele al agente nombres así, en español, y cámbialos si no
lo hace.

## Revisa lo que hizo

- Ejecuta tú `php artisan test`. No te quedes con «todas pasan» dicho por el agente.
- ¿Cada prueba comprueba algo? Una prueba sin ningún `assert` ni `expect` siempre pasa y no sirve.
- ¿Están los casos malos (datos inválidos, persona sin permiso) y no solo el caso feliz?
- **Rompe el código a propósito.** Quita la línea `abort_unless` del controlador y ejecuta las pruebas. Alguna debe fallar. Si ninguna falla, esa parte no está probada. Después deshaz el cambio con `git restore`.
- ¿Cambió código de la aplicación? `git diff app/` debe salir vacío.
- ¿Alguna prueba depende de la fecha de hoy o del orden en que se ejecutan? Esas fallan «a veces».

## Listo cuando…

- `php artisan test` termina en verde y lo ejecutaste tú.
- Rompiste tres cosas a propósito y las pruebas notaron las tres.
- Antes de cada commit ejecutas las pruebas sin pensarlo.

## Repaso sin mirar

1. ¿Por qué las pruebas importan más cuando el código lo escribe un agente?
2. ¿Qué diferencia hay entre `tests/Feature` y `tests/Unit`?
3. ¿Qué hace `RefreshDatabase`?
4. ¿Cómo se hace una petición como un usuario determinado?
5. ¿Cómo sabes si una parte del código está realmente probada?

Siguiente: [8. IA, colas y despliegue](08-ia-colas-y-despliegue.md)
