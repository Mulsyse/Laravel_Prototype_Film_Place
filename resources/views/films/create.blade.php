@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            
            <div class="card shadow border-0">
                
                <div class="card-header bg-gradient-primary text-white py-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-film fa-2x me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h4 class="mb-1">Create New Film</h4>
                            <p class="mb-0 opacity-75">Fill in the details below to add a new film to the collection</p>
                        </div>
                    </div>
                </div>

                
                <div class="card-body p-4 p-md-5">
                    

                    <form action="{{ route('films.store') }}" method="POST" enctype="multipart/form-data" id="filmForm" novalidate>
                        @csrf

                        
                        <div class="row">
                            
                            <div class="col-12 mb-4">
                                <h5 class="text-primary border-bottom pb-2 mb-4">
                                    <i class="fas fa-info-circle me-2"></i>Basic Information
                                </h5>
                                
                                <div class="row">
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-heading text-primary"></i>
                                            </span>
                                            <input
                                                type="text"
                                                name="title"
                                                id="title"
                                                class="form-control @error('title') is-invalid @enderror"
                                                value="{{ old('title') }}"
                                                placeholder="Enter film title"
                                                required
                                            >
                                            <div class="invalid-feedback">
                                                Please enter a film title.
                                            </div>
                                        </div>
                                        @error('title')
                                            <div class="text-danger small mt-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="director" class="form-label fw-semibold">Director <span class="text-danger">*</span></label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-user text-primary"></i>
                                            </span>
                                            <input
                                                type="text"
                                                name="director"
                                                id="director"
                                                class="form-control @error('director') is-invalid @enderror"
                                                value="{{ old('director') }}"
                                                placeholder="Enter director's name"
                                                required
                                            >
                                            <div class="invalid-feedback">
                                                Please enter director's name.
                                            </div>
                                        </div>
                                        @error('director')
                                            <div class="text-danger small mt-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="published_date" class="form-label fw-semibold">Release Date <span class="text-danger">*</span></label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-calendar-alt text-primary"></i>
                                            </span>
                                            <input
                                                type="date"
                                                name="published_date"
                                                id="published_date"
                                                class="form-control @error('published_date') is-invalid @enderror"
                                                value="{{ old('published_date') }}"
                                                required
                                            >
                                            <div class="invalid-feedback">
                                                Please select a release date.
                                            </div>
                                        </div>
                                        @error('published_date')
                                            <div class="text-danger small mt-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="isan" class="form-label fw-semibold">ISAN <span class="text-danger">*</span></label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-barcode text-primary"></i>
                                            </span>
                                            <input
                                                type="text"
                                                name="isan"
                                                id="isan"
                                                class="form-control @error('isan') is-invalid @enderror"
                                                value="{{ old('isan') }}"
                                                placeholder="Enter International Standard Audiovisual Number"
                                                required
                                            >
                                            <div class="invalid-feedback">
                                                Please enter ISAN number.
                                            </div>
                                        </div>
                                        @error('isan')
                                            <div class="text-danger small mt-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col-12 mb-4">
                                <h5 class="text-primary border-bottom pb-2 mb-4">
                                    <i class="fas fa-folder me-2"></i>Category
                                </h5>
                                
                                <div class="row">
                                    <div class="col-md-8">
                                        <label for="category_id" class="form-label fw-semibold">Film Category <span class="text-danger">*</span></label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-tags text-primary"></i>
                                            </span>
                                            <select
                                                name="category_id"
                                                id="category_id"
                                                class="form-select @error('category_id') is-invalid @enderror"
                                                required
                                            >
                                                <option value="">-- Select Category --</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">
                                                Please select a category.
                                            </div>
                                        </div>
                                        @error('category_id')
                                            <div class="text-danger small mt-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col-12 mb-4">
                                <h5 class="text-primary border-bottom pb-2 mb-4">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </h5>
                                
                                <div class="row">
                                    <div class="col-12">
                                        <label for="description" class="form-label fw-semibold">Film Synopsis <span class="text-danger">*</span></label>
                                        <div class="position-relative has-validation">
                                            <textarea
                                                name="description"
                                                id="description"
                                                class="form-control @error('description') is-invalid @enderror"
                                                rows="5"
                                                placeholder="Enter a brief description or synopsis of the film..."
                                                required
                                                minlength="10"
                                                maxlength="1000"
                                            >{{ old('description') }}</textarea>
                                            <div class="invalid-feedback">
                                                Please enter a description (minimum 10 characters).
                                            </div>
                                            <div class="form-text mt-1">
                                                <i class="fas fa-info-circle me-1"></i>Minimum 10 characters, maximum 1000 characters
                                            </div>
                                        </div>
                                        @error('description')
                                            <div class="text-danger small mt-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Cover Image Section -->
                            <div class="col-12 mb-4">
                                <h5 class="text-primary border-bottom pb-2 mb-4">
                                    <i class="fas fa-image me-2"></i>Cover Image
                                </h5>
                                
                                <div class="row">
                                    <div class="col-md-8">
                                        <label for="cover_image" class="form-label fw-semibold">Upload Cover Image <span class="text-danger">*</span></label>
                                        <div class="input-group mb-3 has-validation">
                                            <input
                                                type="file"
                                                name="cover_image"
                                                id="cover_image"
                                                class="form-control @error('cover_image') is-invalid @enderror"
                                                accept="image/*"
                                                required
                                            >
                                            <button class="btn btn-outline-secondary" type="button" id="clearImage">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <div class="invalid-feedback">
                                                Please select a cover image.
                                            </div>
                                        </div>
                                        @error('cover_image')
                                            <div class="text-danger small mt-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                        
                                        <!-- Image preview -->
                                        <div class="mt-3" id="imagePreviewContainer" style="display: none;">
                                            <p class="form-text mb-2">Image Preview:</p>
                                            <div class="border rounded p-3 text-center">
                                                <img id="imagePreview" class="img-fluid rounded" style="max-height: 200px;" alt="Cover preview">
                                            </div>
                                        </div>
                                        
                                        <div class="form-text">
                                            <i class="fas fa-info-circle me-1"></i>Recommended size: 400x600px. Max file size: 2MB. Supported formats: JPG, PNG, GIF.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action buttons -->
                        <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top">
                            <div>
                                <a href="{{ route('films.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back
                                </a>
                            </div>
                            <div class="d-flex">
                                <button type="reset" class="btn btn-outline-danger me-3" id="resetBtn">
                                    <i class="fas fa-redo me-2"></i>Reset Form
                                </button>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i>Save Film
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Card footer -->
                <div class="card-footer bg-light py-3">
                    <div class="d-flex justify-content-center">
                        <div class="text-muted small">
                            <i class="fas fa-lightbulb me-1"></i>
                            All fields marked with <span class="text-danger">*</span> are required.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('filmForm');
        const requiredFields = form.querySelectorAll('[required]');
        const resetBtn = document.getElementById('resetBtn');
        
        
        const coverImageInput = document.getElementById('cover_image');
        const imagePreview = document.getElementById('imagePreview');
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const clearImageBtn = document.getElementById('clearImage');
        
        
        const customValidationMessages = {
            title: "Please enter a film title.",
            director: "Please enter director's name.",
            published_date: "Please select a release date.",
            isan: "Please enter ISAN number.",
            category_id: "Please select a category.",
            description: "Please enter a description (minimum 10 characters).",
            cover_image: "Please select a cover image."
        };
        
        
        requiredFields.forEach(field => {
            field.addEventListener('invalid', function(e) {
                e.preventDefault();
                
                
                this.setCustomValidity('');
                
                
                if (!this.value.trim()) {
                    this.setCustomValidity(customValidationMessages[this.name] || "This field is required.");
                }
                
                
                if (this.name === 'description' && this.value.length < 10) {
                    this.setCustomValidity("Description must be at least 10 characters long.");
                }
                
                
                this.reportValidity();
            });
            
            
            field.addEventListener('input', function() {
                this.setCustomValidity('');
                this.classList.remove('is-invalid');
                
                
                if (this.type === 'date' && this.value) {
                    const selectedDate = new Date(this.value);
                    const currentDate = new Date();
                    
                    if (selectedDate > currentDate) {
                        this.setCustomValidity("Release date cannot be in the future.");
                        this.reportValidity();
                    }
                }
            });
            
            
            field.addEventListener('blur', function() {
                if (!this.value.trim() && this.hasAttribute('required')) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
                
                
                if (this.name === 'description') {
                    if (this.value.length < 10 && this.value.length > 0) {
                        this.setCustomValidity("Description must be at least 10 characters long.");
                        this.reportValidity();
                    }
                }
            });
        });
        
        
        form.addEventListener('submit', function(e) {
            let isValid = true;
            let firstInvalidField = null;
            
            
            requiredFields.forEach(field => {
                field.classList.remove('is-invalid');
                
                
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                    
                    // Set custom message
                    field.setCustomValidity(customValidationMessages[field.name] || "This field is required.");
                    field.reportValidity();
                    
                    if (!firstInvalidField) {
                        firstInvalidField = field;
                    }
                }
                
                
                if (field.name === 'description' && field.value.trim().length < 10) {
                    isValid = false;
                    field.classList.add('is-invalid');
                    field.setCustomValidity("Description must be at least 10 characters long.");
                    field.reportValidity();
                    
                    if (!firstInvalidField) {
                        firstInvalidField = field;
                    }
                }
                
                
                if (field.name === 'published_date' && field.value) {
                    const selectedDate = new Date(field.value);
                    const currentDate = new Date();
                    
                    if (selectedDate > currentDate) {
                        isValid = false;
                        field.classList.add('is-invalid');
                        field.setCustomValidity("Release date cannot be in the future.");
                        field.reportValidity();
                        
                        if (!firstInvalidField) {
                            firstInvalidField = field;
                        }
                    }
                }
                
                
                field.setCustomValidity('');
            });
            
            if (!isValid) {
                e.preventDefault();
                
                // Scroll to first invalid field
                if (firstInvalidField) {
                    firstInvalidField.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    firstInvalidField.focus();
                }
                
                // Show alert message
                showAlert('Please fill in all required fields correctly.', 'danger');
                return false;
            }
            
            // File validation
            if (coverImageInput && coverImageInput.files.length > 0) {
                const file = coverImageInput.files[0];
                const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                const maxSize = 2 * 1024 * 1024; // 2MB
                
                if (!validTypes.includes(file.type)) {
                    e.preventDefault();
                    coverImageInput.classList.add('is-invalid');
                    coverImageInput.setCustomValidity('Please select a valid image file (JPG, PNG, GIF).');
                    coverImageInput.reportValidity();
                    showAlert('Invalid file type. Please select JPG, PNG, or GIF image.', 'danger');
                    return false;
                }
                
                if (file.size > maxSize) {
                    e.preventDefault();
                    coverImageInput.classList.add('is-invalid');
                    coverImageInput.setCustomValidity('File size must be less than 2MB.');
                    coverImageInput.reportValidity();
                    showAlert('File is too large. Maximum size is 2MB.', 'danger');
                    return false;
                }
            }
            
            // If valid, show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
                submitBtn.disabled = true;
            }
        });
        
        // Reset form handler
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                form.reset();
                form.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
                form.querySelectorAll('.invalid-feedback').forEach(el => {
                    el.style.display = 'none';
                });
                
                // Clear image preview
                if (imagePreviewContainer) {
                    imagePreviewContainer.style.display = 'none';
                }
                if (coverImageInput) {
                    coverImageInput.value = '';
                }
                
                // Reset character counter
                const descriptionTextarea = document.getElementById('description');
                if (descriptionTextarea) {
                    descriptionTextarea.dispatchEvent(new Event('input'));
                }
                
                showAlert('Form has been reset.', 'info');
            });
        }
        
        // Image preview functionality
        if (coverImageInput) {
            coverImageInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreviewContainer.style.display = 'block';
                        
                        // Clear any previous validation errors
                        coverImageInput.classList.remove('is-invalid');
                        coverImageInput.setCustomValidity('');
                    }
                    
                    reader.readAsDataURL(file);
                } else {
                    imagePreviewContainer.style.display = 'none';
                }
            });
        }
        
        if (clearImageBtn) {
            clearImageBtn.addEventListener('click', function() {
                if (coverImageInput) {
                    coverImageInput.value = '';
                    imagePreviewContainer.style.display = 'none';
                    coverImageInput.classList.remove('is-invalid');
                    coverImageInput.setCustomValidity('');
                }
            });
        }
        
        // Character counter for description
        const descriptionTextarea = document.getElementById('description');
        if (descriptionTextarea) {
            descriptionTextarea.addEventListener('input', function() {
                const minLength = 10;
                const maxLength = 1000;
                const currentLength = this.value.length;
                
                // Update counter
                let counterElement = document.getElementById('charCounter');
                if (!counterElement) {
                    counterElement = document.createElement('div');
                    counterElement.id = 'charCounter';
                    counterElement.className = 'form-text text-end mt-1';
                    this.parentNode.appendChild(counterElement);
                }
                
                counterElement.textContent = `${currentLength} / ${maxLength} characters`;
                
                // Color coding
                if (currentLength < minLength) {
                    counterElement.className = 'form-text text-danger text-end mt-1';
                    counterElement.innerHTML = `${currentLength} / ${maxLength} characters (minimum ${minLength} characters required)`;
                } else if (currentLength > maxLength * 0.9) {
                    counterElement.className = 'form-text text-warning text-end mt-1';
                } else {
                    counterElement.className = 'form-text text-success text-end mt-1';
                }
            });
            
            // Trigger input event to show initial count
            descriptionTextarea.dispatchEvent(new Event('input'));
        }
        
        // Helper function to show alerts
        function showAlert(message, type) {
            // Remove existing alerts
            const existingAlert = document.querySelector('.alert-dismissible:not(.alert-danger)');
            if (existingAlert) {
                existingAlert.remove();
            }
            
            const alertTypes = {
                'danger': 'alert-danger',
                'success': 'alert-success',
                'warning': 'alert-warning',
                'info': 'alert-info'
            };
            
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert ${alertTypes[type] || 'alert-info'} alert-dismissible fade show`;
            alertDiv.role = 'alert';
            alertDiv.innerHTML = `
                <i class="fas ${type === 'danger' ? 'fa-exclamation-triangle' : 'fa-info-circle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            
            // Insert after the form or at the top of card body
            const cardBody = document.querySelector('.card-body');
            if (cardBody) {
                cardBody.insertBefore(alertDiv, cardBody.firstChild);
                
                // Auto-remove after 5 seconds
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.remove();
                    }
                }, 5000);
            }
        }
        
        // Real-time validation indicator
        function updateValidationStatus() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (!submitBtn) return;
            
            let allValid = true;
            requiredFields.forEach(field => {
                if (!field.value.trim() || (field.name === 'description' && field.value.length < 10)) {
                    allValid = false;
                }
            });
            
            // Update submit button appearance
            if (allValid) {
                submitBtn.classList.remove('btn-primary');
                submitBtn.classList.add('btn-success');
                submitBtn.innerHTML = '<i class="fas fa-check-circle me-2"></i>All fields valid - Save Film';
            } else {
                submitBtn.classList.remove('btn-success');
                submitBtn.classList.add('btn-primary');
                submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Save Film';
            }
        }
        
        // Add input events to all required fields for real-time validation
        requiredFields.forEach(field => {
            field.addEventListener('input', updateValidationStatus);
            field.addEventListener('change', updateValidationStatus);
        });
        
        // Initial validation status check
        updateValidationStatus();
    });
</script>
@endsection

<!-- CSS tambahan untuk styling -->
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }
    
    .card {
        border-radius: 0.75rem;
        overflow: hidden;
    }
    
    .card-header {
        border-bottom: none;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
    }
    
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #dc3545;
        padding-right: calc(1.5em + 0.75rem);
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }
    
    .form-control.is-invalid:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
    }
    
    .input-group-text {
        transition: all 0.3s;
    }
    
    .input-group:focus-within .input-group-text {
        background-color: #e3f2fd;
        color: #4e73df;
    }
    
    .input-group.has-validation .input-group-text {
        border-right: none;
    }
    
    .btn-primary {
        background-color: #4e73df;
        border-color: #4e73df;
        transition: all 0.3s;
    }
    
    .btn-success {
        background-color: #198754;
        border-color: #198754;
        transition: all 0.3s;
    }
    
    .btn-primary:hover, .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .btn-outline-secondary:hover {
        transform: translateY(-2px);
        transition: all 0.3s;
    }
    
    h5.text-primary {
        font-weight: 600;
    }
    
    .form-label {
        font-weight: 500;
    }
    
    #charCounter {
        font-size: 0.875rem;
    }
    
    /* Highlight required fields */
    .form-label span.text-danger {
        font-weight: bold;
    }
    
    /* Pulse animation for invalid fields */
    @keyframes pulse-invalid {
        0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
    
    .form-control.is-invalid {
        animation: pulse-invalid 2s infinite;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
        }
        
        .d-flex.justify-content-between > div {
            width: 100%;
        }
        
        .d-flex.justify-content-between .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }
        
        .d-flex.justify-content-between .me-3 {
            margin-right: 0 !important;
        }
        
        .alert {
            font-size: 0.9rem;
        }
    }
    
    /* Tooltip styling for validation errors */
    .invalid-tooltip {
        background-color: rgba(220, 53, 69, 0.9);
        color: white;
        border-radius: 0.25rem;
        padding: 0.5rem;
        position: absolute;
        z-index: 1000;
        margin-top: 0.1rem;
    }
</style>
@endsection