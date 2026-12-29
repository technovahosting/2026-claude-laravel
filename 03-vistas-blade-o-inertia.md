# 3. Vistas: Blade o Inertia con React

**Tiempo:** 3 horas 30 minutos (45 minutos de lectura, 2 horas 45 minutos de práctica).
**Al terminar tendrás:** la lista y el formulario de tareas, y un criterio para elegir cómo hacer las páginas.

## Qué es

Una **vista** es la página que ve la persona. Laravel ofrece tres caminos.

**Blade** es el sistema de plantillas de Laravel. Es HTML con algunas marcas que empiezan con `@` y datos
entre `{{ }}`. El servidor arma la página completa y la envía. No hace falta saber JavaScript.

**Livewire** agrega a Blade partes que cambian sin recargar la página. Se sigue escribiendo PHP.

**Inertia** une Laravel con **React** (o Vue o Svelte). Las rutas y los controladores siguen en Laravel, pero
cada página es un componente de React. El controlador, en lugar de devolver una vista de Blade, devuelve una
página de Inertia con sus datos.

### El mismo botón en los tres caminos

Piensa en el botón «Marcar hecha» de una tarea. Los tres caminos lo resuelven distinto:

- **Con Blade**, el botón es un formulario. Al pulsarlo, el navegador envía la petición, el servidor guarda
  el cambio y devuelve la página entera otra vez. Se nota una recarga corta. Es simple y casi no falla.
- **Con Livewire**, el botón lleva una marca como `wire:click="toggle"`. Al pulsarlo, Livewire llama al
  método `toggle` de una clase PHP en el servidor y cambia solo ese pedazo de la página. No hay recarga y no
  escribiste JavaScript.
- **Con Inertia y React**, el botón es parte de un componente de React. Al pulsarlo, Inertia envía la
  petición a tu controlador de Laravel, recibe los datos nuevos y React vuelve a dibujar lo que cambió.

Los tres guardan el dato con el mismo controlador y el mismo modelo. Cambia cuánto JavaScript hay y quién lo
escribe.

Un detalle de Inertia que conviene saber: no hace falta escribir una API aparte. El controlador le pasa los
datos a la página, igual que con Blade, e Inertia se encarga del viaje.

### Cuándo cada uno

| Situación | Conviene |
|---|---|
| Estás aprendiendo Laravel | Blade |
| Páginas de contenido, formularios y listados | Blade |
| Sistema de gestión con algo de interacción, y el equipo sabe PHP | Blade con Livewire |
| Pantallas muy interactivas: arrastrar, gráficos, edición en vivo | Inertia con React |
| El equipo ya sabe React, o quieres usar sus bibliotecas de componentes | Inertia con React |
| Habrá además una aplicación de celular que usa los mismos datos | Laravel como API (no se ve en este curso) |

Regla práctica: **empieza con Blade**. Lo que aprendes de rutas, controladores, modelos y validación es igual
en los tres caminos. Cambiar después es cambiar solo la capa de las páginas.

### Tres preguntas para decidir

Si dudas, respóndete esto, en orden:

1. **¿Ya sabes React y lo vas a necesitar?** Si la respuesta es no, quédate en PHP: Blade, y Livewire cuando
   haga falta.
2. **¿Las pantallas son sobre todo formularios y listas?** Entonces Blade alcanza, aunque sepas React.
3. **¿Quién va a mantener el sistema?** Un equipo que solo sabe PHP va a sufrir con React. Elige lo que ese
   equipo pueda arreglar un viernes por la tarde.

Un error común es elegir React porque «es más moderno» y terminar con el doble de trabajo en un sistema que
solo tenía formularios.

En este curso las lecciones 3 a 5 usan Blade. En la lección 6 verás un kit de inicio, y ahí eliges
Livewire o React.

<!-- capitulo -->

## Ejemplo mínimo

Las vistas de Blade están en `resources/views/` y terminan en `.blade.php`.

Crea `resources/views/tasks/index.blade.php`:

```blade
<h1>Mis tareas</h1>

<ul>
    @forelse ($tasks as $task)
        <li>{{ $task }}</li>
    @empty
        <li>No hay tareas todavía.</li>
    @endforelse
</ul>
```

