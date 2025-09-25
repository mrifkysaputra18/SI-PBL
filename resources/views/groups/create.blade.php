@extends('layouts.app')

@section('content')
<h1 class="text-xl font-semibold mb-4">{{ isset($group) ? 'Ubah' : 'Tambah' }} Kelompok</h1>
<form method="POST" action="{{ isset($group) ? route('groups.update',$group) : route('groups.store') }}"
      class="bg-white p-4 rounded-xl shadow max-w-xl">
  @csrf
  @if(isset($group)) @method('PUT') @endif

  <label class="block mb-2 text-sm">Kode</label>
  <input name="kode" value="{{ old('kode',$group->kode ?? '') }}" class="w-full border p-2 rounded mb-3" required>

  <label class="block mb-2 text-sm">Nama</label>
  <input name="nama" value="{{ old('nama',$group->nama ?? '') }}" class="w-full border p-2 rounded mb-3" required>

  <label class="block mb-2 text-sm">Tahun Akademik (mis. 2024/2025)</label>
  <input name="tahun_akademik" value="{{ old('tahun_akademik',$group->tahun_akademik ?? '') }}" class="w-full border p-2 rounded mb-3" required>

  <label class="block mb-2 text-sm">Semester</label>
  <select name="semester" class="w-full border p-2 rounded mb-4">
    <option value="ganjil" @selected(old('semester',$group->semester ?? '')==='ganjil')>Ganjil</option>
    <option value="genap"  @selected(old('semester',$group->semester ?? '')==='genap')>Genap</option>
  </select>

  <button class="px-4 py-2 bg-black text-white rounded-lg">Simpan</button>
</form>
@endsection
