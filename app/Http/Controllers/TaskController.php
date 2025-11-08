<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $projectId = $request->get('project_id');
        
        $query = Task::query();
        
        if ($projectId) {
            $query->where('project_id', $projectId);
        }
        
        $tasks = $query->orderBy('priority')->get();
        $projects = Project::all();
        
        return view('tasks.index', compact('tasks', 'projects', 'projectId'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        // Get the highest priority for the project (or all tasks if no project)
        $maxPriority = Task::where('project_id', $request->project_id)
            ->max('priority') ?? 0;

        $task = Task::create([
            'name' => $validated['name'],
            'priority' => $maxPriority + 1,
            'project_id' => $request->project_id,
        ]);

        return redirect()->route('tasks.index', ['project_id' => $request->project_id])
            ->with('success', 'Task created successfully.');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index', ['project_id' => $request->project_id])
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function destroy(Task $task)
    {
        $projectId = $task->project_id;
        
        $task->delete();
        
        // Reorder remaining tasks
        $this->reorderTasks($projectId);

        return redirect()->route('tasks.index', ['project_id' => $projectId])
            ->with('success', 'Task deleted successfully.');
    }

    /**
     * Update task priorities after reordering.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function reorder(Request $request)
    {
        $taskIds = $request->input('task_ids', []);
        
        if (empty($taskIds)) {
            return response()->json(['success' => false, 'message' => 'No tasks provided'], 400);
        }
        
        // Get the project_id from the first task to ensure consistency
        $firstTask = Task::find($taskIds[0]);
        if (!$firstTask) {
            return response()->json(['success' => false, 'message' => 'Invalid task'], 400);
        }
        
        $projectId = $firstTask->project_id;
        
        // Verify all tasks belong to the same project (or all are null)
        $tasks = Task::whereIn('id', $taskIds)->get();
        foreach ($tasks as $task) {
            if ($task->project_id != $projectId) {
                return response()->json(['success' => false, 'message' => 'Tasks must belong to the same project'], 400);
            }
        }
        
        // Update priorities
        foreach ($taskIds as $index => $taskId) {
            Task::where('id', $taskId)->update(['priority' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Reorder tasks for a specific project.
     *
     * @param  int|null  $projectId
     * @return void
     */
    private function reorderTasks($projectId = null)
    {
        $tasks = Task::where('project_id', $projectId)
            ->orderBy('priority')
            ->get();

        foreach ($tasks as $index => $task) {
            $task->update(['priority' => $index + 1]);
        }
    }
}
