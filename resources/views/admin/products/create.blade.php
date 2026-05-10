@extends('layouts.admin')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
</pre>
    <div class="main-header">
        <h4>Create Product</h4>
    </div>

    <div class="card">
        <div class="card-block">

            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf

                {{-- PRODUCT NAME --}}
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter product name"
                        value="{{ old('name') }}">
                </div>

                {{-- CATEGORY --}}
                <div class="form-group">
                    <label>Category</label>
                    <select name="categories_id" class="form-control">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- DESCRIPTION --}}
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                </div>

                {{-- STATUS --}}
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                {{-- IMAGES --}}
                <div class="form-group">
                    <label>Product Images</label>
                    <input type="file" name="images[]" multiple class="form-control">
                </div>

                {{-- VARIANTS --}}
                <hr>
                <h5>Product Variants</h5>

                <div id="variants-wrapper">

                    <div class="variant-item row mb-2">

                        <div class="col-md-3">
                            <input type="text" name="variants[0][name]" class="form-control" placeholder="Variant Name">
                        </div>

                        <div class="col-md-2">
                            <input type="text" name="variants[0][sku]" class="form-control" placeholder="SKU">
                        </div>

                        <div class="col-md-3">
                            <input type="number" name="variants[0][price]" class="form-control" placeholder="Price">
                        </div>

                        <div class="col-md-2">
                            <input type="number" name="variants[0][stock]" class="form-control" placeholder="Stock">
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger remove-variant">X</button>
                        </div>

                    </div>

                </div>

                <button type="button" class="btn btn-primary mb-3" id="add-variant">
                    + Add Variant
                </button>

                <br>

                {{-- SUBMIT --}}
                <button type="submit" class="btn btn-success">
                    Save Product
                </button>

            </form>

        </div>
    </div>

@endsection
<!-- #region -->