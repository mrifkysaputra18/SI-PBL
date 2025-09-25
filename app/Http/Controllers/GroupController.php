<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()  { $groups = Group::latest()->paginate(10); return view('groups.index', compact('groups')); }
    public function create() { return view('groups.create'); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'kode' => 'required|string|max:20|unique:groups,kode',
            'nama' => 'required|string|max:100',
            'tahun_akademik' => 'required|string|max:9',
            'semester' => 'required|in:ganjil,genap',
        ]);
        Group::create($data);
        return redirect()->route('groups.index')->with('ok','Kelompok ditambahkan');
    }

    public function edit(Group $group) { return view('groups.edit', compact('group')); }

    public function update(Request $r, Group $group)
    {
        $data = $r->validate([
            'kode' => 'required|string|max:20|unique:groups,kode,'.$group->id,
            'nama' => 'required|string|max:100',
            'tahun_akademik' => 'required|string|max:9',
            'semester' => 'required|in:ganjil,genap',
        ]);
        $group->update($data);
        return redirect()->route('groups.index')->with('ok','Kelompok diubah');
    }

    public function destroy(Group $group)
    {
        $group->delete();
        return back()->with('ok','Kelompok dihapus');
    }
}
