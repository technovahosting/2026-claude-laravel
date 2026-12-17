{{-- Lección 3. {{ }} muestra un dato y lo escapa: el HTML que escriba un usuario no se ejecuta. --}}
@extends('layouts.app')

@section('title', 'Mis tareas')

@section('content')
    <h1>Mis tareas</h1>

    <ul>
        @forelse ($tasks as $task)
            <li>
                @if ($task->done) <s>{{ $task->title }}</s> @else {{ $task->title }} @endif

                {{-- Un formulario HTML solo sabe GET y POST: @method indica el verbo real. --}}
                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit">{{ $task->done ? 'Marcar pendiente' : 'Marcar hecha' }}</button>
                </form>

                <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Borrar</button>
                </form>
            </li>
        @empty
            <li>No hay tareas todavía.</li>
        @endforelse
    </ul>
@endsection
