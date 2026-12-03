@extends('layouts.app')

@section('title', 'Tasques · '.config('app.name'))

@section('content')
    <section class="card">
        <h2>Nova tasca</h2>

        <form method="POST" action="{{ route('tasks.store') }}" class="task-form">
            @csrf
            <label for="title">Títol</label>
            <input id="title" name="title" type="text" maxlength="120" value="{{ old('title') }}" required autofocus>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="description">Descripció <small>(opcional)</small></label>
            <textarea id="description" name="description" rows="2" maxlength="1000">{{ old('description') }}</textarea>
            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn btn-primary">Afegir tasca</button>
        </form>
    </section>

    <section class="card">
        <h2>Tasques <small>({{ $pending }} pendents de {{ $tasks->count() }})</small></h2>

        @forelse ($tasks as $task)
            <article class="task {{ $task->done ? 'task-done' : '' }}">
                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="check" title="{{ $task->done ? 'Marcar com a pendent' : 'Marcar com a feta' }}">
                        {{ $task->done ? '✔' : '' }}
                    </button>
                </form>

                <div class="task-body">
                    <h3>{{ $task->title }}</h3>
                    @if ($task->description)
                        <p>{{ $task->description }}</p>
                    @endif
                    <time datetime="{{ $task->created_at->toIso8601String() }}">{{ $task->created_at->format('d/m/Y H:i') }}</time>
                </div>

                <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </article>
        @empty
            <p class="empty">No hi ha cap tasca. Afig-ne una!</p>
        @endforelse
    </section>
@endsection
