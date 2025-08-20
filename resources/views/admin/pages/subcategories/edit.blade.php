<!-- resources/views/admin/pages/subcategories/edit.blade.php -->
@extends('admin.layouts.main')

@section('title', 'Edit Sub Category')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.subcategories.index') }}">Sub Categories</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('page_title', 'Edit Sub Category')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.subcategories.update', $subcategory) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.pages.subcategories.form')
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Sub Category</button>
                <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection