@extends('layouts.admin')

@section('content')

<div class="main-header">
    <h4>Products</h4>
</div>

@if(auth()->user()->hasPermission('create_products'))
<div class="mb-3">
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        + Create Product
    </a>
</div>
@endif

<div class="card">
    <div class="card-block">

        <div class="table-responsive">
            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $product->name }}</td>

                        <td>
                            {{ $product->category->name ?? 'N/A' }}
                        </td>

                        <td>
                            @if($product->status == 'active')
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-primary">Inactive</span>
                            @endif
                        </td>

                        <td>

                            {{-- EDIT --}}
                            @if(auth()->user()->hasPermission('update_products'))
                            <a href="{{ route('admin.products.edit', $product->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>
                            @endif
                            {{-- VIEW --}}
                            @if(auth()->user()->hasPermission('view_products'))
                            <a href="{{ route('admin.products.view', $product->id) }}"
                               class="btn btn-sm btn-warning">
                                View Products
                            </a>
                            @endif

                            {{-- DELETE --}}
                            @if(auth()->user()->hasPermission('delete_products'))
                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                  method="POST"
                                  style="display:inline-block;">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure?')">
                                    Delete
                                </button>
                            </form>
                            @endif

                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No Products Found
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection