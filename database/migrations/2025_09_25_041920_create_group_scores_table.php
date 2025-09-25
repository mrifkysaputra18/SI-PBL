<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('group_scores', function (Blueprint $t) {
            $t->id();
            $t->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $t->foreignId('criterion_id')->constrained('criteria')->cascadeOnDelete();
            $t->unsignedTinyInteger('minggu');        // 1..20
            $t->decimal('nilai',5,2);                 // 0..100
            $t->text('catatan')->nullable();
            $t->unsignedBigInteger('reviewer_id')->nullable(); // future: users
            $t->timestamps();
            $t->unique(['group_id','criterion_id','minggu']);
        });
    }
    public function down(): void { Schema::dropIfExists('group_scores'); }
};
