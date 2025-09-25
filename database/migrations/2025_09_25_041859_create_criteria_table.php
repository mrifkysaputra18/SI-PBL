<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('criteria', function (Blueprint $t) {
            $t->id();
            $t->string('kode',20)->unique();
            $t->string('nama',100);
            $t->decimal('bobot',5,2)->default(1.00);  // siap SAW
            $t->enum('tipe',['benefit','cost'])->default('benefit');
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('criteria'); }
};
