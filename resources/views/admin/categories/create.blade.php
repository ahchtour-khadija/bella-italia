@extends('admin.layouts.app')

@section('page-title', 'Add Category')
@section('page-subtitle', 'Create a new menu category')

@section('page-actions')
    <a href="{{ route('admin.categories.index') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1"></i>Back to Categories
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="admin-card p-4">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="row g-4">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-tag me-1"></i>Category Information
                        </h6>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Category Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="e.g. Appetizers, Main Course, Desserts"
                                   value="{{ old('name') }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Use a clear, descriptive name for the category.</small>
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label fw-bold">Slug <span class="text-muted">(Optional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-link"></i></span>
                                <input type="text" 
                                       name="slug" 
                                       id="slug" 
                                       class="form-control @error('slug') is-invalid @enderror" 
                                       placeholder="auto-generated from name"
                                       value="{{ old('slug') }}">
                                @error('slug')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Leave blank to auto-generate from the name.</small>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-palette me-1"></i>Appearance & Status
                        </h6>

                        <div class="mb-3">
                            <label for="icon" class="form-label fw-bold">Icon <span class="text-muted">(Optional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-emoji-smile"></i></span>
                                <input type="text" 
                                       name="icon" 
                                       id="icon" 
                                       class="form-control @error('icon') is-invalid @enderror" 
                                       placeholder="e.g. bi-egg-fried, bi-cup-hot"
                                       value="{{ old('icon') }}">
                                @error('icon')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Enter a <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap icon</a> class (e.g. <code>bi-egg-fried</code>).</small>
                        </div>

                        <div class="mb-3">
                            <label for="color" class="form-label fw-bold">Color <span class="text-muted">(Optional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text" id="colorPreview" style="width: 40px; background: #9b3d2f; border-radius: 4px 0 0 4px;"></span>
                                <input type="color" 
                                       name="color" 
                                       id="color" 
                                       class="form-control @error('color') is-invalid @enderror" 
                                       style="padding: 0.2rem; height: 38px; max-width: 60px;"
                                       value="{{ old('color', '#9b3d2f') }}">
                                <input type="text" 
                                       id="colorHex" 
                                       class="form-control" 
                                       style="flex: 1;"
                                       placeholder="#9b3d2f"
                                       value="{{ old('color', '#9b3d2f') }}">
                                @error('color')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Choose a color to represent this category.</small>
                        </div>
                    </div>

                    <!-- Full Width - Description -->
                    <div class="col-12">
                        <hr class="my-2">
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-text-paragraph me-1"></i>Description & Settings
                        </h6>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Description <span class="text-muted">(Optional)</span></label>
                            <textarea name="description" 
                                      id="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="4" 
                                      placeholder="Describe what type of dishes belong in this category...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">A brief description helps customers understand the category.</small>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input type="checkbox" 
                                           name="is_active" 
                                           id="is_active" 
                                           class="form-check-input" 
                                           value="1"
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="is_active">
                                        <span id="statusLabel">Active</span>
                                    </label>
                                </div>
                                <small class="text-muted d-block mt-1">Inactive categories won't appear on the menu.</small>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input type="checkbox" 
                                           name="is_featured" 
                                           id="is_featured" 
                                           class="form-check-input" 
                                           value="1"
                                           {{ old('is_featured') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="is_featured">
                                        <i class="bi bi-star-fill text-warning me-1"></i>Featured Category
                                    </label>
                                </div>
                                <small class="text-muted d-block mt-1">Featured categories appear prominently on the menu.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-4 pt-3 border-top d-flex gap-2">
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check-circle me-1"></i>Create Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-soft">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection