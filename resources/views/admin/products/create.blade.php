@extends('layouts.app')

@section('content')
<h2>Add Product</h2>

<form action="/admin/products" method="POST">
    @csrf

    <label>Name</label>
    <input type="text" name="name" class="form-control">

    <label>Price</label>
    <input type="number" name="price" class="form-control">

    <label>Image URL</label>
    <input type="text" name="image" class="form-control">

    <button class="btn btn-success mt-3">Save</button>
</form>
@endsection
