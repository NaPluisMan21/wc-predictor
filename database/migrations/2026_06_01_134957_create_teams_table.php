<?php

use App\Enums\TeamGroup;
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
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->char('code', 3)->unique();
            $table->char('iso_code', 6)->unique();
            $table->enum('group', TeamGroup::cases());
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('champion_id')->references('id')->on('teams')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['champion_id']);
        });

        Schema::dropIfExists('teams');
    }
};
