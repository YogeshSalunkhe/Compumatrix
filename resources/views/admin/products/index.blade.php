@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Products</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add Product</a>
</div>

<input type="text" id="search" class="form-control mb-3" placeholder="Search by name or SKU">

<div id="table-area">
    @include('admin.products.table')
    {{ $products->links() }}
</div>



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$('#search').on('keyup', function(){
    let value = $(this).val();

    $.ajax({
        url: "{{ route('admin.products.index') }}",
        method: "GET",
        data: { search: value },
        success: function(data){
            $('#table-area').html(data);
        }
    });
});
</script>

@endsection
