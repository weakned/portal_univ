@extends('layouts.app')
@section('content')
<nav class="flex flex-wrap gap-4 underline">
    <a href="/admin/academic_events">Kalender</a><a href="/admin/news">Berita</a><a href="/admin/announcements">Pengumuman</a>
</nav>
<a href="/admin/{{ $type }}/create" class="inline-block bg-blue-900 text-white rounded px-4 py-2">Tambah</a>
@foreach ($items as $item)
    <div class="bg-white p-3 rounded shadow flex justify-between gap-3">
        <span>{{ $item->title }}</span>
        <span class="flex gap-3">
            <a href="/admin/{{ $type }}/{{ $item->id }}/edit">Ubah</a>
            <form method="post" action="/admin/{{ $type }}/{{ $item->id }}" onsubmit="return confirm('Hapus data ini?')">
                @csrf @method('DELETE')<button class="text-red-600">Hapus</button>
            </form>
        </span>
    </div>
@endforeach
{{ $items->links() }}
@endsection