Y en el controlador, el método `index` la devuelve con datos:

```php
public function index()
{
    return view('tasks.index', [
        'tasks' => ['Comprar pan', 'Leer la lección 3'],
    ]);
}
```

`view('tasks.index')` busca el archivo `resources/views/tasks/index.blade.php`. El punto es una carpeta.

Lo que hay que saber de Blade:

| Marca | Qué hace |
|---|---|
| `{{ $dato }}` | Muestra un dato. Lo **escapa**: si alguien escribió HTML, se ve como texto y no se ejecuta |
| `@if` … `@else` … `@endif` | Condición |
| `@foreach` … `@endforeach` | Repetir |
| `@forelse` … `@empty` … `@endforelse` | Repetir, con un texto para cuando no hay nada |
| `@extends('layouts.app')` | Esta vista usa una plantilla base |
| `@section('content')` … `@endsection` | Llena un hueco de la plantilla base |
| `@yield('content')` | En la plantilla base: aquí va el hueco |
| `@csrf` | Campo oculto de seguridad. **Todo formulario que no sea GET lo necesita** |
| `@method('PATCH')` | Un formulario HTML solo sabe GET y POST. Esto indica el verbo real |
| `@error('title')` … `@enderror` | Muestra el error de validación de un campo (lección 5) |

El código completo está en [ejercicios](ejercicios/README.md): la plantilla base
`layouts/app.blade.php`, la lista `tasks/index.blade.php` y el formulario `tasks/create.blade.php`.

### Lo mismo con Inertia y React

Para comparar, así devuelve un controlador una página de Inertia:

```php
use Inertia\Inertia;

public function index()
{
    return Inertia::render('tasks/index', [
        'tasks' => ['Comprar pan', 'Leer la lección 3'],
    ]);
}
```

Y la página es un componente en `resources/js/pages/tasks/index.tsx`:

```tsx
export default function Index({ tasks }: { tasks: string[] }) {
    return (
        <ul>
            {tasks.map((task) => (
                <li key={task}>{task}</li>
            ))}
        </ul>
    );
}
```

La ruta y el controlador casi no cambian. Cambia quién arma la página: el servidor con Blade, o el navegador
con React. Inertia no viene en un proyecto sin kit de inicio: lo trae el kit de React (lección 6).

## Pídeselo al agente

```
Crea con Blade la plantilla base resources/views/layouts/app.blade.php y la vista
resources/views/tasks/create.blade.php con un formulario para una tarea: título (texto),
notas (área de texto) y fecha límite (fecha). El formulario envía por POST a la ruta
tasks.store. Usa route() para todas las direcciones, nunca direcciones escritas a mano.
Sin estilos ni paquetes nuevos. Haz que TaskController@create devuelva esa vista.
No toques el método store todavía.
```

## Revisa lo que hizo

- ¿El formulario tiene `@csrf`? Sin eso, al enviarlo Laravel responde con el error 419.
- ¿Los datos se muestran con `{{ }}`? Desconfía de `{!! !!}`: muestra sin escapar y solo sirve para HTML que escribiste tú.
- ¿Las direcciones usan `route('tasks.store')` y no `/tasks` escrito a mano?
- ¿Cada campo tiene su `<label>` y un `name`? El `name` es la clave con la que llega el dato al controlador.
- ¿Instaló algo? Mira `git diff composer.json package.json`. No debía.
- Abre `/tasks/create`. ¿Se ve el formulario? Envíalo: debe llegar al método `store` y mostrar su texto.

## Listo cuando…

- `/tasks` muestra la lista usando la plantilla base.
- `/tasks/create` muestra el formulario y al enviarlo no da error 419.
- Puedes explicar, con un ejemplo de cada uno, cuándo elegirías Blade y cuándo Inertia con React.

## Repaso sin mirar

1. ¿En qué carpeta están las vistas de Blade?
2. ¿Qué diferencia hay entre `{{ }}` y `{!! !!}`?
3. ¿Qué hace `@csrf` y qué pasa si falta?
4. ¿Qué archivo busca `view('tasks.create')`?
5. Con Inertia, ¿qué sigue igual y qué cambia?

Siguiente: [4. Eloquent y migraciones](04-eloquent-y-migraciones.md)
