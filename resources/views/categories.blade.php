@extends('layouts.master')

@section('title', 'Kategori')

@section('content')
<div class="container my-5">
    <h1>Kategori Barang</h1>

    @foreach ($categoryList as $category)
        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title">{{ $category->category }} ({{ $category->items->count() }} barang)</h5>
                <ul class="mb-0">
                    @foreach ($category->items as $item)
                        <li>{{ $item->name }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endforeach
</div>
@endsection
