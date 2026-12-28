@extends('layouts.app')
@section('content')
<form method="post" action="/login" class="max-w-sm mx-auto bg-white rounded-2xl shadow p-8 space-y-4">
    @csrf
    <h1 class="text-2xl font-bold text-blue-950">Login Admin</h1>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required class="border border-slate-300 rounded-lg px-4 py-2 w-full">
    <input type="password" name="password" placeholder="Password" required class="border border-slate-300 rounded-lg px-4 py-2 w-full">
    <button class="w-full bg-blue-900 hover:bg-blue-800 text-white font-semibold rounded-lg py-2">Masuk</button>
</form>
@endsection
