<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::orderBy('done')->latest()->get();

        return view('tasks.index', [
            'tasks' => $tasks,
            'pending' => $tasks->where('done', false)->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'title.required' => 'El títol és obligatori.',
            'title.max' => 'El títol no pot tindre més de 120 caràcters.',
            'description.max' => 'La descripció no pot tindre més de 1000 caràcters.',
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')->with('status', 'Tasca creada.');
    }

    public function toggle(Task $task): RedirectResponse
    {
        $task->update(['done' => ! $task->done]);

        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('status', 'Tasca eliminada.');
    }
}
