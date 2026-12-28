@extends('layouts.app')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-blue-950">Kalender Akademik</h1>
        <p>Jadwal kegiatan per semester.</p>
    </div>
    <form method="get">
        <select name="semester" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-4 py-2 bg-white">
            <option value="">Semua semester</option>
            @foreach (['ganjil', 'genap', 'antara'] as $s)
                <option value="{{ $s }}" @selected($semester === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </form>
</div>
<div class="space-y-4">
    @forelse ($events as $e)
        <article class="bg-white rounded-2xl shadow-sm p-5 flex gap-4">
            <div class="shrink-0 w-16 rounded-xl bg-blue-950 text-white text-center py-2 self-start">
                <div class="text-2xl font-bold">{{ \Illuminate\Support\Carbon::parse($e->start_date)->format('d') }}</div>
                <div class="text-xs">{{ \Illuminate\Support\Carbon::parse($e->start_date)->format('M Y') }}</div>
            </div>
            <div>
                <h2 class="font-semibold text-blue-950">{{ $e->title }}</h2>
                <p class="text-sm text-blue-600">{{ ucfirst($e->semester) }} {{ $e->academic_year }}@if ($e->end_date) · sampai {{ \Illuminate\Support\Carbon::parse($e->end_date)->format('d/m/Y') }}@endif</p>
                <p class="mt-1">{{ $e->description }}</p>
            </div>
        </article>
    @empty <p>Belum ada agenda.</p>
    @endforelse
</div>
@endsection
