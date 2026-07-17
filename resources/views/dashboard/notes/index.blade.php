@extends('layouts.dashboard')
@section('title', 'Smart Notes & Ideas')

@section('topnav')
<header class="fixed top-0 right-0 left-[260px] h-16 bg-white border-b border-gray-100 flex justify-between items-center px-8 z-40 shadow-sm">
    <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
            <span class="material-symbols-outlined text-[20px]">lightbulb</span>
        </div>
        <div>
            <h2 class="font-bold text-gray-800 text-[15px] leading-none">Smart Notes Hub</h2>
            <p class="text-gray-400 text-[11px] mt-0.5">Note → AI → Tasks</p>
        </div>
    </div>
    
    <div class="flex items-center gap-4">
        <div class="relative hidden md:block">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[18px]">search</span>
            <input type="text" id="search-notes" oninput="filterNotes()" placeholder="Search notes or keywords..." class="w-64 pl-9 pr-4 py-1.5 bg-gray-50 border border-gray-200 rounded-lg text-[12.5px] focus:outline-none focus:border-indigo-500 transition-colors">
        </div>
        <button onclick="openNoteModal()" class="px-4 py-1.5 bg-indigo-600 text-white rounded-lg text-[12.5px] font-bold hover:bg-indigo-700 transition-colors flex items-center gap-1.5 shadow-sm">
            <span class="material-symbols-outlined text-[18px]">add</span> New Note
        </button>
        <div class="ml-2">
            <x-notification-bell />
        </div>
    </div>
</header>
@endsection

@section('content')
<main class="flex-1 ml-[260px] mt-16 h-[calc(100vh-4rem)] flex flex-col bg-gray-50">
    {{-- Filter Tabs --}}
    <div class="px-8 py-4 border-b border-gray-100 bg-white shrink-0">
        <div class="flex gap-2 overflow-x-auto scrollbar-hide pb-1" id="filter-tabs">
            <button onclick="setFilter('all', this)" class="px-3 py-1.5 rounded-full text-[12px] font-bold transition-colors bg-gray-800 text-white tab-btn">All</button>
            <button onclick="setFilter('pinned', this)" class="px-3 py-1.5 rounded-full text-[12px] font-bold transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200 tab-btn">📌 Pinned</button>
            <button onclick="setFilter('code', this)" class="px-3 py-1.5 rounded-full text-[12px] font-bold transition-colors bg-blue-50 text-blue-700 hover:bg-blue-100 tab-btn border border-blue-100">💻 Code</button>
            <button onclick="setFilter('idea', this)" class="px-3 py-1.5 rounded-full text-[12px] font-bold transition-colors bg-amber-50 text-amber-700 hover:bg-amber-100 tab-btn border border-amber-100">💡 Idea</button>
            <button onclick="setFilter('recipe', this)" class="px-3 py-1.5 rounded-full text-[12px] font-bold transition-colors bg-orange-50 text-orange-700 hover:bg-orange-100 tab-btn border border-orange-100">🍳 Recipe</button>
            <button onclick="setFilter('text', this)" class="px-3 py-1.5 rounded-full text-[12px] font-bold transition-colors bg-sky-50 text-sky-700 hover:bg-sky-100 tab-btn border border-sky-100">📝 Text</button>
            <button onclick="setFilter('list', this)" class="px-3 py-1.5 rounded-full text-[12px] font-bold transition-colors bg-green-50 text-green-700 hover:bg-green-100 tab-btn border border-green-100">✅ List</button>
        </div>
    </div>

    {{-- Main Container (Grid + AI Sidebar) --}}
    <div class="flex-1 relative overflow-hidden flex">
        
        {{-- Notes Grid --}}
        <div class="flex-1 overflow-y-auto p-8" id="notes-container">
            @if($notes->count() === 0)
            <div class="flex flex-col items-center justify-center h-full text-center">
                <div class="w-20 h-20 bg-indigo-50 rounded-full flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-indigo-300 text-[40px]">note_stack</span>
                </div>
                <h3 class="font-bold text-gray-700 text-lg mb-1">No notes yet</h3>
                <p class="text-gray-400 text-sm mb-4 max-w-sm">Capture your ideas, code snippets, or recipes. The AI will organize them for you.</p>
                <button onclick="openNoteModal()" class="px-5 py-2 bg-indigo-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-200">Create First Note</button>
            </div>
            @else
            
            {{-- Grid Layout --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($notes as $note)
                    @php
                        // UI Config based on AI Category
                        $cat = $note->aiResult ? $note->aiResult->category : 'other';
                        $configs = [
                            'code'   => ['icon'=>'💻', 'color'=>'#e8f4fd', 'text'=>'text-blue-700', 'bg'=>'bg-blue-50', 'border'=>'border-blue-100'],
                            'idea'   => ['icon'=>'💡', 'color'=>'#fffbea', 'text'=>'text-amber-700', 'bg'=>'bg-amber-50', 'border'=>'border-amber-100'],
                            'recipe' => ['icon'=>'🍳', 'color'=>'#fef3e8', 'text'=>'text-orange-700', 'bg'=>'bg-orange-50', 'border'=>'border-orange-100'],
                            'poem'   => ['icon'=>'📖', 'color'=>'#f3e8ff', 'text'=>'text-purple-700', 'bg'=>'bg-purple-50', 'border'=>'border-purple-100'],
                            'text'   => ['icon'=>'📝', 'color'=>'#f0f9ff', 'text'=>'text-sky-700', 'bg'=>'bg-sky-50', 'border'=>'border-sky-100'],
                            'list'   => ['icon'=>'✅', 'color'=>'#f0fdf4', 'text'=>'text-green-700', 'bg'=>'bg-green-50', 'border'=>'border-green-100'],
                            'summary'=> ['icon'=>'📚', 'color'=>'#fdf2f8', 'text'=>'text-pink-700', 'bg'=>'bg-pink-50', 'border'=>'border-pink-100'],
                            'other'  => ['icon'=>'📌', 'color'=>'#f8fafc', 'text'=>'text-gray-700', 'bg'=>'bg-gray-50', 'border'=>'border-gray-100'],
                        ];
                        $c = $configs[$cat] ?? $configs['other'];
                        $cardBg = $note->color ?: '#ffffff';
                    @endphp
                    
                    <div class="note-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden relative group transition-all hover:shadow-md cursor-pointer flex flex-col justify-between" 
                         style="background-color: {{ $cardBg }}"
                         data-id="{{ $note->id }}"
                         data-category="{{ $cat }}"
                         data-pinned="{{ $note->is_pinned ? 'true' : 'false' }}"
                         onclick="window.location.href='{{ route('dashboard.notes.show', $note->id) }}'">
                         
                        {{-- Top color strip based on category --}}
                        <div class="h-1.5 w-full" style="background-color: {{ $c['color'] }}"></div>
                        
                        <div class="p-5">
                            {{-- Header --}}
                            <div class="flex justify-between items-start mb-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $c['bg'] }} {{ $c['text'] }} {{ $c['border'] }} border">
                                    {{ $c['icon'] }} {{ $cat }}
                                </span>
                                
                                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button onclick="event.stopPropagation(); togglePin({{ $note->id }})" class="p-1 rounded hover:bg-gray-100 text-gray-400 {{ $note->is_pinned ? 'text-indigo-600 opacity-100' : '' }}" title="Pin Note">
                                        <span class="material-symbols-outlined text-[16px]" style="{{ $note->is_pinned ? 'font-variation-settings: \'FILL\' 1' : '' }}">push_pin</span>
                                    </button>
                                    <button onclick="event.stopPropagation(); deleteNote({{ $note->id }})" class="p-1 rounded hover:bg-red-50 text-gray-400 hover:text-red-500" title="Delete">
                                        <span class="material-symbols-outlined text-[16px]">delete</span>
                                    </button>
                                </div>
                            </div>
                            
                            {{-- Content --}}
                            <h3 class="font-bold text-gray-800 text-[15px] mb-2 note-title">{{ $note->title }}</h3>
                            <div class="text-[12.5px] text-gray-600 leading-relaxed mb-4 line-clamp-4 note-content whitespace-pre-wrap">{{ $note->content }}</div>
                            
                            {{-- AI Summary Area --}}
                            @if($note->aiResult && $note->aiResult->summary)
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-center gap-1.5 mb-2">
                                    <span class="material-symbols-outlined text-[14px] text-indigo-500" style="font-variation-settings:'FILL' 1">auto_awesome</span>
                                    <span class="text-[10px] font-bold text-indigo-600 uppercase">AI Summary</span>
                                </div>
                                <p class="text-[11.5px] text-gray-600 italic leading-relaxed">{{ $note->aiResult->summary }}</p>
                                
                                @if($note->aiResult->keywords)
                                <div class="flex flex-wrap gap-1 mt-3">
                                    @foreach($note->aiResult->keywords as $kw)
                                    <span class="px-1.5 py-0.5 bg-gray-100 text-gray-500 rounded text-[9px] font-semibold">{{ $kw }}</span>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                            @endif
                            
                            {{-- Action Bar --}}
                            <div class="mt-4 flex gap-2 pt-1" onclick="event.stopPropagation()">
                                <button onclick="openAIAnalysis({{ $note->id }})" class="flex-1 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg text-[11px] font-bold hover:bg-indigo-100 transition-colors flex items-center justify-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">bolt</span> Analyze
                                </button>
                                <button onclick="convertToProject({{ $note->id }}, '{{ addslashes($note->title) }}')" 
                                    class="flex-1 py-1.5 bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-lg text-[11px] font-bold hover:opacity-90 transition-opacity flex items-center justify-center gap-1 shadow-sm"
                                    title="Convert note to a full AI-generated project with phases &amp; tasks">
                                    <span class="material-symbols-outlined text-[14px]">account_tree</span> → Project
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif
        </div>
        
        {{-- AI Sidebar (Hidden by default) --}}
        <div id="ai-sidebar" class="absolute top-0 right-0 bottom-0 w-[350px] bg-white border-l border-gray-100 shadow-[-4px_0_15px_-3px_rgba(0,0,0,0.05)] transform translate-x-full transition-transform duration-300 flex flex-col z-20 overflow-y-auto">
            <div class="h-16 border-b border-gray-100 flex items-center justify-between px-5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white shrink-0">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings:'FILL' 1">auto_awesome</span>
                    <h3 class="font-bold text-[14px]">AI Analysis</h3>
                </div>
                <button onclick="closeAIAnalysis()" class="p-1 rounded-lg hover:bg-white/20 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
            
            <div class="flex-1 overflow-y-auto p-5" id="ai-sidebar-content">
                {{-- Content injected via JS --}}
                <div class="flex flex-col items-center justify-center h-full text-gray-400">
                    <span class="material-symbols-outlined text-[30px] animate-pulse">hourglass_empty</span>
                    <p class="text-[12px] mt-2 font-medium">Analyzing note...</p>
                </div>
            </div>
        </div>
    </div>
</main>

{{-- Note Modal --}}
<div id="note-modal" class="hidden fixed inset-0 z-[1000] flex items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" onclick="closeNoteModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 overflow-hidden flex flex-col max-h-[85vh]">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 shrink-0">
            <h3 class="font-bold text-gray-800" id="modal-title">New Smart Note</h3>
            <div class="flex items-center gap-2">
                {{-- Color picker --}}
                <input type="color" id="note-color" value="#ffffff" class="w-6 h-6 p-0 border-0 rounded cursor-pointer" title="Card Color">
                <button onclick="closeNoteModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 text-gray-500">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
        </div>
        
        <div class="p-6 flex-1 overflow-y-auto">
            <input type="hidden" id="note-id">
            <input type="text" id="note-title-input" placeholder="Note Title..." class="w-full text-xl font-bold border-0 border-b-2 border-transparent hover:border-gray-100 focus:border-indigo-500 focus:ring-0 px-0 py-2 mb-4 transition-colors placeholder-gray-300">
            <textarea id="note-content-input" placeholder="Write something brilliant... The AI will figure out the rest." class="w-full min-h-[300px] text-[14px] leading-relaxed border-0 focus:ring-0 px-0 resize-none placeholder-gray-300" oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"></textarea>
        </div>
        
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-between shrink-0">
            <p class="text-[11px] text-gray-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">info</span> Markdown supported
            </p>
            <div class="flex gap-2">
                <button onclick="saveNote(false)" id="btn-save-note" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-[13px] font-bold hover:bg-gray-50 transition-colors shadow-sm">
                    Save Only
                </button>
                <button onclick="saveNote(true)" id="btn-save-analyze" class="px-5 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg text-[13px] font-bold hover:opacity-90 transition-opacity shadow-md flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings:'FILL' 1">auto_awesome</span> Save & Analyze
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Convert to Project Loading Modal --}}
<div id="convert-modal" class="hidden fixed inset-0 z-[2000] flex items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 p-8 text-center">
        <div class="w-16 h-16 bg-gradient-to-br from-violet-100 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-indigo-600 text-[32px] animate-spin">sync</span>
        </div>
        <h3 class="font-bold text-gray-800 text-lg mb-2">Creating Project with AI</h3>
        <p class="text-gray-500 text-sm" id="convert-status">Analyzing note and generating project structure...</p>
        <div class="mt-4 h-1.5 bg-gray-100 rounded-full overflow-hidden">
            <div class="h-full bg-gradient-to-r from-violet-500 to-indigo-500 rounded-full animate-pulse" style="width:70%"></div>
        </div>
    </div>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
const notesData = @json($notes);

// Filter logic
function setFilter(type, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.className = 'px-3 py-1.5 rounded-full text-[12px] font-bold transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200 tab-btn';
    });
    btn.className = 'px-3 py-1.5 rounded-full text-[12px] font-bold transition-colors bg-gray-800 text-white tab-btn';
    
    document.querySelectorAll('.note-card').forEach(card => {
        if(type === 'all') card.style.display = 'block';
        else if(type === 'pinned') card.style.display = card.dataset.pinned === 'true' ? 'block' : 'none';
        else card.style.display = card.dataset.category === type ? 'block' : 'none';
    });
}

function filterNotes() {
    const q = document.getElementById('search-notes').value.toLowerCase();
    document.querySelectorAll('.note-card').forEach(card => {
        const title = card.querySelector('.note-title').textContent.toLowerCase();
        const content = card.querySelector('.note-content').textContent.toLowerCase();
        card.style.display = (title.includes(q) || content.includes(q)) ? 'block' : 'none';
    });
}

// Modal Logic
function openNoteModal(id = null) {
    document.getElementById('note-modal').classList.remove('hidden');
    const titleInp = document.getElementById('note-title-input');
    const contentInp = document.getElementById('note-content-input');
    const idInp = document.getElementById('note-id');
    const colorInp = document.getElementById('note-color');
    
    if(id) {
        const note = notesData.find(n => n.id == id);
        idInp.value = id;
        titleInp.value = note.title;
        contentInp.value = note.content;
        colorInp.value = note.color || '#ffffff';
        document.getElementById('modal-title').textContent = 'Edit Note';
    } else {
        idInp.value = '';
        titleInp.value = '';
        contentInp.value = '';
        colorInp.value = '#ffffff';
        document.getElementById('modal-title').textContent = 'New Smart Note';
    }
    setTimeout(() => titleInp.focus(), 100);
}

function closeNoteModal() {
    document.getElementById('note-modal').classList.add('hidden');
}

function saveNote(analyzeAfter = false) {
    const id = document.getElementById('note-id').value;
    const title = document.getElementById('note-title-input').value.trim();
    const content = document.getElementById('note-content-input').value.trim();
    const color = document.getElementById('note-color').value;
    
    if(!title || !content) { showToast('Title and content required', true); return; }
    
    const btn1 = document.getElementById('btn-save-note');
    const btn2 = document.getElementById('btn-save-analyze');
    btn1.disabled = true; btn2.disabled = true;
    btn1.textContent = 'Saving...';
    
    const url = id ? `/dashboard/notes/${id}` : '/dashboard/notes';
    const method = id ? 'PUT' : 'POST';
    
    fetch(url, {
        method: method,
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
        body: JSON.stringify({title, content, color})
    }).then(r=>r.json()).then(d => {
        if(d.success) {
            closeNoteModal();
            if(analyzeAfter && d.note) {
                openAIAnalysis(d.note.id);
            } else {
                window.location.reload();
            }
        }
    }).catch(()=>showToast('Save failed', true))
    .finally(()=>{
        btn1.disabled = false; btn2.disabled = false;
        btn1.textContent = 'Save Only';
    });
}

// Action logic
function deleteNote(id) {
    if(!confirm('Delete this note?')) return;
    fetch(`/dashboard/notes/${id}`, {
        method: 'DELETE',
        headers: {'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    }).then(r=>r.json()).then(d=>{
        if(d.success) window.location.reload();
    });
}

function togglePin(id) {
    fetch(`/dashboard/notes/${id}/pin`, {
        method: 'PATCH',
        headers: {'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    }).then(r=>r.json()).then(d=>{
        if(d.success) window.location.reload();
    });
}

// AI Sidebar Logic
function openAIAnalysis(noteId) {
    const sidebar = document.getElementById('ai-sidebar');
    sidebar.classList.remove('translate-x-full');
    const contentArea = document.getElementById('ai-sidebar-content');
    
    contentArea.innerHTML = `
        <div class="flex flex-col items-center justify-center h-full text-indigo-400">
            <span class="material-symbols-outlined text-[30px] animate-spin">sync</span>
            <p class="text-[12px] mt-3 font-bold">AI is analyzing...</p>
        </div>
    `;
    
    fetch(`/dashboard/notes/${noteId}/analyze`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    }).then(r=>r.json()).then(d => {
        if(d.success && d.result) {
            const res = d.result;
            let html = `
                <div class="mb-5">
                    <span class="px-2 py-1 bg-indigo-50 text-indigo-700 rounded text-[11px] font-bold uppercase border border-indigo-100">
                        Type: ${res.category}
                    </span>
                </div>
                
                <div class="mb-5">
                    <h4 class="text-[12px] font-bold text-gray-800 mb-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-gray-400">short_text</span> Summary
                    </h4>
                    <p class="text-[13px] text-gray-600 leading-relaxed bg-gray-50 p-3 rounded-xl">${res.summary || 'No summary available.'}</p>
                </div>
            `;
            
            if(res.keywords && res.keywords.length > 0) {
                html += `
                <div class="mb-5">
                    <h4 class="text-[12px] font-bold text-gray-800 mb-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-gray-400">label</span> Keywords
                    </h4>
                    <div class="flex flex-wrap gap-1.5">
                        ${res.keywords.map(k => `<span class="px-2 py-1 bg-white border border-gray-200 shadow-sm text-gray-600 rounded-lg text-[11px] font-semibold">${k}</span>`).join('')}
                    </div>
                </div>`;
            }
            
            if(res.actions && res.actions.length > 0) {
                html += `
                <div class="mb-5">
                    <h4 class="text-[12px] font-bold text-gray-800 mb-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-gray-400">format_list_bulleted</span> Extracted Actions
                    </h4>
                    <ul class="space-y-2">
                        ${res.actions.map(a => `
                            <li class="flex items-start gap-2 bg-gray-50 p-2.5 rounded-lg border border-gray-100">
                                <span class="material-symbols-outlined text-[14px] text-indigo-500 mt-0.5">check_circle</span>
                                <span class="text-[12px] text-gray-700 leading-tight">${a}</span>
                            </li>
                        `).join('')}
                    </ul>
                    
                    <button onclick="convertToProject(${noteId}, '${notesData.find(n=>n.id==noteId)?.title || ''}')" 
                        class="w-full mt-4 py-2.5 bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-xl text-[12px] font-bold hover:opacity-90 transition-opacity shadow-lg flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[16px]" style="font-variation-settings:'FILL' 1">account_tree</span>
                        Convert to Full Project
                    </button>
                </div>`;
            }
            
            html += `<button onclick="window.location.reload()" class="w-full mt-2 py-2 bg-indigo-50 text-indigo-700 rounded-xl text-[12px] font-bold hover:bg-indigo-100 transition-colors">Done (Refresh Grid)</button>`;
            
            contentArea.innerHTML = html;
        } else {
            contentArea.innerHTML = `<p class="text-red-500 text-sm">Analysis failed. API key missing or error.</p>`;
        }
    }).catch(()=>{
        contentArea.innerHTML = `<p class="text-red-500 text-sm">Connection error.</p>`;
    });
}

function closeAIAnalysis() {
    document.getElementById('ai-sidebar').classList.add('translate-x-full');
}

function generateTasks(noteId) {
    if(!confirm('Extract tasks from this note?')) return;
    showToast('Extracting tasks with AI...', false);
    
    fetch(`/dashboard/notes/${noteId}/generate-tasks`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    }).then(r=>r.json()).then(d => {
        if(d.success) {
            showToast(d.message);
            setTimeout(() => {
                window.location.href = '/dashboard/tasks';
            }, 1500);
        } else {
            showToast(d.message || 'Failed to extract tasks', true);
        }
    }).catch(()=>showToast('Error generating tasks', true));
}

