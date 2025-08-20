@extends('admin.layouts.main')

@section('content')
<div class="container">
    <!-- Header Section -->
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="mb-0">Prospects Management</h2>
            <p class="text-muted">Manage all your leads and enquiries</p>
        </div>
        {{-- <div class="col-md-6 text-end">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.prospects.export') }}" class="btn btn-outline-success">
                    <i class="fas fa-download"></i> Export
                </a>
                <a href="{{ route('admin.prospects.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Prospect
                </a>
            </div>
        </div> --}}
    </div>

    <!-- Statistics Cards -->
    @if(isset($stats))
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-primary">{{ $stats['total'] ?? 0 }}</h5>
                    <p class="card-text small">Total</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-warning">{{ $stats['new'] ?? 0 }}</h5>
                    <p class="card-text small">New</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-info">{{ $stats['contacted'] ?? 0 }}</h5>
                    <p class="card-text small">Contacted</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-success">{{ $stats['qualified'] ?? 0 }}</h5>
                    <p class="card-text small">Qualified</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-secondary">{{ $stats['this_week'] ?? 0 }}</h5>
                    <p class="card-text small">This Week</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-danger">{{ $stats['follow_ups'] ?? 0 }}</h5>
                    <p class="card-text small">Follow-ups</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.prospects.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="search" 
                               placeholder="Search name, email, phone..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                            <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contacted</option>
                            <option value="qualified" {{ request('status') == 'qualified' ? 'selected' : '' }}>Qualified</option>
                            <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted</option>
                            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="priority">
                            <option value="">All Priority</option>
                            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="source">
                            <option value="">All Sources</option>
                            <option value="website_contact" {{ request('source') == 'website_contact' ? 'selected' : '' }}>Website Contact</option>
                            <option value="product_enquiry" {{ request('source') == 'product_enquiry' ? 'selected' : '' }}>Product Enquiry</option>
                            <option value="quick_enquiry" {{ request('source') == 'quick_enquiry' ? 'selected' : '' }}>Quick Enquiry</option>
                            <option value="phone_call" {{ request('source') == 'phone_call' ? 'selected' : '' }}>Phone Call</option>
                            <option value="whatsapp" {{ request('source') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group w-100" role="group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="{{ route('admin.prospects.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    <!-- Prospects Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>
                                <input type="checkbox" id="select-all" class="form-check-input">
                            </th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Subject</th>
                            <th>Source</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prospects as $prospect)
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input prospect-checkbox" 
                                           value="{{ $prospect->id }}">
                                </td>
                                <td>{{ $prospect->id }}</td>
                                <td>
                                    <div>
                                        <strong>{{ $prospect->name }}</strong>
                                        @if($prospect->company)
                                            <br><small class="text-muted">{{ $prospect->company }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <small class="d-block">
                                            <i class="fas fa-phone text-primary"></i> 
                                            {{ $prospect->formatted_phone ?? $prospect->phone }}
                                        </small>
                                        @if($prospect->email)
                                            <small class="d-block">
                                                <i class="fas fa-envelope text-info"></i> 
                                                {{ $prospect->email }}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        {{ $prospect->subject ?? 'No Subject' }}
                                        @if($prospect->product_name)
                                            <br><small class="text-muted">Product: {{ $prospect->product_name }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ ucfirst(str_replace('_', ' ', $prospect->source ?? 'Unknown')) }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $priorityColors = [
                                            'low' => 'success',
                                            'medium' => 'warning',
                                            'high' => 'danger'
                                        ];
                                        $color = $priorityColors[$prospect->priority ?? 'medium'] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">
                                        {{ ucfirst($prospect->priority ?? 'Medium') }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'new' => 'primary',
                                            'contacted' => 'info',
                                            'qualified' => 'warning',
                                            'converted' => 'success',
                                            'closed' => 'secondary'
                                        ];
                                        $color = $statusColors[$prospect->status ?? 'new'] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">
                                        {{ ucfirst($prospect->status ?? 'New') }}
                                    </span>
                                </td>
                                <td>
                                    <small>{{ $prospect->created_at->format('M d, Y') }}</small>
                                    <br><small class="text-muted">{{ $prospect->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.prospects.show', $prospect) }}" 
                                           class="btn btn-sm btn-outline-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.prospects.edit', $prospect) }}" 
                                           class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.prospects.destroy', $prospect) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    title="Delete"
                                                    onclick="return confirm('Are you sure you want to delete this prospect?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-3x mb-3"></i>
                                        <p>No prospects found.</p>
                                        <a href="{{ route('admin.prospects.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Add First Prospect
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Bulk Actions -->
            @if($prospects->count() > 0)
            <div class="row mt-3">
                <div class="col-md-6">
                    <div id="bulk-actions" class="d-none">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-info" onclick="markAsContacted()">
                                Mark as Contacted
                            </button>
                            <button type="button" class="btn btn-outline-warning" onclick="markAsQualified()">
                                Mark as Qualified
                            </button>
                            <button type="button" class="btn btn-outline-danger" onclick="deleteSelected()">
                                Delete Selected
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    {{ $prospects->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.prospect-checkbox');
    const bulkActions = document.getElementById('bulk-actions');

    // Select all functionality
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        toggleBulkActions();
    });

    // Individual checkbox functionality
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', toggleBulkActions);
    });

    function toggleBulkActions() {
        const checkedBoxes = document.querySelectorAll('.prospect-checkbox:checked');
        if (checkedBoxes.length > 0) {
            bulkActions.classList.remove('d-none');
        } else {
            bulkActions.classList.add('d-none');
        }
    }

    // Bulk action functions
    window.markAsContacted = function() {
        performBulkAction('mark_contacted', 'Mark selected prospects as contacted?');
    };

    window.markAsQualified = function() {
        performBulkAction('mark_qualified', 'Mark selected prospects as qualified?');
    };

    window.deleteSelected = function() {
        performBulkAction('delete', 'Delete selected prospects? This action cannot be undone.');
    };

    function performBulkAction(action, confirmMessage) {
        const checkedBoxes = document.querySelectorAll('.prospect-checkbox:checked');
        const ids = Array.from(checkedBoxes).map(cb => cb.value);

        if (ids.length === 0) {
            alert('Please select at least one prospect.');
            return;
        }

        if (confirm(confirmMessage)) {
            fetch('{{ route("admin.prospects.bulk-action") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    action: action,
                    prospects: ids
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
    }
});
</script>
@endsection