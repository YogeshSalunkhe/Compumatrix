@extends('admin.layouts.app')

@section('content')

<h3>Product Details</h3>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $product->name }}</h5>
        <p class="card-text"><strong>SKU:</strong> {{ $product->sku }}</p>
        <p class="card-text"><strong>Price:</strong> {{ $product->price }}</p>
        <p class="card-text"><strong>Stock:</strong> {{ $product->stock }}</p>
        <p class="card-text"><strong>Status:</strong> {{ $product->is_active ? 'Active' : 'Inactive' }}</p>
        <p class="card-text"><strong>Created:</strong> {{ $product->created_at->format('Y-m-d H:i') }}</p>
        <p class="card-text"><strong>Updated:</strong> {{ $product->updated_at->format('Y-m-d H:i') }}</p>
    </div>
</div>

<a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning mt-3">Edit</a>
<a href="{{ route('admin.products.index') }}" class="btn btn-secondary mt-3">Back to List</a>

@endsection