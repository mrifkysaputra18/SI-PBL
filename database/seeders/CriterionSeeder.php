<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criterion; // <-- WAJIB ada baris ini

class CriterionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['kode'=>'C1','nama'=>'Kecepatan Progres','bobot'=>1.00,'tipe'=>'benefit'],
            ['kode'=>'C2','nama'=>'Kualitas Review','bobot'=>1.00,'tipe'=>'benefit'],
            ['kode'=>'C3','nama'=>'Ketepatan Waktu','bobot'=>1.00,'tipe'=>'benefit'],
            ['kode'=>'C4','nama'=>'Kolaborasi (Peer)','bobot'=>1.00,'tipe'=>'benefit'],
        ];

        foreach ($items as $it) {
            Criterion::firstOrCreate(['kode'=>$it['kode']], $it);
        }
    }
}
