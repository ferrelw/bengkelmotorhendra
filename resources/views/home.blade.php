@extends('layouts.app')

@section('title', 'Bengkel Motor Hendra — Ahlinya Motor Anda')

@section('content')

    {{-- ====== HERO ====== --}}
    @include('sections.hero')

    {{-- ====== TICKER STRIP ====== --}}
    @include('sections.ticker')

    {{-- ====== LAYANAN ====== --}}
    @include('sections.layanan', ['layanan' => $layanan])

    {{-- ====== KEUNGGULAN ====== --}}
    @include('sections.keunggulan', ['keunggulan' => $keunggulan])

    {{-- ====== TESTIMONI ====== --}}
    @include('sections.testimoni', ['testimoni' => $testimoni])

    {{-- ====== KONTAK & BOOKING ====== --}}
    @include('sections.kontak', ['pilihanLayanan' => $pilihanLayanan])

@endsection
