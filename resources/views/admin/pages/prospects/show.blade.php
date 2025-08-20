@extends('admin.layouts.main')

@section('content')
<div class="container py-4">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-user-circle me-2"></i>Prospect Details
                    </h5>
                    <div class="d-flex gap-2">
                        @php
                            $statusColors = [
                                'new' => 'primary',
                                'contacted' => 'info',
                                'qualified' => 'warning',
                                'converted' => 'success',
                                'closed' => 'secondary'
                            ];
                            $priorityColors = [
                                'low' => 'success',
                                'medium' => 'warning',
                                'high' => 'danger'
                            ];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$prospect->status ?? 'new'] ?? 'secondary' }}">
                            {{ ucfirst($prospect->status ?? 'New') }}
                        </span>
                        <span class="badge bg-{{ $priorityColors[$prospect->priority ?? 'medium'] ?? 'secondary' }}">
                            {{ ucfirst($prospect->priority ?? 'Medium') }} Priority
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Contact Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-address-card me-2"></i>Contact Information
                            </h6>
                            <div class="mb-3">
                                <label class="fw-bold text-muted">Full Name:</label>
                                <p class="mb-1">{{ $prospect->name }}</p>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold text-muted">Phone Number:</label>
                                <p class="mb-1">
                                    <a href="tel:{{ $prospect->phone }}" class="text-decoration-none">
                                        <i class="fas fa-phone text-primary me-1"></i>
                                        {{ $prospect->formatted_phone ?? $prospect->phone }}
                                    </a>
                                </p>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold text-muted">Email Address:</label>
                                <p class="mb-1">
                                    @if($prospect->email)
                                        <a href="mailto:{{ $prospect->email }}" class="text-decoration-none">
                                            <i class="fas fa-envelope text-info me-1"></i>
                                            {{ $prospect->email }}
                                        </a>
                                    @else
                                        <span class="text-muted">Not provided</span>
                                    @endif
                                </p>
                            </div>

                            @if($prospect->company)
                            <div class="mb-3">
                                <label class="fw-bold text-muted">Company:</label>
                                <p class="mb-1">
                                    <i class="fas fa-building text-secondary me-1"></i>
                                    {{ $prospect->company }}
                                </p>
                            </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Enquiry Details
                            </h6>
                            
                            @if($prospect->subject)
                            <div class="mb-3">
                                <label class="fw-bold text-muted">Subject:</label>
                                <p class="mb-1">{{ $prospect->subject }}</p>
                            </div>
                            @endif

                            @if($prospect->product_name)
                            <div class="mb-3">
                                <label class="fw-bold text-muted">Product:</label>
                                <p class="mb-1">
                                    <i class="fas fa-box text-warning me-1"></i>
                                    {{ $prospect->product_name }}
                                    @if($prospect->quantity && $prospect->unit)
                                        <br><small class="text-muted">Quantity: {{ $prospect->quantity }} {{ $prospect->unit }}</small>
                                    @endif
                                </p>
                            </div>
                            @endif

                            <div class="mb-3">
                                <label class="fw-bold text-muted">Source:</label>
                                <p class="mb-1">
                                    <span class="badge bg-secondary">
                                        {{ ucfirst(str_replace('_', ' ', $prospect->source ?? 'Unknown')) }}
                                    </span>
                                </p>
                            </div>

                            @if($prospect->newsletter_subscription)
                            <div class="mb-3">
                                <label class="fw-bold text-muted">Newsletter:</label>
                                <p class="mb-1">
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Subscribed
                                    </span>
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Message -->
                    @if($prospect->message)
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-comment-dots me-2"></i>Message
                        </h6>
                        <div class="p-3 bg-light rounded">
                            <p class="mb-0">{{ $prospect->message }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Notes -->
                    @if($prospect->notes)
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-sticky-note me-2"></i>Internal Notes
                        </h6>
                        <div class="p-3 bg-warning bg-opacity-10 rounded border-start border-warning border-4">
                            <pre class="mb-0 text-wrap">{{ $prospect->notes }}</pre>
                        </div>
                    </div>
                    @endif

                    <!-- Tracking Information -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-chart-line me-2"></i>Tracking Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">Created:</small>
                                <p class="mb-2">{{ $prospect->created_at->format('F d, Y \a\t H:i:s') }}</p>
                                
                                @if($prospect->updated_at != $prospect->created_at)
                                <small class="text-muted">Last Updated:</small>
                                <p class="mb-2">{{ $prospect->updated_at->format('F d, Y \a\t H:i:s') }}</p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                @if($prospect->ip_address)
                                <small class="text-muted">IP Address:</small>
                                <p class="mb-2">{{ $prospect->ip_address }}</p>
                                @endif
                                
                                @if($prospect->follow_up_date)
                                <small class="text-muted">Follow-up Date:</small>
                                <p class="mb-2">
                                    <span class="badge bg-info">
                                        {{ $prospect->follow_up_date->format('M d, Y') }}
                                    </span>
                                </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.prospects.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to List
                        </a>
                        <div class="btn-group" role="group">
                            <!-- Quick Contact Actions -->
                            <a href="tel:{{ $prospect->phone }}" class="btn btn-success">
                                <i class="fas fa-phone me-2"></i>Call
                            </a>
                            @if($prospect->email)
                            <a href="mailto:{{ $prospect->email }}?subject=Follow-up: {{ $prospect->subject }}" class="btn btn-info">
                                <i class="fas fa-envelope me-2"></i>Email
                            </a>
                            @endif
                            {{-- <a href="https://wa.me/91{{ $prospect->phone }}?text=Hi%20{{ urlencode($prospect->name) }},%20Thank%20you%20for%20your%20enquiry." 
                               target="_blank" class="btn btn-success">
                                <i class="fab fa-whatsapp me-2"></i>WhatsApp
                            </a> --}}
                            
                            <!-- Management Actions -->
                            <a href="{{ route('admin.prospects.edit', $prospect) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit
                            </a>
                            <form action="{{ route('admin.prospects.destroy', $prospect) }}" 
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-danger" 
                                        onclick="return confirm('Are you sure you want to delete this prospect?')">
                                    <i class="fas fa-trash me-2"></i>Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Status Update -->
            
            <!-- Timeline -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-history me-2"></i>Activity Timeline
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Prospect Created</h6>
                                <p class="timeline-text">Initial enquiry received from {{ ucfirst(str_replace('_', ' ', $prospect->source)) }}</p>
                                <small class="text-muted">{{ $prospect->created_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        
                        @if($prospect->updated_at != $prospect->created_at)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Last Updated</h6>
                                <p class="timeline-text">Prospect information was modified</p>
                                <small class="text-muted">{{ $prospect->updated_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                        
                        @if($prospect->follow_up_date)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Follow-up Scheduled</h6>
                                <p class="timeline-text">Follow-up scheduled for {{ $prospect->follow_up_date->format('M d, Y') }}</p>
                                <small class="text-muted">
                                    @if($prospect->follow_up_date->isPast())
                                        <span class="text-danger">Overdue</span>
                                    @elseif($prospect->follow_up_date->isToday())
                                        <span class="text-warning">Today</span>
                                    @else
                                        <span class="text-success">Upcoming</span>
                                    @endif
                                </small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background-color: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 25px;
}

.timeline-marker {
    position: absolute;
    left: -37px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #dee2e6;
}

.timeline-content h6 {
    margin-bottom: 5px;
    font-size: 14px;
}

.timeline-text {
    margin-bottom: 5px;
    font-size: 13px;
    color: #6c757d;
}
</style>
@endsection