# 5. Validación y Form Requests

**Tiempo:** 3 horas (30 minutos de lectura, 2 horas 30 minutos de práctica).
**Al terminar tendrás:** un formulario que rechaza datos malos y le explica a la persona qué corregir.

## Qué es

**Validar** es comprobar los datos antes de usarlos. Todo lo que llega del navegador puede venir vacío, mal
escrito o hecho con mala intención. La validación del navegador (`required` en el HTML) ayuda a la persona,
pero no protege: se salta fácilmente. La validación que cuenta es la del servidor.
Basta con abrir las herramientas del navegador y borrar el atributo, o enviar la petición con un programa,
sin usar tu formulario. El servidor no puede saber cómo se armaron los datos: solo los recibe.

Laravel lo resuelve con **reglas**: una lista de condiciones por campo. Si alguna falla, Laravel vuelve al
formulario, conserva lo que la persona escribió y deja los errores listos para mostrar.

Un **Form Request** es una clase que guarda las reglas de un formulario. Saca la validación del controlador y
la deja en un lugar con nombre.

## Ejemplo mínimo

La forma corta, dentro del controlador:

```php
use Illuminate\Http\Request;

public function store(Request $request)
{
    $datos = $request->validate([
        'title' => ['required', 'string', 'max:120'],
        'notes' => ['nullable', 'string', 'max:2000'],
        'due_on' => ['nullable', 'date', 'after_or_equal:today'],
    ]);

    Task::create($datos);

    return redirect()->route('tasks.index');
}
```

`validate()` devuelve **solo los campos validados**. Eso es lo que se guarda. Nunca `$request->all()`.

Reglas que más se usan:

| Regla | Qué pide |
|---|---|
| `required` | Que venga y no esté vacío |
| `nullable` | Puede venir vacío |
| `string`, `integer`, `boolean`, `date` | El tipo |
| `max:120`, `min:3` | Largo de un texto o tamaño de un número |
| `email` | Formato de correo |
| `unique:users,email` | Que no exista ya en esa tabla y columna |
| `exists:users,id` | Que sí exista |
| `in:baja,media,alta` | Uno de esos valores |
| `confirmed` | Que coincida con el campo `…_confirmation` |
| `after_or_equal:today` | Fecha de hoy en adelante |

En la vista, el error de cada campo:

```blade
<input name="title" type="text" value="{{ old('title') }}">
@error('title')
    <p role="alert">{{ $message }}</p>
@enderror
```

`old('title')` devuelve lo que la persona había escrito.

Qué pasa por dentro cuando una regla falla: Laravel detiene el método ahí mismo, así que `Task::create` nunca
se ejecuta. Guarda los errores y lo escrito en la sesión, y redirige al formulario de donde vino la persona.
En la vista, los errores están en la variable `$errors`, que existe siempre, aunque esté vacía. Con
`$errors->any()` sabes si hay alguno, por ejemplo para mostrar un aviso arriba del formulario.

Si la petición no viene de un formulario sino de un programa que pide JSON, Laravel no redirige: responde con
el código 422 y la lista de errores en JSON.

### Con un Form Request

```
php artisan make:request StoreTaskRequest
```

Crea `app/Http/Requests/StoreTaskRequest.php` con dos métodos:

```php
public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'title' => ['required', 'string', 'max:120'],
        'notes' => ['nullable', 'string', 'max:2000'],
        'due_on' => ['nullable', 'date', 'after_or_equal:today'],
    ];
}
```

`authorize` responde si esta persona puede enviar este formulario. Si devuelve `false`, Laravel responde 403.

En el controlador basta con pedir esa clase como parámetro. Cuando el método empieza, los datos ya son válidos:

```php
public function store(StoreTaskRequest $request)
{
    Task::create($request->validated());

    return redirect()->route('tasks.index')->with('status', 'Tarea guardada.');
}
```

Los mensajes propios van en un método `messages()`. Está en
[ejercicios/app/Http/Requests/StoreTaskRequest.php](ejercicios/app/Http/Requests/StoreTaskRequest.php).

> Los mensajes de Laravel vienen en inglés. Para tenerlos en español hay que agregar los archivos de idioma y cambiar el idioma de la aplicación. Pídeselo al agente y dile que busque el procedimiento en la documentación de «Localization» de tu versión.

> Laravel 13 agrega atributos para los Form Requests, como `#[StopOnFirstFailure]`, que detiene la validación en el primer error. Están en la página de validación de la documentación.

