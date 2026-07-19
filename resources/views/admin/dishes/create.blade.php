@extends('admin.layouts.app')

@section('page-title', 'Add Dish')
@section('page-subtitle', 'Create a new menu item')

@section('page-actions')
    <a href="{{ route('admin.dishes.index') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1"></i>Back to Dishes
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="admin-card p-4">
            <form action="{{ route('admin.dishes.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-info-circle me-1"></i>Dish Information
                        </h6>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Dish Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="e.g. Spaghetti Carbonara"
                                   value="{{ old('name') }}"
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
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                       value="{{ old('price') }}"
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
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-image me-1"></i>Image & Status
                        </h6>

                        <div class="mb-3">
                            <label for="image" class="form-label fw-bold">Dish Image</label>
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
                                <small class="text-muted">Recommended: 800x600px, JPG or PNG format.</small>
                            </div>
                            <div id="imagePreview" class="mt-2" style="display: none;">
                                <div class="position-relative d-inline-block">
                                    <img id="previewImg" src="#" alt="Preview" class="rounded-3" style="max-width: 200px; max-height: 150px; border: 1px solid var(--border);">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle" 
                                            style="transform: translate(50%, -50%); padding: 0.2rem 0.5rem;" 
                                            onclick="removeImage()">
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
                                           {{ old('is_featured') ? 'checked' : '' }}>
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
                                           {{ old('is_available', true) ? 'checked' : '' }}>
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
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-text-paragraph me-1"></i>Description
                        </h6>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea name="description" 
                                      id="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="4" 
                                      placeholder="Describe the dish, its ingredients, and any special preparation...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">A good description helps customers choose their meal.</small>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-4 pt-3 border-top d-flex gap-2">
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check-circle me-1"></i>Create Dish
                    </button>
                    <a href="{{ route('admin.dishes.index') }}" class="btn btn-soft">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection