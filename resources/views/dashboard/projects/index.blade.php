@extends('layouts.dashboard')
@section('title', 'Projects')

@section('topnav')
<header class="fixed top-0 right-0 left-[260px] h-16 bg-white/80 backdrop-blur-md border-b border-gray-100 flex justify-between items-center px-8 z-40 shadow-sm">
    <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
            <span class="material-symbols-outlined text-[20px]">folder_open</span>
        </div>
        <div>
            <h2 class="font-bold text-gray-800 text-[15px] leading-none">Projects</h2>
            <p class="text-gray-400 text-[11px] mt-0.5">{{ $projects->count() }} project{{ $projects->count() != 1 ? 's' : '' }}</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('dashboard.projects.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-[13px] font-bold hover:bg-indigo-700 transition-all active:scale-95 flex items-center gap-1.5 shadow-sm">
            <span class="material-symbols-outlined text-[18px]">add</span>
            New Project
        </a>
        <div class="ml-1">
            <x-notification-bell />
        </div>
    </div>
</header>
@endsection

@section('content')
<main class="flex-1 ml-[260px] pt-16 h-screen overflow-y-auto bg-[#fafafa]">
    <div class="p-8 max-w-7xl mx-auto">

        @if(session('success'))
            <div id="flash-success" class="fixed top-20 right-6 z-50 flex items-center gap-3 bg-white border-l-4 border-green-500 shadow-lg rounded-xl px-5 py-4 transition-all">
                <span class="material-symbols-outlined text-green-500">check_circle</span>
                <p class="text-gray-700 text-[13px] font-medium">{{ session('success') }}</p>
                <button onclick="document.getElementById('flash-success').remove()" class="ml-2 text-gray-400 hover:text-gray-600">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
            <script>setTimeout(()=>document.getElementById('flash-success')?.remove(), 4000)</script>
        @endif

        @if($projects->count() > 0)
            {{-- Stats Row --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm text-center">
                    <p class="text-2xl font-black text-gray-800">{{ $projects->count() }}</p>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wide mt-0.5">Total</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm text-center">
                    <p class="text-2xl font-black text-green-600">{{ $projects->where('status', 'active')->count() }}</p>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wide mt-0.5">Active</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm text-center">
                    <p class="text-2xl font-black text-amber-500">{{ $projects->where('status', 'planning')->count() }}</p>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wide mt-0.5">Planning</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm text-center">
                    <p class="text-2xl font-black text-blue-600">{{ $projects->where('status', 'completed')->count() }}</p>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wide mt-0.5">Completed</p>
                </div>
            </div>

            {{-- Projects Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($projects as $project)
                    @php
                        $statusColors = [
                            'active'    => ['bg' => 'bg-green-50',  'text' => 'text-green-700',  'dot' => 'bg-green-500',  'border' => 'border-green-500'],
                            'planning'  => ['bg' => 'bg-amber-50',  'text' => 'text-amber-700',  'dot' => 'bg-amber-400',  'border' => 'border-amber-400'],
                            'on_hold'   => ['bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'dot' => 'bg-orange-400', 'border' => 'border-orange-400'],
                            'completed' => ['bg' => 'bg-blue-50',   'text' => 'text-blue-700',   'dot' => 'bg-blue-500',   'border' => 'border-blue-500'],
                            'cancelled' => ['bg' => 'bg-red-50',    'text' => 'text-red-700',    'dot' => 'bg-red-400',    'border' => 'border-red-400'],
                        ];
                        $sc = $statusColors[$project->status] ?? $statusColors['planning'];

                        // Calculate real progress
                        $projectTasksTotal = $project->tasks()->count();
                        $projectTasksDone  = $project->tasks()->where('status', 'completed')->count();
                        $progress = $projectTasksTotal > 0 ? round(($projectTasksDone / $projectTasksTotal) * 100) : 0;
                    @endphp

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all group relative overflow-hidden flex flex-col">
                        {{-- Color Strip --}}
                        <div class="h-1.5 w-full {{ $sc['border'] }} bg-current rounded-t-2xl"></div>

                        <div class="p-5 flex flex-col flex-1">
                            {{-- Header row --}}
                            <div class="flex items-start justify-between mb-3">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide {{ $sc['bg'] }} {{ $sc['text'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sc['dot'] }}"></span>
                                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                </span>

                                {{-- Actions dropdown --}}
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" @click.away="open = false"
                                        class="w-7 h-7 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-400 transition-colors">
                                        <span class="material-symbols-outlined text-[18px]">more_horiz</span>
                                    </button>
                                    <div x-show="open" x-cloak x-transition
                                        class="absolute right-0 mt-1 w-36 bg-white rounded-xl shadow-lg border border-gray-100 z-50 overflow-hidden py-1">
                                        <a href="{{ route('dashboard.projects.show', $project->id) }}"
                                            class="flex items-center gap-2 px-3.5 py-2 text-[12.5px] text-gray-700 hover:bg-gray-50">
                                            <span class="material-symbols-outlined text-[15px]">visibility</span> View
                                        </a>
                                        <a href="{{ route('dashboard.projects.edit', $project->id) }}"
                                            class="flex items-center gap-2 px-3.5 py-2 text-[12.5px] text-gray-700 hover:bg-gray-50">
                                            <span class="material-symbols-outlined text-[15px]">edit</span> Edit
                                        </a>
                                        <form action="{{ route('dashboard.projects.destroy', $project->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this project?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="w-full flex items-center gap-2 px-3.5 py-2 text-[12.5px] text-red-600 hover:bg-red-50">
                                                <span class="material-symbols-outlined text-[15px]">delete</span> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Title & Description --}}
                            <h3 class="font-bold text-gray-800 text-[16px] mb-1.5 leading-snug group-hover:text-indigo-600 transition-colors">
                                {{ $project->title }}
                            </h3>
                            <p class="text-gray-400 text-[12.5px] leading-relaxed line-clamp-2 mb-4 flex-1">
                                {{ $project->description ?: 'No description provided.' }}
                            </p>

                            {{-- Progress --}}
                            <div class="mb-4">
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="text-[11px] font-bold text-gray-500">Progress</span>
                                    <span class="text-[11px] font-black {{ $progress === 100 ? 'text-green-600' : 'text-indigo-600' }}">{{ $progress }}%</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-700 {{ $progress === 100 ? 'bg-green-500' : 'bg-indigo-500' }}"
                                        style="width: {{ $progress }}%"></div>
                                </div>
                                <p class="text-[10.5px] text-gray-400 mt-1">{{ $projectTasksDone }}/{{ $projectTasksTotal }} tasks done</p>
                            </div>

                            {{-- Footer: Dates & Link --}}
                            <div class="flex items-center justify-between mt-auto pt-3 border-t border-gray-50">
                                <div class="text-[11px] text-gray-400 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[13px]">event</span>
                                    @if($project->end_date)
                                        Due {{ \Carbon\Carbon::parse($project->end_date)->format('M d, Y') }}
                                    @else
                                        No deadline
                                    @endif
                                </div>
                                <a href="{{ route('dashboard.projects.show', $project->id) }}"
                                    class="inline-flex items-center gap-1 text-[12px] font-bold text-indigo-600 hover:text-indigo-800 transition-colors">
                                    Open <span class="material-symbols-outlined text-[15px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Add New Card --}}
                <a href="{{ route('dashboard.projects.create') }}"
                    class="border-2 border-dashed border-gray-200 rounded-2xl p-5 flex flex-col items-center justify-center text-center hover:border-indigo-300 hover:bg-indigo-50/30 transition-all group min-h-[220px]">
                    <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mb-3 group-hover:bg-indigo-100 group-hover:text-indigo-600 transition-all text-gray-400">
                        <span class="material-symbols-outlined text-[26px]">add</span>
                    </div>
                    <h4 class="font-bold text-gray-500 group-hover:text-indigo-600 text-[13.5px] transition-colors">Add New Project</h4>
                    <p class="text-gray-400 text-[11.5px] mt-1">Start a new workflow</p>
                </a>
            </div>

        @else
            {{-- Empty State --}}
            <div class="flex flex-col items-center justify-center min-h-[70vh] text-center">
                <div class="w-24 h-24 bg-indigo-50 rounded-3xl flex items-center justify-center text-indigo-500 mb-6 shadow-inner">
                    <span class="material-symbols-outlined text-[52px]" style="font-variation-settings: 'FILL' 1">account_tree</span>
                </div>
                <h2 class="text-[24px] font-black text-gray-800 mb-2">No Projects Yet</h2>
                <p class="text-gray-500 text-[14px] max-w-md leading-relaxed mb-8">
                    Create your first project and let TaskForge AI organize your work — sprints, tasks and timelines all in one place.
                </p>
                <a href="{{ route('dashboard.projects.create') }}"
                    class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold text-[14px] hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 active:scale-95">
                    <span class="material-symbols-outlined">add</span>
                    Create Your First Project
                </a>
            </div>
        @endif

    </div>
</main>

{{-- AI Project Generator FAB --}}
<div class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-4">
    <div id="ai-project-chat" class="hidden w-[360px] bg-white rounded-2xl shadow-2xl border border-indigo-100 overflow-hidden flex-col">
        <div class="bg-indigo-600 px-4 py-4 flex items-center gap-3 text-white">
            <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1">smart_toy</span>
            </div>
            <div>
                <p class="text-[13px] font-bold">TaskForge AI Generator</p>
                <p class="text-[10px] opacity-80">Auto-build your project structure</p>
            </div>
            <button onclick="toggleAIProjectChat()" class="ml-auto text-white/80 hover:text-white">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <div class="p-4 bg-gray-50">
            <div class="bg-white rounded-xl border border-gray-100 p-3 text-[12px] text-gray-600 leading-relaxed">
                💡 Enter a project idea and AI will create sprints and tasks automatically.
            </div>
        </div>
        <div id="ai-loading" class="hidden p-6 flex-col items-center gap-3 bg-white border-t border-gray-100">
            <div class="w-9 h-9 border-4 border-gray-200 border-t-indigo-600 rounded-full animate-spin"></div>
            <p class="text-[12px] text-gray-500 font-semibold">Generating project structure...</p>
        </div>
        <form id="ai-generator-form" action="{{ route('dashboard.projects.generate-ai') }}" method="POST">
            @csrf
            <div id="ai-input-area" class="p-4 bg-white border-t border-gray-100 flex gap-2">
                <input type="text" name="prompt" required placeholder="e.g. Fintech mobile app redesign"
                    class="flex-1 bg-gray-100 rounded-full px-4 py-2.5 text-[12.5px] outline-none focus:ring-2 focus:ring-indigo-300 border-none" />
                <button type="submit"
                    class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center hover:bg-indigo-700 transition-colors flex-shrink-0">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </div>
        </form>
    </div>

    <button onclick="toggleAIProjectChat()"
        class="w-14 h-14 bg-indigo-600 rounded-full shadow-lg shadow-indigo-300 flex items-center justify-center text-white hover:bg-indigo-700 transition-all hover:scale-105 active:scale-95 relative">
        <span class="material-symbols-outlined text-[28px]" style="font-variation-settings:'FILL' 1">smart_toy</span>
        <span class="absolute -top-1 -left-1 bg-red-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded-full border-2 border-white">AI</span>
    </button>
</div>

<script>
function toggleAIProjectChat() {
    const chat = document.getElementById('ai-project-chat');
    chat.classList.toggle('hidden');
    chat.style.display = chat.classList.contains('hidden') ? 'none' : 'flex';
}
document.getElementById('ai-generator-form').addEventListener('submit', function() {
    document.getElementById('ai-input-area').style.display = 'none';
    document.getElementById('ai-loading').style.flexDirection = 'column';
    document.getElementById('ai-loading').style.display = 'flex';
});
</script>
@endsection
