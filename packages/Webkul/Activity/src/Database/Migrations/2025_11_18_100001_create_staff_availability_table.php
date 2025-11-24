<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_availability', function (Blueprint $table) {
            $table->id();
            
            // Staff member (user)
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
            
            // Availability type
            $table->enum('type', [
                'working_hours',  // Regular work schedule
                'time_off',       // Vacation, sick day
                'unavailable',    // Other unavailability
            ])->default('working_hours');
            
            // Time range
            $table->date('date')->nullable(); // Specific date (for time_off)
            $table->enum('day_of_week', [
                'monday', 'tuesday', 'wednesday', 'thursday',
                'friday', 'saturday', 'sunday'
            ])->nullable(); // Recurring weekly schedule
            
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            
            // All day events
            $table->boolean('all_day')->default(false);
            
            // Recurring pattern
            $table->boolean('is_recurring')->default(false);
            $table->date('recurring_start_date')->nullable();
            $table->date('recurring_end_date')->nullable();
            
            // Reason/notes
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('date');
            $table->index('day_of_week');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_availability');
    }
};