<table class="table table-bordered">
    <thead>
        <tr>
            <th class="text-center">ID</th>
            <th class="text-center">Name</th>
            <th class="text-center">SKU</th>
            <th class="text-center">Price</th>
            <th class="text-center">Stock</th>
            <th class="text-center">Status</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->sku }}</td>
            <td>{{ $p->price }}</td>
            <td>{{ $p->stock }}</td>
            <td class="text-center">
                <form action="{{ route('admin.products.toggle', $p->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-sm {{ $p->is_active ? 'btn-success' : 'btn-danger' }}">
                        {{ $p->is_active ? 'Active' : 'Inactive' }}
                    </button>
                </form>
            </td>
            <td class="text-center">
                <a href="{{ route('admin.products.show', $p->id) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('admin.products.destroy', $p->id) }}"
                      method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

