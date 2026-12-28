@extends('layouts.app')
@section('content')
<section class="rounded-3xl bg-linear-to-br from-blue-950 via-blue-800 to-blue-600 text-white px-6 py-16 md:px-12 md:py-24">
    <p class="text-amber-300 font-semibold">Unggul, inklusif, dan berdampak</p>
    <h1 class="mt-2 text-3xl md:text-5xl font-extrabold max-w-2xl">Universitas Negeri Nusantara</h1>
    <p class="mt-4 max-w-xl text-blue-100">{{ $set['sambutan'] ?? '' }}</p>
    <div class="mt-8 flex flex-wrap gap-3">
        <a href="#prodi" class="rounded-full bg-amber-400 px-6 py-3 font-semibold text-blue-950">Lihat Program Studi</a>
        <a href="/kalender-akademik" class="rounded-full border border-white/50 px-6 py-3">Kalender Akademik</a>
    </div>
</section>

<section class="grid md:grid-cols-2 gap-5">
    @foreach (['Visi' => $set['visi'] ?? '', 'Misi' => $set['misi'] ?? ''] as $title => $text)
        <div class="bg-white rounded-2xl p-6 shadow-sm border-t-4 border-amber-400">
            <h2 class="text-xl font-bold text-blue-950">{{ $title }}</h2><p class="mt-2">{{ $text }}</p>
        </div>
    @endforeach
</section>

@foreach (['Berita' => $news, 'Pengumuman' => $announcements] as $heading => $list)
<section id="{{ strtolower($heading) }}" class="scroll-mt-20">
    <h2 class="text-2xl font-bold text-blue-950 mb-5">{{ $heading }}</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($list as $item)
            <article class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-lg transition">
                @if ($item->image_url)<img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-44 w-full object-cover">@endif
                <div class="p-5">
                    <p class="text-xs text-blue-600">{{ \Illuminate\Support\Carbon::parse($item->published_at)->format('d/m/Y') }}</p>
                    <h3 class="mt-1 font-semibold text-blue-950">{{ $item->title }}</h3>
                    <p class="mt-2 text-sm">{{ \Illuminate\Support\Str::limit($item->content, 120) }}</p>
                </div>
            </article>
        @empty <p>Belum ada data.</p>
        @endforelse
    </div>
</section>
@endforeach

@foreach (['prodi' => ['Program Studi', $programs], 'fasilitas' => ['Fasilitas', $facilities]] as $id => [$heading, $list])
<section id="{{ $id }}" class="scroll-mt-20">
    <h2 class="text-2xl font-bold text-blue-950 mb-5">{{ $heading }}</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($list as $item)
            <div class="bg-white rounded-2xl p-5 shadow-sm border-l-4 border-blue-700">
                <h3 class="font-semibold text-blue-950">{{ $item->name }}</h3>
                <p class="text-sm mt-1">{{ $id === 'prodi' ? 'Jenjang '.$item->level : $item->description }}</p>
            </div>
        @endforeach
    </div>
</section>
@endforeach
@endsection
