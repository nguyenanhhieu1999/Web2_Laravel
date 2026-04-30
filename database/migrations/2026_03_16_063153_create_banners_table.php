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
        Schema::create('banner', function (Blueprint $table) {
            $table->id();
            $table->string('name', 1000); // Not null

            $table->string('link', 1000)->nullable();

            $table->unsignedInteger('sort_order')->default(1);

            $table->enum('position', ['slideshow', 'advertise'])->default('slideshow');

            $table->text('description')->nullable();

            $table->string('image', 1000)->nullable();

            $table->unsignedInteger('created_by')->default(1);

            $table->unsignedInteger('updated_by')->nullable();

            $table->unsignedTinyInteger('status')->default(1);;
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner');
    }
};
