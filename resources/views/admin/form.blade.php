@extends('layouts.app')
@section('content')
<form method="post" action="/admin/{{ $type }}{{ $item->exists ? '/'.$item->id : '' }}" class="space-y-3">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    @foreach ($fields as $name => [$input])
        @php $value = old($name, $item->$name); if ($input === 'date' && $value) $value = substr($value, 0, 10); @endphp
        <label class="block">{{ ucwords(str_replace('_', ' ', $name)) }}
            @if ($input === 'textarea')
                <textarea name="{{ $name }}" rows="4" class="border rounded p-2 w-full">{{ $value }}</textarea>
            @elseif ($input === 'select')
                <select name="{{ $name }}" class="border rounded p-2 w-full">
                    @foreach (['ganjil', 'genap', 'antara'] as $s)<option @selected($value === $s)>{{ $s }}</option>@endforeach
                </select>
            @else
                <input type="{{ $input }}" name="{{ $name }}" value="{{ $value }}" class="border rounded p-2 w-full">
            @endif
        </label>
    @endforeach
    <button class="bg-blue-900 text-white rounded px-4 py-2">Simpan</button>
</form>
@endsection
