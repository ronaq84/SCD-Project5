@extends('layouts.app')

@section('content')
<h2>Edit Product</h2>

<form action="/admin/products/{{ $product->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name</label>
    <input type="text" name="name" value="{{ $product->name }}" class="form-control">

    <label>Price</label>
    <input type="number" name="price" value="{{ $product->price }}" class="form-control">

    <label>Image URL</label>
    <input type="text" name="image" value="{{ $product->image }}" class="form-control">

    <button class="btn btn-success mt-3">Update</button>
</form>
@endsection
