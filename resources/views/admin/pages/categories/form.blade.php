<!-- resources/views/admin/categories/form.blade.php -->
<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" 
           class="form-control @error('name') is-invalid @enderror" 
           id="name" 
           name="name" 
           value="{{ old('name', $category->name ?? '') }}" 
           required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control @error('description') is-invalid @enderror" 
              id="description" 
              name="description" 
              rows="3">{{ old('description', $category->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Category Image</label>
    <input type="file" 
           class="form-control @error('image') is-invalid @enderror" 
           id="image" 
           name="image"
           accept="image/*"
           onchange="previewImage(this);">
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <!-- Current Image Preview -->
    <div class="mt-2">
        <div id="imagePreview" class="mt-2" style="display: none;">
            <img src="" alt="Preview" class="img-thumbnail" style="max-height: 200px;">
        </div>
        @if(isset($category) && $category->image)
            <div class="current-image">
                <p class="text-muted">Current Image:</p>
                <img src="{{ asset($category->image) }}" 
                     alt="{{ $category->name }}" 
                     class="img-thumbnail"
                     style="max-height: 200px;">
            </div>
        @endif
    </div>
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select class="form-select @error('status') is-invalid @enderror" 
            id="status" 
            name="status">
        <option value="active" {{ (old('status', $category->status ?? 'active') == 'active') ? 'selected' : '' }}>
            Active
        </option>
        <option value="inactive" {{ (old('status', $category->status ?? 'active') == 'inactive') ? 'selected' : '' }}>
            Inactive
        </option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Add this script at the bottom of your form -->
<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const previewImg = preview.querySelector('img');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}
</script>