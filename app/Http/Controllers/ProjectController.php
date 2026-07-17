<?php

namespace App\Http\Controllers;

use App\Ai\Agents\noteAgent;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::where('owner_id', auth()->id())
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('dashboard.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'nullable|string|max:50',
            'priority'    => 'nullable|string|max:50',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'members'     => 'nullable|array',
            'members.*'   => 'exists:users,id',
            'sprints'               => 'nullable|array',
            'sprints.*.name'        => 'required_with:sprints|string|max:255',
            'sprints.*.status'      => 'nullable|string',
            'sprints.*.start_date'  => 'nullable|date',
            'sprints.*.end_date'    => 'nullable|date',
            'sprints.*.tasks'                   => 'nullable|array',
            'sprints.*.tasks.*.title'           => 'required_with:sprints.*.tasks|string|max:255',
            'sprints.*.tasks.*.status'          => 'nullable|string',
            'sprints.*.tasks.*.priority'        => 'nullable|string',
            'sprints.*.tasks.*.due_date'        => 'nullable|date',
            'sprints.*.tasks.*.user_id'         => 'nullable|exists:users,id',
        ]);

        // Create the project (owner_id = authenticated user or 1 for now)
        $project = \App\Models\Project::create([
            'owner_id'    => auth()->id() ?? 1,
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status']      ?? 'planning',
            'priority'    => $validated['priority']    ?? 'Medium',
            'start_date'  => $validated['start_date']  ?? null,
            'end_date'    => $validated['end_date']    ?? null,
        ]);

        // Attach team members
        if (!empty($validated['members'])) {
            foreach ($validated['members'] as $userId) {
                \DB::table('project_user')->insert([
                    'project_id' => $project->id,
                    'user_id'    => $userId,
                    'role'       => 'member',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Create sprints and their tasks
        if (!empty($validated['sprints'])) {
            foreach ($validated['sprints'] as $sprintData) {
                $sprint = \App\Models\Sprint::create([
                    'project_id' => $project->id,
                    'name'       => $sprintData['name'],
                    'status'     => $sprintData['status']     ?? 'planned',
                    'start_date' => $sprintData['start_date'] ?? null,
                    'end_date'   => $sprintData['end_date']   ?? null,
                ]);

                if (!empty($sprintData['tasks'])) {
                    foreach ($sprintData['tasks'] as $taskData) {
                        \App\Models\Task::create([
                            'user_id'    => !empty($taskData['user_id']) ? $taskData['user_id'] : (auth()->id() ?? 1),
                            'project_id' => $project->id,
                            'sprint_id'  => $sprint->id,
                            'type'       => 'project',
                            'title'      => $taskData['title'],
                            'status'     => $taskData['status']   ?? 'pending',
                            'priority'   => $taskData['priority'] ?? 'medium',
                            'due_date'   => !empty($taskData['due_date']) ? $taskData['due_date'] : null,
                        ]);
                    }
                }
            }
        }

        return redirect()->route('dashboard.projects.index')
            ->with('success', 'Project "' . $project->title . '" created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project = Project::with(['sprints.tasks.user', 'users', 'tasks'])->findOrFail($id);
        
        $totalTasks = $project->tasks->count();
        $completedTasks = $project->tasks->where('status', 'completed')->count();
        $inProgressTasks = $project->tasks->where('status', 'in_progress')->count();
        $overdueTasks = $project->tasks->where('status', '!=', 'completed')
            ->filter(function($t) {
                return $t->due_date && \Carbon\Carbon::parse($t->due_date)->isPast();
            })->count();

        $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        return view('dashboard.projects.show', compact('project', 'totalTasks', 'completedTasks', 'inProgressTasks', 'overdueTasks', 'progress'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);
        return view('dashboard.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'nullable|string|max:50',
            'priority'    => 'nullable|string|max:50',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'members'     => 'nullable|array',
            'members.*'   => 'exists:users,id',
            'sprints'               => 'nullable|array',
            'sprints.*.name'        => 'required_with:sprints|string|max:255',
            'sprints.*.status'      => 'nullable|string',
            'sprints.*.start_date'  => 'nullable|date',
            'sprints.*.end_date'    => 'nullable|date',
            'sprints.*.tasks'                   => 'nullable|array',
            'sprints.*.tasks.*.title'           => 'required_with:sprints.*.tasks|string|max:255',
            'sprints.*.tasks.*.status'          => 'nullable|string',
            'sprints.*.tasks.*.priority'        => 'nullable|string',
            'sprints.*.tasks.*.due_date'        => 'nullable|date',
            'sprints.*.tasks.*.user_id'         => 'nullable|exists:users,id',
        ]);

        // Update basic details
        $project->update([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status']      ?? 'planning',
            'priority'    => $validated['priority']    ?? 'Medium',
            'start_date'  => $validated['start_date']  ?? null,
            'end_date'    => $validated['end_date']    ?? null,
        ]);

        // Sync team members (Delete old ones and insert new ones)
        \DB::table('project_user')->where('project_id', $project->id)->delete();
        if (!empty($validated['members'])) {
            foreach ($validated['members'] as $userId) {
                \DB::table('project_user')->insert([
                    'project_id' => $project->id,
                    'user_id'    => $userId,
                    'role'       => 'member',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Sync sprints and tasks (Delete old sprints and tasks, then recreate)
        // Tasks have cascadeOnDelete on sprint_id, so they will be deleted automatically
        $project->sprints()->delete();
        
        // Also delete any tasks that belong to the project but might not have been in a sprint (just in case)
        $project->tasks()->delete();

        if (!empty($validated['sprints'])) {
            foreach ($validated['sprints'] as $sprintData) {
                $sprint = \App\Models\Sprint::create([
                    'project_id' => $project->id,
                    'name'       => $sprintData['name'],
                    'status'     => $sprintData['status']     ?? 'planned',
                    'start_date' => $sprintData['start_date'] ?? null,
                    'end_date'   => $sprintData['end_date']   ?? null,
                ]);

                if (!empty($sprintData['tasks'])) {
                    foreach ($sprintData['tasks'] as $taskData) {
                        \App\Models\Task::create([
                            'user_id'    => !empty($taskData['user_id']) ? $taskData['user_id'] : (auth()->id() ?? 1),
                            'project_id' => $project->id,
                            'sprint_id'  => $sprint->id,
                            'type'       => 'project',
                            'title'      => $taskData['title'],
                            'status'     => $taskData['status']   ?? 'pending',
                            'priority'   => $taskData['priority'] ?? 'medium',
                            'due_date'   => !empty($taskData['due_date']) ? $taskData['due_date'] : null,
                        ]);
                    }
                }
            }
        }

        return redirect()->route('dashboard.projects.index')
            ->with('success', 'Project "' . $project->title . '" updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('dashboard.projects.index')->with('success', 'Project deleted successfully.');
    }

    /**
     * Generate project, sprints, and tasks using Gemini AI
     */
    /**
     * Update project status inline (AJAX)
     */
    public function updateStatus(Request $request, Project $project)
    {
        $validated = $request->validate(['status' => 'required|string|in:planning,active,on_hold,completed,cancelled']);
        $project->update(['status' => $validated['status']]);
        return response()->json(['success' => true, 'status' => $project->status]);
    }

    /**
     * Store a new sprint for a project (AJAX)
     */
    public function storeSprint(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'status'     => 'nullable|string|in:planned,active,completed',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
        ]);
        $sprint = \App\Models\Sprint::create([
            'project_id' => $project->id,
            'name'       => $validated['name'],
            'status'     => $validated['status'] ?? 'planned',
            'start_date' => $validated['start_date'] ?? null,
            'end_date'   => $validated['end_date'] ?? null,
        ]);
        return response()->json(['success' => true, 'sprint' => $sprint]);
    }

    /**
     * Update sprint status (AJAX)
     */
    public function updateSprintStatus(Request $request, Project $project, \App\Models\Sprint $sprint)
    {
        $validated = $request->validate(['status' => 'required|string|in:planned,active,completed']);
        $sprint->update(['status' => $validated['status']]);
        return response()->json(['success' => true]);
    }

    /**
     * Store a new task in a sprint (AJAX)
     */
    public function storeTask(Request $request, Project $project, \App\Models\Sprint $sprint)
    {
        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'priority' => 'nullable|string|in:low,medium,high',
            'user_id'  => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
        ]);
        $task = \App\Models\Task::create([
            'user_id'    => $validated['user_id'] ?? null,
            'project_id' => $project->id,
            'sprint_id'  => $sprint->id,
            'type'       => 'project',
            'title'      => $validated['title'],
            'status'     => 'pending',
            'priority'   => $validated['priority'] ?? 'medium',
            'due_date'   => $validated['due_date'] ?? null,
        ]);
        $task->load('user');
        return response()->json(['success' => true, 'task' => $task]);
    }

    /**
     * Update task status inline (AJAX)
     */
    public function updateTaskStatus(Request $request, Project $project, \App\Models\Task $task)
    {
        $validated = $request->validate(['status' => 'required|string|in:pending,in_progress,completed']);
        $task->update(['status' => $validated['status']]);
        return response()->json(['success' => true]);
    }

    /**
     * Delete a task (AJAX)
     */
    public function deleteTask(Request $request, Project $project, \App\Models\Task $task)
    {
        $task->delete();
        return response()->json(['success' => true]);
    }

    /**
     * Analyze project with AI (AJAX chat) using noteAgent
     */
    public function analyzeProject(Request $request, Project $project)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $project->load(['sprints.tasks.user', 'users', 'tasks']);

        $totalTasks     = $project->tasks->count();
        $completedTasks = $project->tasks->where('status', 'completed')->count();
        $inProgress     = $project->tasks->where('status', 'in_progress')->count();
        $highPriority   = $project->tasks->where('priority', 'high')->count();
        $overdue        = $project->tasks->where('status', '!=', 'completed')
                            ->filter(fn($t) => $t->due_date && \Carbon\Carbon::parse($t->due_date)->isPast())->count();
        $progress       = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
        $activeSprint   = $project->sprints->where('status', 'active')->first();
        $members        = $project->users->pluck('name')->join(', ');

        $context = "Project: {$project->title}\nDescription: {$project->description}\n"
            . "Status: {$project->status} | Priority: {$project->priority}\n"
            . "Progress: {$progress}% ({$completedTasks}/{$totalTasks} tasks done)\n"
            . "In Progress: {$inProgress} | High Priority: {$highPriority} | Overdue: {$overdue}\n"
            . "Active Sprint: " . ($activeSprint ? $activeSprint->name . " (" . $activeSprint->tasks->count() . " tasks)" : "None") . "\n"
            . "Team: " . ($members ?: "No members") . " | Total Sprints: " . $project->sprints->count();

        $userMessage = $request->input('message');

        $prompt = "You are an expert project management AI. Here is the current project context:

{{context}}

User question: {{message}}

Respond concisely (under 200 words), be actionable and friendly. Use markdown bold for key numbers.";

        $prompt = str_replace('{{context}}', $context, $prompt);
        $prompt = str_replace('{{message}}', $userMessage, $prompt);

        $reply = null;

        try {
            $agent = new noteAgent();
            $response = $agent->prompt($prompt);
            $reply = $response->text;
        } catch (\Exception $e) {
            // Fallback to keyword-based responses
        }

        if (!$reply) {
            $lm = strtolower($userMessage);
            if (str_contains($lm, 'progress') || str_contains($lm, 'تقدم') || str_contains($lm, 'انجاز')) {
                $reply = "Progress is **{$progress}%** — {$completedTasks}/{$totalTasks} tasks done." . ($progress < 50 ? " Prioritize high-impact items first." : " Great momentum!");
            } elseif (str_contains($lm, 'overdue') || str_contains($lm, 'متأخر')) {
                $reply = $overdue > 0 ? "⚠️ **{$overdue} overdue tasks**. Review deadlines or reassign." : "✅ No overdue tasks — you're on track!";
            } elseif (str_contains($lm, 'sprint') || str_contains($lm, 'سبرينت')) {
                $reply = $activeSprint ? "Active sprint: **'{$activeSprint->name}'** — {$activeSprint->tasks->count()} tasks." : "No active sprint. Activate one to track velocity.";
            } elseif (str_contains($lm, 'priority') || str_contains($lm, 'أولوية') || str_contains($lm, 'مهم')) {
                $reply = "**{$highPriority} high-priority tasks** in this project. Assign them to specific team members with clear deadlines.";
            } elseif (str_contains($lm, 'team') || str_contains($lm, 'فريق') || str_contains($lm, 'اعضاء')) {
                $reply = $members ? "Team: **{$members}**. Distribute tasks evenly for best throughput." : "No team members. Go to Settings → add members.";
            } else {
                $reply = "**{$project->title}** — {$progress}% complete, {$totalTasks} tasks total." . ($overdue > 0 ? " ⚠️ {$overdue} overdue." : "") . ($activeSprint ? " Sprint: '{$activeSprint->name}'." : "");
            }
        }

        return response()->json(['success' => true, 'reply' => $reply]);
    }

    /**
     * Generate project, sprints, and tasks using noteAgent AI
     */
    public function generateAI(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:1000'
        ]);

        $userPrompt = $request->input('prompt');

        $prompt = "You are an expert product manager. Given a project idea, generate a comprehensive and realistic structured JSON plan.

Project idea: {{prompt}}

Return ONLY a raw JSON object with this EXACT structure (no markdown, no backticks):
{
  \"title\": \"Project Name\",
  \"description\": \"Detailed project description\",
  \"status\": \"planning\",
  \"priority\": \"Medium\",
  \"sprints\": [
    {
      \"name\": \"Sprint 1: Sprint Name\",
      \"status\": \"planned\",
      \"start_date\": \"YYYY-MM-DD\",
      \"end_date\": \"YYYY-MM-DD\",
      \"tasks\": [
        { \"title\": \"Task Title\", \"priority\": \"high\" | \"medium\" | \"low\", \"status\": \"pending\" }
      ]
    }
  ]
}

IMPORTANT:
- Create as many sprints as needed (typically 3 to 6) based on project complexity
- Each sprint should have as many tasks as naturally required (no fixed limit)
- Tasks must be specific, concrete, and actionable — NOT generic
- Vary task priorities realistically (high/medium/low)
- First sprint status should be \"active\", rest \"planned\"
- Generate dates starting from today";

        $prompt = str_replace('{{prompt}}', $userPrompt, $prompt);

        $projectData = null;

        try {
            $agent = new noteAgent();
            $response = $agent->prompt($prompt);
            $projectData = json_decode($response->text, true);
        } catch (\Exception $e) {
            // Fallback below
        }

        // Fallback to mock generation if AI fails
        if (!$projectData || !isset($projectData['title'])) {
            $projectData = [
                'title' => 'AI Generated: ' . $userPrompt,
                'description' => 'Automated workspace generated for: ' . $userPrompt,
                'status' => 'planning',
                'priority' => 'Medium',
                'sprints' => [
                    [
                        'name' => 'Sprint 1: Foundation & Setup',
                        'status' => 'active',
                        'start_date' => now()->format('Y-m-d'),
                        'end_date' => now()->addWeeks(2)->format('Y-m-d'),
                        'tasks' => [
                            ['title' => 'Define core requirements & system architecture', 'priority' => 'high', 'status' => 'in_progress'],
                            ['title' => 'Set up repository & configure development environment', 'priority' => 'medium', 'status' => 'pending'],
                            ['title' => 'Database schema design & initial migrations', 'priority' => 'high', 'status' => 'pending'],
                        ]
                    ],
                    [
                        'name' => 'Sprint 2: Core Development',
                        'status' => 'planned',
                        'start_date' => now()->addWeeks(2)->format('Y-m-d'),
                        'end_date' => now()->addWeeks(4)->format('Y-m-d'),
                        'tasks' => [
                            ['title' => 'Implement user authentication & access control', 'priority' => 'high', 'status' => 'pending'],
                            ['title' => 'Create main UI layout & dashboards', 'priority' => 'medium', 'status' => 'pending'],
                            ['title' => 'Develop core business logic & API endpoints', 'priority' => 'high', 'status' => 'pending'],
                        ]
                    ],
                    [
                        'name' => 'Sprint 3: Testing & Quality Assurance',
                        'status' => 'planned',
                        'start_date' => now()->addWeeks(4)->format('Y-m-d'),
                        'end_date' => now()->addWeeks(6)->format('Y-m-d'),
                        'tasks' => [
                            ['title' => 'Write unit & integration tests', 'priority' => 'medium', 'status' => 'pending'],
                            ['title' => 'Conduct security audit & vulnerability check', 'priority' => 'high', 'status' => 'pending'],
                            ['title' => 'Prepare deployment scripts & hosting configuration', 'priority' => 'low', 'status' => 'pending'],
                        ]
                    ]
                ]
            ];
        }

        // Save the project to the database
        $project = \App\Models\Project::create([
            'owner_id'    => auth()->id() ?? 1,
            'title'       => $projectData['title'],
            'description' => $projectData['description'] ?? null,
            'status'      => $projectData['status'] ?? 'planning',
            'priority'    => $projectData['priority'] ?? 'Medium',
            'start_date'  => now(),
            'end_date'    => now()->addWeeks(6),
        ]);

        if (!empty($projectData['sprints'])) {
            foreach ($projectData['sprints'] as $sData) {
                $sprint = \App\Models\Sprint::create([
                    'project_id' => $project->id,
                    'name'       => $sData['name'],
                    'status'     => $sData['status'] ?? 'planned',
                    'start_date' => $sData['start_date'] ?? null,
                    'end_date'   => $sData['end_date'] ?? null,
                ]);

                if (!empty($sData['tasks'])) {
                    foreach ($sData['tasks'] as $tData) {
                        \App\Models\Task::create([
                            'user_id'    => auth()->id() ?? 1,
                            'project_id' => $project->id,
                            'sprint_id'  => $sprint->id,
                            'type'       => 'project',
                            'title'      => $tData['title'],
                            'status'     => $tData['status'] ?? 'pending',
                            'priority'   => $tData['priority'] ?? 'medium',
                        ]);
                    }
                }
            }
        }

        return redirect()->route('dashboard.projects.index')
            ->with('success', 'AI has successfully generated the project "' . $project->title . '" with ' . count($projectData['sprints']) . ' sprints!');
    }
}
