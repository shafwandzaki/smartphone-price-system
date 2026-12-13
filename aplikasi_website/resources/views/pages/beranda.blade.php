@extends('layouts.app')

@section('content')
    <x-beranda.bg />

    <div>
        <x-beranda.hero-beranda :teks="$teks" />
        <x-beranda.statistik :stats="$stats" />
        <x-beranda.cara-kerja :steps="$steps" />
        <x-beranda.merek :brands="$brands" />
        <x-beranda.fitur :features="$features" />
        <x-beranda.faq :faqs="$faqs" />
        <x-beranda.ajakan :teks="$teks" />
    </div>
@endsection