<!-- resources/views/admin/pages/variants/index.blade.php -->
@extends('admin.layouts.main')

@section('title', 'Product Variants')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Product Variants</li>
@endsection

@section('page_title', 'Product Variants')

@section('page_actions')
    <a href="{{ route('admin.variants.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Variant
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Parent Product</th>
                        <th>Thumbnail</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($variants as $variant)
                        <tr>
                            <td>{{ $variant->id }}</td>
                            <td>{{ $variant->product->name }}</td>
                            <td>
                                @if($variant->thumbnail)
                                    <img src="{{ asset($variant->thumbnail) }}" 
                                         alt="{{ $variant->name }}" 
                                         width="50">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>{{ $variant->name }}</td>
                            <td>₹{{ number_format($variant->price, 2) }}</td>
                            <td>
                                @if($variant->quantity > 0)
                                    <span class="badge bg-success">In Stock</span>
                                @else
                                    <span class="badge bg-danger">Out of Stock</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.variants.show', $variant) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.variants.edit', $variant) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.variants.destroy', $variant) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this variant?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No variants found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $variants->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection