@extends('layouts.app')

@section('title', 'New Diagnosis - Precision Health')

@section('content')
<div class="diagnosis-container">
    <div class="diagnosis-header">
        <h2 class="page-title">Skin Condition Analysis</h2>
        <p class="page-description">Upload a clear image of the affected skin area for AI-powered analysis. Our system detects {{ config('app.supported_conditions', '20+') }} different skin conditions with clinical-grade accuracy.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="#DC2626"/>
            </svg>
            <div class="alert-content">
                <h3>Error</h3>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('diagnosis.analyze') }}" method="POST" enctype="multipart/form-data" class="diagnosis-form" id="diagnosisForm">
        @csrf
        
        <!-- Image Upload Section -->
        <div class="form-section">
            <h3 class="section-title">1. Upload Skin Image</h3>
            <div class="upload-container" id="uploadContainer">
                <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/jpg" required hidden>
                <label for="imageInput" class="upload-area" id="uploadArea">
                    <div class="upload-icon">
                        <svg width="64" height="64" viewBox="0 0 64 64" fill="none">
                            <path d="M32 8C18.745 8 8 18.745 8 32C8 45.255 18.745 56 32 56C45.255 56 56 45.255 56 32C56 18.745 45.255 8 32 8ZM40 34H34V40C34 41.105 33.105 42 32 42C30.895 42 30 41.105 30 40V34H24C22.895 34 22 33.105 22 32C22 30.895 22.895 30 24 30H30V24C30 22.895 30.895 22 32 22C33.105 22 34 22.895 34 24V30H40C41.105 30 42 30.895 42 32C42 33.105 41.105 34 40 34Z" fill="#0066CC" opacity="0.2"/>
                        </svg>
                    </div>
                    <div class="upload-text">
                        <p class="upload-title">Click to upload or drag and drop</p>
                        <p class="upload-subtitle">JPG, JPEG, or PNG (max. 10MB)</p>
                    </div>
                </label>
                <div class="image-preview" id="imagePreview" style="display: none;">
                    <img src="" alt="Preview" id="previewImage">
                    <button type="button" class="btn-remove" id="removeImage">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M15 5L5 15M5 5L15 15" stroke="white" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="upload-guidelines">
                <h4>Image Guidelines for Best Results:</h4>
                <ul>
                    <li>Take photo in good, natural lighting</li>
                    <li>Ensure the affected area fills most of the frame</li>
                    <li>Avoid shadows and glare</li>
                    <li>Keep the camera steady for a clear, focused image</li>
                    <li>Take photo directly above the skin (avoid extreme angles)</li>
                </ul>
            </div>
        </div>

        <!-- Patient Information Section (Optional) -->
        <div class="form-section">
            <h3 class="section-title">2. Patient Information <span class="optional">(Optional)</span></h3>
            <div class="form-grid">
                <div class="form-group">
                    <label for="patient_name" class="form-label">Full Name</label>
                    <input type="text" name="patient_name" id="patient_name" class="form-input" placeholder="Enter patient name" value="{{ old('patient_name') }}">
                </div>
                <div class="form-group">
                    <label for="patient_age" class="form-label">Age</label>
                    <input type="number" name="patient_age" id="patient_age" class="form-input" placeholder="Age" min="1" max="150" value="{{ old('patient_age') }}">
                </div>
                <div class="form-group">
                    <label for="patient_gender" class="form-label">Gender</label>
                    <select name="patient_gender" id="patient_gender" class="form-input">
                        <option value="">Select gender</option>
                        <option value="male" {{ old('patient_gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('patient_gender') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('patient_gender') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Submit Section -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary" id="submitBtn">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M10 3V17M10 17L6 13M10 17L14 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Analyze Skin Condition
            </button>
            <p class="submit-note">Analysis typically takes 3-5 seconds</p>
        </div>
    </form>

    <!-- Information Cards -->
    <div class="info-cards">
        <div class="info-card">
            <div class="info-card-icon">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <path d="M16 2C8.268 2 2 8.268 2 16C2 23.732 8.268 30 16 30C23.732 30 30 23.732 30 16C30 8.268 23.732 2 16 2ZM22 17H17V22C17 22.552 16.552 23 16 23C15.448 23 15 22.552 15 22V17H10C9.448 17 9 16.552 9 16C9 15.448 9.448 15 10 15H15V10C15 9.448 15.448 9 16 9C16.552 9 17 9.448 17 10V15H22C22.552 15 23 15.448 23 16C23 16.552 22.552 17 22 17Z" fill="#0066CC"/>
                </svg>
            </div>
            <h3>Clinical Grade AI</h3>
            <p>Our machine learning model is trained on thousands of dermatology cases from African patients, ensuring accurate diagnosis across all skin tones.</p>
        </div>
        <div class="info-card">
            <div class="info-card-icon">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <path d="M16 2L20.472 11.056L30 12.472L23 19.274L24.944 29L16 24.056L7.056 29L9 19.274L2 12.472L11.528 11.056L16 2Z" fill="#10B981"/>
                </svg>
            </div>
            <h3>Evidence-Based Results</h3>
            <p>Receive detailed clinical information, treatment recommendations, and specialist referral guidance based on current medical standards.</p>
        </div>
        <div class="info-card">
            <div class="info-card-icon">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <path d="M26 6H6C4.895 6 4 6.895 4 8V24C4 25.105 4.895 26 6 26H26C27.105 26 28 25.105 28 24V8C28 6.895 27.105 6 26 6ZM26 24H6V8H26V24Z" fill="#8B5CF6"/>
                    <path d="M10 12H22V14H10V12ZM10 16H22V18H10V16ZM10 20H18V22H10V20Z" fill="#8B5CF6"/>
                </svg>
            </div>
            <h3>Printable Reports</h3>
            <p>Generate comprehensive clinical reports that can be shared with your healthcare provider for further evaluation and treatment planning.</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('imageInput');
    const uploadArea = document.getElementById('uploadArea');
    const uploadContainer = document.getElementById('uploadContainer');
    const imagePreview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    const removeImage = document.getElementById('removeImage');
    const form = document.getElementById('diagnosisForm');
    const submitBtn = document.getElementById('submitBtn');

    // File input change
    imageInput.addEventListener('change', function(e) {
        handleFile(e.target.files[0]);
    });

    // Drag and drop
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.classList.add('drag-over');
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('drag-over');
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('drag-over');
        const file = e.dataTransfer.files[0];
        if (file && file.type.match('image.*')) {
            imageInput.files = e.dataTransfer.files;
            handleFile(file);
        }
    });

    // Remove image
    removeImage.addEventListener('click', function() {
        imageInput.value = '';
        uploadArea.style.display = 'flex';
        imagePreview.style.display = 'none';
        previewImage.src = '';
    });

    // Handle file
    function handleFile(file) {
        if (!file || !file.type.match('image.*')) {
            alert('Please select a valid image file (JPG, JPEG, or PNG)');
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            alert('File size must be less than 10MB');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            uploadArea.style.display = 'none';
            imagePreview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    // Form submission
    form.addEventListener('submit', function(e) {
        submitBtn.innerHTML = '<svg class="spinner" width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-dasharray="50.265" stroke-dashoffset="12.566" opacity="0.25"/><path d="M10 2C14.418 2 18 5.582 18 10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg> Analyzing...';
        submitBtn.disabled = true;
    });
});
</script>
@endsection