<!-- capitulo -->

## Pídeselo al agente

```
Pasa la validación de TaskController@store a un Form Request llamado StoreTaskRequest.
Reglas: title obligatorio, texto, máximo 120; notes opcional, texto, máximo 2000;
due_on opcional, fecha, de hoy en adelante. Agrega mensajes en español para title.required
y due_on.after_or_equal. En tasks/create.blade.php muestra el error de cada campo con @error
y conserva lo escrito con old(). El controlador debe guardar solo $request->validated().
Busca en la documentación de validación de Laravel 13 con Boost antes de escribir.
```

El pedido nombra cada regla. Si solo dices «valida el formulario», el agente decide los límites por ti: puede
poner `max:255` al título o dejar las notas sin límite. Las reglas son decisiones tuyas, no del agente.

Los mensajes propios se escriben con el nombre del campo, un punto y la regla:

```php
public function messages(): array
{
    return [
        'title.required' => 'Escribe un título para la tarea.',
        'due_on.after_or_equal' => 'La fecha límite no puede ser anterior a hoy.',
    ];
}
```

Un buen mensaje dice qué hacer, no solo qué está mal. «Escribe un título» ayuda más que «Título inválido».

Cuando el agente termine, pídele que te explique cada regla en una línea: qué rechaza y por qué está ahí.
Si alguna explicación no te convence, o el agente agregó una regla que no pediste, decide tú si se queda.
Una regla de más también es un problema: puede rechazar datos buenos, y la persona no entiende por qué el
formulario no la deja seguir.

## Revisa lo que hizo

- ¿El controlador guarda `$request->validated()`? Si ves `$request->all()` o `$request->input()` sueltos, pide que lo corrija.
- ¿Cada campo del formulario tiene reglas? Un campo sin reglas no aparece en `validated()` y no se guarda.
- ¿Cada campo con reglas tiene `max`? Sin límite, alguien puede enviar un texto enorme.
- ¿Los campos que valida están en `#[Fillable]` del modelo?
- ¿Usó reglas que existen? Compara con la lista de «Available Validation Rules» de la documentación.
- Prueba a mano tres datos malos: título vacío, fecha de ayer, título de 500 letras. ¿Los tres vuelven al formulario con su mensaje y sin perder lo demás?

### Cómo probar la validación del servidor

Si el formulario tiene `required` o `maxlength` en el HTML, el navegador no te deja enviar datos malos, y
nunca ves la validación de Laravel. Para probarla, abre las herramientas del navegador (tecla F12), busca el
campo y borra ese atributo. Ahora sí envía el dato malo. Así lo haría alguien con mala intención, y así
compruebas que el servidor lo detiene. En la lección 7 lo harás con pruebas, sin navegador.

### Errores comunes

- **Todo responde 403.** `php artisan make:request` crea el método `authorize` devolviendo `false`. Si nadie
  lo cambió a `true`, ningún envío pasa.
- **Una regla mal escrita.** Si escribes `requird` en lugar de `required`, Laravel no la ignora: se detiene
  con un error que dice que no existe un método `validateRequird`. Es una buena pista para encontrarla.
- **La fecha de hoy es rechazada.** `today` usa la zona horaria de la aplicación, que está en
  `config/app.php` y por defecto es UTC. A ciertas horas, «hoy» en el servidor ya es mañana o todavía es ayer
  donde vives.
- **El formulario vuelve vacío.** Falta `old()` en algún campo. Revísalos uno por uno.
- **El dato se valida pero no se guarda.** El campo pasó las reglas, pero no está en `#[Fillable]` del modelo.
  Laravel lo descarta sin avisar. Compara las dos listas: deben tener los mismos campos.

## Listo cuando…

- Ningún dato malo llega a la base de datos (compruébalo con `tinker`).
- La persona ve qué campo corregir y no pierde lo que escribió.
- El método `store` del controlador tiene tres líneas o menos.

## Repaso sin mirar

1. ¿Por qué no alcanza con la validación del navegador?
2. ¿Qué diferencia hay entre `$request->all()` y `$request->validated()`?
3. ¿Qué dos métodos tiene un Form Request y qué responde cada uno?
4. ¿Qué hace `old('title')`?
5. Escribe de memoria las reglas para un correo obligatorio que no se repita en la tabla `users`.

Siguiente: [6. Autenticación](06-autenticacion.md)
