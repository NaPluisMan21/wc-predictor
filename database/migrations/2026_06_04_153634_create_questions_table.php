<?php

use App\Enums\QuestionSection;
use App\Enums\QuestionType;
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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->enum('type', QuestionType::cases());
            $table->string('question');
            $table->unsignedTinyInteger('points');
            $table->enum('section', QuestionSection::cases())->default(QuestionSection::Tournament->value);
            $table->unsignedTinyInteger('max_selections')->default(1);
            $table->date('points_awarded_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
