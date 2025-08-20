@extends('admin.layouts.main')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Edit Prospect
                    </h5>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.prospects.update', $prospect) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-user me-2"></i>Basic Information
                                </h6>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $prospect->name) }}" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="company" class="form-label">Company Name</label>
                                <input type="text" 
                                       class="form-control @error('company') is-invalid @enderror" 
                                       id="company" 
                                       name="company" 
                                       value="{{ old('company', $prospect->company) }}">
                                @error('company')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-phone me-2"></i>Contact Information
                                </h6>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <div class="input-group">
                                    <span class="input-group-text">🇮🇳 +91</span>
                                    <input type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" 
                                           name="phone" 
                                           value="{{ old('phone', $prospect->phone) }}" 
                                           pattern="[6-9][0-9]{9}"
                                           required>
                                </div>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $prospect->email) }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Enquiry Details -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-clipboard-list me-2"></i>Enquiry Details
                                </h6>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" 
                                       class="form-control @error('subject') is-invalid @enderror" 
                                       id="subject" 
                                       name="subject" 
                                       value="{{ old('subject', $prospect->subject) }}">
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="product_id" class="form-label">Product</label>
                                <select class="form-select @error('product_id') is-invalid @enderror" 
                                        id="product_id" 
                                        name="product_id">
                                    <option value="">Select Product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" 
                                                {{ old('product_id', $prospect->product_id) == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" 
                                       class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" 
                                       name="quantity" 
                                       value="{{ old('quantity', $prospect->quantity) }}"
                                       min="1">
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="unit" class="form-label">Unit</label>
                                <select class="form-select @error('unit') is-invalid @enderror" 
                                        id="unit" 
                                        name="unit">
                                    <option value="">Select Unit</option>
                                    <option value="Pieces" {{ old('unit', $prospect->unit) == 'Pieces' ? 'selected' : '' }}>Pieces</option>
                                    <option value="Sets" {{ old('unit', $prospect->unit) == 'Sets' ? 'selected' : '' }}>Sets</option>
                                    <option value="Dozens" {{ old('unit', $prospect->unit) == 'Dozens' ? 'selected' : '' }}>Dozens</option>
                                    <option value="Kg" {{ old('unit', $prospect->unit) == 'Kg' ? 'selected' : '' }}>Kg</option>
                                    <option value="Grams" {{ old('unit', $prospect->unit) == 'Grams' ? 'selected' : '' }}>Grams</option>
                                    <option value="Boxes" {{ old('unit', $prospect->unit) == 'Boxes' ? 'selected' : '' }}>Boxes</option>
                                    <option value="Cartons" {{ old('unit', $prospect->unit) == 'Cartons' ? 'selected' : '' }}>Cartons</option>
                                </select>
                                @error('unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label for="message" class="form-label">Message/Requirements</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" 
                                          id="message" 
                                          name="message" 
                                          rows="4"
                                          placeholder="Customer's message or requirements...">{{ old('message', $prospect->message) }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Management Details -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-cogs me-2"></i>Management Details
                                </h6>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="new" {{ old('status', $prospect->status) == 'new' ? 'selected' : '' }}>New</option>
                                    <option value="contacted" {{ old('status', $prospect->status) == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                    <option value="qualified" {{ old('status', $prospect->status) == 'qualified' ? 'selected' : '' }}>Qualified</option>
                                    <option value="converted" {{ old('status', $prospect->status) == 'converted' ? 'selected' : '' }}>Converted</option>
                                    <option value="closed" {{ old('status', $prospect->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="priority" class="form-label">Priority *</label>
                                <select class="form-select @error('priority') is-invalid @enderror" 
                                        id="priority" 
                                        name="priority" 
                                        required>
                                    <option value="low" {{ old('priority', $prospect->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority', $prospect->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority', $prospect->priority) == 'high' ? 'selected' : '' }}>High</option>
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="follow_up_date" class="form-label">Follow-up Date</label>
                                <input type="date" 
                                       class="form-control @error('follow_up_date') is-invalid @enderror" 
                                       id="follow_up_date" 
                                       name="follow_up_date" 
                                       value="{{ old('follow_up_date', $prospect->follow_up_date ? $prospect->follow_up_date->format('Y-m-d') : '') }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                @error('follow_up_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">Internal Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" 
                                          name="notes" 
                                          rows="4"
                                          placeholder="Add internal notes about this prospect...">{{ old('notes', $prospect->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">These notes are for internal use only and will not be visible to the customer.</div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-muted mb-3">
                                    <i class="fas fa-info-circle me-2"></i>Additional Information
                                </h6>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Source</label>
                                <input type="text" class="form-control" 
                                       value="{{ ucfirst(str_replace('_', ' ', $prospect->source ?? 'Unknown')) }}" 
                                       readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Created Date</label>
                                <input type="text" class="form-control" 
                                       value="{{ $prospect->created_at->format('F d, Y H:i:s') }}" 
                                       readonly>
                            </div>

                            @if($prospect->ip_address)
                            <div class="col-md-6 mb-3">
                                <label class="form-label">IP Address</label>
                                <input type="text" class="form-control" 
                                       value="{{ $prospect->ip_address }}" 
                                       readonly>
                            </div>
                            @endif

                            @if($prospect->newsletter_subscription)
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Newsletter Subscription</label>
                                <div class="form-control">
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Subscribed
                                    </span>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.prospects.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to List
                            </a>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.prospects.show', $prospect) }}" class="btn btn-outline-info">
                                    <i class="fas fa-eye me-2"></i>View Details
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Prospect
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Phone number validation
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length > 10) {
                value = value.slice(0, 10);
            }
            this.value = value;
            
            // Validate Indian mobile number pattern
            const isValid = /^[6-9]\d{9}$/.test(value);
            if (value.length === 10 && !isValid) {
                this.classList.add('is-invalid');
                this.setCustomValidity('Please enter a valid Indian mobile number starting with 6, 7, 8, or 9');
            } else {
                this.classList.remove('is-invalid');
                this.setCustomValidity('');
            }
        });
    }

    // Auto-update subject when product is selected
    const productSelect = document.getElementById('product_id');
    const subjectInput = document.getElementById('subject');
    
    if (productSelect && subjectInput) {
        productSelect.addEventListener('change', function() {
            if (this.value && this.selectedOptions[0]) {
                const productName = this.selectedOptions[0].text;
                if (!subjectInput.value || subjectInput.value.startsWith('Product Enquiry:')) {
                    subjectInput.value = `Product Enquiry: ${productName}`;
                }
            }
        });
    }
});
</script>
@endsection