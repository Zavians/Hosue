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
        Schema::create('houses', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('residentials_id');
            $table->foreign('residentials_id')
                ->references('id')
                ->on('residentials')
                ->onDelete('cascade');

            $table->string('name');
            $table->decimal('price', 15, 2);
            $table->string('type');
            $table->text('description')->nullable();
            $table->text('feature')->nullable();
            $table->string('attachment')->nullable();
            $table->string('video_link')->nullable();
            $table->string('slug')->nullable();


            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('houses');
    }
};
