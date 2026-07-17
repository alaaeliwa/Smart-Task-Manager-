@extends('layouts.dashboard')
@section('title', $project->title . ' — Project Hub')

@section('topnav')
<header class="fixed top-0 right-0 left-[260px] h-16 bg-white border-b border-[#e5e7eb] flex justify-between items-center px-8 z-40 shadow-sm">
    <div class="flex items-center gap-3">
        <a href="{{ route('dashboard.projects.index') }}" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors">
            <span class="material-symbols-outlined text-gray-500 text-[20px]">arrow_back</span>
        </a>
        {{-- Settings / Options --}}
        <button class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors">
            <span class="material-symbols-outlined text-gray-500 text-[20px]">more_vert</span>
        </button>
        <div>
            <h2 class="font-bold text-gray-800 text-[15px] leading-none">{{ $project->title }}</h2>
            <p class="text-gray-400 text-[11px] mt-0.5">Project Hub · Interactive Board</p>
        </div>
    </div>
    <div class="flex items-center gap-2.5">
        {{-- Inline Status Selector --}}
        <div class="relative" id="status-dropdown-wrapper">
            <button onclick="toggleStatusDropdown()" id="status-badge"
                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-[12px] font-bold border cursor-pointer transition-all
                {{ $project->status === 'active' ? 'bg-green-50 text-green-700 border-green-200' : 
                   ($project->status === 'completed' ? 'bg-blue-50 text-blue-700 border-blue-200' : 
                   ($project->status === 'on_hold' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-purple-50 text-purple-700 border-purple-200')) }}">
                <span class="w-2 h-2 rounded-full {{ $project->status === 'active' ? 'bg-green-500' : ($project->status === 'completed' ? 'bg-blue-500' : ($project->status === 'on_hold' ? 'bg-amber-500' : 'bg-purple-500')) }}"></span>
                <span id="status-label">{{ ucfirst(str_replace('_',' ',$project->status)) }}</span>
                <span class="material-symbols-outlined text-[14px]">expand_more</span>
            </button>
            <div id="status-dropdown" class="hidden absolute right-0 top-full mt-2 bg-white border border-gray-200 rounded-xl shadow-xl overflow-hidden w-48 z-50">
                @foreach(['planning' => ['purple','Planning'], 'active' => ['green','Active'], 'on_hold' => ['amber','On Hold'], 'completed' => ['blue','Completed'], 'cancelled' => ['red','Cancelled']] as $val => $info)
                <button onclick="updateProjectStatus('{{ $val }}')"
                    class="w-full px-4 py-2.5 text-left text-[12.5px] font-semibold hover:bg-gray-50 transition flex items-center gap-2.5 text-gray-700">
                    <span class="w-2 h-2 rounded-full bg-{{ $info[0] }}-500"></span>
                    {{ $info[1] }}
                </button>
                @endforeach
            </div>
        </div>
        <a href="{{ route('dashboard.projects.edit', $project->id) }}"
            class="px-3.5 py-1.5 bg-[#f5f6fa] text-gray-600 rounded-lg text-[12px] font-semibold hover:bg-gray-200 transition-colors flex items-center gap-1.5 border border-gray-200">
            <span class="material-symbols-outlined text-[16px]">tune</span> Settings
        </a>
        <div class="ml-1">
            <x-notification-bell />
        </div>
    </div>
</header>
@endsection

@section('content')
<main class="flex-1 ml-[260px] pt-16 h-screen overflow-y-auto bg-[#f8f9fc]" id="project-main">
<div class="p-6 min-h-full">
<div class="max-w-7xl mx-auto space-y-6">

{{-- ═══ TOP ROW: Overview + Stats ═══ --}}
<div class="grid grid-cols-1 lg:grid-cols-4 gap-5">

    {{-- Project Card --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <div class="flex items-start justify-between mb-3">
            <div class="flex-1 min-w-0">
                <h1 class="font-extrabold text-gray-900 text-[22px] leading-tight truncate">{{ $project->title }}</h1>
                <p class="text-gray-400 text-[13px] mt-1 leading-relaxed line-clamp-2">{{ $project->description ?? 'No description provided.' }}</p>
            </div>
            <div class="text-right ml-4">
                <span class="text-[36px] font-black text-[#4648d4]" id="progress-pct">{{ $progress }}%</span>
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest leading-none mt-1">Progress</p>
            </div>
        </div>
        <div class="space-y-1.5">
            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                <div class="bg-gradient-to-r from-[#4648d4] to-[#7c6af7] h-full rounded-full transition-all duration-700" style="width:{{ $progress }}%" id="progress-bar"></div>
            </div>
            <div class="flex justify-between text-[11px] text-gray-400 font-medium">
                <span>{{ $project->start_date ? $project->start_date->format('M d, Y') : 'No start date' }}</span>
                <span>{{ $project->end_date ? $project->end_date->format('M d, Y') : 'No end date' }}</span>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-2 flex-wrap">
            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#f0f0ff] text-[#4648d4]">
                <span class="material-symbols-outlined text-[12px] align-middle">flag</span>
                {{ $project->priority ?? 'Medium' }} Priority
            </span>
            @php
                $daysLeft = $project->end_date ? now()->diffInDays($project->end_date, false) : null;
            @endphp
            @if($daysLeft !== null)
                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold {{ $daysLeft < 7 ? 'bg-red-50 text-red-600' : 'bg-gray-100 text-gray-600' }}">
                    <span class="material-symbols-outlined text-[12px] align-middle">schedule</span>
                    {{ $daysLeft > 0 ? $daysLeft . 'd left' : abs($daysLeft) . 'd overdue' }}
                </span>
            @endif
        </div>
    </div>

    {{-- Stat: Total Tasks --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm flex flex-col justify-between">
        <div class="flex items-center justify-between mb-3">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Total Tasks</p>
            <span class="w-8 h-8 bg-[#eeeeff] rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-[#4648d4] text-[18px]">task_alt</span>
            </span>
        </div>
        <span class="text-[34px] font-black text-gray-800" id="stat-total">{{ $totalTasks }}</span>
        <p class="text-[11px] text-gray-400 mt-1">{{ $completedTasks }} completed · {{ $inProgressTasks }} in progress</p>
    </div>

    {{-- Stat: Overdue --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm flex flex-col justify-between {{ $overdueTasks > 0 ? 'border-l-4 border-l-red-400' : '' }}">
        <div class="flex items-center justify-between mb-3">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Overdue</p>
            <span class="w-8 h-8 {{ $overdueTasks > 0 ? 'bg-red-50' : 'bg-gray-50' }} rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-[18px] {{ $overdueTasks > 0 ? 'text-red-500' : 'text-gray-400' }}">warning</span>
            </span>
        </div>
        <span class="text-[34px] font-black {{ $overdueTasks > 0 ? 'text-red-500' : 'text-gray-400' }}">{{ $overdueTasks }}</span>
        <p class="text-[11px] text-gray-400 mt-1">{{ $overdueTasks > 0 ? 'Needs immediate attention' : 'All on track 🎉' }}</p>
    </div>
</div>

{{-- ═══ MAIN CONTENT: Sprints Board + Right Panel ═══ --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">

    {{-- ═══ LEFT: Sprint Board ═══ --}}
    <div class="lg:col-span-2 space-y-4" id="sprints-board">

        @forelse($project->sprints as $sprint)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden sprint-card" data-sprint-id="{{ $sprint->id }}">
            {{-- Sprint Header --}}
            <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between
                {{ $sprint->status === 'active' ? 'bg-gradient-to-r from-[#4648d4]/8 to-transparent' : 'bg-gray-50/70' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0
                        {{ $sprint->status === 'active' ? 'bg-[#4648d4] text-white' : 'bg-gray-200 text-gray-500' }}">
                        <span class="material-symbols-outlined text-[15px]">sprint</span>
                    </span>
                    <div class="min-w-0">
                        <h4 class="font-bold text-gray-800 text-[14px] truncate">{{ $sprint->name }}</h4>
                        <p class="text-[11px] text-gray-400">
                            {{ $sprint->start_date ? $sprint->start_date->format('M d') : '—' }}
                            {{ $sprint->end_date ? ' → ' . $sprint->end_date->format('M d, Y') : '' }}
                            · {{ $sprint->tasks->count() }} tasks
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    {{-- Sprint Status Selector --}}
                    <select onchange="updateSprintStatus({{ $sprint->id }}, this.value)"
                        class="text-[11px] font-bold rounded-lg px-2 py-1 border cursor-pointer outline-none
                        {{ $sprint->status === 'active' ? 'bg-green-50 text-green-700 border-green-200' : ($sprint->status === 'completed' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-gray-100 text-gray-600 border-gray-200') }}">
                        <option value="planned" {{ $sprint->status === 'planned' ? 'selected' : '' }}>Planned</option>
                        <option value="active" {{ $sprint->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ $sprint->status === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    {{-- Collapse Toggle --}}
                    <button onclick="toggleSprint(this)" class="w-7 h-7 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-[16px] text-gray-500 sprint-chevron">expand_more</span>
                    </button>
                </div>
            </div>

            {{-- Tasks List --}}
            <div class="sprint-body">
                @if($sprint->tasks->count() > 0)
                <div class="divide-y divide-gray-50">
                    @foreach($sprint->tasks as $task)
                    <div class="task-row flex items-center gap-3 px-5 py-3 hover:bg-[#fafaff] transition-colors group"
                         data-task-id="{{ $task->id }}">
                        {{-- Status Checkbox / Cycle Button --}}
                        <button onclick="cycleTaskStatus(this, {{ $project->id }}, {{ $task->id }})"
                            class="task-status-btn w-5 h-5 rounded-full border-2 shrink-0 flex items-center justify-center transition-all cursor-pointer
                            {{ $task->status === 'completed' ? 'bg-green-500 border-green-500' : ($task->status === 'in_progress' ? 'border-[#4648d4] bg-[#4648d4]/10' : 'border-gray-300 bg-white hover:border-[#4648d4]') }}"
                            data-status="{{ $task->status }}" title="Click to change status">
                            @if($task->status === 'completed')
                                <span class="material-symbols-outlined text-white text-[12px]" style="font-variation-settings:'FILL' 1">check</span>
                            @elseif($task->status === 'in_progress')
                                <span class="w-2 h-2 rounded-full bg-[#4648d4]"></span>
                            @endif
                        </button>

                        {{-- Task Title --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-[13.5px] font-semibold text-gray-800 truncate task-title {{ $task->status === 'completed' ? 'line-through text-gray-400' : '' }}">
                                {{ $task->title }}
                            </p>
                        </div>

                        {{-- Priority Badge --}}
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md shrink-0
                            {{ $task->priority === 'high' ? 'bg-red-50 text-red-600' : ($task->priority === 'medium' ? 'bg-amber-50 text-amber-600' : 'bg-gray-100 text-gray-500') }}">
                            {{ ucfirst($task->priority) }}
                        </span>

                        {{-- Assignee Avatar --}}
                        @if($task->user)
                            <div class="w-7 h-7 rounded-full bg-[#eeeeff] text-[#4648d4] font-bold text-[10px] flex items-center justify-center uppercase shrink-0" title="{{ $task->user->name }}">
                                {{ substr($task->user->name, 0, 2) }}
                            </div>
                        @else
                            <div class="w-7 h-7 rounded-full bg-gray-100 text-gray-400 text-[10px] flex items-center justify-center shrink-0" title="Unassigned">
                                <span class="material-symbols-outlined text-[14px]">person</span>
                            </div>
                        @endif

                        {{-- Status Label (inline) --}}
                        <span class="task-status-label text-[10px] font-bold px-2 py-1 rounded-md shrink-0
                            {{ $task->status === 'completed' ? 'bg-green-50 text-green-600' : ($task->status === 'in_progress' ? 'bg-blue-50 text-blue-600' : 'bg-gray-100 text-gray-500') }}">
                            {{ $task->status === 'in_progress' ? 'In Progress' : ($task->status === 'completed' ? 'Done' : 'To Do') }}
                        </span>

                        {{-- Delete Button (hidden until hover) --}}
                        <button onclick="deleteTask({{ $project->id }}, {{ $task->id }}, this)"
                            class="opacity-0 group-hover:opacity-100 w-6 h-6 rounded flex items-center justify-center hover:bg-red-50 transition-all shrink-0"
                            title="Delete task">
                            <span class="material-symbols-outlined text-[14px] text-red-400">delete</span>
                        </button>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="py-6 text-center empty-state">
                    <span class="material-symbols-outlined text-3xl text-gray-200 block mb-1">check_box_outline_blank</span>
                    <p class="text-[12px] text-gray-400">No tasks yet. Add one below.</p>
                </div>
                @endif

                {{-- Add Task Inline Form --}}
                <div class="px-5 py-3 border-t border-gray-50 add-task-area">
                    <div class="flex items-center gap-2" id="add-task-trigger-{{ $sprint->id }}">
                        <button onclick="showAddTaskForm({{ $sprint->id }})"
                            class="flex items-center gap-2 text-[12.5px] text-gray-400 hover:text-[#4648d4] font-semibold transition-colors py-1">
                            <span class="material-symbols-outlined text-[16px]">add</span>
                            Add task
                        </button>
                    </div>
                    <div id="add-task-form-{{ $sprint->id }}" class="hidden">
                        <div class="flex items-center gap-2 mt-1.5">
                            <input type="text" id="task-title-{{ $sprint->id }}"
                                placeholder="Task title..."
                                onkeydown="if(event.key==='Enter') submitAddTask({{ $project->id }}, {{ $sprint->id }}); if(event.key==='Escape') hideAddTaskForm({{ $sprint->id }});"
                                class="flex-1 text-[13px] px-3 py-2 border border-[#4648d4]/40 rounded-xl outline-none focus:ring-2 focus:ring-[#4648d4]/20 focus:border-[#4648d4] bg-white placeholder-gray-400 transition-all">
                            <select id="task-priority-{{ $sprint->id }}" class="text-[12px] px-2 py-2 border border-gray-200 rounded-xl outline-none bg-white text-gray-600">
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="low">Low</option>
                            </select>
                            <select id="task-user-{{ $sprint->id }}" class="text-[12px] px-2 py-2 border border-gray-200 rounded-xl outline-none bg-white text-gray-600">
                                <option value="">Unassigned</option>
                                @foreach($project->users as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </select>
                            <button onclick="submitAddTask({{ $project->id }}, {{ $sprint->id }})"
                                class="px-3.5 py-2 bg-[#4648d4] text-white text-[12px] font-bold rounded-xl hover:bg-[#3536b0] transition-colors">
                                Add
                            </button>
                            <button onclick="hideAddTaskForm({{ $sprint->id }})"
                                class="px-2.5 py-2 bg-gray-100 text-gray-500 text-[12px] font-semibold rounded-xl hover:bg-gray-200 transition-colors">
                                ✕
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-14 text-center">
            <span class="material-symbols-outlined text-5xl text-gray-300 block mb-3">sprint</span>
            <h4 class="font-bold text-gray-600 text-[16px] mb-1">No Sprints Yet</h4>
            <p class="text-[13px] text-gray-400 mb-5">Create your first sprint to start organizing tasks.</p>
        </div>
        @endforelse

        {{-- Add Sprint Button --}}
        <button onclick="showAddSprintModal()"
            class="w-full py-3 border-2 border-dashed border-gray-200 rounded-2xl text-[13px] font-semibold text-gray-400 hover:border-[#4648d4] hover:text-[#4648d4] hover:bg-[#4648d4]/5 transition-all flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Add Sprint
        </button>
    </div>

    {{-- ═══ RIGHT PANEL ═══ --}}
    <div class="space-y-5">

        {{-- Team Members --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-800 text-[14px] flex items-center gap-2">
                    <span class="material-symbols-outlined text-gray-400 text-[18px]">group</span>
                    Team
                </h3>
                <a href="{{ route('dashboard.projects.edit', $project->id) }}"
                    class="text-[11px] text-[#4648d4] font-semibold hover:underline">Manage</a>
            </div>
            <div class="space-y-3">
                @forelse($project->users as $user)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-[#eeeeff] text-[#4648d4] font-bold text-[11px] flex items-center justify-center uppercase shrink-0">
                        {{ substr($user->name, 0, 2) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-semibold text-gray-800 truncate">{{ $user->name }}</p>
                        <p class="text-[10px] text-gray-400">{{ $user->email }}</p>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-green-400" title="Active"></span>
                </div>
                @empty
                <p class="text-[12px] text-gray-400 text-center py-3">No team members assigned.</p>
                @endforelse
            </div>
        </div>

        {{-- AI Chat Panel --}}
        <div class="bg-[#1c1c27] rounded-2xl text-white shadow-xl relative overflow-hidden flex flex-col" style="max-height:420px">
            <div class="absolute -right-10 -top-10 w-36 h-36 bg-[#4648d4]/25 rounded-full blur-[30px] pointer-events-none"></div>
            <div class="absolute -left-8 bottom-0 w-32 h-32 bg-[#7c6af7]/20 rounded-full blur-[30px] pointer-events-none"></div>

            {{-- Header --}}
            <div class="flex items-center justify-between px-4 py-3.5 border-b border-white/10 relative z-10 shrink-0">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-[#4648d4] flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-[15px]" style="font-variation-settings:'FILL' 1">auto_awesome</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-[13px] text-white leading-none">AI Assistant</h3>
                        <p class="text-[10px] text-[#a89cff] mt-0.5">{{ env('GEMINI_API_KEY') ? 'Powered by Gemini' : 'Smart Fallback Mode' }}</p>
                    </div>
                </div>
                @if(!env('GEMINI_API_KEY'))
                <span class="text-[9px] px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 font-bold border border-amber-500/30">No API Key</span>
                @else
                <span class="text-[9px] px-2 py-0.5 rounded-full bg-green-500/20 text-green-300 font-bold border border-green-500/30">Live AI</span>
                @endif
            </div>

            {{-- Chat Messages --}}
            <div id="ai-chat-messages" class="flex-1 overflow-y-auto px-4 py-3 space-y-3 relative z-10" style="min-height:150px">
                {{-- Initial AI message --}}
                <div class="flex items-start gap-2">
                    <div class="w-6 h-6 rounded-full bg-[#4648d4] flex items-center justify-center shrink-0 mt-0.5">
                        <span class="material-symbols-outlined text-white text-[12px]" style="font-variation-settings:'FILL' 1">auto_awesome</span>
                    </div>
                    <div class="bg-white/10 rounded-xl rounded-tl-sm px-3 py-2 max-w-[90%]">
                        <p class="text-[12px] text-gray-200 leading-relaxed">
                            مرحباً! أنا AI مساعدك لهذا المشروع 👋<br>
                            يمكنك سؤالي عن التقدم، السبرينتات، الأولويات، أو أي شيء متعلق بـ <strong class="text-white">{{ $project->title }}</strong>.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Quick Prompts --}}
            <div class="px-4 pb-2 relative z-10 shrink-0">
                <div class="flex flex-wrap gap-1.5">
                    @foreach(['What\'s the progress?' , 'Any overdue tasks?', 'Sprint status?', 'Team workload?'] as $q)
                    <button onclick="sendQuickPrompt(this)"
                        data-prompt="{{ $q }}"
                        class="text-[10px] px-2.5 py-1 rounded-full bg-white/8 border border-white/15 text-gray-300 hover:bg-white/15 hover:text-white transition-all">
                        {{ $q }}
                    </button>
                    @endforeach
                </div>
            </div>

            {{-- Input Area --}}
            <div class="px-4 pb-4 pt-2 relative z-10 shrink-0">
                <div class="flex items-center gap-2 bg-white/8 rounded-xl border border-white/15 px-3 py-2">
                    <input type="text" id="ai-chat-input"
                        placeholder="Ask anything about this project..."
                        onkeydown="if(event.key==='Enter') sendAIMessage()"
                        class="flex-1 bg-transparent text-[12px] text-white placeholder-gray-400 outline-none min-w-0">
                    <button onclick="sendAIMessage()" id="ai-send-btn"
                        class="w-7 h-7 bg-[#4648d4] rounded-lg flex items-center justify-center hover:bg-[#5557e8] transition-all shrink-0">
                        <span class="material-symbols-outlined text-white text-[15px]">send</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Sprint Progress Summary --}}
        @if($project->sprints->count() > 0)
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <h3 class="font-bold text-gray-800 text-[14px] mb-4">Sprint Progress</h3>
            <div class="space-y-3">
                @foreach($project->sprints as $sprint)
                @php
                    $sTotal = $sprint->tasks->count();
                    $sDone = $sprint->tasks->where('status', 'completed')->count();
                    $sPct = $sTotal > 0 ? round($sDone / $sTotal * 100) : 0;
                @endphp
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <p class="text-[12px] font-semibold text-gray-700 truncate">{{ $sprint->name }}</p>
                        <span class="text-[11px] font-bold text-gray-400">{{ $sPct }}%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 {{ $sprint->status === 'active' ? 'bg-[#4648d4]' : ($sprint->status === 'completed' ? 'bg-green-500' : 'bg-gray-300') }}"
                            style="width:{{ $sPct }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>

</div>
</div>
</main>

{{-- ═══════════════════════════════════════
     ADD SPRINT MODAL
═══════════════════════════════════════ --}}
<div id="add-sprint-modal" class="hidden fixed inset-0 z-[900] flex items-center justify-center">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="hideAddSprintModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <div class="bg-gradient-to-r from-[#4648d4] to-[#7c6af7] px-6 py-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-white/80 text-[22px]">sprint</span>
                    <h3 class="font-bold text-white text-[16px]">Add New Sprint</h3>
                </div>
                <button onclick="hideAddSprintModal()" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition-all">
                    <span class="material-symbols-outlined text-white text-[18px]">close</span>
                </button>
            </div>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-[12px] font-bold text-gray-600 mb-1.5 uppercase tracking-wide">Sprint Name *</label>
                <input type="text" id="sprint-name" placeholder="e.g. Sprint 1: Foundation & Setup"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-[13px] outline-none focus:ring-2 focus:ring-[#4648d4]/20 focus:border-[#4648d4] transition-all">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-bold text-gray-600 mb-1.5 uppercase tracking-wide">Start Date</label>
                    <input type="date" id="sprint-start" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-[13px] outline-none focus:ring-2 focus:ring-[#4648d4]/20 focus:border-[#4648d4] transition-all">
                </div>
                <div>
                    <label class="block text-[12px] font-bold text-gray-600 mb-1.5 uppercase tracking-wide">End Date</label>
                    <input type="date" id="sprint-end" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-[13px] outline-none focus:ring-2 focus:ring-[#4648d4]/20 focus:border-[#4648d4] transition-all">
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-bold text-gray-600 mb-1.5 uppercase tracking-wide">Status</label>
                <select id="sprint-status" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-[13px] outline-none focus:ring-2 focus:ring-[#4648d4]/20 focus:border-[#4648d4] transition-all bg-white">
                    <option value="planned">Planned</option>
                    <option value="active">Active</option>
                </select>
            </div>
        </div>
        <div class="px-6 pb-6 flex gap-3">
            <button onclick="hideAddSprintModal()" class="flex-1 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-[13px] font-semibold hover:bg-gray-50 transition-all">
                Cancel
            </button>
            <button onclick="submitAddSprint({{ $project->id }})"
                class="flex-1 py-2.5 bg-[#4648d4] text-white rounded-xl text-[13px] font-bold hover:bg-[#3536b0] transition-all flex items-center justify-center gap-2" id="sprint-submit-btn">
                <span class="material-symbols-outlined text-[16px]">add</span>
                Create Sprint
            </button>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════
     AI REVIEW MODAL
═══════════════════════════════════════ --}}
<div id="ai-review-modal" class="hidden fixed inset-0 z-[900] flex items-center justify-center">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeAIReviewModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden">
        <div class="bg-gradient-to-r from-[#1c1c27] to-[#2d2b3a] px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[#a89cff] text-[22px]" style="font-variation-settings:'FILL' 1">auto_awesome</span>
                <h3 class="font-bold text-white text-[16px]">AI Task Optimization Review</h3>
            </div>
            <button onclick="closeAIReviewModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-all">
                <span class="material-symbols-outlined text-white text-[18px]">close</span>
            </button>
        </div>
        <div class="p-6 space-y-3 max-h-[400px] overflow-y-auto">
            <h4 class="font-bold text-gray-800 text-[14px]">Recommendations for {{ $project->title }}</h4>

            @php $highTasks = $project->tasks->where('priority', 'high')->count(); @endphp

            <div class="bg-[#f0f0ff] rounded-xl p-4 border-l-4 border-[#4648d4]">
                <h5 class="text-[12.5px] font-bold text-[#4648d4] mb-1.5">🔥 Critical Task Spotlight</h5>
                <p class="text-[12.5px] text-gray-600 leading-relaxed">
                    Found <strong>{{ $highTasks }} High-Priority</strong> tasks.
                    {{ $highTasks > 0 ? 'Ensure they are assigned and scheduled first to prevent bottlenecks.' : 'No critical blockers detected.' }}
                </p>
            </div>
            <div class="bg-amber-50 rounded-xl p-4 border-l-4 border-amber-400">
                <h5 class="text-[12.5px] font-bold text-amber-700 mb-1.5">⌛ Timeline Health</h5>
                <p class="text-[12.5px] text-gray-600 leading-relaxed">
                    <strong>{{ $completedTasks }} / {{ $totalTasks }}</strong> tasks completed ({{ $progress }}% progress).
                    {{ $progress >= 70 ? 'Excellent velocity! You are well ahead of schedule.' : ($progress >= 40 ? 'Good pace. Keep momentum to hit your deadline.' : 'Early stage. Build habits and momentum now.') }}
                </p>
            </div>
            @if($overdueTasks > 0)
            <div class="bg-red-50 rounded-xl p-4 border-l-4 border-red-400">
                <h5 class="text-[12.5px] font-bold text-red-600 mb-1.5">🚨 Overdue Risk</h5>
                <p class="text-[12.5px] text-gray-600 leading-relaxed">
                    <strong>{{ $overdueTasks }} tasks</strong> are overdue. Review their due dates or assign additional team support.
                </p>
            </div>
            @endif
            @if($project->tasks->whereNull('user_id')->count() > 0)
            <div class="bg-gray-50 rounded-xl p-4 border-l-4 border-gray-300">
                <h5 class="text-[12.5px] font-bold text-gray-600 mb-1.5">👤 Unassigned Tasks</h5>
                <p class="text-[12.5px] text-gray-600 leading-relaxed">
                    <strong>{{ $project->tasks->whereNull('user_id')->count() }} tasks</strong> have no assignee. Assign them to team members to improve accountability.
                </p>
            </div>
            @endif
        </div>
        <div class="px-6 pb-5">
            <button onclick="closeAIReviewModal()" class="w-full py-3 bg-[#4648d4] text-white rounded-xl text-[13px] font-bold hover:bg-[#3536b0] transition-all">
                Acknowledge Suggestions
            </button>
        </div>
    </div>
</div>

{{-- ═══ TOAST NOTIFICATION ═══ --}}
<div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[9999] hidden">
    <div class="bg-gray-900 text-white px-5 py-3 rounded-2xl text-[13px] font-semibold shadow-2xl flex items-center gap-3">
        <span class="material-symbols-outlined text-green-400 text-[18px]" id="toast-icon">check_circle</span>
        <span id="toast-text">Done!</span>
    </div>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
const PROJECT_ID = {{ $project->id }};

// ═══ TOAST ═══
function showToast(msg, isError = false) {
    const t = document.getElementById('toast');
    document.getElementById('toast-text').textContent = msg;
    document.getElementById('toast-icon').textContent = isError ? 'error' : 'check_circle';
    document.getElementById('toast-icon').className = `material-symbols-outlined text-[18px] ${isError ? 'text-red-400' : 'text-green-400'}`;
    t.classList.remove('hidden');
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => t.classList.add('hidden'), 3000);
}

// ═══ PROJECT STATUS ═══
function toggleStatusDropdown() {
    document.getElementById('status-dropdown').classList.toggle('hidden');
}
document.addEventListener('click', (e) => {
    if (!document.getElementById('status-dropdown-wrapper').contains(e.target)) {
        document.getElementById('status-dropdown').classList.add('hidden');
    }
});
function updateProjectStatus(status) {
    fetch(`/dashboard/projects/${PROJECT_ID}/status`, {
        method: 'PATCH',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
        body: JSON.stringify({status})
    }).then(r=>r.json()).then(d => {
        if(d.success) {
            document.getElementById('status-dropdown').classList.add('hidden');
            document.getElementById('status-label').textContent = status.replace('_',' ').replace(/\b\w/g,c=>c.toUpperCase());
            showToast('Project status updated!');
        }
    }).catch(()=>showToast('Update failed.', true));
}

// ═══ SPRINT STATUS ═══
function updateSprintStatus(sprintId, status) {
    fetch(`/dashboard/projects/${PROJECT_ID}/sprints/${sprintId}/status`, {
        method: 'PATCH',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
        body: JSON.stringify({status})
    }).then(r=>r.json()).then(d => {
        if(d.success) showToast('Sprint status updated!');
    }).catch(()=>showToast('Update failed.',true));
}

// ═══ SPRINT COLLAPSE TOGGLE ═══
function toggleSprint(btn) {
    const card = btn.closest('.sprint-card');
    const body = card.querySelector('.sprint-body');
    const chevron = btn.querySelector('.sprint-chevron');
    if(body.style.display === 'none') {
        body.style.display = '';
        chevron.textContent = 'expand_more';
    } else {
        body.style.display = 'none';
        chevron.textContent = 'chevron_right';
    }
}

// ═══ TASK STATUS CYCLE ═══
const statusCycle = ['pending','in_progress','completed'];
const statusLabels = {pending:'To Do', in_progress:'In Progress', completed:'Done'};
const statusBtnClasses = {
    pending: 'border-gray-300 bg-white hover:border-[#4648d4]',
    in_progress: 'border-[#4648d4] bg-[#4648d4]/10',
    completed: 'bg-green-500 border-green-500'
};
const statusLabelClasses = {
    pending: 'bg-gray-100 text-gray-500',
    in_progress: 'bg-blue-50 text-blue-600',
    completed: 'bg-green-50 text-green-600'
};

function cycleTaskStatus(btn, projectId, taskId) {
    const current = btn.dataset.status;
    const nextIdx = (statusCycle.indexOf(current) + 1) % statusCycle.length;
    const next = statusCycle[nextIdx];

    fetch(`/dashboard/projects/${projectId}/tasks/${taskId}/status`, {
        method: 'PATCH',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
        body: JSON.stringify({status: next})
    }).then(r=>r.json()).then(d => {
        if(d.success) {
            btn.dataset.status = next;
            // Update button appearance
            btn.className = `task-status-btn w-5 h-5 rounded-full border-2 shrink-0 flex items-center justify-center transition-all cursor-pointer ${statusBtnClasses[next]}`;
            btn.innerHTML = next === 'completed'
                ? `<span class="material-symbols-outlined text-white text-[12px]" style="font-variation-settings:'FILL' 1">check</span>`
                : next === 'in_progress'
                ? `<span class="w-2 h-2 rounded-full bg-[#4648d4]"></span>`
                : '';

            // Update status label
            const row = btn.closest('.task-row');
            const label = row.querySelector('.task-status-label');
            const title = row.querySelector('.task-title');
            if(label) {
                label.textContent = statusLabels[next];
                label.className = `task-status-label text-[10px] font-bold px-2 py-1 rounded-md shrink-0 ${statusLabelClasses[next]}`;
            }
            if(title) {
                title.className = `text-[13.5px] font-semibold truncate task-title ${next === 'completed' ? 'line-through text-gray-400' : 'text-gray-800'}`;
            }

            // Refresh progress
            refreshProgress(projectId);
            showToast(statusLabels[next] === 'Done' ? '✅ Task completed!' : `Task moved to ${statusLabels[next]}`);
        }
    }).catch(()=>showToast('Failed to update.',true));
}

// ═══ ADD TASK FORM ═══
function showAddTaskForm(sprintId) {
    document.getElementById(`add-task-trigger-${sprintId}`).classList.add('hidden');
    document.getElementById(`add-task-form-${sprintId}`).classList.remove('hidden');
    document.getElementById(`task-title-${sprintId}`).focus();
}
function hideAddTaskForm(sprintId) {
    document.getElementById(`add-task-form-${sprintId}`).classList.add('hidden');
    document.getElementById(`add-task-trigger-${sprintId}`).classList.remove('hidden');
    document.getElementById(`task-title-${sprintId}`).value = '';
}

function submitAddTask(projectId, sprintId) {
    const titleEl = document.getElementById(`task-title-${sprintId}`);
    const priority = document.getElementById(`task-priority-${sprintId}`).value;
    const userId = document.getElementById(`task-user-${sprintId}`).value;
    const title = titleEl.value.trim();

    if(!title) { titleEl.focus(); titleEl.classList.add('ring-2','ring-red-300'); return; }
    titleEl.classList.remove('ring-2','ring-red-300');

    fetch(`/dashboard/projects/${projectId}/sprints/${sprintId}/tasks`, {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
        body: JSON.stringify({title, priority, user_id: userId || null})
    }).then(r=>r.json()).then(d => {
        if(d.success) {
            const task = d.task;
            // Find the sprint card's tasks container
            const sprintCard = document.querySelector(`[data-sprint-id="${sprintId}"]`);
            const body = sprintCard.querySelector('.sprint-body');
            const addArea = body.querySelector('.add-task-area');
            
            // Remove empty state if present
            const emptyState = body.querySelector('.empty-state');
            if(emptyState) emptyState.closest('div').remove();
            
            // Find or create divider container
            let tasksDiv = body.querySelector('.divide-y');
            if(!tasksDiv) {
                tasksDiv = document.createElement('div');
                tasksDiv.className = 'divide-y divide-gray-50';
                body.insertBefore(tasksDiv, addArea);
            }

            const row = document.createElement('div');
            row.className = 'task-row flex items-center gap-3 px-5 py-3 hover:bg-[#fafaff] transition-colors group';
            row.dataset.taskId = task.id;
            const assigneeHTML = task.user
                ? `<div class="w-7 h-7 rounded-full bg-[#eeeeff] text-[#4648d4] font-bold text-[10px] flex items-center justify-center uppercase shrink-0" title="${task.user.name}">${task.user.name.substring(0,2)}</div>`
                : `<div class="w-7 h-7 rounded-full bg-gray-100 text-gray-400 text-[10px] flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[14px]">person</span></div>`;
            const priorityClass = task.priority === 'high' ? 'bg-red-50 text-red-600' : task.priority === 'medium' ? 'bg-amber-50 text-amber-600' : 'bg-gray-100 text-gray-500';
            row.innerHTML = `
                <button onclick="cycleTaskStatus(this, ${projectId}, ${task.id})"
                    class="task-status-btn w-5 h-5 rounded-full border-2 shrink-0 flex items-center justify-center transition-all cursor-pointer border-gray-300 bg-white hover:border-[#4648d4]"
                    data-status="pending" title="Click to change status"></button>
                <div class="flex-1 min-w-0">
                    <p class="text-[13.5px] font-semibold text-gray-800 truncate task-title">${escapeHtml(task.title)}</p>
                </div>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-md shrink-0 ${priorityClass}">${capitalize(task.priority)}</span>
                ${assigneeHTML}
                <span class="task-status-label text-[10px] font-bold px-2 py-1 rounded-md shrink-0 bg-gray-100 text-gray-500">To Do</span>
                <button onclick="deleteTask(${projectId}, ${task.id}, this)"
                    class="opacity-0 group-hover:opacity-100 w-6 h-6 rounded flex items-center justify-center hover:bg-red-50 transition-all shrink-0"
                    title="Delete task">
                    <span class="material-symbols-outlined text-[14px] text-red-400">delete</span>
                </button>`;
            tasksDiv.appendChild(row);
            hideAddTaskForm(sprintId);
            refreshProgress(projectId);
            showToast('Task added!');
        }
    }).catch(()=>showToast('Failed to add task.',true));
}

// ═══ DELETE TASK ═══
function deleteTask(projectId, taskId, btn) {
    if(!confirm('Delete this task?')) return;
    fetch(`/dashboard/projects/${projectId}/tasks/${taskId}`, {
        method: 'DELETE',
        headers: {'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    }).then(r=>r.json()).then(d => {
        if(d.success) {
            btn.closest('.task-row').remove();
            refreshProgress(projectId);
            showToast('Task deleted.');
        }
    }).catch(()=>showToast('Failed.',true));
}

// ═══ REFRESH PROGRESS (lightweight DOM count) ═══
function refreshProgress(projectId) {
    const allRows = document.querySelectorAll('.task-row');
    const total = allRows.length;
    const done = [...allRows].filter(r => r.querySelector('.task-status-btn')?.dataset.status === 'completed').length;
    const pct = total > 0 ? Math.round(done/total*100) : 0;
    const bar = document.getElementById('progress-bar');
    const pctEl = document.getElementById('progress-pct');
    if(bar) bar.style.width = pct + '%';
    if(pctEl) pctEl.textContent = pct + '%';
}

// ═══ ADD SPRINT MODAL ═══
function showAddSprintModal() {
    document.getElementById('add-sprint-modal').classList.remove('hidden');
    setTimeout(()=>document.getElementById('sprint-name').focus(), 100);
}
function hideAddSprintModal() {
    document.getElementById('add-sprint-modal').classList.add('hidden');
    document.getElementById('sprint-name').value = '';
    document.getElementById('sprint-start').value = '';
    document.getElementById('sprint-end').value = '';
}
function submitAddSprint(projectId) {
    const name = document.getElementById('sprint-name').value.trim();
    const status = document.getElementById('sprint-status').value;
    const start_date = document.getElementById('sprint-start').value;
    const end_date = document.getElementById('sprint-end').value;
    if(!name) { document.getElementById('sprint-name').focus(); return; }

    const btn = document.getElementById('sprint-submit-btn');
    btn.disabled = true; btn.textContent = 'Creating...';

    fetch(`/dashboard/projects/${projectId}/sprints`, {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
        body: JSON.stringify({name, status, start_date: start_date||null, end_date: end_date||null})
    }).then(r=>r.json()).then(d => {
        if(d.success) {
            hideAddSprintModal();
            showToast('Sprint created! Refreshing...');
            setTimeout(()=>window.location.reload(), 1000);
        }
    }).catch(()=>showToast('Failed.',true))
    .finally(()=>{ btn.disabled=false; btn.innerHTML='<span class="material-symbols-outlined text-[16px]">add</span> Create Sprint'; });
}

// ═══ AI MODAL ═══
function showAIReviewModal() {
    document.getElementById('ai-review-modal').classList.remove('hidden');
}
function closeAIReviewModal() {
    document.getElementById('ai-review-modal').classList.add('hidden');
}

// ═══ UTILS ═══
function escapeHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function capitalize(s) { return s ? s.charAt(0).toUpperCase()+s.slice(1) : ''; }

// ═══ AI CHAT ═══
function appendMessage(role, text, isLoading = false) {
    const container = document.getElementById('ai-chat-messages');
    const div = document.createElement('div');
    div.className = 'flex items-start gap-2' + (role === 'user' ? ' flex-row-reverse' : '');
    if(isLoading) div.id = 'ai-typing-indicator';

    const avatar = document.createElement('div');
    avatar.className = role === 'user'
        ? 'w-6 h-6 rounded-full bg-white/20 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold text-white'
        : 'w-6 h-6 rounded-full bg-[#4648d4] flex items-center justify-center shrink-0 mt-0.5';
    avatar.innerHTML = role === 'user'
        ? 'You'
        : '<span class="material-symbols-outlined text-white text-[12px]" style="font-variation-settings:\'FILL\' 1">auto_awesome</span>';

    const bubble = document.createElement('div');
    bubble.className = role === 'user'
        ? 'bg-[#4648d4] rounded-xl rounded-tr-sm px-3 py-2 max-w-[85%]'
        : 'bg-white/10 rounded-xl rounded-tl-sm px-3 py-2 max-w-[90%]';

    if(isLoading) {
        bubble.innerHTML = '<div class="flex gap-1 items-center py-1"><span class="w-1.5 h-1.5 rounded-full bg-gray-400 animate-bounce" style="animation-delay:0ms"></span><span class="w-1.5 h-1.5 rounded-full bg-gray-400 animate-bounce" style="animation-delay:150ms"></span><span class="w-1.5 h-1.5 rounded-full bg-gray-400 animate-bounce" style="animation-delay:300ms"></span></div>';
    } else {
        // Simple markdown: **bold**
        const formatted = text.replace(/\*\*(.+?)\*\*/g, '<strong class="text-white">$1</strong>').replace(/\n/g,'<br>').replace(/`(.+?)`/g, '<code class="bg-white/10 px-1 rounded text-[11px]">$1</code>');
        const p = document.createElement('p');
        p.className = 'text-[12px] leading-relaxed ' + (role === 'user' ? 'text-white' : 'text-gray-200');
        p.innerHTML = formatted;
        bubble.appendChild(p);
    }

    div.appendChild(avatar);
    div.appendChild(bubble);
    container.appendChild(div);
    container.scrollTop = container.scrollHeight;
    return div;
}

function sendQuickPrompt(btn) {
    document.getElementById('ai-chat-input').value = btn.dataset.prompt;
    sendAIMessage();
}

function sendAIMessage() {
    const input = document.getElementById('ai-chat-input');
    const msg = input.value.trim();
    if(!msg) return;

    input.value = '';
    appendMessage('user', msg);

    // Remove old typing indicator if any
    const old = document.getElementById('ai-typing-indicator');
    if(old) old.remove();

    const typingEl = appendMessage('ai', '', true);
    const sendBtn = document.getElementById('ai-send-btn');
    sendBtn.disabled = true;

    fetch(`/dashboard/projects/${PROJECT_ID}/analyze`, {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
        body: JSON.stringify({message: msg})
    }).then(r => {
        if(!r.ok) throw new Error('Request failed');
        return r.json();
    }).then(d => {
        typingEl.remove();
        if(d.success && d.reply) {
            appendMessage('ai', d.reply);
        } else {
            appendMessage('ai', 'Sorry, something went wrong. Please try again.');
        }
    }).catch(() => {
        typingEl.remove();
        appendMessage('ai', '❌ Connection error. Make sure the server is running.');
    }).finally(() => {
        sendBtn.disabled = false;
        input.focus();
    });
}
</script>
@endsection
