<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('groups', function (Blueprint $t) {
            $t->id();
            $t->string('kode',20)->unique();
            $t->string('nama',100);
            $t->string('tahun_akademik',9);           // contoh 2024/2025
            $t->enum('semester',['ganjil','genap']);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('groups'); }
};
