@extends('errors.layout')

@section('code', '429')
@section('title', 'Terlalu banyak percobaan')
@section('message')
    @if (isset($retryAfterSeconds))
        Terlalu banyak percobaan dalam waktu singkat. Coba lagi dalam
        {{ $retryAfterSeconds >= 60 ? (int) ceil($retryAfterSeconds / 60).' menit' : $retryAfterSeconds.' detik' }}.
    @else
        Permintaan dikirim terlalu sering. Tunggu beberapa saat sebelum mencoba kembali.
    @endif
@endsection
