@extends('layouts.dashboard')
@section('title', $note->title)

@section('topnav')
    <header
        class="fixed top-0 right-0 left-[260px] h-16 bg-white border-b border-gray-100 flex justify-between items-center px-8 z-40 shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard.notes.index') }}"
                class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-500 hover:bg-gray-100 transition-colors">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h2 class="font-bold text-gray-800 text-[15px] leading-none">Smart Notes</h2>
                <p class="text-gray-400 text-[11px] mt-0.5">Note Details & AI Insights</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button onclick="openEditModal()"
                class="px-4 py-1.5 bg-indigo-600 text-white rounded-lg text-[12.5px] font-bold hover:bg-indigo-700 transition-colors flex items-center gap-1.5 shadow-sm">
                <span class="material-symbols-outlined text-[18px]">edit</span> Edit Note
            </button>
            <button onclick="confirmDelete()"
                class="px-4 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg text-[12.5px] font-bold transition-colors flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">delete</span> Delete
            </button>
        </div>
    </header>
@endsection

@section('content')
    <main class="flex-1 ml-[260px] mt-16 h-[calc(100vh-4rem)] flex flex-col bg-gray-50 overflow-hidden">
        @php
            $cat = $note->aiResult ? $note->aiResult->category : 'other';
            $configs = [
                'code' => [
                    'icon' => '💻',
                    'color' => '#e8f4fd',
                    'text' => 'text-blue-700',
                    'bg' => 'bg-blue-50',
                    'border' => 'border-blue-100',
                ],
                'idea' => [
                    'icon' => '💡',
                    'color' => '#fffbea',
                    'text' => 'text-amber-700',
                    'bg' => 'bg-amber-50',
                    'border' => 'border-amber-100',
                ],
                'recipe' => [
                    'icon' => '🍳',
                    'color' => '#fef3e8',
                    'text' => 'text-orange-700',
                    'bg' => 'bg-orange-50',
                    'border' => 'border-orange-100',
                ],
                'poem' => [
                    'icon' => '📖',
                    'color' => '#f3e8ff',
                    'text' => 'text-purple-700',
                    'bg' => 'bg-purple-50',
                    'border' => 'border-purple-100',
                ],
                'text' => [
                    'icon' => '📝',
                    'color' => '#f0f9ff',
                    'text' => 'text-sky-700',
                    'bg' => 'bg-sky-50',
                    'border' => 'border-sky-100',
                ],
                'list' => [
                    'icon' => '✅',
                    'color' => '#f0fdf4',
                    'text' => 'text-green-700',
                    'bg' => 'bg-green-50',
                    'border' => 'border-green-100',
                ],
                'summary' => [
                    'icon' => '📚',
                    'color' => '#fdf2f8',
                    'text' => 'text-pink-700',
                    'bg' => 'bg-pink-50',
                    'border' => 'border-pink-100',
                ],
                'other' => [
                    'icon' => '📌',
                    'color' => '#f8fafc',
                    'text' => 'text-gray-700',
                    'bg' => 'bg-gray-50',
                    'border' => 'border-gray-100',
                ],
            ];
            $c = $configs[$cat] ?? $configs['other'];
            $cardBg = $note->color ?: '#ffffff';
        @endphp

        <div class="flex-1 flex overflow-hidden min-h-0">
            {{-- Left: Note Content View --}}
            <div class="flex-1 overflow-y-auto p-8 flex flex-col gap-6">
                {{-- Main Card --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100"
                    style="background-color: {{ $cardBg }}">
                    <div class="h-2 w-full" style="background-color: {{ $c['color'] }}"></div>
                    <div class="p-8">
                        {{-- Note Meta --}}
                        <div class="flex justify-between items-center mb-6 border-b border-gray-100/50 pb-4">
                            <div class="flex items-center gap-3">
                                <span
                                    class="px-3 py-1 rounded-full text-[11px] font-bold uppercase {{ $c['bg'] }} {{ $c['text'] }} {{ $c['border'] }} border">
                                    {{ $c['icon'] }} {{ $cat }}
                                </span>
                                @if ($note->is_pinned)
                                    <span
                                        class="flex items-center gap-1 text-[11px] font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded-full">
                                        <span class="material-symbols-outlined text-[14px]">push_pin</span> Pinned
                                    </span>
                                @endif
                            </div>
                            <span class="text-xs text-gray-400 font-medium">Created:
                                {{ $note->created_at->format('M d, Y h:i A') }}</span>
                        </div>

                        {{-- Note Title --}}
                        <h1 class="text-2xl font-extrabold text-gray-800 mb-6 leading-tight">{{ $note->title }}</h1>

                        {{-- Note Body Content --}}
                        <div
                            class="text-[14.5px] text-gray-700 leading-relaxed whitespace-pre-wrap font-normal prose prose-indigo max-w-none ">
                            {{ $note->content }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: AI Assistant & Actions --}}
            <div class="w-[380px] bg-white border-l border-gray-100 flex flex-col shrink-0 overflow-y-auto">
                {{-- AI Assistant Header --}}
                <div
                    class="h-16 bg-gradient-to-r from-violet-600 to-indigo-600 text-white flex items-center justify-between px-6 shrink-0">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]"
                            style="font-variation-settings:'FILL' 1">auto_awesome</span>
                        <h3 class="font-bold text-[14px]">AI Assistant Insights</h3>
                    </div>
                    <div class="text-[10px] font-bold tracking-wider uppercase bg-white/20 px-2 py-0.5 rounded">
                        Active
                    </div>
                </div>

                <div class="p-6 flex flex-col gap-6">
                    {{-- Convert to Project Button (Main Action) --}}
                    <div class="bg-gradient-to-r from-violet-50 to-indigo-50 rounded-2xl p-5 border border-indigo-100/50">
                        <h4 class="font-bold text-indigo-950 text-sm mb-1 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px]">account_tree</span> Convert to Project
                        </h4>
                        <p class="text-xs text-indigo-600/80 mb-4">Turn this note's objectives into an AI-structured project
                            with phases, sprints, and tasks automatically.</p>
                        <button onclick="triggerConversion()"
                            class="w-full py-2.5 bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-xl text-xs font-bold hover:opacity-95 transition-opacity flex items-center justify-center gap-2 shadow-md">
                            <span class="material-symbols-outlined text-[16px]">bolt</span> Build Project
                        </button>
                    </div>

                    {{-- AI Summary Section --}}
                    @if ($note->aiResult && $note->aiResult->summary)
                        <div class="flex flex-col gap-2">
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px] text-indigo-500">short_text</span> AI
                                Summary
                            </h4>
                            <div class="bg-gray-50 border border-gray-100 rounded-2xl p-4">
                                <p class="text-[13px] text-gray-600 leading-relaxed italic">
                                    "{{ $note->aiResult->summary }}"</p>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 border border-dashed border-gray-200 rounded-2xl p-6 text-center">
                            <span class="material-symbols-outlined text-gray-300 text-[28px] mb-2">auto_awesome</span>
                            <h5 class="text-xs font-bold text-gray-500 mb-1">No AI Analysis yet</h5>
                            <p class="text-[11px] text-gray-400 mb-3">Analyze this note to unlock category insights, key
                                terms, and task extractions.</p>
                            <button onclick="triggerAnalysis()" id="btn-analyze"
                                class="px-4 py-1.5 bg-white border border-gray-200 hover:bg-gray-50 text-[11px] font-bold text-gray-700 rounded-lg transition-colors shadow-sm">
                                Analyze Now
                            </button>
                        </div>
                    @endif

                    {{-- Action Steps Section --}}
                    @if ($note->aiResult && $note->aiResult->actions && count($note->aiResult->actions) > 0)
                        <div class="flex flex-col gap-2">
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center gap-1">
                                <span
                                    class="material-symbols-outlined text-[16px] text-indigo-500">format_list_bulleted</span>
                                Extracted Actions
                            </h4>
                            <div class="flex flex-col gap-2">
                                @foreach ($note->aiResult->actions as $action)
                                    <div class="flex items-start gap-2.5 bg-gray-50 border border-gray-100 rounded-xl p-3">
                                        <span
                                            class="material-symbols-outlined text-[16px] text-indigo-500 mt-0.5">check_circle</span>
                                        <span
                                            class="text-xs text-gray-700 font-medium leading-normal">{{ $action }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Keywords Section --}}
                    @if ($note->aiResult && $note->aiResult->keywords && count($note->aiResult->keywords) > 0)
                        <div class="flex flex-col gap-2">
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px] text-indigo-500">label</span> Tag
                                Keywords
                            </h4>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($note->aiResult->keywords as $keyword)
                                    <span
                                        class="px-2.5 py-1 bg-white border border-gray-200 shadow-sm text-gray-600 rounded-lg text-[11px] font-semibold">
                                        #{{ $keyword }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Extra Meta Info (e.g. Code Details) --}}
                    @if ($note->aiResult && $note->aiResult->language)
                        <div class="bg-slate-900 rounded-2xl p-4 text-white">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-indigo-400"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Code
                                    Details</span>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-300">Language Detected</span>
                                <span class="font-bold text-indigo-300 uppercase">{{ $note->aiResult->language }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    {{-- Note Modal (Edit mode) --}}
    <div id="note-modal" class="hidden fixed inset-0 z-[1000] flex items-center justify-center">
        <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" onclick="closeEditModal()"></div>
        <div
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 overflow-hidden flex flex-col max-h-[85vh]">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 shrink-0">
                <h3 class="font-bold text-gray-800">Edit Smart Note</h3>
                <div class="flex items-center gap-2">
                    <input type="color" id="note-color" value="{{ $note->color ?: '#ffffff' }}"
                        class="w-6 h-6 p-0 border-0 rounded cursor-pointer" title="Card Color">
                    <button onclick="closeEditModal()"
                        class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 text-gray-500">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>
            </div>

            <div class="p-6 flex-1 overflow-y-auto">
                <input type="text" id="note-title-input" value="{{ $note->title }}" placeholder="Note Title..."
                    class="w-full text-xl font-bold border-0 border-b-2 border-transparent hover:border-gray-100 focus:border-indigo-500 focus:ring-0 px-0 py-2 mb-4 transition-colors placeholder-gray-300">
                <textarea id="note-content-input" placeholder="Write something brilliant..."
                    class="w-full min-h-[300px] text-[14px] leading-relaxed border-0 focus:ring-0 px-0 resize-none placeholder-gray-300">{{ $note->content }}</textarea>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end gap-2 shrink-0">
                <button onclick="closeEditModal()"
                    class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-[13px] font-bold hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <button onclick="saveNote()" id="btn-save-note"
                    class="px-5 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg text-[13px] font-bold hover:opacity-90 transition-opacity shadow-md">
                    Save Changes
                </button>
            </div>
        </div>
    </div>

    {{-- Convert Loading Modal --}}
    <div id="convert-modal" class="hidden fixed inset-0 z-[2000] flex items-center justify-center">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 p-8 text-center">
            <div
                class="w-16 h-16 bg-gradient-to-br from-violet-100 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-indigo-600 text-[32px] animate-spin">sync</span>
            </div>
            <h3 class="font-bold text-gray-800 text-lg mb-2">Creating Project with AI</h3>
            <p class="text-gray-500 text-sm" id="convert-status">Analyzing note and generating project structure...</p>
            <div class="mt-4 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-violet-500 to-indigo-500 rounded-full animate-pulse"
                    style="width:70%"></div>
            </div>
        </div>
    </div>

    <script>
        const CSRF = "{{ csrf_token() }}";
        const noteId = {{ $note->id }};

        function openEditModal() {
            document.getElementById('note-modal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('note-modal').classList.add('hidden');
        }

        function saveNote() {
            const title = document.getElementById('note-title-input').value.trim();
            const content = document.getElementById('note-content-input').value.trim();
            const color = document.getElementById('note-color').value;

            if (!title || !content) {
                showToast('Title and content required', true);
                return;
            }

            const btn = document.getElementById('btn-save-note');
            btn.disabled = true;
            btn.textContent = 'Saving...';

            fetch(`/dashboard/notes/${noteId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        title,
                        content,
                        color
                    })
                }).then(r => r.json()).then(d => {
                    if (d.success) {
                        window.location.reload();
                    }
                }).catch(() => showToast('Save failed', true))
                .finally(() => {
                    btn.disabled = false;
                    btn.textContent = 'Save Changes';
                });
        }

        function confirmDelete() {
            if (!confirm('Are you sure you want to delete this note?')) return;
            fetch(`/dashboard/notes/${noteId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                }
            }).then(r => r.json()).then(d => {
                if (d.success) window.location.href = "{{ route('dashboard.notes.index') }}";
            });
        }

        function triggerAnalysis() {
            const btn = document.getElementById('btn-analyze');
            btn.disabled = true;
            btn.textContent = 'Analyzing...';

            fetch(`/dashboard/notes/${noteId}/analyze`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                }
            }).then(r => r.json()).then(d => {
                if (d.success) {
                    window.location.reload();
                } else {
                    showToast('Analysis failed', true);
                    btn.disabled = false;
                    btn.textContent = 'Analyze Now';
                }
            }).catch(() => {
                showToast('Connection error', true);
                btn.disabled = false;
                btn.textContent = 'Analyze Now';
            });
        }

        function triggerConversion() {
            if (!confirm(`Convert "${ {!! json_encode($note->title) !!} }" into a full AI-generated project with phases and tasks?`))
                return;

            document.getElementById('convert-modal').classList.remove('hidden');
            document.getElementById('convert-status').textContent =
                'AI is constructing your project board, phases, and sprints...';

            fetch(`/dashboard/notes/${noteId}/convert-to-project`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                }
            }).then(r => r.json()).then(d => {
                document.getElementById('convert-modal').classList.add('hidden');
                if (d.success) {
                    showToast(d.message);
                    setTimeout(() => {
                        window.location.href = d.project_url;
                    }, 1200);
                } else {
                    showToast(d.message || 'Conversion failed', true);
                }
            }).catch(() => {
                document.getElementById('convert-modal').classList.add('hidden');
                showToast('Connection error during conversion', true);
            });
        }

        // Toast
        function showToast(msg, isError = false) {
            let toast = document.getElementById('toast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'toast';
                toast.className =
                    'fixed bottom-5 right-5 px-4 py-2.5 rounded-xl text-[13px] font-bold shadow-xl transition-opacity z-[9999]';
                document.body.appendChild(toast);
            }
            toast.className =
                `fixed bottom-5 right-5 px-4 py-2.5 rounded-xl text-[13px] font-bold shadow-xl transition-opacity z-[9999] ${isError?'bg-red-600 text-white':'bg-gray-900 text-white'}`;
            toast.textContent = msg;
            toast.style.opacity = '1';
            setTimeout(() => toast.style.opacity = '0', 3000);
        }
    </script>
@endsection
