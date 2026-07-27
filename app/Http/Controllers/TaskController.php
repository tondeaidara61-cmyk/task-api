<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET /api/tasks — liste toutes les tâches de tous les projets de l'utilisateur
    public function index(Request $request)
    {
        $tasks = Task::whereHas('project', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->get();

        return response()->json($tasks);
    }

    // POST /api/tasks — crée une tâche liée à un projet
    public function store(Request $request)
    {
        $validation = $request->validate([
            'titre' => 'required|string|max:255',
            'status' => 'required|string',
            'project_id' => 'required|exists:projects,id',
        ]);

        $task = Task::create($validation);

        return response()->json($task, 201);
    }

    // GET /api/tasks/{id}
    public function show(Task $task)
    {
        return response()->json($task);
    }

    // PUT/PATCH /api/tasks/{id}
    public function update(Request $request, Task $task)
    {
        $validation = $request->validate([
            'titre' => 'required|string|max:255',
            'status' => 'required|string',
        ]);

        $task->update($validation);

        return response()->json($task);
    }

    // DELETE /api/tasks/{id}
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json(['message' => 'Tâche supprimée'], 200);
    }
}
