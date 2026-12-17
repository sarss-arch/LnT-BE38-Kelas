@extends('layouts.master')

@section('title', 'Inventory List')

@section('content')
<div class="container my-5">
    <h1>Inventory List</h1> 
    <a href="/items/create">
        <button class="btn btn-primary">
            Add Item
        </button>
    </a>

    <div class="mt-3">
        @foreach ($itemsList as $item)
            <div class="card mt-3" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">{{ $item->name }}</h5>
                    <span class="badge text-bg-info">{{ $item->category->category ?? "Tanpa kategori" }}</span>
                    <p class="card-text">{{ $item->description }}</p>
                    <p class="card-text">Stock: {{ $item->stock }}</p>
                    <a href="/items/detail/{{ $item->id }}" class="card-link">Detail</a>
                    <a href="/items/update/{{ $item->id }}" class="card-link">Edit</a>
                    <form action="/items/delete/{{ $item->id }}" method="POST" class="d-inline">
                        @csrf
                        @method("DELETE")
                        <button type="submit" class="btn btn-link text-danger p-0 m-0 align-baseline">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
