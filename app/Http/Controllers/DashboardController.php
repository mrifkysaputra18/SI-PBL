<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Criterion;
use App\Models\GroupScore;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'groups'   => Group::count(),
            'criteria' => Criterion::count(),
            'scores'   => GroupScore::count(),
        ];

        $ranking = Group::select('groups.id','groups.nama',
                DB::raw('COALESCE(AVG(group_scores.nilai),0) as rata'))
            ->leftJoin('group_scores','group_scores.group_id','=','groups.id')
            ->groupBy('groups.id','groups.nama')
            ->orderByDesc('rata')
            ->limit(10)
            ->get();

        return view('dashboard', compact('counts','ranking'));
    }
}
