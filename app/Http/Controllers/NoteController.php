<?php

namespace App\Http\Controllers;

use App\Ai\Agents\noteAgent;
use App\Models\Note;
use App\Models\Task;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = \Auth::id() ?? 1; 

        $notes = Note::with('aiResult')
            ->where('user_id', $userId)
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.notes.index', compact('notes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'color' => 'nullable|string|max:50',
        ]);

        $note = Note::create([
            'user_id' => \Auth::id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
            'color' => $validated['color'] ?? null,
        ]);

        return response()->json(['success' => true, 'note' => $note]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $note->update($validated);

        return response()->json(['success' => true]);
    }

    /**
     * Display the specified note with full AI analysis.
     */
    public function show(Note $note)
    {
        $note->load('aiResult');
        return view('dashboard.notes.show', compact('note'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        $note->delete();
        return response()->json(['success' => true]);
    }

    /**
     * Toggle pin status
     */
    public function pin(Note $note)
    {
        $note->update(['is_pinned' => !$note->is_pinned]);
        return response()->json(['success' => true, 'is_pinned' => $note->is_pinned]);
    }

    /**
     * Update color
     */
    public function updateColor(Request $request, Note $note)
    {
        $request->validate(['color' => 'nullable|string|max:50']);
        $note->update(['color' => $request->color]);
        return response()->json(['success' => true]);
    }

    /**
     * Analyze with AI using noteAgent
     */
    public function analyzeAI(Request $request, Note $note)
    {
        $prompt = "Analyze this note and extract key information.

Title: {{title}}
Content: {{content}}

Return ONLY a raw JSON object with this exact structure (no markdown, no backticks):
{
  \"category\": \"code\" | \"recipe\" | \"idea\" | \"poem\" | \"text\" | \"list\" | \"summary\" | \"other\",
  \"summary\": \"Brief summary (max 2 sentences)\",
  \"keywords\": [\"keyword1\", \"keyword2\", \"keyword3\"],
  \"actions\": [\"Actionable step 1\", \"Actionable step 2\"],
  \"language\": \"Programming language if it's code, otherwise null\"
}";

        // Replace {{placeholders}} with actual note data
        $prompt = str_replace('{{title}}', $note->title, $prompt);
        $prompt = str_replace('{{content}}', $note->content, $prompt);

        try {
            $agent = new noteAgent();
            $response = $agent->prompt($prompt);

            $aiData = json_decode($response->text, true);

            if ($aiData && isset($aiData['category'])) {
                $aiResult = $note->aiResult()->updateOrCreate(
                    ['note_id' => $note->id],
                    [
                        'category' => $aiData['category'] ?? 'other',
                        'summary'  => $aiData['summary'] ?? null,
                        'keywords' => $aiData['keywords'] ?? [],
                        'actions'  => $aiData['actions'] ?? [],
                        'language' => $aiData['language'] ?? null,
                        'raw_response' => ['text' => $response->text],
                    ]
                );

                return response()->json(['success' => true, 'result' => $aiResult]);
            }

            return response()->json(['success' => false, 'message' => 'AI returned invalid JSON'], 500);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'AI analysis failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Generate Tasks from Note using noteAgent
     */
    public function generateTasks(Request $request, Note $note)
    {
        $prompt = "Extract actionable tasks from this note.

Note Content: {{content}}

Return ONLY a raw JSON array of objects with this structure (no markdown, no backticks):
[
  { \"title\": \"Task description\", \"priority\": \"low\" | \"medium\" | \"high\" }
]";

        // Replace {{placeholders}} with actual note data
        $prompt = str_replace('{{content}}', $note->content, $prompt);

        try {
            $agent = new noteAgent();
            $response = $agent->prompt($prompt);

            $tasksData = json_decode($response->text, true);

            if (is_array($tasksData)) {
                $createdCount = 0;
                foreach ($tasksData as $taskItem) {
                    if (isset($taskItem['title'])) {
                        Task::create([
                            'user_id'  => \Auth::id(),
                            'title'    => $taskItem['title'],
                            'status'   => 'pending',
                            'priority' => $taskItem['priority'] ?? 'medium',
                            'type'     => 'personal',
                        ]);
                        $createdCount++;
                    }
                }
                return response()->json(['success' => true, 'message' => $createdCount . ' tasks generated!']);
            }

            return response()->json(['success' => false, 'message' => 'Failed to parse tasks from AI response']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Task generation failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Convert Note to a full Project with Sprints and Tasks using noteAgent
     */
    public function convertToProject(Request $request, Note $note)
    {
        $prompt = "You are an expert project manager. Convert this note into a full project plan.

Note Title: {{title}}
Note Content: {{content}}

Return ONLY a raw JSON object with this EXACT structure (no markdown, no backticks):
{
  \"title\": \"Project title derived from the note\",
  \"description\": \"Clear project description based on note content\",
  \"status\": \"planning\",
  \"priority\": \"medium\",
  \"sprints\": [
    {
      \"name\": \"Phase 1: Phase Name\",
      \"status\": \"planned\",
      \"tasks\": [
        { \"title\": \"Task title\", \"priority\": \"high\" | \"medium\" | \"low\", \"status\": \"pending\" }
      ]
    }
  ]
}

Rules:
- Create 2 to 4 phases/sprints based on logical project flow
- Each sprint should have 2 to 5 tasks
- Tasks must be concrete and actionable
- Phase names must follow the pattern: \"Phase N: Name\" ";

        // Replace {{placeholders}} with actual note data
        $prompt = str_replace('{{title}}', $note->title, $prompt);
        $prompt = str_replace('{{content}}', $note->content, $prompt);

        try {
            $agent = new noteAgent();
            $response = $agent->prompt($prompt);

            $projectData = json_decode($response->text, true);

            if (!$projectData || !isset($projectData['title'])) {
                return response()->json(['success' => false, 'message' => 'AI returned invalid project structure'], 500);
            }

            // Create the Project
            $project = \App\Models\Project::create([
                'owner_id'    => \Auth::id(),
                'title'       => $projectData['title'],
                'description' => $projectData['description'] ?? $note->content,
                'status'      => $projectData['status'] ?? 'planning',
                'priority'    => $projectData['priority'] ?? 'medium',
                'start_date'  => now(),
                'end_date'    => now()->addWeeks(6),
            ]);

            // Create Sprints and Tasks
            $sprintCount = 0;
            $taskCount   = 0;

            if (!empty($projectData['sprints'])) {
                foreach ($projectData['sprints'] as $index => $sprintData) {
                    $sprint = \App\Models\Sprint::create([
                        'project_id' => $project->id,
                        'name'       => $sprintData['name'] ?? 'Phase ' . ($index + 1),
                        'status'     => $sprintData['status'] ?? 'planned',
                        'start_date' => now()->addWeeks($index * 2),
                        'end_date'   => now()->addWeeks(($index * 2) + 2),
                    ]);
                    $sprintCount++;

                    if (!empty($sprintData['tasks'])) {
                        foreach ($sprintData['tasks'] as $taskData) {
                            \App\Models\Task::create([
                                'user_id'    => \Auth::id(),
                                'project_id' => $project->id,
                                'sprint_id'  => $sprint->id,
                                'type'       => 'project',
                                'title'      => $taskData['title'],
                                'status'     => $taskData['status'] ?? 'pending',
                                'priority'   => $taskData['priority'] ?? 'medium',
                            ]);
                            $taskCount++;
                        }
                    }
                }
            }

            return response()->json([
                'success'      => true,
                'message'      => "Project created with {$sprintCount} phases and {$taskCount} tasks!",
                'project_id'   => $project->id,
                'project_url'  => route('dashboard.projects.show', $project->id),
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Conversion failed: ' . $e->getMessage()], 500);
        }
    }
}
