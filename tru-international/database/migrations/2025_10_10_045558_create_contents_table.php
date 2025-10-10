<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('contents')) {
            Schema::create('contents', function (Blueprint $table) {
                $table->id(); // bigint(20) unsigned AUTO_INCREMENT PRIMARY KEY
                $table->string('content_title', 255); // varchar(255) NOT NULL
                $table->string('content_description', 255); // varchar(255) NOT NULL
                $table->integer('content_tag'); // int(11) NOT NULL
                $table->date('created_date'); // date NOT NULL
                $table->timestamps(); // adds created_at & updated_at (nullable by default)
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Uncomment if you want to allow rollback
        // Schema::dropIfExists('contents');
    }
};
