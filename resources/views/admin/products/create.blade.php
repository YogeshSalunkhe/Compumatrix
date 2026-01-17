@extends('admin.layouts.app')

@section('content')
<h3>Add Product</h3>

<form action="{{ route('admin.products.store') }}" method="POST">
    @csrf

    @include('admin.products.form')

    <button class="btn btn-primary mt-3">Save</button>
</form>
@endsection
