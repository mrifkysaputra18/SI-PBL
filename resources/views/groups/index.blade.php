@extends('layouts.app')
@section('title','Kelompok — '.config('app.name'))

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-3">
  <h1 class="text-xl font-semibold">Kelompok</h1>
  <a href="{{ route('groups.create') }}" class="inline-flex items-center px-3.5 py-2 bg-gray-900 text-white rounded-xl text-sm hover:bg-black">+ Tambah</a>
</div>

<div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-200 p-5">
  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead>
        <tr class="text-xs text-gray-500 uppercase tracking-wide">
          <th class="py-2 px-3">Kode</th>
          <th>Nama</th>
          <th>TA</th>
          <th>Semester</th>
          <th class="w-64">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($groups as $g)
        <tr class="border-t border-gray-100">
          <td class="py-2 px-3">{{ $g->kode }}</td>
          <td class="py-2">{{ $g->nama }}</td>
          <td class="py-2">{{ $g->tahun_akademik }}</td>
          <td class="py-2 capitalize">{{ $g->semester }}</td>
          <td class="py-2">
            <div class="flex flex-wrap items-center gap-2">
              <a href="{{ route('scores.show',$g->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-gray-100 text-gray-900 text-sm hover:bg-gray-200">Lihat Nilai</a>
              <a href="{{ route('groups.edit',$g) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-600 text-white text-sm hover:bg-blue-700">Edit</a>
              <form method="POST" action="{{ route('groups.destroy',$g) }}" onsubmit="return confirm('Yakin hapus kelompok {{ $g->kode }}?')">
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

  <div class="mt-4">
    {{ $groups->links() }}
  </div>
</div>
@endsection
