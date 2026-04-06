<div class="card shadow-sm">
    <div class="card-header">
        <strong>{{ $product->exists ? 'Edit Product' : 'Add Product' }}</strong>
    </div>

    <div class="card-body">
        <div id="formErrors"></div>

        <form id="productForm"
              action="{{ $product->exists ? route('products.update', $product->id) : route('products.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            @if($product->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" value="{{ $product->category }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            @if($product->image)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $product->image) }}" class="product-image-preview">
                </div>
            @endif

            <button type="submit" class="btn btn-primary">
                {{ $product->exists ? 'Update' : 'Save' }}
            </button>

            @if($product->exists)
                <button type="button" class="btn btn-secondary" id="cancelEdit">Cancel</button>
            @endif
        </form>
    </div>
</div>