<!-- resources/views/admin/pages/variants/form.blade.php -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Basic Information</h5>

                <div class="mb-3">
                    <label for="product_id" class="form-label">Parent Product</label>
                    <select class="form-select @error('product_id') is-invalid @enderror" 
                            id="product_id" 
                            name="product_id" 
                            required>
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" 
                                {{ (old('product_id', $variant->product_id ?? '') == $product->id) ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Variant Name</label>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $variant->name ?? '') }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="product_id_variant" class="form-label">Variant ID</label>
                            <input type="text" 
                                   class="form-control @error('product_id_variant') is-invalid @enderror" 
                                   id="product_id_variant" 
                                   name="product_id_variant" 
                                   value="{{ old('product_id_variant', $variant->product_id_variant ?? '') }}">
                            @error('product_id_variant')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="model" class="form-label">Model</label>
                            <input type="text" 
                                   class="form-control @error('model') is-invalid @enderror" 
                                   id="model" 
                                   name="model" 
                                   value="{{ old('model', $variant->model ?? '') }}">
                            @error('model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="short_description" class="form-label">Short Description</label>
                    <textarea class="form-control @error('short_description') is-invalid @enderror" 
                              id="short_description" 
                              name="short_description" 
                              rows="3">{{ old('short_description', $variant->short_description ?? '') }}</textarea>
                    @error('short_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="long_description" class="form-label">Long Description</label>
                    <textarea class="form-control @error('long_description') is-invalid @enderror" 
                              id="long_description" 
                              name="long_description" 
                              rows="5">{{ old('long_description', $variant->long_description ?? '') }}</textarea>
                    @error('long_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Media</h5>

                <!-- Thumbnail -->
            <div class="mb-4">
                <label for="thumbnail" class="form-label">Thumbnail</label>
                <div class="d-flex align-items-center gap-3">
                    <div class="position-relative" style="width: 150px;">
                        @if(isset($product) && $product->thumbnail)
                            <div id="current-thumbnail" class="position-relative">
                                <img src="{{ asset($product->thumbnail) }}" 
                                     alt="Current thumbnail"
                                     class="img-thumbnail mb-2" 
                                     style="width: 150px; height: 150px; object-fit: cover;">
                                <button type="button" 
                                        class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1"
                                        onclick="removeThumbnail()">
                                    <i class="fas fa-times"></i>
                                </button>
                                <input type="hidden" name="remove_thumbnail" id="remove_thumbnail" value="0">
                            </div>
                        @endif
                        <div id="thumbnail-preview" class="@if(isset($product) && $product->thumbnail) d-none @endif">
                            <img src="{{ asset('assets/placeholders/product_placeholder.png') }}" 
                                 alt="Thumbnail preview"
                                 class="img-thumbnail mb-2" 
                                 style="width: 150px; height: 150px; object-fit: cover;">
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <input type="file" 
                               class="form-control @error('thumbnail') is-invalid @enderror" 
                               id="thumbnail"
                               name="thumbnail"
                               accept="image/*"
                               onchange="previewThumbnail(this);">
                        @error('thumbnail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Recommended size: 800x800px</small>
                    </div>
                </div>
            </div>

            <!-- Product Images -->
            <div class="mb-4">
                <label for="product_images" class="form-label">Product Images</label>
                <input type="file" 
                       class="form-control @error('product_images') is-invalid @enderror"
                       id="product_images" 
                       name="product_images[]" 
                       multiple 
                       accept="image/*"
                       onchange="previewImages(this);">
                @error('product_images')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">You can select multiple images</small>

                <!-- Image Preview Grid -->
                <div class="row g-3 mt-2" id="image-preview-container">
                    @if(isset($product) && $product->product_images)
                        @foreach($product->product_images as $index => $image)
                            <div class="col-md-3 position-relative" id="existing-image-{{ $index }}">
                                <div class="image-preview">
                                    <img src="{{ asset($image) }}" 
                                         alt="Product image" 
                                         class="img-thumbnail"
                                         style="width: 100%; height: 150px; object-fit: cover;">
                                    <button type="button" 
                                            class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1"
                                            onclick="removeExistingImage({{ $index }})">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <input type="hidden" 
                                           name="remove_images[]" 
                                           id="remove_image_{{ $index }}" 
                                           value="0">
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

                <div class="mb-3">
                    <label for="product_video" class="form-label">Product Video URL</label>
                    <input type="url" 
                           class="form-control @error('product_video') is-invalid @enderror" 
                           id="product_video" 
                           name="product_video" 
                           value="{{ old('product_video', $variant->product_video ?? '') }}">
                    @error('product_video')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Variant Details</h5>

                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" 
                               step="0.01" 
                               class="form-control @error('price') is-invalid @enderror" 
                               id="price" 
                               name="price" 
                               value="{{ old('price', $variant->price ?? '') }}">
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="discount" class="form-label">Discount</label>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" 
                               step="0.01" 
                               class="form-control @error('discount') is-invalid @enderror" 
                               id="discount" 
                               name="discount" 
                               value="{{ old('discount', $variant->discount ?? '') }}">
                        @error('discount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" 
                           class="form-control @error('quantity') is-invalid @enderror" 
                           id="quantity" 
                           name="quantity" 
                           value="{{ old('quantity', $variant->quantity ?? '') }}">
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="unit" class="form-label">Unit</label>
                    <input type="text" 
                           class="form-control @error('unit') is-invalid @enderror" 
                           id="unit" 
                           name="unit" 
                           value="{{ old('unit', $variant->unit ?? '') }}">
                    @error('unit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tags" class="form-label">Tags</label>
                    <input type="text" 
                           class="form-control @error('tags') is-invalid @enderror" 
                           id="tags" 
                           name="tags" 
                           value="{{ old('tags', isset($variant) ? implode(',', $variant->tags ?? []) : '') }}"
                           placeholder="Enter tags separated by commas">
                    @error('tags')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Thumbnail preview
    function previewThumbnail(input) {
        const preview = document.getElementById('thumbnail-preview');
        const currentThumbnail = document.getElementById('current-thumbnail');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const img = preview.querySelector('img');
                img.src = e.target.result;
                preview.classList.remove('d-none');
                if (currentThumbnail) {
                    currentThumbnail.classList.add('d-none');
                }
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    function removeThumbnail() {
        const currentThumbnail = document.getElementById('current-thumbnail');
        const preview = document.getElementById('thumbnail-preview');
        const removeInput = document.getElementById('remove_thumbnail');
        
        currentThumbnail.classList.add('d-none');
        preview.classList.remove('d-none');
        removeInput.value = '1';
        
        // Reset file input
        document.getElementById('thumbnail').value = '';
    }
    
    // Product images preview
    function previewImages(input) {
        const container = document.getElementById('image-preview-container');
        const newImagesContainer = document.createElement('div');
        newImagesContainer.className = 'row g-3 mt-2';
        newImagesContainer.id = 'new-images-preview';
    
        // Remove previous new image previews
        const existingNewPreview = document.getElementById('new-images-preview');
        if (existingNewPreview) {
            existingNewPreview.remove();
        }
    
        if (input.files) {
            Array.from(input.files).forEach((file, index) => {
                const reader = new FileReader();
                const col = document.createElement('div');
                col.className = 'col-md-3 position-relative';
                
                reader.onload = function(e) {
                    col.innerHTML = `
                        <div class="image-preview">
                            <img src="${e.target.result}" 
                                 alt="Preview" 
                                 class="img-thumbnail"
                                 style="width: 100%; height: 150px; object-fit: cover;">
                            <button type="button" 
                                    class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1"
                                    onclick="removeNewImage(this, ${index})">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    `;
                }
                
                reader.readAsDataURL(file);
                newImagesContainer.appendChild(col);
            });
            
            container.appendChild(newImagesContainer);
        }
    }
    
    function removeExistingImage(index) {
        const imageContainer = document.getElementById(`existing-image-${index}`);
        const removeInput = document.getElementById(`remove_image_${index}`);
        imageContainer.style.opacity = '0.5';
        removeInput.value = '1';
    }
    
    function removeNewImage(button, index) {
        const container = button.closest('.col-md-3');
        container.remove();
        
        // Create a new FileList without the removed image
        const input = document.getElementById('product_images');
        const dt = new DataTransfer();
        
        Array.from(input.files).forEach((file, fileIndex) => {
            if (fileIndex !== index) {
                dt.items.add(file);
            }
        });
        
        input.files = dt.files;
    }
    </script>
    