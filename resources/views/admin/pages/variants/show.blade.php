<!-- resources/views/admin/pages/variants/show.blade.php -->
@extends('admin.layouts.main')

@section('title', 'View Variant')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.products.show', $variant->product) }}">{{ $variant->product->name }}</a>
    </li>
    <li class="breadcrumb-item active">{{ $variant->name }}</li>
@endsection

@section('page_title', 'View Variant')

@section('page_actions')
    <div class="btn-group" role="group">
        <a href="{{ route('admin.variants.edit', $variant) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit Variant
        </a>
        <form action="{{ route('admin.variants.destroy', $variant) }}" 
              method="POST" 
              class="d-inline"
              onsubmit="return confirm('Are you sure you want to delete this variant?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete Variant
            </button>
        </form>
    </div>
@endsection

@section('content')
<div class="row">
    <!-- Main Variant Information -->
    <div class="col-md-8">
        <!-- Basic Details -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center mb-4">
                    <div class="col-auto">
                        @if($variant->thumbnail)
                            <img src="{{ asset($variant->thumbnail) }}" 
                                 alt="{{ $variant->name }}" 
                                 class="img-fluid rounded"
                                 style="max-width: 200px;">
                        @else
                            <div class="bg-light rounded p-4 text-center">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col">
                        <div class="mb-2">
                            <small class="text-muted">Parent Product:</small>
                            <h5 class="mb-0">
                                <a href="{{ route('admin.products.show', $variant->product) }}">
                                    {{ $variant->product->name }}
                                </a>
                            </h5>
                        </div>
                        <h4 class="card-title mb-1">{{ $variant->name }}</h4>
                        <p class="text-muted mb-2">
                            {{ $variant->product->category->name }} / 
                            {{ $variant->product->subCategory->name }}
                        </p>
                        <div class="d-flex gap-3">
                            <span class="badge bg-primary">ID: {{ $variant->product_id_variant }}</span>
                            <span class="badge bg-secondary">Model: {{ $variant->model }}</span>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <h6 class="fw-bold">Price</h6>
                        <p class="text-success fs-4">₹{{ number_format($variant->price, 2) }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold">Discount</h6>
                        <p class="text-danger">₹{{ number_format($variant->discount, 2) }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold">Stock</h6>
                        <p>{{ $variant->quantity }} {{ $variant->unit }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold">Short Description</h6>
                    <p>{{ $variant->short_description }}</p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold">Long Description</h6>
                    <div>{!! $variant->long_description !!}</div>
                </div>
            </div>
        </div>

        <!-- Variant Images -->
        @if($variant->product_images && count($variant->product_images) > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Variant Images</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($variant->product_images as $image)
                        <div class="col-md-4">
                            <a href="{{ asset($image) }}" target="_blank">
                                <img src="{{ asset($image) }}" 
                                     alt="Variant image" 
                                     class="img-fluid rounded">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Variant Video -->
        @if($variant->product_video)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Variant Video</h5>
            </div>
            <div class="card-body">
                <div class="ratio ratio-16x9">
                    <iframe src="{{ $variant->product_video }}" 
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
                    @if($variant->quantity > 0)
                        <span class="badge bg-success">In Stock</span>
                    @else
                        <span class="badge bg-danger">Out of Stock</span>
                    @endif
                </div>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Created At</h6>
                    <p class="mb-0">{{ $variant->created_at->format('M d, Y H:i') }}</p>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Last Updated</h6>
                    <p class="mb-0">{{ $variant->updated_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Tags -->
        @if($variant->tags && count($variant->tags) > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Tags</h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($variant->tags as $tag)
                        <span class="badge bg-secondary">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Other Variants -->
        @if($otherVariants->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Other Variants</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @foreach($otherVariants as $otherVariant)
                        <a href="{{ route('admin.variants.show', $otherVariant) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $otherVariant->name }}</h6>
                                <small>₹{{ number_format($otherVariant->price, 2) }}</small>
                            </div>
                            <p class="mb-1 text-muted small">
                                Stock: {{ $otherVariant->quantity }} {{ $otherVariant->unit }}
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection