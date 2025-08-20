<!-- resources/views/admin/dashboard.blade.php -->
@extends('admin.layouts.main')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('page_title', 'Dashboard Overview')

@section('content')
    <style>
        .hover-shadow {
            transition: all 0.3s ease;
        }

        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .bg-primary,
        .bg-success,
        .bg-warning,
        .bg-info {
            padding: 0.75rem;
            transition: all 0.3s ease;
        }

        .hover-shadow:hover .bg-primary,
        .hover-shadow:hover .bg-success,
        .hover-shadow:hover .bg-warning,
        .hover-shadow:hover .bg-info {
            transform: scale(1.1);
        }

        h1 {
            font-size: 2rem;
            font-weight: 600;
            color: #2d3748;
        }

        .card-title {
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
    </style>
    <div class="container-fluid p-0">
        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <!-- Total Products Card -->
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
                    <div class="card hover-shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col mt-0">
                                    <h5 class="card-title text-dark">Total Products</h5>
                                </div>
                                <div class="col-auto">
                                    <div class="bg-primary text-white rounded-circle p-2">
                                        <i class="fas fa-box fa-fw"></i>
                                    </div>
                                </div>
                            </div>
                            <h1 class="mt-1 mb-3">{{ number_format($totalProducts) }}</h1>
                            <div class="mb-0">
                                @if ($productsGrowth > 0)
                                    <span class="text-success">
                                        <i class="fas fa-arrow-up"></i> {{ number_format($productsGrowth, 2) }}%
                                    </span>
                                @elseif($productsGrowth < 0)
                                    <span class="text-danger">
                                        <i class="fas fa-arrow-down"></i> {{ number_format(abs($productsGrowth), 2) }}%
                                    </span>
                                @else
                                    <span class="text-muted">
                                        <i class="fas fa-minus"></i> 0%
                                    </span>
                                @endif
                                <span class="text-muted">Since last week</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- New Leads Card -->
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route('admin.prospects.index') }}" class="text-decoration-none">
                    <div class="card hover-shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col mt-0">
                                    <h5 class="card-title text-dark">New Leads</h5>
                                </div>
                                <div class="col-auto">
                                    <div class="bg-success text-white rounded-circle p-2">
                                        <i class="fas fa-users fa-fw"></i>
                                    </div>
                                </div>
                            </div>
                            <h1 class="mt-1 mb-3">{{ number_format($totalLeads) }}</h1>
                            <div class="mb-0">
                                @if ($leadsGrowth > 0)
                                    <span class="text-success">
                                        <i class="fas fa-arrow-up"></i> {{ number_format($leadsGrowth, 2) }}%
                                    </span>
                                @elseif($leadsGrowth < 0)
                                    <span class="text-danger">
                                        <i class="fas fa-arrow-down"></i> {{ number_format(abs($leadsGrowth), 2) }}%
                                    </span>
                                @else
                                    <span class="text-muted">
                                        <i class="fas fa-minus"></i> 0%
                                    </span>
                                @endif
                                <span class="text-muted">Since last week</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Active Categories Card -->
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route('admin.categories.index') }}" class="text-decoration-none">
                    <div class="card hover-shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col mt-0">
                                    <h5 class="card-title text-dark">Active Categories</h5>
                                </div>
                                <div class="col-auto">
                                    <div class="bg-warning text-white rounded-circle p-2">
                                        <i class="fas fa-th-large fa-fw"></i>
                                    </div>
                                </div>
                            </div>
                            <h1 class="mt-1 mb-3">{{ number_format($totalCategories) }}</h1>
                            <div class="mb-0">
                                @if ($categoriesGrowth > 0)
                                    <span class="text-success">
                                        <i class="fas fa-arrow-up"></i> {{ number_format($categoriesGrowth, 2) }}%
                                    </span>
                                @elseif($categoriesGrowth < 0)
                                    <span class="text-danger">
                                        <i class="fas fa-arrow-down"></i> {{ number_format(abs($categoriesGrowth), 2) }}%
                                    </span>
                                @else
                                    <span class="text-muted">
                                        <i class="fas fa-minus"></i> 0%
                                    </span>
                                @endif
                                <span class="text-muted">Since last week</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Product Views Card -->
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route('admin.products.index') }}?sort=views" class="text-decoration-none">
                    <div class="card hover-shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col mt-0">
                                    <h5 class="card-title text-dark">Product Views</h5>
                                </div>
                                <div class="col-auto">
                                    <div class="bg-info text-white rounded-circle p-2">
                                        <i class="fas fa-eye fa-fw"></i>
                                    </div>
                                </div>
                            </div>
                            <h1 class="mt-1 mb-3">{{ number_format($totalViews) }}</h1>
                            <div class="mb-0">
                                @if ($viewsGrowth > 0)
                                    <span class="text-success">
                                        <i class="fas fa-arrow-up"></i> {{ number_format($viewsGrowth, 2) }}%
                                    </span>
                                @elseif($viewsGrowth < 0)
                                    <span class="text-danger">
                                        <i class="fas fa-arrow-down"></i> {{ number_format(abs($viewsGrowth), 2) }}%
                                    </span>
                                @else
                                    <span class="text-muted">
                                        <i class="fas fa-minus"></i> 0%
                                    </span>
                                @endif
                                <span class="text-muted">Since last week</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row mb-4">
            <div class="col-12 col-lg-8">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Leads Analytics</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="leadsChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Product Categories Distribution</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="categoriesChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Latest Leads</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestLeads as $lead)
                                    <tr>
                                        <td>{{ $lead->name }}</td>
                                        <td>{{ $lead->email }}</td>
                                        <td>{{ $lead->created_at->format('Y-m-d') }}</td>
                                        <td><span class="badge bg-success">New</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No leads found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Products</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentProducts as $product)
                                    <tr>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->category->name ?? 'N/A' }}</td>
                                        <td>₹{{ number_format($product->price, 2) }}</td>
                                        <td>
                                            @if ($product->quantity > 10)
                                                <span class="badge bg-success">Active</span>
                                            @elseif($product->quantity > 0)
                                                <span class="badge bg-warning">Low Stock</span>
                                            @else
                                                <span class="badge bg-danger">Out of Stock</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No products found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .chart {
            position: relative;
            width: 100%;
        }

        .bg-primary,
        .bg-success,
        .bg-warning,
        .bg-info {
            padding: 0.5rem;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Leads Chart
            const leadsCtx = document.getElementById('leadsChart').getContext('2d');
            new Chart(leadsCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($leadsData['labels']) !!},
                    datasets: [{
                        label: 'Leads',
                        data: {!! json_encode($leadsData['data']) !!},
                        fill: false,
                        borderColor: 'rgb(75, 192, 192)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Categories Chart
            const categoriesCtx = document.getElementById('categoriesChart').getContext('2d');
            new Chart(categoriesCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($categoriesData['labels']) !!},
                    datasets: [{
                        data: {!! json_encode($categoriesData['data']) !!},
                        backgroundColor: [
                            'rgb(255, 99, 132)',
                            'rgb(54, 162, 235)',
                            'rgb(255, 205, 86)',
                            'rgb(75, 192, 192)',
                            'rgb(153, 102, 255)',
                            'rgb(255, 159, 64)'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
    </script>
@endpush
