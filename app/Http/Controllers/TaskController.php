<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $status_options=array_map(function($value){
            return[
                'name'=>ucfirst(str_replace('_', ' ', $value)),
                'count'=>Task::whereNull('project_id')->where(function($q) use ($value) {
                    $q->where('status',$value)->orWhere('status', str_replace('_', ' ', $value));
                })->count()
            ];
        },[
            'pending',
            'in_progress',
            'completed'
        ]);
        
        $totalTasks = Task::whereNull('project_id')->count();
        $completedTasks = Task::whereNull('project_id')->where('status', 'completed')->count();
        
        $query = Task::whereNull('project_id')->latest();
        if ($status !== 'all') {
            $dbStatus = strtolower($status);
            $query->where(function($q) use ($dbStatus) {
                $q->where('status', $dbStatus)
                  ->orWhere('status', str_replace('_', ' ', $dbStatus))
                  ->orWhere('status', str_replace(' ', '_', $dbStatus));
            });
        }
        $tasks = $query->get();

        return view('dashboard.tasks.index',[
            'tasks'=>$tasks,
            'totalTasks'=>$totalTasks,
            'completedTasks'=>$completedTasks,
            'status_options'=>$status_options,
            'status'=>$status
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'user_id'=>1,
        ]);
        $task =Task::create($request->all());
        return redirect()->route('dashboard.tasks.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task=Task::findOrFail($id);
        return view('dashboard.tasks.show',compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Task::where('id', $id)->first();

        return view('dashboard.tasks.create', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Task::findOrFail($id)->update($request->all());
        return redirect()->route('dashboard.tasks.index');
    }

    /**
     * Mark a task as completed quickly.
     */
    public function complete(string $id)
    {
        Task::findOrFail($id)->update(['status' => 'completed']);
        return redirect()->back()->with('success', 'Task marked as completed!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Task::destroy($id);
        return redirect()->route('dashboard.tasks.index');
    }
}
