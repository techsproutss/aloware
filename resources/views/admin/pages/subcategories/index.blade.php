<!-- resources/views/admin/pages/subcategories/index.blade.php -->
@extends('admin.layouts.main')

@section('title', 'Product Sub Categories')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Product Sub Categories</li>
@endsection

@section('page_title', 'Product Sub Categories')

@section('page_actions')
    <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Sub Category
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
                        <th>Category</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subcategories as $subcategory)
                        <tr>
                            <td>{{ $subcategory->id }}</td>
                            <td>{{ $subcategory->category->name }}</td>
                            <td>{{ $subcategory->name }}</td>
                            <td>
                                <span class="badge bg-{{ $subcategory->status === 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($subcategory->status) }}
                                </span>
                            </td>
                            <td>{{ $subcategory->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.subcategories.edit', $subcategory) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.subcategories.destroy', $subcategory) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this sub category?');">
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
                            <td colspan="6" class="text-center">No sub categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $subcategories->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection