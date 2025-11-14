<?php

namespace App\Http\Controllers;

use App\Models\Todolist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodolistController extends Controller
{
    public function index(Request $request)
    {
        $query = Todolist::where('user_id', Auth::id());

        if ($request->filled('status') && $request->status !== '') {
            $query->where('is_done', (bool) $request->status);
        }

        $todolists = $query->latest()->get();
        return view('todolists.index', ['todos' => $todolists]);
    }

    public function create()
    {
        return view('todolists.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'is_done' => 'boolean',
        ]);

        $data['is_done'] = $request->has('is_done');
        $data['user_id'] = Auth::id();
        $data['completed_at'] = $data['is_done'] ? now() : null;

       
        $data['completed_at'] = $data['is_done'] ? now() : null;

        Todolist::create($data);

        return redirect()->route('todolist.index')->with('success', 'Task created successfully!');
    }

    public function edit(Todolist $todolist)
    {
        if ($todolist->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('todolists.edit', ['todo' => $todolist]);
    }

    public function update(Request $request, Todolist $todolist)
    {
        if ($todolist->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'is_done' => 'boolean',
        ]);

        $data['is_done'] = $request->has('is_done');

        // ✅ Automatically set or clear completed_at based on status
        if ($data['is_done'] && !$todolist->completed_at) {
            $data['completed_at'] = now();
        } elseif (!$data['is_done']) {
            $data['completed_at'] = null;
        }

        $todolist->update($data);

        return redirect()->route('todolist.index')->with('success', 'Task updated successfully!');
    }

    public function destroy(Todolist $todolist)
    {
        if ($todolist->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $todolist->delete();
        return redirect()->route('todolist.index')->with('success', 'Task deleted successfully!');
    }
}
