@extends('layouts.dashboard')
@section('title', 'Tasks')

{{-- ====== TOP NAV for Tasks List ====== --}}
@section('topnav')
    <header class="fixed top-0 right-0 left-[260px] h-16 bg-surface border-b border-outline-variant/20 flex justify-between items-center px-8 z-40 shadow-sm">
        <div>
            <h2 class="font-headline-md text-headline-md text-on-surface font-bold leading-tight">Tasks</h2>
            <p class="text-on-surface-variant font-body-sm text-body-sm">{{ $totalTasks }} total · {{ $completedTasks }} completed</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative group">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-outline text-[20px]">search</span>
                <input class="pl-10 pr-4 py-1.5 bg-surface-container-low border border-outline-variant rounded-full text-body-sm focus:ring-2 focus:ring-primary focus:border-transparent outline-none w-56 transition-all focus:w-72" placeholder="Search tasks..." type="text" />
            </div>
            <a href="{{ route('dashboard.tasks.create') }}"
                class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md hover:opacity-90 transition-all active:scale-95 flex items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Create Task
            </a>
            <div class="ml-1">
                <x-notification-bell />
            </div>
        </div>
    </header>
@endsection

@section('content')
    <main x-data="{ view: 'table' }" class="flex-1 ml-[260px] pt-16 h-screen overflow-y-auto bg-surface">
        <!-- Page title row -->
        <div class="px-8 pt-6 pb-2">
            <h2 class="font-headline-lg text-headline-lg text-on-surface sr-only">Tasks</h2>
        </div>
        <!-- Control Bar (Filters & Search) -->
        <section class="px-8 mb-6">
            <div class="bg-white p-6 rounded-xl border border-outline-variant/30 flex flex-col gap-4">
                <!-- Search & Layout Toggles -->
                <div class="flex flex-wrap items-center gap-4">
                    <div class="relative flex-1 min-w-[300px]">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                        <input
                            class="w-full bg-surface-container-low border-none rounded-lg pl-10 pr-4 py-2.5 text-on-surface placeholder:text-on-surface-variant/60 focus:ring-2 focus:ring-primary/20 transition-all font-body-base text-body-base"
                            placeholder="Search tasks..." type="text" />
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="relative">
                            <button
                                class="flex items-center gap-2 px-4 py-2.5 bg-surface-container-low rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors border border-outline-variant/20">
                                <span class="material-symbols-outlined text-[20px]">filter_list</span>
                                <span class="text-label-md">All Priorities</span>
                                <span class="material-symbols-outlined text-[18px]">expand_more</span>
                            </button>
                        </div>
                        <div class="relative">
                            <button
                                class="flex items-center gap-2 px-4 py-2.5 bg-surface-container-low rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors border border-outline-variant/20">
                                <span class="material-symbols-outlined text-[20px]">swap_vert</span>
                                <span class="text-label-md">Newest</span>
                                <span class="material-symbols-outlined text-[18px]">expand_more</span>
                            </button>
                        </div>
                        <div class="flex p-1 bg-surface-container-low rounded-lg ml-2 border border-outline-variant/20">
                            <button @click="view = 'cards'"
                                :class="view === 'cards' ? 'bg-white shadow-sm text-primary font-bold' :
                                    'text-on-surface-variant font-medium hover:bg-white/50'"
                                class="px-4 py-1.5 text-label-md rounded-md transition-colors">Cards</button>
                            <button @click="view = 'table'"
                                :class="view === 'table' ? 'bg-white shadow-sm text-primary font-bold' :
                                    'text-on-surface-variant font-medium hover:bg-white/50'"
                                class="px-4 py-1.5 text-label-md rounded-md transition-colors">Table</button>
                        </div>
                    </div>
                </div>
                <!-- Chips Row -->
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('dashboard.tasks.index') }}"
                        class="@if ($status === 'all') px-5 py-1.5 rounded-full bg-primary-container/10 border-2 border-primary text-primary font-label-bold text-label-bold flex items-center gap-2 
                   @else px-5 py-1.5 rounded-full border flex items-center gap-2 hover:bg-slate-5 @endif">All
                        <span class="opacity-70">{{ $totalTasks }}</span>
                    </a>
                    @foreach ($status_options as $option)
                        <a href="{{ route('dashboard.tasks.index', ['status' => strtolower($option['name'])]) }}"
                            class="@if ($option['name'] === ucfirst($status)) px-5 py-1.5 rounded-full bg-primary-container/10 border-2 border-primary text-primary font-label-bold text-label-bold flex items-center gap-2 @else px-5 py-1.5 rounded-full border border-slate-200 text-slate-600 font-medium flex items-center gap-2 hover:bg-slate-50 @endif">
                            {{ $option['name'] }} <span class="opacity-70">{{ $option['count'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Data Table Container -->
        <section x-show="view === 'table'" x-transition.opacity.duration.300ms class="px-8 pb-12">
            <div class="bg-white rounded-xl border border-outline-variant/30 overflow-hidden shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-low/50">
                        <tr class="border-b border-outline-variant/20">
                            <th
                                class="px-6 py-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">
                                Title</th>
                            <th
                                class="px-6 py-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">
                                Status</th>
                            <th
                                class="px-6 py-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">
                                Priority</th>
                            <th
                                class="px-6 py-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">
                                Due Date</th>
                            <th
                                class="px-6 py-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">
                                Created</th>
                            <th
                                class="px-6 py-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10">
                        @foreach ($tasks as $task)
                            <!-- Row 1 -->
                            <tr class="hover:bg-surface-container-lowest transition-colors">
                                <td class="px-6 py-5">
                                    <p class="font-label-bold text-on-surface text-[14px]">
                                        <a href="{{ route('dashboard.tasks.show', $task->id) }}"
                                            class="hover:text-primary transition-colors">{{ $task->title }}</a>
                                    </p>
                                    <p class="text-body-sm text-on-surface-variant/70 mt-0.5">{{ $task->description }}</p>
                                </td>
                                <td class="px-6 py-5">
                                    @if ($task->status == 'pending')
                                        <span
                                            class="px-3 py-1 rounded-full bg-[#fef3c7] text-[#92400e] text-[11px] font-bold">Pending</span>
                                    @elseif($task->status == 'in_progress')
                                        <span
                                            class="px-3 py-1 rounded-full bg-[#dbeafe] text-[#1e40af] text-[11px] font-bold">In
                                            Progress</span>
                                    @elseif($task->status == 'completed')
                                        <span
                                            class="px-3 py-1 rounded-full bg-[#dcfce7] text-[#166534] text-[11px] font-bold">Completed</span>
                                    @else
                                        <span
                                            class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold">{{ ucfirst($task->status) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5">
                                    @if ($task->priority == 'low')
                                        <span
                                            class="px-3 py-1 rounded-full bg-[#f0fdf4] border border-[#bbf7d0] text-[#15803d] text-[11px] font-bold uppercase tracking-tight">Low</span>
                                    @elseif($task->priority == 'medium')
                                        <span
                                            class="px-3 py-1 rounded-full bg-[#fffbeb] border border-[#fde68a] text-[#b45309] text-[11px] font-bold uppercase tracking-tight">Medium</span>
                                    @elseif($task->priority == 'high')
                                        <span
                                            class="px-3 py-1 rounded-full bg-[#fef2f2] border border-[#fecaca] text-[#b91c1c] text-[11px] font-bold uppercase tracking-tight">High</span>
                                    @else
                                        <span
                                            class="px-3 py-1 rounded-full bg-slate-50 border border-slate-200 text-slate-600 text-[11px] font-bold uppercase tracking-tight">{{ $task->priority }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 text-body-sm text-on-surface-variant">
                                    {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}</td>
                                <td class="px-6 py-5 text-body-sm text-on-surface-variant">
                                    {{ $task->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-1">
                                        <a href="{{ route('dashboard.tasks.show', $task->id) }}"
                                            class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary/5 rounded-lg transition-all"><span
                                                class="material-symbols-outlined text-[20px]">visibility</span></a>
                                        <a href="{{ route('dashboard.tasks.edit', $task->id) }}"
                                            class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary/5 rounded-lg transition-all"><span
                                                class="material-symbols-outlined text-[20px]">edit</span></a>
                                        @if ($task->status !== 'completed')
                                            <form action="{{ route('dashboard.tasks.complete', $task->id) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                <button type="submit" title="Mark as completed"
                                                    class="p-2 text-on-surface-variant hover:text-green-600 hover:bg-green-50 rounded-lg transition-all"><span
                                                        class="material-symbols-outlined text-[20px]">check_circle</span></button>
                                            </form>
                                        @endif
                                        <form action="{{ route('dashboard.tasks.destroy', $task->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-on-surface-variant hover:text-error hover:bg-error/5 rounded-lg transition-all"><span
                                                    class="material-symbols-outlined text-[20px]">delete</span></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Cards Container -->
        <section x-show="view === 'cards'" style="display: none;" x-transition.opacity.duration.300ms class="px-8 pb-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($tasks as $task)
                    <div
                        class="bg-white rounded-xl border border-outline-variant/30 p-6 shadow-sm hover:shadow-md transition-shadow flex flex-col h-full group">
                        <div class="flex justify-between items-start mb-4 gap-2">
                            <div>
                                <h3
                                    class="font-headline-md text-[16px] text-on-surface font-bold leading-tight group-hover:text-primary transition-colors">
                                    <a href="{{ route('dashboard.tasks.show', $task->id) }}">{{ $task->title }}</a>
                                </h3>
                                <p class="text-body-sm text-on-surface-variant/70 mt-1 line-clamp-2">
                                    {{ $task->description }}</p>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <a href="{{ route('dashboard.tasks.edit', $task->id) }}"
                                    class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-primary/5 rounded-lg transition-all"><span
                                        class="material-symbols-outlined text-[18px]">edit</span></a>
                                @if ($task->status !== 'completed')
                                    <form action="{{ route('dashboard.tasks.complete', $task->id) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        <button type="submit" title="Mark as completed"
                                            class="p-1.5 text-on-surface-variant hover:text-green-600 hover:bg-green-50 rounded-lg transition-all"><span
                                                class="material-symbols-outlined text-[18px]">check_circle</span></button>
                                    </form>
                                @endif
                                <form action="{{ route('dashboard.tasks.destroy', $task->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error/5 rounded-lg transition-all"><span
                                            class="material-symbols-outlined text-[18px]">delete</span></button>
                                </form>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2 mb-6">
                            @if ($task->status == 'pending')
                                <span
                                    class="px-3 py-1 rounded-full bg-[#fef3c7] text-[#92400e] text-[11px] font-bold">Pending</span>
                            @elseif($task->status == 'in_progress')
                                <span class="px-3 py-1 rounded-full bg-[#dbeafe] text-[#1e40af] text-[11px] font-bold">In
                                    Progress</span>
                            @elseif($task->status == 'completed')
                                <span
                                    class="px-3 py-1 rounded-full bg-[#dcfce7] text-[#166534] text-[11px] font-bold">Completed</span>
                            @else
                                <span
                                    class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold">{{ ucfirst($task->status) }}</span>
                            @endif

                            @if ($task->priority == 'low')
                                <span
                                    class="px-3 py-1 rounded-full bg-[#f0fdf4] border border-[#bbf7d0] text-[#15803d] text-[11px] font-bold uppercase tracking-tight">Low</span>
                            @elseif($task->priority == 'medium')
                                <span
                                    class="px-3 py-1 rounded-full bg-[#fffbeb] border border-[#fde68a] text-[#b45309] text-[11px] font-bold uppercase tracking-tight">Medium</span>
                            @elseif($task->priority == 'high')
                                <span
                                    class="px-3 py-1 rounded-full bg-[#fef2f2] border border-[#fecaca] text-[#b91c1c] text-[11px] font-bold uppercase tracking-tight">High</span>
                            @else
                                <span
                                    class="px-3 py-1 rounded-full bg-slate-50 border border-slate-200 text-slate-600 text-[11px] font-bold uppercase tracking-tight">{{ $task->priority }}</span>
                            @endif
                        </div>
                        <div
                            class="mt-auto pt-4 border-t border-outline-variant/10 flex justify-between items-center text-body-sm text-on-surface-variant">
                            <div class="flex items-center gap-1.5" title="Due Date">
                                <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}
                            </div>
                            <div class="flex items-center gap-1.5" title="Created At">
                                <span class="material-symbols-outlined text-[16px]">history</span>
                                {{ $task->created_at->format('M d, Y') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
@endsection
