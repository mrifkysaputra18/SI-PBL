<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criterion extends Model
{
    protected $fillable = ['nama','kode','bobot','tipe','aktif'];
    protected $casts = ['bobot'=>'float','aktif'=>'boolean'];

    public function scores(): HasMany
    {
        return $this->hasMany(GroupScore::class);
    }
}
