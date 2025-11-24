<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            // Scheduling enhancements
            $table->unsignedInteger('assigned_user_id')->nullable()->after('user_id');
            $table->foreign('assigned_user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
            
            $table->integer('estimated_duration')->default(60)->after('schedule_to'); // in minutes
            $table->integer('travel_time_buffer')->default(0)->after('estimated_duration'); // in minutes
            
            // Actual times (for completed jobs)
            $table->timestamp('actual_start_time')->nullable()->after('travel_time_buffer');
            $table->timestamp('actual_end_time')->nullable()->after('actual_start_time');
            
            // Status tracking
            $table->enum('status', [
                'scheduled',
                'in_progress',
                'completed',
                'cancelled',
                'rescheduled'
            ])->default('scheduled')->after('actual_end_time');
            
            // Conflict tracking
            $table->boolean('has_conflict')->default(false)->after('status');
            $table->text('conflict_reason')->nullable()->after('has_conflict');
            
            // Notification tracking
            $table->timestamp('staff_notified_at')->nullable()->after('conflict_reason');
            $table->timestamp('client_notified_at')->nullable()->after('staff_notified_at');
            
            $table->index('assigned_user_id');
            $table->index('status');
            $table->index('has_conflict');
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropForeign(['assigned_user_id']);
            $table->dropColumn([
                'assigned_user_id',
                'estimated_duration',
                'travel_time_buffer',
                'actual_start_time',
                'actual_end_time',
                'status',
                'has_conflict',
                'conflict_reason',
                'staff_notified_at',
                'client_notified_at',
            ]);
        });
    }
};