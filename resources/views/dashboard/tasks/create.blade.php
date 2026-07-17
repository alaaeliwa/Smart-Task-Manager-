@extends('layouts.dashboard')
@section('title', isset($task) ? 'Edit Task' : 'Create Task')

{{-- ====== TOP NAV for Create/Edit Task ====== --}}
@section('topnav')
    <header class="fixed top-0 right-0 left-[260px] h-16 bg-surface border-b border-outline-variant/20 flex justify-between items-center px-8 z-40 shadow-sm">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard.tasks.index') }}"
                class="flex items-center gap-2 text-on-surface-variant hover:text-primary transition-colors font-label-md text-label-md">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                All Tasks
            </a>
            <div class="h-4 w-px bg-outline-variant mx-2"></div>
            <span class="font-headline-md text-headline-md text-on-surface font-bold">
                {{ isset($task) ? 'Edit Task' : 'Create Task' }}
            </span>
        </div>
        <p class="text-on-surface-variant font-body-sm text-body-sm hidden sm:block">
            {{ isset($task) ? 'Update task details below' : 'Add a new task to your workspace' }}
        </p>
    </header>
@endsection

@section('content')
    <!-- BEGIN: MainContent -->
    <main class="flex-1 ml-0 md:ml-[260px] pt-16 h-screen overflow-y-auto bg-surface" data-purpose="main-content-area">
        <div class="px-4 md:px-8 py-8">
            <!-- BEGIN: Form -->
            <div class="bg-white rounded-xl shadow-sm border border-outline-variant/30 p-5 md:p-6">
                <form class="space-y-4 md:space-y-5"
                    action="{{ isset($task) ? route('dashboard.tasks.update', $task->id) : route('dashboard.tasks.store') }}"
                    method="POST">
                    @csrf
                    @if(isset($task))
                        @method('PUT')
                    @endif

                    <!-- Title Field -->
                    <div class="space-y-1">
                        <label class="font-label-bold text-label-bold text-on-surface uppercase tracking-wider">Title <span
                                class="text-error">*</span></label>
                        <input value="{{ old('title', $task->title ?? '') }}" name="title"
                            class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant/30 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all placeholder:text-on-surface-variant/50 text-on-surface font-body-base"
                            placeholder="e.g. Implement user authentication" type="text" />
                        <div class="flex justify-end mt-0.5">
                            <span class="text-[10px] text-on-surface-variant/70">0/120</span>
                        </div>
                    </div>

                    <!-- Description Field -->
                    <div class="space-y-1">
                        <label class="font-label-bold text-label-bold text-on-surface uppercase tracking-wider">Description</label>
                        <textarea name="description"
                            class="w-full px-4 py-2 bg-surface-container-low border border-outline-variant/30 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all placeholder:text-on-surface-variant/50 text-on-surface font-body-base resize-none"
                            placeholder="Add a description, acceptance criteria, or notes..." rows="2">{{ old('description', $task->description ?? '') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        <!-- Priority Section -->
                        <div class="space-y-2">
                            <label class="font-label-bold text-label-bold text-on-surface uppercase tracking-wider">Priority</label>
                            <div class="space-y-2">
                                @php $currentPriority = old('priority', $task->priority ?? 'medium'); @endphp
                                <!-- Low Priority -->
                                <label class="flex items-center gap-3 p-3 border border-outline-variant/30 rounded-lg cursor-pointer hover:bg-surface-container-lowest transition-colors has-[:checked]:border-[#bbf7d0] has-[:checked]:bg-[#f0fdf4]">
                                    <input class="w-4 h-4 text-primary border-outline-variant/50 focus:ring-primary"
                                        name="priority" value="low" type="radio"
                                        {{ $currentPriority === 'low' ? 'checked' : '' }} />
                                    <span class="w-3 h-3 rounded-full bg-[#22c55e]"></span>
                                    <span class="font-label-md text-on-surface">Low</span>
                                </label>
                                <!-- Medium Priority -->
                                <label class="flex items-center gap-3 p-3 border border-outline-variant/30 rounded-lg cursor-pointer hover:bg-surface-container-lowest transition-colors has-[:checked]:border-[#fde68a] has-[:checked]:bg-[#fffbeb]">
                                    <input class="w-4 h-4 text-primary border-outline-variant/50 focus:ring-primary"
                                        name="priority" value="medium" type="radio"
                                        {{ $currentPriority === 'medium' ? 'checked' : '' }} />
                                    <span class="w-3 h-3 rounded-full bg-[#f59e0b]"></span>
                                    <span class="font-label-md text-on-surface">Medium</span>
                                </label>
                                <!-- High Priority -->
                                <label class="flex items-center gap-3 p-3 border border-outline-variant/30 rounded-lg cursor-pointer hover:bg-surface-container-lowest transition-colors has-[:checked]:border-[#fecaca] has-[:checked]:bg-[#fef2f2]">
                                    <input class="w-4 h-4 text-primary border-outline-variant/50 focus:ring-primary"
                                        name="priority" value="high" type="radio"
                                        {{ $currentPriority === 'high' ? 'checked' : '' }} />
                                    <span class="w-3 h-3 rounded-full bg-[#ef4444]"></span>
                                    <span class="font-label-md text-on-surface">High</span>
                                </label>
                            </div>
                        </div>

                        <!-- Status Section -->
                        <div class="space-y-2">
                            <label class="font-label-bold text-label-bold text-on-surface uppercase tracking-wider">Status</label>
                            <div class="space-y-2">
                                @php $currentStatus = old('status', $task->status ?? 'pending'); @endphp
                                <!-- Pending Status -->
                                <label class="flex items-center gap-3 p-3 border border-outline-variant/30 rounded-lg cursor-pointer hover:bg-surface-container-lowest transition-colors has-[:checked]:border-[#fde68a] has-[:checked]:bg-[#fffbeb]">
                                    <input class="w-4 h-4 text-primary border-outline-variant/50 focus:ring-primary"
                                        name="status" value="pending" type="radio"
                                        {{ $currentStatus === 'pending' ? 'checked' : '' }} />
                                    <span class="material-symbols-outlined text-[#d97706] text-[18px]">schedule</span>
                                    <span class="font-label-md text-on-surface">Pending</span>
                                </label>
                                <!-- In Progress -->
                                <label class="flex items-center gap-3 p-3 border border-outline-variant/30 rounded-lg cursor-pointer hover:bg-surface-container-lowest transition-colors has-[:checked]:border-[#bfdbfe] has-[:checked]:bg-[#eff6ff]">
                                    <input class="w-4 h-4 text-primary border-outline-variant/50 focus:ring-primary"
                                        name="status" value="in_progress" type="radio"
                                        {{ $currentStatus === 'in_progress' ? 'checked' : '' }} />
                                    <span class="material-symbols-outlined text-[#2563eb] text-[18px]">autorenew</span>
                                    <span class="font-label-md text-on-surface">In Progress</span>
                                </label>
                                <!-- Completed -->
                                <label class="flex items-center gap-3 p-3 border border-outline-variant/30 rounded-lg cursor-pointer hover:bg-surface-container-lowest transition-colors has-[:checked]:border-[#bbf7d0] has-[:checked]:bg-[#f0fdf4]">
                                    <input class="w-4 h-4 text-primary border-outline-variant/50 focus:ring-primary"
                                        name="status" value="completed" type="radio"
                                        {{ $currentStatus === 'completed' ? 'checked' : '' }} />
                                    <span class="material-symbols-outlined text-[#16a34a] text-[18px]">check_circle</span>
                                    <span class="font-label-md text-on-surface">Completed</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Due Date Field -->
                    <div class="space-y-1 max-w-xs">
                        <label class="font-label-bold text-label-bold text-on-surface uppercase tracking-wider">Due Date</label>
                        <div class="relative">
                            <input name="due_date"
                                value="{{ old('due_date', isset($task->due_date) ? $task->due_date->format('Y-m-d') : '') }}"
                                class="w-full pl-4 pr-4 py-2.5 bg-surface-container-low border border-outline-variant/30 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all placeholder:text-on-surface-variant/50 text-on-surface font-body-base"
                                placeholder="Select date..." type="date" />
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row items-center gap-4 pt-5 mt-5 border-t border-outline-variant/20">
                        <button
                            class="w-full sm:w-auto flex items-center justify-center gap-2 px-6 py-2.5 bg-primary text-white font-label-md text-label-md rounded-lg shadow-lg shadow-primary/20 hover:opacity-90 transition-all active:scale-95"
                            type="submit">
                            <span class="material-symbols-outlined text-[18px]">{{ isset($task) ? 'save' : 'add_task' }}</span>
                            {{ isset($task) ? 'Save Changes' : 'Create Task' }}
                        </button>
                        <a href="{{ route('dashboard.tasks.index') }}"
                            class="w-full sm:w-auto flex items-center justify-center gap-2 px-6 py-2.5 bg-surface-container-low text-on-surface-variant font-label-md text-label-md border border-outline-variant/20 rounded-lg hover:bg-surface-container transition-all active:scale-95">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
            <!-- END: Form -->
        </div>
    </main>
@endsection
