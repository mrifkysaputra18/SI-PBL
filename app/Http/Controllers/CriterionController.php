<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use Illuminate\Http\Request;

class CriterionController extends Controller
{
    public function index()  { $criteria = Criterion::orderBy('kode')->get(); return view('criteria.index', compact('criteria')); }
    public function create() { return view('criteria.create'); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'kode' => 'required|string|max:20|unique:criteria,kode',
            'nama' => 'required|string|max:100',
            'bobot'=> 'required|numeric|min:0|max:1',
            'tipe' => 'required|in:benefit,cost',
            'aktif'=> 'sometimes|boolean',
        ]);
        $data['aktif'] = $r->boolean('aktif');
        Criterion::create($data);
        return redirect()->route('criteria.index')->with('ok','Kriteria ditambahkan');
    }

    public function edit(Criterion $criterion) { return view('criteria.edit', compact('criterion')); }

    public function update(Request $r, Criterion $criterion)
    {
        $data = $r->validate([
            'kode' => 'required|string|max:20|unique:criteria,kode,'.$criterion->id,
            'nama' => 'required|string|max:100',
            'bobot'=> 'required|numeric|min:0|max:1',
            'tipe' => 'required|in:benefit,cost',
            'aktif'=> 'sometimes|boolean',
        ]);
        $data['aktif'] = $r->boolean('aktif');
        $criterion->update($data);
        return redirect()->route('criteria.index')->with('ok','Kriteria diubah');
    }

    public function destroy(Criterion $criterion)
    {
        $criterion->delete();
        return back()->with('ok','Kriteria dihapus');
    }
}
