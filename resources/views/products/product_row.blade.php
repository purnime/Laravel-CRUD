<tr>
    <td>{{ $product->id }}</td>
    <td><img src="{{ $product->human_image_url }}" class="product-img"></td>
    <td>{{ $product->name }}</td>
    <td>{{ $product->qty }}</td>
    <td>{{ $product->category?->name ?? 'N/A' }}</td>
    <td>
        <button class="status-toggle status-{{ $product->status->value }}" data-id="{{ $product->id }}"
            data-status="{{ $product->status->value }}">
            {{ ucfirst($product->status->value) }}
        </button>
    </td>
    <td class="table-actions">
        <button class="btn btn-primary btn-edit" data-id="{{ $product->id }}" data-name="{{ $product->name }}"
            data-qty="{{ $product->qty }}" data-description="{{ $product->description }}"
            data-category="{{ $product->category_id }}" data-status="{{ $product->status->value }}"
            data-bs-toggle="modal" data-bs-target="#editProductModal">Edit</button>

        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Delete</button>
        </form>
    </td>
</tr>
