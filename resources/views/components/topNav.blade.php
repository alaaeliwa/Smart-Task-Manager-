    <!-- TopNavBar Anchor -->
    <header class="fixed top-0 right-0 left-[260px] h-16 bg-surface flex justify-between items-center px-gutter z-40">
        <div class="flex items-center gap-4">
            <button
                class="flex items-center gap-2 text-on-surface-variant hover:text-primary transition-colors font-label-md text-label-md">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                All Tasks
            </button>
            <div class="h-4 w-px bg-outline-variant mx-2"></div>
            <span class="font-headline-md text-headline-md text-on-surface font-bold">Tasks</span>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative group">
                <span
                    class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-outline text-[20px]">search</span>
                <input
                    class="pl-10 pr-4 py-1.5 bg-surface-container-low border border-outline-variant rounded-full text-body-sm focus:ring-2 focus:ring-primary focus:border-transparent outline-none w-64 transition-all focus:w-80"
                    placeholder="Search tasks..." type="text" />
            </div>
            <button
                class="w-10 h-10 flex items-center justify-center text-on-surface-variant hover:bg-surface-container rounded-full transition-colors relative">
                <span class="material-symbols-outlined">notifications</span>
                <span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-surface"></span>
            </button>
            <button
                class="ml-2 bg-primary text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-all active:opacity-80 flex items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Create Task
            </button>
        </div>
    </header>
    {{ $slot }}
