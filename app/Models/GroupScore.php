<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupScore extends Model
{
    protected $fillable = ['group_id','criterion_id','minggu','nilai','catatan','reviewer_id'];

    public function group(): BelongsTo { return $this->belongsTo(Group::class); }
    public function criterion(): BelongsTo { return $this->belongsTo(Criterion::class); }
}
