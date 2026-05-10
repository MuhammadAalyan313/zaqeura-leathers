@extends('layouts.admin')

@section('content')

<div class="main-header">
    <h4>Edit Product</h4>
</div>

<div class="card">
    <div class="card-block">

        <form>

            <div class="form-group">
                <label>Product Name</label>
                <input type="text" class="form-control" value="Sample Product">
            </div>

            <div class="form-group">
                <label>Category</label>
                <select class="form-control">
                    <option selected>Category A</option>
                    <option>Category B</option>
                </select>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea class="form-control">Sample description</textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select class="form-control">
                    <option selected>active</option>
                    <option>inactive</option>
                </select>
            </div>

            <button class="btn btn-primary">Update Product</button>

        </form>

    </div>
</div>

@endsection