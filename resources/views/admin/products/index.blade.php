@extends('layouts.app')

@section('content')
<h2>Products - Admin Panel</h2>

<a href="/admin/products/create" class="btn btn-primary">Add New Product</a>

<table class="table mt-4">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Image URL</th>
        <th>Actions</th>
    </tr>

    @foreach ($products as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->name }}</td>
        <td>${{ $p->price }}</td>
        <td>{{ $p->image }}</td>
        <td>
            <a href="/admin/products/{{ $p->id }}/edit" class="btn btn-warning">Edit</a>

            <form action="/admin/products/{{ $p->id }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
