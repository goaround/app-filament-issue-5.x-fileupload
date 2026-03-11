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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('date')->nullable();
            $table->string('type')->nullable();
            $table->boolean('is_safe_for_customer')->default(false);
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->text('file_name');
            $table->text('file_location');
            $table->string('file_type')->index();
            $table->string('file_driver')->index();
            $table->timestamp('delete_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
