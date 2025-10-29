<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends  Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('user_course_progress')) {
            return;
        }
        
        Schema::create('user_course_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id');
            $table->unsignedBigInteger('education_course_id');
            $table->unsignedBigInteger('education_module_id')->nullable();
            $table->unsignedBigInteger('education_lesson_id')->nullable();
            $table->unsignedBigInteger('education_topic_id')->nullable();
            $table->timestamp('first_accessed_date')->nullable()->comment('When user first opened this lesson');
            $table->timestamp('last_accessed_date')->nullable()->comment('Last time user viewed this lesson');
            $table->tinyInteger('is_completed')->default(0)->comment('0 = not completed, 1 = completed');
            $table->decimal('progress_percent', 5, 2)->default(0.00)->comment('Used mainly for modules/courses aggregation');
            $table->timestamp('start_date')->nullable();
            $table->timestamp('completion_date')->nullable();
            $table->tinyInteger('delete_flg')->default(0)->comment('0 = active, 1 = deleted');
            $table->timestamp('created_date')->nullable()->useCurrent();
            $table->timestamp('updated_date')->nullable()->useCurrent()->useCurrentOnUpdate();
            
            $table->index('user_id', 'idx_user_id');
            $table->index('education_topic_id', 'idx_topic_id');
            $table->index('education_course_id', 'idx_course_id');
            $table->index('education_module_id', 'idx_module_id');
            $table->index('education_lesson_id', 'idx_lesson_id');
            
            $table->foreign('education_course_id', 'fk_user_progress_course')->references('id')->on('education_course');
            $table->foreign('education_lesson_id', 'fk_user_progress_lesson')->references('id')->on('education_lesson');
            $table->foreign('education_module_id', 'fk_user_progress_module')->references('id')->on('education_module');
            $table->foreign('education_topic_id', 'fk_user_progress_topic')->references('id')->on('education_topic');
            $table->foreign('user_id', 'fk_user_progress_user')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::dropIfExists('user_course_progress');
    }
};
