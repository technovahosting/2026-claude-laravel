{{-- Lección 3 y 5. old('campo') devuelve lo que la persona escribió si la validación falló. --}}
@extends('layouts.app')

@section('title', 'Nueva tarea')

@section('content')
    <h1>Nueva tarea</h1>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf

        <label for="title">Título</label>
        <input id="title" name="title" type="text" value="{{ old('title') }}">
        @error('title')
            <p role="alert">{{ $message }}</p>
        @enderror

        <label for="notes">Notas</label>
        <textarea id="notes" name="notes">{{ old('notes') }}</textarea>
        @error('notes')
            <p role="alert">{{ $message }}</p>
        @enderror

        <label for="due_on">Fecha límite</label>
        <input id="due_on" name="due_on" type="date" value="{{ old('due_on') }}">
        @error('due_on')
            <p role="alert">{{ $message }}</p>
        @enderror

        <button type="submit">Guardar</button>
    </form>
@endsection
