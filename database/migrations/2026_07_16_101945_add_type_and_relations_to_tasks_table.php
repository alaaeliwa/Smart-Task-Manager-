<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->enum('type', ['personal', 'project'])->default('personal')->after('user_id');
            $table->foreignId('project_id')->nullable()->after('type')->constrained()->nullOnDelete();
            $table->foreignId('sprint_id')->nullable()->after('project_id')->constrained('sprints')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['sprint_id']);
            $table->dropForeign(['project_id']);
            $table->dropColumn(['type', 'project_id', 'sprint_id']);
        });
    }
};
