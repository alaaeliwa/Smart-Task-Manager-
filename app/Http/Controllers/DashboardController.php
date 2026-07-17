<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\Note;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id() ?? 1;

        // --- Statistics ---
        $totalProjects = Project::where('owner_id', $userId)->count();
        $activeProjects = Project::where('owner_id', $userId)->where('status', 'active')->count();
        $completedProjects = Project::where('owner_id', $userId)->where('status', 'completed')->count();

        // All task IDs that belong to the user's projects (via sprint)
        $userProjectIds = Project::where('owner_id', $userId)->pluck('id');

        // Get all sprint IDs belonging to user's projects
        $userSprintIds = \App\Models\Sprint::whereIn('project_id', $userProjectIds)->pluck('id');

        // Get ALL tasks: those directly owned by user OR via their sprint
        $tasks = Task::where(function($q) use ($userId, $userSprintIds) {
            $q->where('user_id', $userId)
              ->orWhereIn('sprint_id', $userSprintIds);
        })->get();

        $totalTasks     = $tasks->count();
        $completedTasks = $tasks->where('status', 'completed')->count();
        $pendingTasks   = $totalTasks - $completedTasks;

        $totalNotes = Note::where('user_id', $userId)->count();

        // --- Upcoming Tasks (all non-completed belonging to user) ---
        $upcomingTasks = Task::with('sprint.project')
            ->where(function($q) use ($userId, $userSprintIds) {
                $q->where('user_id', $userId)
                  ->orWhereIn('sprint_id', $userSprintIds);
            })
            ->where('status', '!=', 'completed')
            ->orderByRaw("CASE WHEN priority = 'high' THEN 1 WHEN priority = 'medium' THEN 2 ELSE 3 END")
            ->orderByRaw("CASE WHEN due_date IS NULL THEN 1 ELSE 0 END")
            ->orderBy('due_date', 'asc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // --- Recent Projects (non-completed) ---
        $recentProjects = Project::withCount([
                'tasks',
                'tasks as completed_tasks_count' => function ($query) {
                    $query->where('status', 'completed');
                }
            ])
            ->where('owner_id', $userId)
            ->where('status', '!=', 'completed')
            ->orderBy('updated_at', 'desc')
            ->take(3)
            ->get();

        // Calculate progress for recent projects
        foreach ($recentProjects as $project) {
            $project->progress = $project->tasks_count > 0
                ? round(($project->completed_tasks_count / $project->tasks_count) * 100)
                : 0;
        }

        // --- Chart Data (Last 7 Days Productivity) ---
        $chartDates = [];
        $chartData  = [];

        for ($i = 6; $i >= 0; $i--) {
            $date         = Carbon::now()->subDays($i)->format('Y-m-d');
            $chartDates[] = Carbon::now()->subDays($i)->format('D'); // Mon, Tue…

            $count = Task::where(function($q) use ($userId, $userSprintIds) {
                    $q->where('user_id', $userId)
                      ->orWhereIn('sprint_id', $userSprintIds);
                })
                ->where('status', 'completed')
                ->whereDate('updated_at', $date)
                ->count();

            $chartData[] = $count;
        }

        // --- Smart Greeting ---
        $hour     = Carbon::now()->hour;
        $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');

        return view('dashboard.home.index', compact(
            'greeting',
            'totalProjects',
            'activeProjects',
            'completedProjects',
            'totalTasks',
            'completedTasks',
            'pendingTasks',
            'totalNotes',
            'upcomingTasks',
            'recentProjects',
            'chartDates',
            'chartData'
        ));
    }
}
