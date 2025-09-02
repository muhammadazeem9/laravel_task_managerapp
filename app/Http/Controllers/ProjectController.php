<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    // list with pagination (Query Builder -> paginate)
    public function index()
    {
        // Basics: Query Builder get + paginate
        $projects = DB::table('projects')
            ->leftJoin('users', 'projects.owner_id', '=', 'users.id')
            ->select('projects.*', 'users.name as owner_name')
            ->orderBy('projects.created_at', 'desc')
            ->paginate(8);

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $users = DB::table('users')->select('id', 'name')->get();
        return view('projects.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'owner_id' => 'nullable|exists:users,id'
        ]);

        DB::table('projects')->insert([
            'name' => $data['name'],
            'description' => $data['description'],
            'owner_id' => $data['owner_id'] ?? null,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('projects.index')->with('success', 'Project created');
    }

    public function edit($id)
    {
        $project = DB::table('projects')->where('id', $id)->first();
        $users = DB::table('users')->select('id', 'name')->get();
        return view('projects.edit', compact('project', 'users'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'owner_id' => 'nullable|exists:users,id'
        ]);

        DB::table('projects')->where('id', $id)->update([
            'name' => $data['name'],
            'description' => $data['description'],
            'owner_id' => $data['owner_id'] ?? null,
            'updated_at' => now()
        ]);

        return redirect()->route('projects.index')->with('success', 'Project updated');
    }

    public function destroy($id)
    {
        // advanced: use transactions for multi-step DB operations
        DB::transaction(function () use ($id) {
            // tasks are cascade deleted by FK but demonstrate transaction
            DB::table('projects')->where('id', $id)->delete();
        });

        return redirect()->route('projects.index')->with('success', 'Project deleted');
    }

    public function show($id)
    {
        // show project and tasks
        $project = DB::table('projects')->where('id', $id)->first();
        abort_unless($project, 404);
        $tasks = DB::table('tasks')->where('project_id', $id)->orderBy('priority')->get();
        return view('projects.show', compact('project', 'tasks'));
    }
}
