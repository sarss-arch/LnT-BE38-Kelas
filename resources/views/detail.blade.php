@extends('layouts.master')

@section('title', 'Detail Item')

@section('content')
<div class="container my-5">
    <h1>{{ $item->name }}</h1>
    <p class="text-muted">Kategori: {{ $item->category->category ?? "Tanpa kategori" }}</p>

    @if ($item->detail)
        <table class="table table-bordered" style="max-width: 500px;">
            <tr><th>Berat</th><td>{{ $item->detail->weight }} kg</td></tr>
            <tr><th>Panjang</th><td>{{ $item->detail->length }} cm</td></tr>
            <tr><th>Lebar</th><td>{{ $item->detail->width }} cm</td></tr>
            <tr><th>Tinggi</th><td>{{ $item->detail->height }} cm</td></tr>
            <tr><th>Produsen</th><td>{{ $item->detail->manufacturer }}</td></tr>
        </table>
    @else
        <div class="alert alert-warning">Barang ini belum punya detail.</div>
    @endif

    <a href="/items" class="btn btn-secondary">Kembali</a>
</div>
@endsection
