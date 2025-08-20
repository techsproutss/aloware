<!-- resources/views/admin/pages/subcategories/create.blade.php -->
@extends('admin.layouts.main')

@section('title', 'Create Sub Category')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.subcategories.index') }}">Sub Categories</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('page_title', 'Create Sub Category')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.subcategories.store') }}" method="POST">
            @csrf
            @include('admin.pages.subcategories.form')
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Create Sub Category</button>
                <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection