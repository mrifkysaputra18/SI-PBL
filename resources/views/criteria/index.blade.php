@extends('layouts.app')
@section('title','Kriteria — '.config('app.name'))

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-3">
  <h1 class="text-xl font-semibold">Kriteria</h1>
  <a href="{{ route('criteria.create') }}" class="inline-flex items-center px-3.5 py-2 bg-gray-900 text-white rounded-xl text-sm hover:bg-black">+ Tambah</a>
</div>

<div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-200 p-5">
  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead>
        <tr class="text-xs text-gray-500 uppercase tracking-wide">
          <th class="py-2 px-3">Kode</th>
          <th>Nama</th>
          <th>Bobot</th>
          <th>Tipe</th>
          <th>Aktif</th>
          <th class="w-56">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($criteria as $c)
        <tr class="border-t border-gray-100">
          <td class="py-2 px-3">{{ $c->kode }}</td>
          <td class="py-2">{{ $c->nama }}</td>
          <td class="py-2">{{ number_format($c->bobot,2) }}</td>
          <td class="py-2">{{ $c->tipe }}</td>
          <td class="py-2">
            @if($c->aktif)
              <span class="inline-flex px-2 py-0.5 text-xs rounded-lg bg-emerald-100 text-emerald-800">Aktif</span>
            @else
              <span class="inline-flex px-2 py-0.5 text-xs rounded-lg bg-gray-100 text-gray-700">Nonaktif</span>
            @endif
          </td>
          <td class="py-2">
            <div class="flex flex-wrap items-center gap-2">
              <a href="{{ route('criteria.edit',$c) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-600 text-white text-sm hover:bg-blue-700">Edit</a>
              <form method="POST" action="{{ route('criteria.destroy',$c) }}" onsubmit="return confirm('Yakin hapus kriteria {{ $c->kode }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-600 text-white text-sm hover:bg-red-700">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
