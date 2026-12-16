@extends('layouts.master')

@section('title', 'Edit Item')

@section('content')
<div class="container my-5">
    <h1>Edit Item</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="p-3" method="POST" action="/items/update/{{ $item->id }}">
        @csrf
        @method("PUT")
        <div class="mb-3">
            <label for="input-name" class="form-label">Name</label>
            <input type="text" class="form-control" id="input-name" name="name" value="{{ old('name', $item->name) }}">
        </div>
        <div class="mb-3">
            <label for="input-description" class="form-label">Description</label>
            <textarea class="form-control" id="input-description" name="description">{{ old('description', $item->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="input-stock" class="form-label">Stock</label>
            <input type="number" class="form-control" id="input-stock" name="stock" value="{{ old('stock', $item->stock) }}">
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection
