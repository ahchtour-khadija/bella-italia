@extends('admin.layouts.app')

@section('page-title', 'Edit Dish')
@section('page-subtitle', 'Update dish: ' . $dish->name)

@section('page-actions')
    <a href="{{ route('admin.dishes.index') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1"></i>Back to Dishes
    </a>
    <a href="{{ route('admin.dishes.show', $dish) }}" class="btn btn-soft">
        <i class="bi bi-eye me-1"></i>View Dish
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="admin-card p-4">
            <!-- Update Form -->
            <form action="{{ route('admin.dishes.update', $dish) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <h6 class="form-section-title">
                            <i class="bi bi-info-circle me-1"></i>Dish Information
                        </h6>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Dish Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="e.g. Spaghetti Carbonara"
                                   value="{{ old('name', $dish->name) }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select name="category_id" 
                                    id="category_id" 
                                    class="form-select @error('category_id') is-invalid @enderror"
                                    required>
                                <option value="">Select a category...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $dish->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-bold">Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" 
                                       name="price" 
                                       id="price" 
                                       class="form-control @error('price') is-invalid @enderror" 
                                       placeholder="0.00"
                                       step="0.01"
                                       min="0"
                                       value="{{ old('price', $dish->price) }}"
                                       required>
                                @error('price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Enter the price in dollars (e.g. 19.99).</small>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <h6 class="form-section-title">
                            <i class="bi bi-image me-1"></i>Image & Status
                        </h6>

                        <div class="mb-3">
                            <label for="image" class="form-label fw-bold">Replace Image</label>
                            <div class="image-upload-wrapper">
                                <input type="file" 
                                       name="image" 
                                       id="image" 
                                       class="form-control @error('image') is-invalid @enderror" 
                                       accept="image/*"
                                       onchange="previewImage(event)">
                                @error('image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Recommended: 800x600px, JPG or PNG format. Leave blank to keep current image.</small>
                            </div>
                            
                            @if($dish->image)
                                <div id="currentImage" class="mt-2">
                                    <div class="position-relative d-inline-block">
                                        <img src="{{ asset('storage/' . $dish->image) }}" 
                                             alt="{{ $dish->name }}" 
                                             class="current-image rounded-3">
                                        <span class="badge bg-secondary position-absolute bottom-0 start-0 m-1">
                                            Current
                                        </span>
                                    </div>
                                </div>
                            @endif

                            <div id="imagePreview" class="mt-2" style="display: none;">
                                <div class="position-relative d-inline-block">
                                    <img id="previewImg" src="#" alt="Preview" class="preview-image rounded-3">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle remove-image-btn" onclick="removeImage()">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input type="checkbox" 
                                           name="is_featured" 
                                           id="is_featured" 
                                           class="form-check-input" 
                                           value="1"
                                           {{ old('is_featured', $dish->is_featured) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_featured">
                                        <i class="bi bi-star-fill text-warning me-1"></i>Featured
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" 
                                           name="is_available" 
                                           id="is_available" 
                                           class="form-check-input" 
                                           value="1"
                                           {{ old('is_available', $dish->is_available) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_available">
                                        <span id="availabilityLabel">Available</span>
                                    </label>
                                </div>
                            </div>
                            <small class="text-muted d-block mt-1">Featured dishes appear prominently on the menu.</small>
                        </div>
                    </div>

                    <!-- Full Width - Description -->
                    <div class="col-12">
                        <hr class="my-2">
                        <h6 class="form-section-title">
                            <i class="bi bi-text-paragraph me-1"></i>Description
                        </h6>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Description <span class="text-muted">(Optional)</span></label>
                            <textarea name="description" 
                                      id="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="4" 
                                      placeholder="Describe the dish, its ingredients, and any special preparation...">{{ old('description', $dish->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">A good description helps customers choose their meal.</small>
                        </div>
                    </div>
                </div>

                
            </form>
            <!-- Form Actions -->
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-brand">
                    <i class="bi bi-check-circle me-1"></i>Update Dish
                </button>
                <a href="{{ route('admin.dishes.index') }}" class="btn btn-soft">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </a>
                <div class="ms-auto">
                    <form action="{{ route('admin.dishes.destroy', $dish) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Delete this dish? This action cannot be undone.')">
                            <i class="bi bi-trash me-1"></i>Delete Dish
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection