@extends('layouts.dashboard')
@section('title', 'Edit Project - ' . $project->title)

@section('topnav')
<header class="fixed top-0 right-0 left-[260px] h-16 bg-white border-b border-[#c7c4d7]/50 flex justify-between items-center px-8 z-40 shadow-sm">
    <div class="flex items-center gap-3">
        <a href="{{ route('dashboard.projects.index') }}" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors">
            <span class="material-symbols-outlined text-gray-500">arrow_back</span>
        </a>
        <div>
            <h2 class="font-bold text-gray-800 text-[16px] leading-none">Edit Project</h2>
            <p class="text-on-surface-variant text-[11px] mt-0.5">Modify project details, sprints & tasks</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('dashboard.projects.index') }}" class="px-4 py-2 border border-gray-200 rounded-xl text-gray-500 text-[13px] font-medium hover:bg-gray-50 transition-colors">Cancel</a>
        <button form="project-form" type="submit" class="px-6 py-2 bg-[#4648d4] text-white rounded-xl text-[13px] font-bold shadow-sm hover:opacity-90 active:scale-95 transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">save</span>
            Save Changes
        </button>
    </div>
</header>
@endsection

@section('content')
<main class="flex-1 ml-[260px] pt-16 h-screen overflow-y-auto bg-[#f5f6fa]">
<div class="p-8 min-h-full">

{{-- Error messages --}}
@if ($errors->any())
<div class="max-w-7xl mx-auto mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 px-5 py-4 rounded-xl flex items-start gap-3">
    <span class="material-symbols-outlined mt-0.5">error</span>
    <ul class="space-y-1 text-sm">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
</div>
@endif

<form id="project-form" action="{{ route('dashboard.projects.update', $project->id) }}" method="POST" class="max-w-7xl mx-auto">
@csrf
@method('PUT')

