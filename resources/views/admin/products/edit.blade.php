@extends('admin.layouts.app')

@section('content')

<h3>Edit Product</h3>

<form action="{{ route('admin.products.update', $product->id) }}" method="post">
    @csrf 
    @method('PATCH')

    @include('admin.products.form')

    <button class="btn btn-primary mt-3">Update</button>
</form>

@endsection
