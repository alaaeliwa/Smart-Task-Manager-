@extends('layouts.dashboard')
@section('title', 'My Profile')

@section('topnav')
<header class="fixed top-0 right-0 left-[260px] h-16 bg-white border-b border-gray-100 flex items-center justify-between px-8 z-40 shadow-sm">
    <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
            <span class="material-symbols-outlined text-[20px]">person</span>
        </div>
        <div>
            <h2 class="font-bold text-gray-800 text-[15px] leading-none">My Profile</h2>
            <p class="text-gray-400 text-[11px] mt-0.5">Manage your account settings</p>
        </div>
    </div>
    <div class="flex items-center gap-4">
        <x-notification-bell />
    </div>
</header>
@endsection

@section('content')
<main class="flex-1 ml-[260px] pt-16 min-h-screen bg-gray-50 p-8">
    
    @if(session('success'))
    <div class="mb-6 bg-green-50 text-green-700 border border-green-200 rounded-xl p-4 flex items-center gap-3">
        <span class="material-symbols-outlined">check_circle</span>
        <span class="text-sm font-bold">{{ session('success') }}</span>
    </div>
    @endif
    
    @if($errors->any())
    <div class="mb-6 bg-red-50 text-red-700 border border-red-200 rounded-xl p-4 flex items-start gap-3">
        <span class="material-symbols-outlined mt-0.5">error</span>
        <div class="text-sm font-medium">
            <ul class="list-disc pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl">
        
        {{-- Avatar Section --}}
        <div class="col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center">
                <div class="relative group cursor-pointer w-32 h-32 mb-4" onclick="document.getElementById('avatar-input').click()">
                    @if($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}" alt="Avatar" class="w-full h-full rounded-full object-cover shadow-inner border-4 border-gray-50">
                    @else
                        <div class="w-full h-full rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-4xl font-bold shadow-inner border-4 border-gray-50">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-black/40 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="material-symbols-outlined text-white text-3xl">photo_camera</span>
                    </div>
                </div>
                
                <h3 class="font-bold text-gray-800 text-lg text-center">{{ $user->name }}</h3>
                <p class="text-gray-500 text-sm text-center mb-6">{{ $user->email }}</p>
                
                <form action="{{ route('dashboard.profile.avatar') }}" method="POST" enctype="multipart/form-data" id="avatar-form" class="w-full">
                    @csrf
                    <input type="file" name="avatar" id="avatar-input" class="hidden" accept="image/*" onchange="document.getElementById('avatar-form').submit()">
                    <button type="button" onclick="document.getElementById('avatar-input').click()" class="w-full py-2 bg-indigo-50 text-indigo-700 rounded-xl text-sm font-bold hover:bg-indigo-100 transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">upload</span> Change Photo
                    </button>
                </form>
            </div>
        </div>

        {{-- Profile Details Section --}}
        <div class="col-span-1 md:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h3 class="font-bold text-gray-800 text-lg mb-6 pb-4 border-b border-gray-100">Personal Information</h3>
                
                <form action="{{ route('dashboard.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-[13px] font-bold text-gray-700 mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-gray-50 border border-gray-200 text-gray-800 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-gray-700 mb-2">Username</label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="w-full bg-gray-50 border border-gray-200 text-gray-800 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" required>
                        </div>
                    </div>
                    
                    <div class="mb-8">
                        <label class="block text-[13px] font-bold text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full bg-gray-50 border border-gray-200 text-gray-800 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" required>
                    </div>

                    <h3 class="font-bold text-gray-800 text-lg mb-6 pb-4 border-b border-gray-100">Change Password</h3>
                    <p class="text-xs text-gray-400 mb-4">Leave password fields blank if you don't want to change it.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-[13px] font-bold text-gray-700 mb-2">New Password</label>
                            <input type="password" name="password" class="w-full bg-gray-50 border border-gray-200 text-gray-800 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-gray-700 mb-2">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="w-full bg-gray-50 border border-gray-200 text-gray-800 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                        </div>
                    </div>
                    
                    <div class="flex justify-end pt-4 border-t border-gray-100">
                        <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
    </div>
</main>
@endsection