function convertToProject(noteId, noteTitle) {
    if(!confirm(`Convert "${noteTitle}" into a full AI-generated project with phases and tasks?`)) return;
    
    // Show loading modal
    document.getElementById('convert-modal').classList.remove('hidden');
    document.getElementById('convert-status').textContent = 'AI is analyzing your note and building the project structure...';
    
    fetch(`/dashboard/notes/${noteId}/convert-to-project`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
    }).then(r=>r.json()).then(d => {
        document.getElementById('convert-modal').classList.add('hidden');
        if(d.success) {
            showToast(d.message);
            setTimeout(() => {
                window.location.href = d.project_url;
            }, 1000);
        } else {
            showToast(d.message || 'Conversion failed', true);
        }
    }).catch(()=>{
        document.getElementById('convert-modal').classList.add('hidden');
        showToast('Connection error during conversion', true);
    });
}

// Toast
function showToast(msg, isError=false) {
    let toast = document.getElementById('toast');
    if(!toast) {
        toast = document.createElement('div');
        toast.id = 'toast';
        toast.className = 'fixed bottom-5 right-5 px-4 py-2.5 rounded-xl text-[13px] font-bold shadow-xl transition-opacity z-[9999]';
        document.body.appendChild(toast);
    }
    toast.className = `fixed bottom-5 right-5 px-4 py-2.5 rounded-xl text-[13px] font-bold shadow-xl transition-opacity z-[9999] ${isError?'bg-red-600 text-white':'bg-gray-900 text-white'}`;
    toast.textContent = msg;
    toast.style.opacity = '1';
    setTimeout(() => toast.style.opacity = '0', 3000);
}
</script>
@endsection
