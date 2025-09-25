@extends('layouts.app')

@section('content')
<h1 class="text-xl font-semibold mb-4">Input Nilai Kelompok</h1>
<form method="POST" action="{{ route('scores.store') }}" class="bg-white p-4 rounded-xl shadow">
  @csrf

  <div class="grid md:grid-cols-3 gap-4 mb-4">
    <div>
      <label class="block text-sm">Kelompok</label>
      <select name="group_id" class="w-full border p-2 rounded">
        @foreach($groups as $g)
          <option value="{{ $g->id }}">{{ $g->kode }} — {{ $g->nama }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-sm">Minggu (1..20)</label>
      <input type="number" name="minggu" min="1" max="20" class="w-full border p-2 rounded" value="1">
    </div>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead><tr class="border-b"><th class="py-2">Kriteria</th><th class="w-40">Nilai (0..100)</th><th>Catatan</th></tr></thead>
      <tbody>
        @foreach($criteria as $c)
        <tr class="border-b">
          <td class="py-2">{{ $c->kode }} — {{ $c->nama }}</td>
          <td><input type="number" name="nilai[{{ $c->id }}]" step="0.01" min="0" max="100" class="border p-2 rounded w-32"></td>
          <td><input type="text" name="catatan[{{ $c->id }}]" class="border p-2 rounded w-full"></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4 flex gap-3">
    <button class="px-4 py-2 bg-black text-white rounded-lg">Simpan / Hitung Otomatis</button>
    <a href="{{ route('dashboard') }}" class="px-4 py-2 border rounded-lg">Batal</a>
  </div>
</form>
@endsection
