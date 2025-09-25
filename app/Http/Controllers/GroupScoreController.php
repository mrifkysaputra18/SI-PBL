<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Criterion;
use App\Models\GroupScore;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GroupScoreController extends Controller
{
    public function create()
    {
        return view('scores.create', [
            'groups'    => Group::orderBy('nama')->get(),
            'criteria'  => Criterion::where('aktif',true)->orderBy('kode')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $r->validate([
            'group_id' => ['required', Rule::exists('groups','id')],
            'minggu'   => ['required','integer','min:1','max:20'],
            'nilai'    => ['required','array'],
        ]);

        $groupId = (int) $r->group_id;
        $minggu  = (int) $r->minggu;

        foreach ($r->nilai as $criterionId => $value) {
            if ($value === null || $value === '') continue;
            GroupScore::updateOrCreate(
                ['group_id'=>$groupId,'criterion_id'=>$criterionId,'minggu'=>$minggu],
                ['nilai'=>(float)$value,'catatan'=>$r->catatan[$criterionId] ?? null, 'reviewer_id'=>null]
            );
        }

        return redirect()->route('scores.show', $groupId)->with('ok','Nilai tersimpan / diperbarui');
    }

    public function show(Group $group)
    {
        $criteria = Criterion::orderBy('kode')->get();

        $byWeek = GroupScore::where('group_id',$group->id)
            ->with('criterion')
            ->orderBy('minggu')
            ->get()
            ->groupBy('minggu');

        $overallAvg = round(GroupScore::where('group_id',$group->id)->avg('nilai') ?? 0, 2);

        return view('scores.show', compact('group','criteria','byWeek','overallAvg'));
    }
}
