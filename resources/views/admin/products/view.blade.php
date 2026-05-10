@extends('layouts.admin')

@section('content')

<div class="main-header">
    <h4>Product Detail</h4>
</div>

<div class="card">
    <div class="card-block">

        <div class="row">

            {{-- LEFT SIDE --}}
            <div class="col-md-6">

                <h5><strong>Name:</strong></h5>
                <p>{{ $product->name }}</p>

                <h5><strong>Category:</strong></h5>
                <p>{{ $product->category->name ?? 'N/A' }}</p>

                <h5><strong>Status:</strong></h5>
                @if($product->status == 'active')
                    <span class="badge badge-success">Active</span>
                @else
                    <span class="badge badge-primary">Inactive</span>
                @endif

                <h5 class="mt-3"><strong>Description:</strong></h5>
                <p>{{ $product->description ?? 'N/A' }}</p>

            </div>

            {{-- RIGHT SIDE (IMAGES) --}}
            <div class="col-md-6">

                <h5><strong>Images:</strong></h5>

                <div class="row">
                    @forelse($product->images as $image)
                        <div class="col-md-4 mb-2">
                            <img src="{{ asset('storage/'.$image->image_url) }}"
                                 class="img-fluid"
                                 style="height:120px; object-fit:cover;">
                        </div>
                    @empty
                        <p>No Images</p>
                    @endforelse
                </div>

            </div>

        </div>

        <hr>

        {{-- VARIANTS --}}
        <h5><strong>Variants</strong></h5>

        <div class="table-responsive">
            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Price</th>
                        <th>Stock</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($product->productVariants as $variant)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $variant->name }}</td>
                        <td>{{ $variant->sku }}</td>
                        <td>${{ $variant->price }}</td>
                        <td>{{ $variant->stock }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">No Variants Found</td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>

    </div>
</div>

@endsection