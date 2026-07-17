<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;

use App\Http\Controllers\AuthController;

Route::get('/', function() {
    return redirect()->route('dashboard.home');
})->name('home');

// Guest / Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::group([
  'as'=>'dashboard.',
  'prefix'=>'dashboard',
  'middleware' => ['auth'],
],function(){

  Route::get('/', [App\Http\Controllers\DashboardController::class, 'index'])->name('home');
  Route::resource('/tasks', TaskController::class);
  Route::post('/tasks/{id}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
  Route::post('/projects/generate-ai', [ProjectController::class, 'generateAI'])->name('projects.generate-ai');
  Route::resource('/projects', ProjectController::class);

  // Inline project interaction API routes
  Route::patch('/projects/{project}/status', [ProjectController::class, 'updateStatus'])->name('projects.update-status');
  Route::post('/projects/{project}/sprints', [ProjectController::class, 'storeSprint'])->name('projects.sprints.store');
  Route::patch('/projects/{project}/sprints/{sprint}/status', [ProjectController::class, 'updateSprintStatus'])->name('projects.sprints.update-status');
  Route::post('/projects/{project}/sprints/{sprint}/tasks', [ProjectController::class, 'storeTask'])->name('projects.sprints.tasks.store');
  Route::patch('/projects/{project}/tasks/{task}/status', [ProjectController::class, 'updateTaskStatus'])->name('projects.tasks.update-status');
  Route::delete('/projects/{project}/tasks/{task}', [ProjectController::class, 'deleteTask'])->name('projects.tasks.delete');
  Route::post('/projects/{project}/analyze', [ProjectController::class, 'analyzeProject'])->name('projects.analyze');
  Route::resource('/notes', App\Http\Controllers\NoteController::class)->except(['create','edit']);
  Route::post('/notes/{note}/analyze', [App\Http\Controllers\NoteController::class, 'analyzeAI'])->name('notes.analyze');
  Route::post('/notes/{note}/generate-tasks', [App\Http\Controllers\NoteController::class, 'generateTasks'])->name('notes.generate-tasks');
  Route::post('/notes/{note}/convert-to-project', [App\Http\Controllers\NoteController::class, 'convertToProject'])->name('notes.convert-to-project');
  Route::patch('/notes/{note}/pin', [App\Http\Controllers\NoteController::class, 'pin'])->name('notes.pin');
  Route::patch('/notes/{note}/color', [App\Http\Controllers\NoteController::class, 'updateColor'])->name('notes.color');

  // Profile Routes
  Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
  Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
  Route::post('/profile/avatar', [App\Http\Controllers\ProfileController::class, 'updateAvatar'])->name('profile.avatar');

  // Notifications Routes
  Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
  Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
  Route::post('/notifications/{id}/mark-read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
});
