<!-- SideNavBar (Authority: JSON) -->
<aside class="fixed left-0 top-0 h-full w-[260px] bg-on-secondary-fixed flex flex-col py-4 px-4 z-50" id="sidebar">
    <!-- Brand -->
    <div class="flex items-center justify-center px-4 mb-8">
        <div class="bg-white px-3 py-2 rounded-xl shadow-md w-full flex justify-center">
            <img src="{{ asset('images/logo.png') }}" alt="TaskForge AI Logo" class="h-10 w-auto object-contain">
        </div>
    </div>
    <!-- Navigation Links -->
    <nav class="flex-1 space-y-2 mt-4">
        <div class="text-[10px] font-bold text-secondary-fixed-dim tracking-widest uppercase mb-4 px-2 opacity-50">
            Navigation</div>

        <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.home*') ? 'bg-primary-container text-on-primary-container shadow-sm' : 'text-secondary-fixed-dim hover:text-on-secondary-fixed-variant hover:bg-white/5' }}"
            href="{{ route('dashboard.home') }}">
            <span class="material-symbols-outlined transition-transform group-hover:scale-110"
                style="{{ request()->routeIs('dashboard.home*') ? 'font-variation-settings:\'FILL\' 1' : '' }}">dashboard</span>
            <span class="font-semibold text-[13px]">Dashboard</span>
        </a>

        <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.tasks*') ? 'bg-primary-container text-on-primary-container shadow-sm' : 'text-secondary-fixed-dim hover:text-on-secondary-fixed-variant hover:bg-white/5' }}"
            href="{{ route('dashboard.tasks.index') }}">
            <span class="material-symbols-outlined transition-transform group-hover:scale-110"
                style="{{ request()->routeIs('dashboard.tasks*') ? 'font-variation-settings:\'FILL\' 1' : '' }}">task_alt</span>
            <span class="font-semibold text-[13px]">Tasks</span>
        </a>

        <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.projects*') ? 'bg-primary-container text-on-primary-container shadow-sm' : 'text-secondary-fixed-dim hover:text-on-secondary-fixed-variant hover:bg-white/5' }}"
            href="{{ route('dashboard.projects.index') }}">
            <span class="material-symbols-outlined transition-transform group-hover:scale-110"
                style="{{ request()->routeIs('dashboard.projects*') ? 'font-variation-settings:\'FILL\' 1' : '' }}">folder_open</span>
            <span class="font-semibold text-[13px]">Projects</span>
        </a>

        <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard.notes*') ? 'bg-primary-container text-on-primary-container shadow-sm' : 'text-secondary-fixed-dim hover:text-on-secondary-fixed-variant hover:bg-white/5' }}"
            href="{{ route('dashboard.notes.index') }}">
            <span class="material-symbols-outlined transition-transform group-hover:scale-110"
                style="{{ request()->routeIs('dashboard.notes*') ? 'font-variation-settings:\'FILL\' 1' : '' }}">description</span>
            <span class="font-semibold text-[13px]">Smart Notes</span>
        </a>

        {{-- <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group text-secondary-fixed-dim hover:text-on-secondary-fixed-variant hover:bg-white/5"
            href="#">
            <span class="material-symbols-outlined transition-transform group-hover:scale-110">smart_toy</span>
            <span class="font-semibold text-[13px]">AI Assistant</span>
        </a> --}}
    </nav>
    <!-- Footer Tab -->
    <div class="mt-auto pt-4 border-t border-secondary-fixed-dim/10">
        <a href="{{ route('dashboard.profile.index') }}"
            class="flex items-center gap-3 px-2 mb-6 hover:bg-white/5 p-2 rounded-xl cursor-pointer transition-colors">
            @if (auth()->user() && auth()->user()->avatar)
                <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="Avatar"
                    class="w-9 h-9 rounded-full object-cover border border-white/20">
            @else
                <div
                    class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white font-bold text-sm uppercase">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
            @endif
            <div class="overflow-hidden">
                <p class="text-white text-sm font-semibold truncate">{{ auth()->user()->name ?? 'Guest User' }}</p>
                <p class="text-[11px] text-secondary-fixed-dim truncate opacity-60">{{ auth()->user()->email ?? '' }}
                </p>
            </div>
        </a>
        <form action="{{ route('logout') }}" method="POST" id="logout-form" class="hidden">
            @csrf
        </form>
        <a class="flex items-center gap-3 px-3 py-2.5 text-error-container hover:bg-red-500/10 transition-colors rounded-lg cursor-pointer"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <span class="material-symbols-outlined">logout</span>
            <span class="font-body-base text-body-base">Sign out</span>
        </a>
    </div>
</aside>
<!-- Main Content Canvas -->
{{ $slot }}
