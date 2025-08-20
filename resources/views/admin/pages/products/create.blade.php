<!-- resources/views/admin/pages/products/create.blade.php -->
@extends('admin.layouts.main')

@section('title', 'Create Product')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('page_title', 'Create Product')

@section('content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.pages.products.form')
    
    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Create Product</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Dynamic subcategories based on category selection
    document.getElementById('product_category_id').addEventListener('change', function() {
        let categoryId = this.value;
        let subcategorySelect = document.getElementById('product_sub_category_id');
        
        // Clear current options
        subcategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
        
        if(categoryId) {
            fetch(`{{ route('admin.get.subcategories') }}?category_id=${categoryId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(subcategory => {
                        let option = new Option(subcategory.name, subcategory.id);
                        subcategorySelect.add(option);
                    });
                });
        }
    });
</script>
<script>
    ClassicEditor
        .create( document.querySelector( '#long_description' ) )
        .catch( error => {
            console.error( error );
        } );
</script>
@endpush