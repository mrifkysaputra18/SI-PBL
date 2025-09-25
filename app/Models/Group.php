<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    protected $fillable = ['kode','nama','tahun_akademik','semester'];

    public function scores(): HasMany { return $this->hasMany(GroupScore::class); }
    public function avgScore(): float  { return (float) ($this->scores()->avg('nilai') ?? 0); }
}
