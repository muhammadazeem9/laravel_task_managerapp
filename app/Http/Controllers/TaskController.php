<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index($project_id)
    {
        $project = DB::table('projects')->where('id', $project_id)->first();
        abort_unless($project, 404);
        $tasks = DB::table('tasks')->where('project_id', $project_id)->orderBy('created_at', 'desc')->get();
        return view('tasks.index', compact('project', 'tasks'));
    }

    public function create($project_id)
    {
        $project = DB::table('projects')->where('id', $project_id)->first();
        abort_unless($project, 404);
        return view('tasks.create', compact('project'));
    }

    public function store(Request $request, $project_id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'details' => 'nullable|string',
            'status' => 'required|in:todo,in_progress,done',
            'priority' => 'nullable|in:1,2,3'
        ]);

        DB::table('tasks')->insert([
            'project_id' => $project_id,
            'title' => $data['title'],
            'details' => $data['details'] ?? null,
            'status' => $data['status'],
            'priority' => $data['priority'] ?? 2,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('tasks.index', $project_id)->with('success', 'Task created');
    }

    public function edit($project_id, $id)
    {
        $project = DB::table('projects')->where('id', $project_id)->first();
        $task = DB::table('tasks')->where('id', $id)->first();
        abort_unless($project && $task, 404);
        return view('tasks.edit', compact('project', 'task'));
    }

    public function update(Request $request, $project_id, $id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'details' => 'nullable|string',
            'status' => 'required|in:todo,in_progress,done',
            'priority' => 'nullable|in:1,2,3'
        ]);

        DB::table('tasks')->where('id', $id)->update([
            'title' => $data['title'],
            'details' => $data['details'] ?? null,
            'status' => $data['status'],
            'priority' => $data['priority'] ?? 2,
            'updated_at' => now()
        ]);

        return redirect()->route('tasks.index', $project_id)->with('success', 'Task updated');
    }

    public function destroy($project_id, $id)
    {
        DB::table('tasks')->where('id', $id)->delete();
        return redirect()->route('tasks.index', $project_id)->with('success', 'Task deleted');
    }

    // quick status update for AJAX (optional)
    public function updateStatus(Request $request, $project_id, $id)
    {
        $request->validate(['status' => 'required|in:todo,in_progress,done']);
        DB::table('tasks')->where('id', $id)->update(['status' => $request->status, 'updated_at' => now()]);
        return response()->json(['ok' => true]);
    }
}
