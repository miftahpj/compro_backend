@extends('layouts.admin')

@section('title', 'Modules')

@section('content')
    <h1 class="text-2xl font-semibold mb-4">Modules</h1>
    <ul class="list-disc ml-6">
        @foreach($modules as $modul)
            <li>{{ $modul->nama_modul }}</li>
        @endforeach
    </ul>
@endsection
