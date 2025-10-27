<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .status-toggle { cursor: pointer; padding: 6px 12px; border-radius: 20px; font-size: 0.875rem; font-weight: 500; border: none; outline: none; }
        .status-active { background-color: #d1e7dd; color: #0f5132; }
        .status-inactive { background-color: #f8d7da; color: #721c24; }
        .status-toggle:hover { opacity: 0.8; transform: scale(1.05); }
        .table-actions { display: flex; gap: 8px; }
        .table-actions form { margin: 0; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h1>Category Management</h1>

    <div class="mb-3">
        <a href="{{ route('products.index') }}" class="btn btn-info">Go to Products</a>
    </div>

    {{-- Add Category Button --}}
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addCategoryModal">Add Category</button>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Products</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->products_count ?? 0 }}</td>
                <td>
                    <button
                        class="status-toggle {{ $category->status->value == 'active' ? 'status-active' : 'status-inactive' }}"
                        data-id="{{ $category->id }}" data-status="{{ $category->status->value }}">
                        {{ ucfirst($category->status->value) }}
                    </button>
                </td>
                <td>
                    <div class="table-actions">
                        <button class="btn btn-primary btn-edit"
                                data-id="{{ $category->id }}"
                                data-name="{{ $category->name }}"
                                data-status="{{ $category->status->value }}"
                                data-bs-toggle="modal"
                                data-bs-target="#editCategoryModal">Edit</button>

                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

{{-- Add Category Modal --}}
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('categories.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" name="name" class="form-control mb-3" placeholder="Category Name" required>
                <label>Status</label>
                <select name="status" class="form-control">
                    @foreach (\App\Enums\MainStatusEnum::cases() as $status)
                        <option value="{{ $status->value }}">{{ ucfirst($status->value) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-success">Add</button></div>
        </form>
    </div>
</div>

{{-- Edit Category Modal --}}
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editCategoryForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header"><h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" name="name" id="editCategoryName" class="form-control mb-3" required>
                <label>Status</label>
                <select name="status" id="editStatus" class="form-control">
                    @foreach (\App\Enums\MainStatusEnum::cases() as $status)
                        <option value="{{ $status->value }}">{{ ucfirst($status->value) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const editCategoryForm = document.getElementById('editCategoryForm');
    const editCategoryName = document.getElementById('editCategoryName');
    const editStatus = document.getElementById('editStatus');

    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function () {
            editCategoryName.value = this.dataset.name;
            editStatus.value = this.dataset.status;
            editCategoryForm.action = `{{ url('categories') }}/${this.dataset.id}`;
        });
    });

    document.querySelectorAll('.status-toggle').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const currentStatus = this.dataset.status;
            const newStatus = currentStatus === 'active' ? 'inactive' : 'active';

            
            this.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
            this.dataset.status = newStatus;
            this.classList.toggle('status-active');
            this.classList.toggle('status-inactive');

            fetch(`{{ url('categories') }}/${id}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ status: newStatus })
            }).then(res => res.json())

        });
    });
</script>
</body>
</html>
