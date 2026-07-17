@extends('layouts.dashboard')
@section('title', 'Dashboard Overview')

@section('topnav')
    <header class="fixed top-0 right-0 left-[260px] h-16 bg-white/80 backdrop-blur-md border-b border-gray-100 flex justify-between items-center px-8 z-40 transition-all">
        <div class="flex items-center gap-4">
            <h1 class="font-bold text-gray-800 text-[16px]">{{ $greeting }}, {{ auth()->user()->name ?? 'User' }} 👋</h1>
        </div>
        <div class="flex items-center gap-3">
            <button class="relative p-2 text-gray-400 hover:text-indigo-600 transition-colors rounded-full hover:bg-indigo-50">
                <span class="material-symbols-outlined text-[22px]">search</span>
            </button>
            <div class="h-5 w-px bg-gray-200 mx-1"></div>
            <x-notification-bell />
            <a href="{{ route('dashboard.profile.index') }}" class="w-8 h-8 rounded-full overflow-hidden ml-2 border-2 border-transparent hover:border-indigo-100 transition-all">
                @if(auth()->user() && auth()->user()->avatar)
                    <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="Profile" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-[13px]">
                        {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                    </div>
                @endif
            </a>
        </div>
    </header>
@endsection

@section('content')
<main class="flex-1 ml-[260px] pt-16 h-screen overflow-y-auto bg-[#fafafa]">
    <div class="p-8 max-w-7xl mx-auto space-y-8">
        
        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            {{-- Projects Card --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full blur-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[12px] font-bold text-gray-400 uppercase tracking-wider mb-1">Projects</p>
                        <h3 class="text-3xl font-black text-gray-800">{{ $totalProjects }}</h3>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                        <span class="material-symbols-outlined">folder_open</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-[12px]">
                    <span class="px-2 py-0.5 rounded-md bg-green-50 text-green-600 font-bold">{{ $activeProjects }} Active</span>
                    <span class="text-gray-400">{{ $completedProjects }} Completed</span>
                </div>
            </div>

            {{-- Tasks Card --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full blur-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[12px] font-bold text-gray-400 uppercase tracking-wider mb-1">Total Tasks</p>
                        <h3 class="text-3xl font-black text-gray-800">{{ $totalTasks }}</h3>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                        <span class="material-symbols-outlined">task_alt</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-[12px]">
                    <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-600 font-bold">{{ $pendingTasks }} Pending</span>
                    <span class="text-gray-400">{{ $completedTasks }} Done</span>
                </div>
            </div>

            {{-- Deadlines Card --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-50 rounded-full blur-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[12px] font-bold text-gray-400 uppercase tracking-wider mb-1">Upcoming</p>
                        <h3 class="text-3xl font-black text-gray-800">{{ $upcomingTasks->count() }}</h3>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-red-500">
                        <span class="material-symbols-outlined">event_upcoming</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-[12px]">
                    <span class="text-gray-400">Tasks due very soon</span>
                </div>
            </div>

            {{-- Notes Card --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-50 rounded-full blur-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-[12px] font-bold text-gray-400 uppercase tracking-wider mb-1">Ideas & Notes</p>
                        <h3 class="text-3xl font-black text-gray-800">{{ $totalNotes }}</h3>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600">
                        <span class="material-symbols-outlined">lightbulb</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-[12px]">
                    <a href="{{ route('dashboard.notes.index') }}" class="text-purple-600 font-bold hover:underline">Open AI Hub &rarr;</a>
                </div>
            </div>
        </div>

        {{-- Productivity Chart --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-gray-800 text-[15px] flex items-center gap-2">
                    <span class="material-symbols-outlined text-indigo-500 text-[20px]">trending_up</span>
                    Productivity Trend (Last 7 Days)
                </h2>
            </div>
            <div class="w-full h-64 relative">
                <canvas id="productivityChart"></canvas>
            </div>
        </div>

        {{-- Main Layout Split --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Left Col: Upcoming Tasks --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <h2 class="font-bold text-gray-800 text-[15px] flex items-center gap-2">
                            <span class="material-symbols-outlined text-indigo-500 text-[20px]">calendar_today</span>
                            Priority Tasks
                        </h2>
                        <a href="{{ route('dashboard.tasks.index') }}" class="text-[12px] font-bold text-indigo-600 hover:text-indigo-800">View All Tasks</a>
                    </div>
                    
                    <div class="divide-y divide-gray-50">
                        @forelse($upcomingTasks as $task)
                            <div class="p-5 flex items-center justify-between hover:bg-gray-50/50 transition-colors group">
                                <div class="flex items-start gap-4 flex-1 min-w-0">
                                    <div class="mt-0.5 flex-shrink-0">
                                        <div class="w-5 h-5 rounded border-2 border-gray-300 flex items-center justify-center group-hover:border-indigo-500 transition-colors cursor-pointer">
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-[14px] font-bold text-gray-800 leading-tight mb-1 truncate">{{ $task->title }}</h4>
                                        <div class="flex flex-wrap items-center gap-3 text-[11px] font-medium text-gray-400">
                                            {{-- Project name (from sprint or direct project) --}}
                                            @if($task->sprint && $task->sprint->project)
                                                <span class="flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-[14px]">folder</span>
                                                    {{ $task->sprint->project->title }}
                                                </span>
                                            @elseif($task->project)
                                                <span class="flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-[14px]">folder</span>
                                                    {{ $task->project->title }}
                                                </span>
                                            @endif
                                            {{-- Due date --}}
                                            @if($task->due_date)
                                                <span class="flex items-center gap-1 {{ \Carbon\Carbon::parse($task->due_date)->isPast() ? 'text-red-500 font-bold' : 'text-amber-500' }}">
                                                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                                                    {{ \Carbon\Carbon::parse($task->due_date)->diffForHumans() }}
                                                </span>
                                            @else
                                                <span class="text-gray-300">No due date</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="flex flex-col items-end gap-1.5 ml-4 flex-shrink-0">
                                    {{-- Priority badge --}}
                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold tracking-wide uppercase
                                        {{ $task->priority === 'high' ? 'bg-red-50 text-red-600' : ($task->priority === 'medium' ? 'bg-amber-50 text-amber-600' : 'bg-green-50 text-green-600') }}">
                                        {{ $task->priority ?? 'low' }}
                                    </span>
                                    {{-- Status badge --}}
                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-semibold
                                        {{ $task->status === 'in_progress' ? 'bg-blue-50 text-blue-600' : 'bg-gray-100 text-gray-500' }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 flex flex-col items-center justify-center text-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-3">
                                    <span class="material-symbols-outlined text-[32px]">done_all</span>
                                </div>
                                <h3 class="text-[15px] font-bold text-gray-800">All caught up!</h3>
                                <p class="text-[13px] text-gray-500 mt-1">You have no pending tasks right now.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Right Col: Active Projects --}}
            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex justify-between items-center mb-5">
                        <h2 class="font-bold text-gray-800 text-[15px] flex items-center gap-2">
                            <span class="material-symbols-outlined text-blue-500 text-[20px]">rocket_launch</span>
                            Active Projects
                        </h2>
                        <a href="{{ route('dashboard.projects.index') }}" class="w-7 h-7 rounded-lg bg-gray-50 flex items-center justify-center hover:bg-gray-100 transition-colors text-gray-600">
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse($recentProjects as $project)
                            <a href="{{ route('dashboard.projects.show', $project->id) }}" class="block p-4 rounded-xl border border-gray-100 hover:border-blue-200 hover:shadow-[0_4px_12px_rgba(59,130,246,0.05)] transition-all group">
                                <div class="flex justify-between items-start mb-3">
                                    <h4 class="font-bold text-gray-800 text-[13.5px] group-hover:text-blue-600 transition-colors leading-tight">{{ $project->title }}</h4>
                                    <span class="text-[10px] font-black {{ $project->progress == 100 ? 'text-green-500' : 'text-blue-500' }}">{{ $project->progress }}%</span>
                                </div>
                                
                                <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden mb-2">
                                    <div class="{{ $project->progress == 100 ? 'bg-green-500' : 'bg-blue-500' }} h-full rounded-full transition-all duration-1000" style="width: {{ $project->progress }}%"></div>
                                </div>
                                
                                <div class="flex justify-between text-[11px] text-gray-400 font-medium">
                                    <span>{{ $project->tasks_count }} Tasks</span>
                                    <span>{{ $project->end_date ? Carbon\Carbon::parse($project->end_date)->format('M d') : 'No deadline' }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="p-6 text-center border-2 border-dashed border-gray-100 rounded-xl">
                                <p class="text-[12.5px] text-gray-500 font-medium">No active projects.</p>
                                <a href="{{ route('dashboard.projects.create') }}" class="text-[12px] font-bold text-blue-600 hover:underline mt-1 inline-block">Create one</a>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl p-6 text-white shadow-lg shadow-indigo-200 relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl"></div>
                    <h3 class="font-bold text-[16px] mb-1">Have a new idea?</h3>
                    <p class="text-[12px] text-indigo-100 mb-4 opacity-90">Let AI analyze it and generate actionable tasks instantly.</p>
                    <a href="{{ route('dashboard.notes.index') }}" class="block w-full py-2.5 bg-white text-indigo-600 rounded-xl text-center text-[12.5px] font-bold hover:shadow-lg transition-all active:scale-95">
                        Open Smart Notes
                    </a>
                </div>
            </div>

        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('productivityChart').getContext('2d');
        
        // Gradient for the line chart fill
        let gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.2)'); // Indigo-600
        gradient.addColorStop(1, 'rgba(79, 70, 229, 0)');
        
        const data = {
            labels: {!! json_encode($chartDates) !!},
            datasets: [{
                label: 'Tasks Completed',
                data: {!! json_encode($chartData) !!},
                borderColor: '#4f46e5', // Indigo 600
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#4f46e5',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4 // Smooth curves
            }]
        };

        const config = {
            type: 'line',
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        padding: 10,
                        titleFont: { size: 13, family: 'Inter' },
                        bodyFont: { size: 14, weight: 'bold', family: 'Inter' },
                        displayColors: false,
                        cornerRadius: 8,
                    }
                },
                scales: {
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { font: { family: 'Inter', size: 12 }, color: '#9ca3af' }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f3f4f6', drawBorder: false },
                        ticks: {
                            font: { family: 'Inter', size: 12 },
                            color: '#9ca3af',
                            stepSize: 1
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        };

        new Chart(ctx, config);
    });
</script>
@endsection
