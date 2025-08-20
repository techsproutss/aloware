<!-- resources/views/admin/pages/products/show.blade.php -->
@extends('admin.layouts.main')

@section('title', 'View Product')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
    <li class="breadcrumb-item active">{{ $product->name }}</li>
@endsection

@section('page_title', 'View Product')

@section('page_actions')
    <div class="btn-group" role="group">
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit Product
        </a>
        <form action="{{ route('admin.products.destroy', $product) }}" 
              method="POST" 
              class="d-inline"
              onsubmit="return confirm('Are you sure you want to delete this product?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete Product
            </button>
        </form>
    </div>
@endsection

@section('content')
<div class="row">
    <!-- Main Product Information -->
    <div class="col-md-8">
        <!-- Basic Details -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center mb-4">
                    <div class="col-auto">
                        @if($product->thumbnail)
                            <img src="{{ asset($product->thumbnail) }}" 
                                 alt="{{ $product->name }}" 
                                 class="img-fluid rounded"
                                 style="max-width: 200px;">
                        @else
                            <div class="bg-light rounded p-4 text-center">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col">
                        <h4 class="card-title mb-1">{{ $product->name }}</h4>
                        <p class="text-muted mb-2">
                            {{ $product->category->name }} / {{ $product->subCategory->name }}
                        </p>
                        <div class="d-flex gap-3">
                            <span class="badge bg-primary">ID: {{ $product->product_id }}</span>
                            <span class="badge bg-secondary">Model: {{ $product->model }}</span>
                            
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <h6 class="fw-bold">Price</h6>
                        <p class="text-success fs-4">₹{{ number_format($product->price, 2) }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold">Discount</h6>
                        <p class="text-danger">%{{ number_format($product->discount, 2) }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold">Stock</h6>
                        <p>{{ $product->quantity }} {{ $product->unit }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold">Short Description</h6>
                    <p>{{ $product->short_description }}</p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold">Long Description</h6>
                    <div>{!! ($product->long_description) !!}</div>
                </div>
            </div>
        </div>

        <!-- Product Images -->
        @if($product->product_images && count($product->product_images) > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Product Images</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($product->product_images as $image)
                        <div class="col-md-4">
                            <a href="{{ asset($image) }}" target="_blank">
                                <img src="{{ asset($image) }}" 
                                     alt="Product image" 
                                     class="img-fluid rounded">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Product Video -->
        @if($product->product_video)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Product Video</h5>
            </div>
            <div class="card-body">
                <div class="ratio ratio-16x9">
                    <iframe src="{{ $product->product_video }}" 
                            allowfullscreen 
                            class="rounded"></iframe>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar Information -->
    <div class="col-md-4">
        <!-- Status Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Status Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Stock Status</h6>
                    @if($product->quantity > 0)
                        <span class="badge bg-success">In Stock</span>
                    @else
                        <span class="badge bg-danger">Out of Stock</span>
                    @endif
                </div>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Created At</h6>
                    <p class="mb-0">{{ $product->created_at->format('M d, Y H:i') }}</p>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Last Updated</h6>
                    <p class="mb-0">{{ $product->updated_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Tags -->
        @if($product->tags && count($product->tags) > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Tags</h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($product->tags as $tag)
                        <span class="badge bg-secondary">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Product Variants -->
        @if($product->has_variants && $product->variants->count() > 0)
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Product Variants</h5>
                <a href="{{ route('admin.variants.create', ['product_id' => $product->id]) }}" 
                   class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Add Variant
                </a>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @foreach($product->variants as $variant)
                        <a href="{{ route('admin.variants.show', $variant) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $variant->name }}</h6>
                                <small>₹{{ number_format($variant->price, 2) }}</small>
                            </div>
                            <p class="mb-1 text-muted small">Stock: {{ $variant->quantity }} {{ $variant->unit }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection