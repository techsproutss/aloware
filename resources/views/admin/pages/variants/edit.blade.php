<!-- resources/views/admin/pages/variants/edit.blade.php -->
@extends('admin.layouts.main')

@section('title', 'Edit Product Variant')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.variants.index') }}">Product Variants</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('page_title', 'Edit Product Variant')

@section('content')
<form action="{{ route('admin.variants.update', $variant) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.pages.variants.form')
    
    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Update Variant</button>
        <a href="{{ route('admin.variants.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection
@push('scripts')
<script>
    ClassicEditor
        .create( document.querySelector( '#long_description' ) )
        .catch( error => {
            console.error( error );
        } );
</script> 
@endpush