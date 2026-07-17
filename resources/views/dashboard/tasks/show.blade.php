@extends('layouts.dashboard')
@section('title', $task->title)

{{-- ====== TOP NAV for Task Detail ====== --}}
@section('topnav')
    <header
        class="fixed top-0 right-0 left-[260px] h-16 bg-white border-b border-outline-variant/30 flex justify-between items-center px-8 z-40 shadow-sm">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard.tasks.index') }}"
                class="flex items-center gap-2 text-on-surface-variant hover:text-primary transition-colors font-label-md text-label-md">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                All Tasks
            </a>
            <div class="h-4 w-px bg-outline-variant/30 mx-2"></div>
            <span
                class="font-headline-md text-headline-md text-on-surface font-bold truncate max-w-xs">{{ $task->title }}</span>
        </div>
    </header>
@endsection

@section('content')
    <!-- Main Content Area -->
    <main class="w-[calc(100%-260px)] ml-[260px] pt-16 h-screen overflow-y-auto overflow-x-hidden bg-surface-bright">
        <div class="container mx-auto p-8 max-w-6xl">

            <!-- Bento Grid Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Bento Column 1 & 2: Task details & Description -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Card: Main Details -->
                    <div
                        class="bg-white rounded-2xl border border-outline-variant/30 p-8 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
                        <!-- Top Accent Line -->
                        @php
                            $accentGradient = match ($task->priority) {
                                'high' => 'from-red-500 to-rose-600',
                                'medium' => 'from-amber-500 to-orange-600',
                                'low' => 'from-green-500 to-emerald-600',
                                default => 'from-primary to-primary-container',
                            };
                        @endphp
                        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r {{ $accentGradient }}"></div>

                        <div class="flex justify-between items-start mb-6">
                            @php
                                $statusConfig = match ($task->status) {
                                    'pending' => [
                                        'bg' => 'bg-[#fef3c7]',
                                        'text' => 'text-[#92400e]',
                                        'dot' => 'bg-[#d97706]',
                                        'label' => 'Pending',
                                    ],
                                    'in_progress' => [
                                        'bg' => 'bg-[#dbeafe]',
                                        'text' => 'text-[#1e40af]',
                                        'dot' => 'bg-[#2563eb]',
                                        'label' => 'In Progress',
                                    ],
                                    'completed' => [
                                        'bg' => 'bg-[#dcfce7]',
                                        'text' => 'text-[#166534]',
                                        'dot' => 'bg-[#16a34a]',
                                        'label' => 'Completed',
                                    ],
                                    default => [
                                        'bg' => 'bg-slate-100',
                                        'text' => 'text-slate-700',
                                        'dot' => 'bg-slate-400',
                                        'label' => ucfirst($task->status),
                                    ],
                                };
                            @endphp
                            <span
                                class="px-3 py-1.5 {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }} rounded-full font-label-bold text-label-bold flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full {{ $statusConfig['dot'] }} animate-pulse"></span>
                                {{ $statusConfig['label'] }}
                            </span>

                            <!-- Quick Badge for Priority -->
                            @php
                                $prioBadge = match ($task->priority) {
                                    'high' => [
                                        'bg' => 'bg-red-50 text-red-700 border-red-200',
                                        'text' => 'High Priority',
                                    ],
                                    'medium' => [
                                        'bg' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'text' => 'Medium Priority',
                                    ],
                                    'low' => [
                                        'bg' => 'bg-green-50 text-green-700 border-green-200',
                                        'text' => 'Low Priority',
                                    ],
                                    default => [
                                        'bg' => 'bg-slate-50 text-slate-700 border-slate-200',
                                        'text' => ucfirst($task->priority),
                                    ],
                                };
                            @endphp
                            <span class="px-3 py-1 border {{ $prioBadge['bg'] }} rounded-lg text-body-sm font-semibold">
                                {{ $prioBadge['text'] }}
                            </span>
                        </div>

                        <h1 class="font-headline-lg text-headline-lg text-on-surface mb-6 leading-tight">{{ $task->title }}
                        </h1>

                        <div class="prose max-w-none text-body-base text-on-surface-variant leading-relaxed">
                            <h3 class="text-xs font-bold text-outline uppercase tracking-wider mb-2">Description</h3>
                            <p
                                class="whitespace-pre-line bg-surface-container-low/30 p-5 rounded-xl border border-outline-variant/20 min-h-[120px]">
                                {{ $task->description ?: 'No description provided for this task.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Card: Actions Panel -->
                    <div
                        class="bg-white rounded-2xl border border-outline-variant/30 p-6 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                            <a href="{{ route('dashboard.tasks.edit', $task->id) }}"
                                class="flex-1 sm:flex-none px-6 py-3 bg-primary text-on-primary rounded-xl font-label-bold text-label-bold hover:opacity-90 transition-all flex items-center justify-center gap-2 shadow-sm hover:shadow-md active:scale-95">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                Edit Details
                            </a>

                            @if ($task->status !== 'completed')
                                <form action="{{ route('dashboard.tasks.complete', $task->id) }}" method="POST"
                                    class="inline w-full sm:w-auto">
                                    @csrf
                                    <button type="submit"
                                        class="w-full sm:w-auto px-6 py-3 bg-secondary-fixed text-on-secondary-container border border-outline-variant rounded-xl font-label-bold text-label-bold hover:bg-secondary-fixed-dim transition-all flex items-center justify-center gap-2 active:scale-95">
                                        <span class="material-symbols-outlined text-[20px]">check_circle</span>
                                        Mark as Completed
                                    </button>
                                </form>
                            @else
                                <span
                                    class="w-full sm:w-auto px-6 py-3 bg-[#dcfce7] text-[#166534] border border-[#bbf7d0] rounded-xl font-label-bold text-label-bold flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-[20px]">done_all</span>
                                    Task Completed
                                </span>
                            @endif
                        </div>

                        <form action="{{ route('dashboard.tasks.destroy', $task->id) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this task? This action cannot be undone.')"
                            class="w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full sm:w-auto px-6 py-3 text-error border border-error-container hover:bg-error-container/30 transition-all flex items-center justify-center gap-2 rounded-xl active:scale-95">
                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                Delete Task
                            </button>
                        </form>
                    </div>

                </div>

                <!-- Bento Column 3: Metadata & Info -->
                <div class="space-y-6">

                    <!-- Card: Priority (Huge visual) -->
                    @php
                        $priorityCardConfig = match ($task->priority) {
                            'high' => [
                                'icon' => 'priority_high',
                                'bg' => 'bg-gradient-to-br from-red-50 to-rose-50 border-red-200',
                                'icon_bg' => 'bg-red-500 text-white',
                                'text_color' => 'text-red-700',
                                'label' => 'High Priority',
                                'desc' => 'Needs immediate attention and fast resolution.',
                            ],
                            'medium' => [
                                'icon' => 'trending_up',
                                'bg' => 'bg-gradient-to-br from-amber-50 to-orange-50 border-amber-200',
                                'icon_bg' => 'bg-amber-500 text-white',
                                'text_color' => 'text-amber-700',
                                'label' => 'Medium Priority',
                                'desc' => 'Important task, handle according to timeline.',
                            ],
                            'low' => [
                                'icon' => 'arrow_downward',
                                'bg' => 'bg-gradient-to-br from-green-50 to-emerald-50 border-green-200',
                                'icon_bg' => 'bg-green-500 text-white',
                                'text_color' => 'text-green-700',
                                'label' => 'Low Priority',
                                'desc' => 'Low urgency task, can be handled at leisure.',
                            ],
                            default => [
                                'icon' => 'flag',
                                'bg' => 'bg-slate-50 border-slate-200',
                                'icon_bg' => 'bg-slate-500 text-white',
                                'text_color' => 'text-slate-700',
                                'label' => ucfirst($task->priority),
                                'desc' => 'Standard priority task.',
                            ],
                        };
                    @endphp
                    <div
                        class="rounded-2xl border p-6 shadow-sm {{ $priorityCardConfig['bg'] }} flex flex-col justify-between h-48 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start">
                            <div>
                                <span
                                    class="text-xs font-bold text-outline uppercase tracking-wider opacity-85 block mb-1">Priority</span>
                                <h3
                                    class="font-headline-md text-headline-md {{ $priorityCardConfig['text_color'] }} font-bold leading-tight">
                                    {{ $priorityCardConfig['label'] }}
                                </h3>
                            </div>
                            <div
                                class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 shadow-sm {{ $priorityCardConfig['icon_bg'] }}">
                                <span
                                    class="material-symbols-outlined text-[24px]">{{ $priorityCardConfig['icon'] }}</span>
                            </div>
                        </div>
                        <p class="text-body-sm text-on-surface-variant/80 mt-4 leading-relaxed">
                            {{ $priorityCardConfig['desc'] }}
                        </p>
                    </div>

                    <!-- Card: Due Date & Countdown -->
                    @php
                        $dueDate = $task->due_date;
                        $diff = $dueDate ? now()->startOfDay()->diffInDays($dueDate->startOfDay(), false) : null;

                        if ($diff !== null) {
                            if ($diff < 0) {
                                $timeRemaining = 'Overdue by ' . abs($diff) . ' ' . Str::plural('day', abs($diff));
                                $timeClass = 'text-red-700 bg-red-100 border-red-200';
                            } elseif ($diff == 0) {
                                $timeRemaining = 'Due Today';
                                $timeClass = 'text-amber-700 bg-amber-100 border-amber-200';
                            } else {
                                $timeRemaining = $diff . ' ' . Str::plural('day', $diff) . ' left';
                                $timeClass = 'text-primary bg-primary-container/15 border-primary/20';
                            }
                        } else {
                            $timeRemaining = 'No deadline';
                            $timeClass = 'text-slate-600 bg-slate-100 border-slate-200';
                        }
                    @endphp
                    <div
                        class="bg-white rounded-2xl border border-outline-variant/30 p-6 shadow-sm flex flex-col justify-between h-48 hover:shadow-md transition-shadow">
                        <div>
                            <span class="text-xs font-bold text-outline uppercase tracking-wider block mb-1">Due Date</span>
                            <div class="flex items-center gap-3 mt-2">
                                <div
                                    class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                                    <span class="material-symbols-outlined">event</span>
                                </div>
                                <div>
                                    <p class="font-headline-md text-[18px] text-on-surface font-bold">
                                        {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}
                                    </p>
                                    <p class="text-body-sm text-on-surface-variant/70">
                                        {{ $task->due_date ? $task->due_date->format('l') : 'Flexible timeline' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-outline-variant/10">
                            <span
                                class="px-3 py-1.5 rounded-lg border text-body-sm font-semibold {{ $timeClass }} inline-block">
                                {{ $timeRemaining }}
                            </span>
                        </div>
                    </div>

                    <!-- Card: History / Timeline -->
                    <div
                        class="bg-white rounded-2xl border border-outline-variant/30 p-6 shadow-sm hover:shadow-md transition-shadow">
                        <span class="text-xs font-bold text-outline uppercase tracking-wider block mb-4">Timeline</span>

                        <div
                            class="space-y-6 relative before:absolute before:left-5 before:top-2 before:bottom-2 before:w-0.5 before:bg-outline-variant/30">
                            <!-- Created -->
                            <div class="flex items-start gap-4 relative">
                                <div
                                    class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-outline shrink-0 z-10 border border-white">
                                    <span class="material-symbols-outlined text-[20px]">add_circle</span>
                                </div>
                                <div class="pt-1">
                                    <p class="text-[11px] font-bold text-outline uppercase tracking-wider leading-none">
                                        Created</p>
                                    <p class="text-body-sm font-semibold text-on-surface mt-1">
                                        {{ $task->created_at->format('M d, Y') }}
                                    </p>
                                    <p class="text-[10px] text-on-surface-variant/60">
                                        at {{ $task->created_at->format('h:i A') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Updated -->
                            <div class="flex items-start gap-4 relative">
                                <div
                                    class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-outline shrink-0 z-10 border border-white">
                                    <span class="material-symbols-outlined text-[20px]">update</span>
                                </div>
                                <div class="pt-1">
                                    <p class="text-[11px] font-bold text-outline uppercase tracking-wider leading-none">Last
                                        Updated</p>
                                    <p class="text-body-sm font-semibold text-on-surface mt-1">
                                        {{ $task->updated_at->format('M d, Y') }}
                                    </p>
                                    <p class="text-[10px] text-on-surface-variant/60">
                                        at {{ $task->updated_at->format('h:i A') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </main>

    <!-- Interactive Ripple Script -->
    <script>
        document.querySelectorAll('button, a').forEach(elem => {
            elem.addEventListener('mousedown', function(e) {
                let x = e.clientX - e.target.getBoundingClientRect().left;
                let y = e.clientY - e.target.getBoundingClientRect().top;
                let ripple = document.createElement('span');
                ripple.style.position = 'absolute';
                ripple.style.left = `${x}px`;
                ripple.style.top = `${y}px`;
                ripple.style.width = '20px';
                ripple.style.height = '20px';
                ripple.style.background = 'rgba(255,255,255,0.3)';
                ripple.style.borderRadius = '50%';
                ripple.style.transform = 'translate(-50%, -50%)';
                ripple.style.pointerEvents = 'none';
                ripple.style.transition = 'all 0.5s ease';

                if (this.style.position !== 'relative') this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);

                setTimeout(() => {
                    ripple.style.transform = 'translate(-50%, -50%) scale(20)';
                    ripple.style.opacity = '0';
                }, 10);

                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
    </script>
@endsection
