@extends('layouts.app')

@section('content')
<h1 class="text-xl font-semibold mb-2">Hasil Nilai — {{ $group->nama }} ({{ $group->kode }})</h1>
<p class="mb-4 text-gray-600">Rata-rata keseluruhan: <b>{{ number_format($overallAvg,2) }}</b></p>

@forelse($byWeek as $minggu => $rows)
<div class="bg-white rounded-xl shadow mb-4">
  <div class="px-4 py-2 border-b font-semibold">Minggu {{ $minggu }}</div>
  <table class="w-full text-left">
    <thead><tr class="border-b"><th class="py-2 px-3">Kriteria</th><th>Nilai</th><th>Catatan</th></tr></thead>
    <tbody>
      @php $avg = collect($rows)->avg('nilai'); @endphp
      @foreach($rows as $row)
      <tr class="border-b">
        <td class="py-2 px-3">{{ $row->criterion->kode }} — {{ $row->criterion->nama }}</td>
        <td>{{ number_format($row->nilai,2) }}</td>
        <td>{{ $row->catatan }}</td>
      </tr>
      @endforeach
      <tr>
        <td class="py-2 px-3 font-semibold">Rata-rata Minggu {{ $minggu }}</td>
        <td class="font-semibold">{{ number_format($avg,2) }}</td>
        <td></td>
      </tr>
    </tbody>
  </table>
</div>
@empty
<div class="bg-white p-4 rounded-xl shadow">Belum ada nilai. <a class="underline" href="{{ route('scores.create') }}">Input sekarang</a>.</div>
@endforelse
@endsection