{{-- ── Section label helper styles ─────────────── --}}
<style>
    .sec-card { background:#fff; border-radius:16px; border:1px solid #e8e9f0; box-shadow:0 1px 6px rgba(0,0,0,.04); }
    .field-label { display:block; font-size:11px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; color:#767586; margin-bottom:6px; }
    .field-input { width:100%; padding:11px 14px; border-radius:10px; border:1.5px solid #e0e0e8; font-size:13.5px; outline:none; transition:border .2s,box-shadow .2s; background:#fafafa; color:#191c1e; }
    .field-input:focus { border-color:#4648d4; box-shadow:0 0 0 3px rgba(70,72,212,.12); background:#fff; }
    .sec-header { display:flex; align-items:center; gap:10px; padding-bottom:16px; margin-bottom:20px; border-bottom:1px solid #f0f0f5; }
    .sec-icon { width:32px; height:32px; border-radius:10px; display:flex; align-items:center; justify-content:center; }
    .badge-status { display:inline-flex; align-items:center; padding:3px 10px; border-radius:999px; font-size:10px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; }
</style>

{{-- ─────────────────────────────────────────────────────
    ROW 1: Project Details + Team
──────────────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- Project Details --}}
    <div class="lg:col-span-2 sec-card p-6">
        <div class="sec-header">
            <div class="sec-icon" style="background:#ede9ff">
                <span class="material-symbols-outlined text-[#4648d4] text-[18px]">description</span>
            </div>
            <h3 class="font-semibold text-gray-800 text-[15px]">Project Details</h3>
        </div>

        <div class="mb-4">
            <label class="field-label">Project Name <span class="text-red-500">*</span></label>
            <input name="title" value="{{ old('title', $project->title) }}" required placeholder="e.g., Quantum Redesign 2024" class="field-input"/>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="field-label">Status</label>
                <select name="status" class="field-input" style="cursor:pointer">
                    <option value="planning"  {{ old('status', $project->status)=='planning'  ? 'selected':'' }}>📋 Planning</option>
                    <option value="active"    {{ old('status', $project->status)=='active'    ? 'selected':'' }}>🚀 Active</option>
                    <option value="on_hold"   {{ old('status', $project->status)=='on_hold'   ? 'selected':'' }}>⏸ On Hold</option>
                    <option value="completed" {{ old('status', $project->status)=='completed' ? 'selected':'' }}>✅ Completed</option>
                </select>
            </div>
            <div>
                <label class="field-label">Priority</label>
                <select name="priority" class="field-input" style="cursor:pointer">
                    <option value="Low"    {{ old('priority', $project->priority)=='Low'    ? 'selected':'' }}>🟢 Low</option>
                    <option value="Medium" {{ old('priority', $project->priority)=='Medium' ? 'selected':'' }}>🟡 Medium</option>
                    <option value="High"   {{ old('priority', $project->priority)=='High'   ? 'selected':'' }}>🔴 High</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="field-label">Start Date</label>
                <input name="start_date" type="date" value="{{ old('start_date', $project->start_date ? $project->start_date->format('Y-m-d') : '') }}" class="field-input"/>
            </div>
            <div>
                <label class="field-label">End Date</label>
                <input name="end_date" type="date" value="{{ old('end_date', $project->end_date ? $project->end_date->format('Y-m-d') : '') }}" class="field-input"/>
            </div>
        </div>

        <div>
            <label class="field-label">Description</label>
            <textarea name="description" rows="3" placeholder="Briefly describe the goals and scope…" class="field-input" style="resize:none">{{ old('description', $project->description) }}</textarea>
        </div>
    </div>

    {{-- Team Members --}}
    <div class="sec-card p-6 flex flex-col">
        <div class="sec-header" style="justify-content:space-between">
            <div style="display:flex;align-items:center;gap:10px">
                <div class="sec-icon" style="background:#e8f5e9">
                    <span class="material-symbols-outlined text-[18px]" style="color:#2e7d32">group</span>
                </div>
                <h3 class="font-semibold text-gray-800 text-[15px]">Team Members</h3>
            </div>
            <button type="button" onclick="openMemberModal()"
                style="width:28px;height:28px;border-radius:999px;background:#ede9ff;display:flex;align-items:center;justify-content:center;border:none;cursor:pointer;transition:.2s"
                onmouseover="this.style.background='#4648d4';this.querySelector('span').style.color='#fff'"
                onmouseout="this.style.background='#ede9ff';this.querySelector('span').style.color='#4648d4'">
                <span class="material-symbols-outlined text-[16px]" style="color:#4648d4">add</span>
            </button>
        </div>

        <div id="team-list" class="flex-1 space-y-1 min-h-[100px]">
            <div id="team-empty" class="flex flex-col items-center justify-center py-8 text-center">
                <span class="material-symbols-outlined text-4xl text-gray-300 mb-2">group_add</span>
                <p class="text-[12px] text-gray-400 mb-3">No team members added yet</p>
                <button type="button" onclick="openMemberModal()" class="text-[#4648d4] text-[12px] font-semibold hover:underline">+ Add members</button>
            </div>
        </div>

        <div id="member-inputs"></div>

        <div class="pt-4 mt-4" style="border-top:1px solid #f0f0f5">
            <div onclick="openMemberModal()" style="display:flex;align-items:center;gap:8px;padding:8px 12px;border-radius:10px;cursor:pointer;color:#4648d4;font-size:12px;font-weight:600;transition:.2s" onmouseover="this.style.background='#ede9ff'" onmouseout="this.style.background='transparent'">
                <span class="material-symbols-outlined text-[16px]">mail</span>
                Invite via Email
            </div>
        </div>
    </div>
</div>

{{-- ─────────────────────────────────────────────────────
    ROW 2: Sprint Planning
──────────────────────────────────────────────────────── --}}
<div class="mb-8">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div style="display:flex;align-items:center;gap:10px">
            <div class="sec-icon" style="background:#fff3e0">
                <span class="material-symbols-outlined text-[18px]" style="color:#904900">view_timeline</span>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 text-[15px]">Sprint Planning</h3>
                <p class="text-[11px] text-gray-400">Add sprints and assign tasks to team members</p>
            </div>
        </div>
        <button type="button" onclick="addSprint()"
            style="display:flex;align-items:center;gap:6px;padding:9px 20px;background:#4648d4;color:#fff;border:none;border-radius:12px;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 2px 8px rgba(70,72,212,.3);transition:.2s"
            onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Add Sprint
        </button>
    </div>

    {{-- Sprints container --}}
    <div id="sprints-container" class="space-y-5"></div>

    {{-- Empty state --}}
    <div id="sprints-empty" class="sec-card" style="padding:56px 24px;text-align:center">
        <div style="width:64px;height:64px;background:#f0f0f8;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
            <span class="material-symbols-outlined text-4xl text-gray-300">sprint</span>
        </div>
        <h4 class="font-semibold text-gray-700 mb-1">No Sprints Yet</h4>
        <p class="text-[12px] text-gray-400 mb-5">Plan your timeline by adding sprints with tasks.</p>
        <button type="button" onclick="addSprint()"
            style="display:inline-flex;align-items:center;gap:6px;padding:10px 24px;background:#4648d4;color:#fff;border:none;border-radius:12px;font-size:13px;font-weight:700;cursor:pointer;transition:.2s"
            onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Add First Sprint
        </button>
    </div>
</div>

</form>
</div>

<!-- Floating AI Assistant Button -->
<div style="position:fixed;bottom:24px;right:24px;z-index:999;display:flex;flex-direction:column;align-items:flex-end;gap:16px">
    <!-- AI Chat Interface (Initially Hidden) -->
    <div id="ai-chat" style="display:none;width:360px;background:#fff;border-radius:20px;box-shadow:0 12px 40px rgba(0,0,0,0.15);border:1px solid #c0c1ff;overflow:hidden;flex-direction:column">
        <div style="background:#4648d4;padding:16px;display:flex;align-items:center;justify-content:between;color:#fff">
            <div style="display:flex;align-items:center;gap:12px">
                <div style="width:32px;height:32px;background:rgba(255,255,255,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center">
                    <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1">smart_toy</span>
                </div>
                <div style="text-align:left">
                    <p style="font-size:13px;font-weight:700;margin:0">TaskForge AI Assistant</p>
                    <p style="font-size:10px;margin:0;opacity:0.8">Connected & Ready</p>
                </div>
            </div>
            <button type="button" onclick="toggleAIChat()" style="margin-left:auto;background:transparent;border:none;color:#fff;cursor:pointer">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div style="height:320px;padding:16px;overflow-y:auto;background:#f7f9fb;display:flex;flex-direction:column;gap:16px">
            <div style="background:#eceef0;border-radius:12px;padding:12px;font-size:12px;color:#464554;max-width:85%;text-align:left">
                Hello! I can help you generate Sprints and Tasks automatically based on your project description. 
                <br><br>
                <strong>Try:</strong> "Generate a 4-week development plan for a fintech mobile app redesign."
            </div>
        </div>
        <div style="padding:16px;background:#fff;border-top:1px solid #eceef0;display:flex;gap:8px">
            <input type="text" placeholder="Type your prompt..." style="flex:1;background:#eceef0;border:none;padding:10px 16px;border-radius:999px;font-size:12px;outline:none"/>
            <button type="button" style="width:36px;height:36px;background:#4648d4;color:#fff;border:none;border-radius:999px;display:flex;align-items:center;justify-content:center;cursor:pointer">
                <span class="material-symbols-outlined" style="font-size:18px">send</span>
            </button>
        </div>
    </div>
    <!-- FAB Button -->
    <button type="button" onclick="toggleAIChat()" style="width:64px;height:64px;background:#4648d4;border-radius:999px;border:none;box-shadow:0 8px 24px rgba(70,72,212,0.3);display:flex;align-items:center;justify-content:center;color:#fff;cursor:pointer;position:relative transition:transform 0.3s" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
        <span class="material-symbols-outlined text-3xl" style="font-variation-settings:'FILL' 1">smart_toy</span>
        <span style="position:absolute;top:-4px;left:-4px;background:#ba1a1a;color:#fff;font-size:9px;font-weight:750;padding:2px 6px;border-radius:999px;border:2px solid #fff">AI</span>
    </button>
</div>

<script>
function toggleAIChat() {
    const chat = document.getElementById('ai-chat');
    chat.style.display = chat.style.display === 'none' ? 'flex' : 'none';
}
</script>
</main>

{{-- ═══════════════════ MEMBER MODAL ═══════════════════ --}}
<div id="member-modal" style="display:none;position:fixed;inset:0;z-index:1000;align-items:center;justify-content:center">
    <div style="position:absolute;inset:0;background:rgba(0,0,0,.45);backdrop-filter:blur(4px)" onclick="closeMemberModal()"></div>
    <div style="position:relative;background:#fff;border-radius:20px;box-shadow:0 24px 60px rgba(0,0,0,.15);width:100%;max-width:440px;margin:16px;overflow:hidden">
        <div style="background:linear-gradient(135deg,#4648d4,#5b598c);padding:20px 24px;display:flex;align-items:center;justify-content:space-between;color:#fff">
            <div style="display:flex;align-items:center;gap:10px">
                <span class="material-symbols-outlined">person_add</span>
                <h3 style="font-size:15px;font-weight:700">Add Team Member</h3>
            </div>
            <button type="button" onclick="closeMemberModal()" style="width:32px;height:32px;border-radius:999px;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <div style="padding:20px 24px">
            <div style="position:relative;margin-bottom:14px">
                <span class="material-symbols-outlined" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#aaa;font-size:20px">search</span>
                <input id="member-search" type="text" placeholder="Search by email…" oninput="filterMembers(this.value)"
                    style="width:100%;padding:11px 14px 11px 38px;border-radius:10px;border:1.5px solid #e0e0e8;font-size:13px;outline:none;box-sizing:border-box"/>
            </div>
            <div id="member-results" style="max-height:260px;overflow-y:auto;display:flex;flex-direction:column;gap:4px"></div>
            <p id="member-no-results" style="display:none;text-align:center;color:#aaa;font-size:12px;padding:16px 0">No users found.</p>
        </div>
        <div style="padding:0 24px 20px">
            <button type="button" onclick="closeMemberModal()" style="width:100%;padding:12px;background:#4648d4;color:#fff;border:none;border-radius:12px;font-size:13px;font-weight:700;cursor:pointer">Done</button>
        </div>
    </div>
</div>

{{-- ═══════════════════ TASK MODAL ═══════════════════ --}}
<div id="task-modal" style="display:none;position:fixed;inset:0;z-index:1000;align-items:center;justify-content:center">
    <div style="position:absolute;inset:0;background:rgba(0,0,0,.45);backdrop-filter:blur(4px)" onclick="closeTaskModal()"></div>
    <div style="position:relative;background:#fff;border-radius:20px;box-shadow:0 24px 60px rgba(0,0,0,.15);width:100%;max-width:500px;margin:16px;overflow:hidden">
        <div style="background:linear-gradient(135deg,#4648d4,#904900);padding:20px 24px;display:flex;align-items:center;justify-content:space-between;color:#fff">
            <div style="display:flex;align-items:center;gap:10px">
                <span class="material-symbols-outlined">task_alt</span>
                <h3 style="font-size:15px;font-weight:700">Add Task to Sprint</h3>
            </div>
            <button type="button" onclick="closeTaskModal()" style="width:32px;height:32px;border-radius:999px;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <div style="padding:20px 24px;display:flex;flex-direction:column;gap:14px">
            <div>
                <label class="field-label">Task Title <span style="color:#ba1a1a">*</span></label>
                <input id="task-title-input" type="text" placeholder="e.g., Design core system architecture" class="field-input" style="width:100%;box-sizing:border-box"/>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div>
                    <label class="field-label">Priority</label>
                    <select id="task-priority-input" class="field-input" style="cursor:pointer">
                        <option value="low">🟢 Low</option>
                        <option value="medium" selected>🟡 Medium</option>
                        <option value="high">🔴 High</option>
                    </select>
                </div>
                <div>
                    <label class="field-label">Status</label>
                    <select id="task-status-input" class="field-input" style="cursor:pointer">
                        <option value="pending">To Do</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="field-label">Assignee</label>
                <select id="task-assignee-input" class="field-input" style="cursor:pointer">
                    <option value="">— Unassigned —</option>
                </select>
                <p id="task-assignee-hint" style="font-size:11px;color:#aaa;margin-top:5px">Add team members first to assign tasks.</p>
            </div>
            <div>
                <label class="field-label">Due Date</label>
                <input id="task-due-input" type="date" class="field-input" style="width:100%;box-sizing:border-box"/>
            </div>
        </div>
        <div style="padding:0 24px 20px;display:flex;gap:10px">
            <button type="button" onclick="closeTaskModal()" style="flex:1;padding:12px;border:1.5px solid #e0e0e8;background:#fff;border-radius:12px;font-size:13px;font-weight:600;cursor:pointer">Cancel</button>
            <button type="button" onclick="confirmAddTask()" style="flex:1;padding:12px;background:#4648d4;color:#fff;border:none;border-radius:12px;font-size:13px;font-weight:700;cursor:pointer">Add Task</button>
        </div>
    </div>
</div>

<script>
// ─── State ──────────────────────────────────────────────────
let sprintCount = 0;
let activeSprintIdx = null;
let teamMembers = [];
const allUsers = @json(\App\Models\User::select('id','name','email')->get());

// ─── TEAM MEMBERS ───────────────────────────────────────────
function openMemberModal() {
    const m = document.getElementById('member-modal');
    m.style.display = 'flex';
    document.getElementById('member-search').value = '';
    renderMemberResults([]);
    setTimeout(() => document.getElementById('member-search').focus(), 100);
}
function closeMemberModal() {
    document.getElementById('member-modal').style.display = 'none';
}
function filterMembers(q) {
    q = q.trim().toLowerCase();
    if (!q) {
        renderMemberResults([]);
        return;
    }
    const filtered = allUsers.filter(u =>
        u.email.toLowerCase().includes(q)
    );
    renderMemberResults(filtered);
}
function renderMemberResults(users) {
    const c = document.getElementById('member-results');
    const nr = document.getElementById('member-no-results');
    if (!users.length) { c.innerHTML = ''; nr.style.display = 'block'; return; }
    nr.style.display = 'none';
    const selectedIds = teamMembers.map(m => m.id);
    c.innerHTML = users.map(u => {
        const added = selectedIds.includes(u.id);
        const ini = initials(u.name);
        return `<div style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border-radius:10px;transition:.2s" onmouseover="this.style.background='#f5f5fb'" onmouseout="this.style.background='transparent'">
            <div style="display:flex;align-items:center;gap:10px">
                <div style="width:36px;height:36px;border-radius:999px;background:#ede9ff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#4648d4">${ini}</div>
                <div>
                    <p style="font-size:13px;font-weight:600;color:#191c1e">${esc(u.name)}</p>
                    <p style="font-size:11px;color:#767586">${esc(u.email)}</p>
                </div>
            </div>
            <button type="button" onclick="toggleMember(${u.id},'${esc(u.name)}','${ini}')"
                style="padding:6px 14px;border-radius:8px;border:none;font-size:11px;font-weight:700;cursor:pointer;transition:.2s;${added ? 'background:#ffdad6;color:#ba1a1a' : 'background:#4648d4;color:#fff'}">
                ${added ? 'Remove' : 'Add'}
            </button>
        </div>`;
    }).join('');
}
function toggleMember(id, name, ini) {
    const idx = teamMembers.findIndex(m => m.id === id);
    if (idx > -1) teamMembers.splice(idx, 1);
    else teamMembers.push({ id, name, ini });
    renderTeamList();
    filterMembers(document.getElementById('member-search').value);
}
function renderTeamList() {
    const list = document.getElementById('team-list');
    const empty = document.getElementById('team-empty');
    const inputs = document.getElementById('member-inputs');
    if (!teamMembers.length) {
        empty.style.display = 'flex';
        list.innerHTML = '';
        list.appendChild(empty);
        inputs.innerHTML = '';
    } else {
        empty.style.display = 'none';
        list.innerHTML = teamMembers.map(m => `
            <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border-radius:10px;transition:.2s" class="team-row" onmouseover="this.style.background='#f5f5fb'" onmouseout="this.style.background='transparent'">
                <div style="display:flex;align-items:center;gap:8px">
                    <div style="width:30px;height:30px;border-radius:999px;background:#ede9ff;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#4648d4">${m.ini}</div>
                    <span style="font-size:13px;font-weight:500;color:#191c1e">${esc(m.name)}</span>
                </div>
                <button type="button" onclick="toggleMember(${m.id},'${esc(m.name)}','${m.ini}')"
                    style="width:22px;height:22px;border-radius:999px;background:transparent;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#ba1a1a;opacity:0;transition:.2s"
                    class="remove-btn">
                    <span class="material-symbols-outlined" style="font-size:14px">close</span>
                </button>
            </div>
        `).join('');
        list.appendChild(empty);
        // show remove on hover
        list.querySelectorAll('.team-row').forEach(r => {
            r.onmouseover = () => { r.style.background='#f5f5fb'; r.querySelector('.remove-btn').style.opacity='1'; };
            r.onmouseout  = () => { r.style.background='transparent'; r.querySelector('.remove-btn').style.opacity='0'; };
        });
        inputs.innerHTML = teamMembers.map(m => `<input type="hidden" name="members[]" value="${m.id}">`).join('');
    }
}

// ─── SPRINTS ────────────────────────────────────────────────
const badgeStyle = {
    planned:   'background:#767586;color:#fff',
    active:    'background:#4648d4;color:#fff',
    completed: 'background:#904900;color:#fff',
};
const badgeLabel = { planned:'Planned', active:'Active', completed:'Completed' };

function addSprintWithData(sprintData = null) {
    document.getElementById('sprints-empty').style.display = 'none';
    const idx = sprintCount++;
    const card = document.createElement('div');
    card.id = `sprint-card-${idx}`;
    card.className = 'sec-card';
    card.style.overflow = 'hidden';
    card.style.opacity = '0';
    card.style.transform = 'translateY(10px)';
    card.style.transition = 'all .3s ease';

    const sName = sprintData ? sprintData.name : '';
    const sStatus = sprintData ? sprintData.status : 'planned';
    const sStart = sprintData ? sprintData.start_date : '';
    const sEnd = sprintData ? sprintData.end_date : '';

    card.innerHTML = `
        <!-- Sprint Header -->
        <div style="background:#f8f8fc;border-bottom:1px solid #efeff5;padding:16px 20px">
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                <span id="sbadge-${idx}" style="${badgeStyle[sStatus]};${badgeCommon()}">${badgeLabel[sStatus]}</span>
                <input type="text" name="sprints[${idx}][name]" required value="${esc(sName)}" placeholder="Sprint name, e.g., Sprint 1: Architecture Phase"
                    style="flex:1;background:transparent;border:none;outline:none;font-size:14px;font-weight:600;color:#191c1e;min-width:180px"
                    placeholder="Sprint name…"/>
                <button type="button" onclick="removeSprint(${idx})"
                    style="margin-left:auto;width:28px;height:28px;border-radius:999px;background:transparent;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.2s;color:#767586"
                    onmouseover="this.style.background='#ffdad6';this.style.color='#ba1a1a'" onmouseout="this.style.background='transparent';this.style.color='#767586'">
                    <span class="material-symbols-outlined" style="font-size:18px">delete</span>
                </button>
            </div>
            <div style="display:flex;align-items:center;gap:16px;margin-top:12px;flex-wrap:wrap">
                <div style="display:flex;align-items:center;gap:8px">
                    <label style="font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#767586">Status</label>
                    <select name="sprints[${idx}][status]" onchange="updateBadge(${idx},this.value)"
                        style="padding:6px 10px;border-radius:8px;border:1.5px solid #e0e0e8;font-size:12px;outline:none;cursor:pointer;background:#fff">
                        <option value="planned" ${sStatus==='planned' ? 'selected' : ''}>Planned</option>
                        <option value="active" ${sStatus==='active' ? 'selected' : ''}>Active</option>
                        <option value="completed" ${sStatus==='completed' ? 'selected' : ''}>Completed</option>
                    </select>
                </div>
                <div style="display:flex;align-items:center;gap:8px">
                    <span class="material-symbols-outlined" style="font-size:16px;color:#767586">calendar_today</span>
                    <input type="date" name="sprints[${idx}][start_date]" value="${sStart}" style="padding:6px 10px;border-radius:8px;border:1.5px solid #e0e0e8;font-size:12px;outline:none"/>
                    <span style="color:#aaa;font-size:13px">→</span>
                    <input type="date" name="sprints[${idx}][end_date]" value="${sEnd}" style="padding:6px 10px;border-radius:8px;border:1.5px solid #e0e0e8;font-size:12px;outline:none"/>
                </div>
            </div>
        </div>

        <!-- Tasks table -->
        <div style="overflow-x:auto">
            <table style="width:100%;border-collapse:collapse;text-align:left">
                <thead>
                    <tr style="background:#fafafc">
                        <th style="${th()}">Task</th>
                        <th style="${th()}">Assignee</th>
                        <th style="${th()}">Priority</th>
                        <th style="${th()}">Status</th>
                        <th style="${th()}">Due</th>
                        <th style="${th()}width:36px"></th>
                    </tr>
                </thead>
                <tbody id="sprint-tasks-${idx}"></tbody>
            </table>
        </div>

        <!-- Add task footer -->
        <div style="padding:12px 20px;background:#fafafc;border-top:1px solid #efeff5">
            <button type="button" onclick="openTaskModal(${idx})"
                style="display:flex;align-items:center;gap:6px;color:#4648d4;font-size:12px;font-weight:700;background:transparent;border:none;cursor:pointer;padding:0">
                <span class="material-symbols-outlined" style="font-size:16px">add_circle</span>
                Add Task
            </button>
        </div>
    `;

    document.getElementById('sprints-container').appendChild(card);
    requestAnimationFrame(() => {
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
    });

    if (sprintData && sprintData.tasks) {
        sprintData.tasks.forEach(t => addTaskToSprintTable(idx, t));
    }
}

function addSprint() {
    addSprintWithData(null);
}

function badgeCommon() {
    return 'padding:3px 12px;border-radius:999px;font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;white-space:nowrap;';
}
function th() {
    return 'padding:10px 18px;font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#767586;border-bottom:1px solid #efeff5;';
}

function removeSprint(idx) {
    const card = document.getElementById(`sprint-card-${idx}`);
    card.style.opacity = '0';
    card.style.transform = 'translateY(-8px)';
    setTimeout(() => {
        card.remove();
        if (!document.getElementById('sprints-container').children.length)
            document.getElementById('sprints-empty').style.display = 'block';
    }, 280);
}

function updateBadge(idx, val) {
    const b = document.getElementById(`sbadge-${idx}`);
    b.style.cssText = badgeStyle[val] + ';' + badgeCommon();
    b.textContent = badgeLabel[val];
}

// ─── TASK MODAL ─────────────────────────────────────────────
const priBadge = { low:'🟢 Low', medium:'🟡 Medium', high:'🔴 High' };
const stLabel  = { pending:'To Do', in_progress:'In Progress', completed:'Completed' };
const stColor  = { pending:'#767586', in_progress:'#4648d4', completed:'#904900' };
const priBg    = { low:'background:#edf7ed;color:#1b5e20', medium:'background:#fff8e1;color:#f57f17', high:'background:#fce4ec;color:#880e4f' };

function openTaskModal(spIdx) {
    activeSprintIdx = spIdx;
    document.getElementById('task-title-input').value = '';
    document.getElementById('task-priority-input').value = 'medium';
    document.getElementById('task-status-input').value = 'pending';
    document.getElementById('task-due-input').value = '';

    const sel = document.getElementById('task-assignee-input');
    sel.innerHTML = '<option value="">— Unassigned —</option>' +
        teamMembers.map(m => `<option value="${m.id}">${esc(m.name)}</option>`).join('');

    const hint = document.getElementById('task-assignee-hint');
    hint.style.display = teamMembers.length ? 'none' : 'block';

    document.getElementById('task-modal').style.display = 'flex';
    setTimeout(() => document.getElementById('task-title-input').focus(), 100);
}
function closeTaskModal() {
    document.getElementById('task-modal').style.display = 'none';
    activeSprintIdx = null;
}
function confirmAddTask() {
    const title    = document.getElementById('task-title-input').value.trim();
    const priority = document.getElementById('task-priority-input').value;
    const status   = document.getElementById('task-status-input').value;
    const due      = document.getElementById('task-due-input').value;
    const sel      = document.getElementById('task-assignee-input');
    const aId      = sel.value;
    const aName    = sel.options[sel.selectedIndex].text;

    const titleInput = document.getElementById('task-title-input');
    if (!title) {
        titleInput.style.borderColor = '#ba1a1a';
        titleInput.style.boxShadow = '0 0 0 3px rgba(186,26,26,.1)';
        titleInput.focus();
        return;
    }
    titleInput.style.borderColor = '';
    titleInput.style.boxShadow = '';

    addTaskToSprintTable(activeSprintIdx, {
        title: title,
        priority: priority,
        status: status,
        due_date: due,
        user_id: aId,
        assignee_name: aId ? aName : null
    });
    closeTaskModal();
}

function addTaskToSprintTable(si, tData) {
    const tbody = document.getElementById(`sprint-tasks-${si}`);
    const ti = tbody.rows.length;

    let aName = tData.assignee_name;
    if (!aName && tData.user_id) {
        const u = allUsers.find(x => x.id == tData.user_id);
        aName = u ? u.name : '— Unassigned —';
    }
    const ini = (tData.user_id && aName && aName !== '— Unassigned —') ? initials(aName) : null;

    const tdBase = 'padding:10px 18px;font-size:13px;border-bottom:1px solid #f5f5fa;';
    const tr = document.createElement('tr');
    tr.style.transition = '.2s';
    tr.onmouseover = () => tr.style.background = '#fafafc';
    tr.onmouseout  = () => tr.style.background = 'transparent';

    tr.innerHTML = `
        <td style="${tdBase}font-weight:500;color:#191c1e">
            ${esc(tData.title)}
            <input type="hidden" name="sprints[${si}][tasks][${ti}][title]"    value="${esc(tData.title)}"/>
            <input type="hidden" name="sprints[${si}][tasks][${ti}][status]"   value="${tData.status}"/>
            <input type="hidden" name="sprints[${si}][tasks][${ti}][priority]" value="${tData.priority}"/>
            <input type="hidden" name="sprints[${si}][tasks][${ti}][due_date]" value="${tData.due_date || ''}"/>
            <input type="hidden" name="sprints[${si}][tasks][${ti}][user_id]"  value="${tData.user_id || ''}"/>
            <input type="hidden" name="sprints[${si}][tasks][${ti}][type]"     value="project"/>
        </td>
        <td style="${tdBase}">
            ${ini
                ? `<div style="display:flex;align-items:center;gap:6px">
                    <div style="width:24px;height:24px;border-radius:999px;background:#ede9ff;display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;color:#4648d4">${ini}</div>
                    <span style="font-size:12px;color:#191c1e">${esc(aName)}</span>
                   </div>`
                : `<span style="font-size:12px;color:#aaa;font-style:italic">Unassigned</span>`}
        </td>
        <td style="${tdBase}">
            <span style="padding:3px 8px;border-radius:6px;font-size:10px;font-weight:700;${priBg[tData.priority]}">${priBadge[tData.priority]}</span>
        </td>
        <td style="${tdBase}">
            <span style="font-size:12px;font-weight:600;color:${stColor[tData.status]}">${stLabel[tData.status]}</span>
        </td>
        <td style="${tdBase}color:#767586;font-size:12px">${tData.due_date || '—'}</td>
        <td style="${tdBase}">
            <button type="button" onclick="this.closest('tr').remove()"
                style="width:22px;height:22px;border-radius:999px;background:transparent;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#ba1a1a;opacity:0;transition:.2s"
                class="del-task-btn">
                <span class="material-symbols-outlined" style="font-size:14px">close</span>
            </button>
        </td>
    `;
    // Show delete button on row hover
    tr.onmouseover = () => { tr.style.background='#fafafc'; tr.querySelector('.del-task-btn').style.opacity='1'; };
    tr.onmouseout  = () => { tr.style.background='transparent'; tr.querySelector('.del-task-btn').style.opacity='0'; };

    tbody.appendChild(tr);
}

// ─── Utils ──────────────────────────────────────────────────
function initials(name) {
    return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0,2);
}
function esc(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}
// Close modals on Escape
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeMemberModal(); closeTaskModal(); }
});
// Enter in task title = confirm
document.getElementById('task-title-input').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); confirmAddTask(); }
});

// ─── LOAD INITIAL DATA ──────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    // 1. Populate team members
    const initialMembers = @json($project->users()->select('users.id','users.name','users.email')->get());
    initialMembers.forEach(m => {
        const ini = initials(m.name);
        teamMembers.push({ id: m.id, name: m.name, ini: ini });
    });
    renderTeamList();

    // 2. Populate sprints and tasks
    const initialSprints = @json($project->sprints()->with('tasks')->get());
    initialSprints.forEach(s => {
        const formattedTasks = s.tasks.map(t => {
            return {
                title: t.title,
                priority: t.priority,
                status: t.status,
                due_date: t.due_date ? new Date(t.due_date).toISOString().split('T')[0] : '',
                user_id: t.user_id
            };
        });
        addSprintWithData({
            name: s.name,
            status: s.status,
            start_date: s.start_date ? new Date(s.start_date).toISOString().split('T')[0] : '',
            end_date: s.end_date ? new Date(s.end_date).toISOString().split('T')[0] : '',
            tasks: formattedTasks
        });
    });
});
</script>

@endsection
