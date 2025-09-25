@extends('layouts.app')
@section('title','Dashboard — '.config('app.name'))

@section('content')
<div class="grid gap-4 md:grid-cols-3 mb-6">
  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-200 p-5">
    <div class="text-xs text-gray-500">Kelompok</div>
    <div class="mt-1 text-3xl font-bold">{{ $counts['groups'] }}</div>
  </div>
  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-200 p-5">
    <div class="text-xs text-gray-500">Kriteria</div>
    <div class="mt-1 text-3xl font-bold">{{ $counts['criteria'] }}</div>
  </div>
  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-200 p-5">
    <div class="text-xs text-gray-500">Entri Nilai</div>
    <div class="mt-1 text-3xl font-bold">{{ $counts['scores'] }}</div>
  </div>
</div>

<div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-200 p-5">
  <div class="flex items-center justify-between mb-3">
    <h2 class="text-lg font-semibold">Top 10 Kelompok (Rata-rata)</h2>
    <a class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-900 rounded-xl text-sm hover:bg-gray-200" href="{{ route('scores.create') }}">+ Input Nilai</a>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead>
        <tr class="text-xs text-gray-500 uppercase tracking-wide">
          <th class="py-2 px-3">#</th>
          <th class="py-2">Kelompok</th>
          <th class="py-2">Rata-rata</th>
        </tr>
      </thead>
      <tbody>
        @forelse($ranking as $i => $row)
        <tr class="border-t border-gray-100">
          <td class="py-2 px-3">{{ $i+1 }}</td>
          <td class="py-2">
            <a href="{{ route('scores.show',$row->id) }}" class="underline underline-offset-4 decoration-gray-300 hover:decoration-gray-800">{{ $row->nama }}</a>
          </td>
          <td class="py-2 font-medium">{{ number_format($row->rata,2) }}</td>
        </tr>
        @empty
        <tr><td colspan="3" class="py-6 text-center text-gray-500">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
