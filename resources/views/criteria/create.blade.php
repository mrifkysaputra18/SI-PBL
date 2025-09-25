@extends('layouts.app')

@section('content')
<h1 class="text-xl font-semibold mb-4">{{ isset($criterion) ? 'Ubah' : 'Tambah' }} Kriteria</h1>
<form method="POST" action="{{ isset($criterion) ? route('criteria.update',$criterion) : route('criteria.store') }}"
      class="bg-white p-4 rounded-xl shadow max-w-xl">
  @csrf
  @if(isset($criterion)) @method('PUT') @endif

  <label class="block mb-2 text-sm">Kode</label>
  <input name="kode" value="{{ old('kode',$criterion->kode ?? '') }}" class="w-full border p-2 rounded mb-3" required>

  <label class="block mb-2 text-sm">Nama</label>
  <input name="nama" value="{{ old('nama',$criterion->nama ?? '') }}" class="w-full border p-2 rounded mb-3" required>

  <label class="block mb-2 text-sm">Bobot (0..1)</label>
  <input type="number" step="0.01" min="0" max="1" name="bobot" value="{{ old('bobot',$criterion->bobot ?? '1') }}" class="w-full border p-2 rounded mb-3" required>

  <label class="block mb-2 text-sm">Tipe</label>
  <select name="tipe" class="w-full border p-2 rounded mb-3">
    <option value="benefit" @selected(old('tipe',$criterion->tipe ?? '')==='benefit')>Benefit</option>
    <option value="cost" @selected(old('tipe',$criterion->tipe ?? '')==='cost')>Cost</option>
  </select>

  <label class="inline-flex items-center gap-2 mb-4">
    <input type="checkbox" name="aktif" value="1" @checked(old('aktif',$criterion->aktif ?? true))> Aktif
  </label>

  <button class="px-4 py-2 bg-black text-white rounded-lg">Simpan</button>
</form>
@endsection
