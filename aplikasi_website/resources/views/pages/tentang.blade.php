@extends('layouts.app')

@section('content')
    <x-tentang.bg />

    <div>
        <x-tentang.hero-tentang :teks="$teks" />
        <x-tentang.kisah :teks="$teks" />
        <x-tentang.visi :teks="$teks" />
        <x-tentang.misi :missions="$missions" />
        <x-tentang.pendiri :team="$team" />
    </div>
@endsection
