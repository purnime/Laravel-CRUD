<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .status-toggle {
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
            border: none;
            transition: 0.3s;
        }

        .status-active {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .status-inactive {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-toggle:hover {
            opacity: 0.8;
            transform: scale(1.05);
        }

        .table-actions {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h1>Product Management</h1>

        <div class="mb-3 d-flex gap-2">
            <a href="{{ route('categories.index') }}" class="btn btn-info">Go to Categories</a>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal">Add
                Product</button>
            <button id="toggleStatusBtn" class="btn btn-warning">Show active Products</button>
        </div>

        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Qty</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="productsTableBody">
                @foreach ($products as $product)
                    @include('products.product_row', ['product' => $product])
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Add Product Modal --}}
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('products.store') }}" method="POST" class="modal-content"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="name" class="form-control mb-3" placeholder="Name">
                    <input type="number" name="qty" class="form-control mb-3" placeholder="Qty">
                    <textarea name="description" class="form-control mb-3" placeholder="Description"></textarea>

                    <label>Category</label>
                    <select name="category_id" class="form-control mb-3">
                        <option value="">--Select--</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>

                    <label>Status</label>
                    <select name="status" class="form-control mb-3">
                        @foreach (\App\Enums\MainStatusEnum::cases() as $status)
                            <option value="{{ $status->value }}">{{ ucfirst($status->value) }}</option>
                        @endforeach
                    </select>

                    <label>Image</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Add Product</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Product Modal --}}
    <div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editProductForm" method="POST" class="modal-content" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="name" id="editProductName" class="form-control mb-3">
                    <input type="number" name="qty" id="editProductQty" class="form-control mb-3">
                    <textarea name="description" id="editProductDescription" class="form-control mb-3"></textarea>

                    <label>Category</label>
                    <select name="category_id" id="editProductCategory" class="form-control mb-3">
                        <option value="">--Select--</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>

                    <label>Status</label>
                    <select name="status" id="editProductStatus" class="form-control mb-3">
                        @foreach (\App\Enums\MainStatusEnum::cases() as $status)
                            <option value="{{ $status->value }}">{{ ucfirst($status->value) }}</option>
                        @endforeach
                    </select>

                    <label>Image</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update Product</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let showingActive = true;

        // Toggle Active/Inactive
        document.getElementById('toggleStatusBtn').addEventListener('click', async function() {
            const status = showingActive ? 'inactive' : 'active';
            const res = await fetch(`/products/status/${status}`);
            const html = await res.text();
            document.getElementById('productsTableBody').innerHTML = html;
            this.textContent = showingActive ? 'Show Active Products' : 'Show Inactive Products';
            showingActive = !showingActive;
            attachStatusToggle();
            attachEditButtons();
        });

        // Status button click
        function attachStatusToggle() {
            document.querySelectorAll('.status-toggle').forEach(button => {
                button.addEventListener('click', async () => {
                    const id = button.dataset.id;
                    const currentStatus = button.dataset.status;
                    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';

                    button.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                    button.dataset.status = newStatus;
                    button.className = 'status-toggle status-' + newStatus;

                    await fetch(`/products/${id}/status`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content
                        },
                        body: JSON.stringify({
                            status: newStatus
                        })
                    });
                });
            });
        }

        // Edit button prefill
        function attachEditButtons() {
            document.querySelectorAll('.btn-edit').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.dataset.id;
                    document.getElementById('editProductName').value = this.dataset.name;
                    document.getElementById('editProductQty').value = this.dataset.qty;
                    document.getElementById('editProductDescription').value = this.dataset.description ||
                        '';
                    document.getElementById('editProductCategory').value = this.dataset.category;
                    document.getElementById('editProductStatus').value = this.dataset.status;
                    document.getElementById('editProductForm').action = `/products/${id}`;
                });
            });
        }

        // Initial attach
        attachStatusToggle();
        attachEditButtons();
    </script>
</body>

</html>
