<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckTaskDeadlines extends Command
{
    protected $signature = 'app:check-task-deadlines';
    protected $description = 'Check for tasks approaching deadline and notify users';

    public function handle()
    {
        $tasks = \App\Models\Task::where('status', '!=', 'completed')
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [now(), now()->addHours(24)])
            ->get();

        $count = 0;
        foreach ($tasks as $task) {
            $user = $task->sprint->project->user ?? \App\Models\User::first();
            if ($user) {
                $user->notify(new \App\Notifications\TaskDeadlineNotification($task));
                $count++;
            }
        }

        $this->info("Sent $count deadline notifications.");
    }
}
