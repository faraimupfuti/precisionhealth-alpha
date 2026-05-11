@extends('layouts.app')

@section('title', 'Diagnosis Results - Precision Health')

@section('content')
<div class="results-container">
    <!-- Results Header -->
    <div class="results-header">
        <div class="results-header-content">
            <h2 class="page-title">Diagnosis Results</h2>
            <div class="results-meta">
                <span class="meta-item">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 0C3.589 0 0 3.589 0 8C0 12.411 3.589 16 8 16C12.411 16 16 12.411 16 8C16 3.589 12.411 0 8 0ZM8 14C4.691 14 2 11.309 2 8C2 4.691 4.691 2 8 2C11.309 2 14 4.691 14 8C14 11.309 11.309 14 8 14Z" fill="#666"/><path d="M8 4C7.448 4 7 4.448 7 5V8C7 8.552 7.448 9 8 9H11C11.552 9 12 8.552 12 8C12 7.448 11.552 7 11 7H9V5C9 4.448 8.552 4 8 4Z" fill="#666"/></svg>
                    {{ $diagnosis_date }}
                </span>
                <span class="meta-item">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M14 2H12V1C12 0.448 11.552 0 11 0C10.448 0 10 0.448 10 1V2H6V1C6 0.448 5.552 0 5 0C4.448 0 4 0.448 4 1V2H2C0.895 2 0 2.895 0 4V14C0 15.105 0.895 16 2 16H14C15.105 16 16 15.105 16 14V4C16 2.895 15.105 2 14 2ZM14 14H2V6H14V14Z" fill="#666"/></svg>
                    ID: {{ $diagnosis_id }}
                </span>
            </div>
        </div>
        <div class="results-actions">
            <a href="{{ route('diagnosis.report') }}" class="btn btn-secondary" target="_blank">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 4V16H15V4H5ZM7 14V12H13V14H7ZM7 10V8H13V10H7Z" fill="currentColor"/></svg>
                View Printable Report
            </a>
            <a href="{{ route('diagnosis.index') }}" class="btn btn-primary">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 2C5.589 2 2 5.589 2 10C2 14.411 5.589 18 10 18C14.411 18 18 14.411 18 10C18 5.589 14.411 2 10 2ZM13 11H11V13C11 13.552 10.552 14 10 14C9.448 14 9 13.552 9 13V11H7C6.448 11 6 10.552 6 10C6 9.448 6.448 9 7 9H9V7C9 6.448 9.448 6 10 6C10.552 6 11 6.448 11 7V9H13C13.552 9 14 9.448 14 10C14 10.552 13.552 11 13 11Z" fill="currentColor"/></svg>
                New Diagnosis
            </a>
        </div>
    </div>

    <div class="results-layout">
        <!-- Left Column: Image and Top Predictions -->
        <div class="results-sidebar">
            <div class="card">
                <h3 class="card-title">Uploaded Image</h3>
                <div class="uploaded-image">
                    <img src="{{ asset('storage/' . $image_path) }}" alt="Skin condition image">
                </div>
                @if($patient_name || $patient_age || $patient_gender)
                <div class="patient-info">
                    <h4>Patient Information</h4>
                    @if($patient_name)<p><strong>Name:</strong> {{ $patient_name }}</p>@endif
                    @if($patient_age)<p><strong>Age:</strong> {{ $patient_age }} years</p>@endif
                    @if($patient_gender)<p><strong>Gender:</strong> {{ ucfirst($patient_gender) }}</p>@endif
                </div>
                @endif
            </div>

            <div class="card">
                <h3 class="card-title">Top Predictions</h3>
                <div class="predictions-summary">
                    @foreach($predictions as $index => $prediction)
                    <div class="prediction-item">
                        <div class="prediction-rank">{{ $index + 1 }}</div>
                        <div class="prediction-details">
                            <div class="prediction-name">{{ $prediction['class'] }}</div>
                            <div class="prediction-confidence">
                                <div class="confidence-bar">
                                    <div class="confidence-fill" style="width: {{ $prediction['confidence'] * 100 }}%"></div>
                                </div>
                                <span class="confidence-value">{{ number_format($prediction['confidence'] * 100, 1) }}%</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Column: Detailed Clinical Information -->
        <div class="results-main">
            @foreach($predictions as $index => $prediction)
            <div class="diagnosis-card {{ $index === 0 ? 'primary-diagnosis' : '' }}">
                <!-- Diagnosis Header -->
                <div class="diagnosis-header">
                    <div class="diagnosis-title-section">
                        <div class="diagnosis-badge">
                            @if($index === 0)
                                <span class="badge badge-primary">Primary Diagnosis</span>
                            @else
                                <span class="badge badge-secondary">Differential #{{ $index }}</span>
                            @endif
                        </div>
                        <h2 class="diagnosis-title">{{ $prediction['clinical_info']['name'] }}</h2>
                        <div class="severity-indicator severity-{{ strtolower($prediction['clinical_info']['severity']) }}">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M8 0L9.856 5.528L15.708 5.528L10.926 8.944L12.782 14.472L8 11.056L3.218 14.472L5.074 8.944L0.292 5.528L6.144 5.528L8 0Z" fill="currentColor"/>
                            </svg>
                            <span>Severity: {{ $prediction['clinical_info']['severity'] }}</span>
                        </div>
                        <div class="confidence-score">
                            Confidence: <strong>{{ number_format($prediction['confidence'] * 100, 1) }}%</strong>
                        </div>
                    </div>
                </div>

                <!-- Urgency Alert -->
                <div class="urgency-alert urgency-{{ strtolower($prediction['clinical_info']['severity']) }}">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="currentColor"/>
                    </svg>
                    <div>
                        <strong>Urgency:</strong>
                        <p>{{ $prediction['clinical_info']['urgency'] }}</p>
                    </div>
                </div>

                <!-- Clinical Description -->
                <div class="info-section">
                    <h3 class="section-title">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 0C4.477 0 0 4.477 0 10C0 15.523 4.477 20 10 20C15.523 20 20 15.523 20 10C20 4.477 15.523 0 10 0ZM11 15H9V9H11V15ZM11 7H9V5H11V7Z" fill="#0066CC"/></svg>
                        Clinical Description
                    </h3>
                    <p class="description-text">{{ $prediction['clinical_info']['description'] }}</p>
                </div>

                <!-- Symptoms -->
                <div class="info-section">
                    <h3 class="section-title">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 0C4.477 0 0 4.477 0 10C0 15.523 4.477 20 10 20C15.523 20 20 15.523 20 10C20 4.477 15.523 0 10 0ZM9 14L5 10L6.41 8.59L9 11.17L13.59 6.58L15 8L9 14Z" fill="#10B981"/></svg>
                        Common Symptoms
                    </h3>
                    <ul class="clinical-list">
                        @foreach($prediction['clinical_info']['symptoms'] as $symptom)
                        <li>{{ $symptom }}</li>
                        @endforeach
                    </ul>
                </div>

                <!-- Risk Factors -->
                <div class="info-section">
                    <h3 class="section-title">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 0L12.245 6.91L19.511 6.91L13.633 11.18L15.878 18.09L10 13.82L4.122 18.09L6.367 11.18L0.489 6.91L7.755 6.91L10 0Z" fill="#F59E0B"/></svg>
                        Risk Factors
                    </h3>
                    <ul class="clinical-list">
                        @foreach($prediction['clinical_info']['risk_factors'] as $factor)
                        <li>{{ $factor }}</li>
                        @endforeach
                    </ul>
                </div>

                <!-- Treatment Recommendations -->
                <div class="treatment-section">
                    <h3 class="section-title">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M18 8H16V5C16 2.794 14.206 1 12 1H11V3H12C13.103 3 14 3.897 14 5V8H6V5C6 3.897 6.897 3 8 3H9V1H8C5.794 1 4 2.794 4 5V8H2C0.897 8 0 8.897 0 10V18C0 19.103 0.897 20 2 20H18C19.103 20 20 19.103 20 18V10C20 8.897 19.103 8 18 8ZM18 18H2V10H18V18Z" fill="#8B5CF6"/></svg>
                        Treatment Recommendations
                    </h3>
                    
                    <div class="treatment-card">
                        <h4>Immediate Action</h4>
                        <p class="treatment-text">{{ $prediction['treatment']['immediate_action'] }}</p>
                    </div>

                    <div class="treatment-card">
                        <h4>Primary Treatment Options</h4>
                        <ul class="treatment-list">
                            @foreach($prediction['treatment']['primary_treatment'] as $treatment)
                            <li>{{ $treatment }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="treatment-card">
                        <h4>Follow-Up Care</h4>
                        <ul class="treatment-list">
                            @foreach($prediction['treatment']['follow_up'] as $followup)
                            <li>{{ $followup }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="treatment-card">
                        <h4>Lifestyle Modifications</h4>
                        <ul class="treatment-list">
                            @foreach($prediction['treatment']['lifestyle'] as $lifestyle)
                            <li>{{ $lifestyle }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="specialist-referral">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.589 20 4 16.411 4 12C4 7.589 7.589 4 12 4C16.411 4 20 7.589 20 12C20 16.411 16.411 20 12 20Z" fill="#0066CC"/>
                            <path d="M13 11H11V7H13V11ZM13 17H11V13H13V17Z" fill="#0066CC"/>
                        </svg>
                        <div>
                            <strong>Specialist Referral</strong>
                            <p>{{ $prediction['treatment']['specialist_referral'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Disclaimer -->
    <div class="results-disclaimer">
        <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
            <path d="M16 0C7.163 0 0 7.163 0 16C0 24.837 7.163 32 16 32C24.837 32 32 24.837 32 16C32 7.163 24.837 0 16 0ZM18 24H14V20H18V24ZM18 18H14V8H18V18Z" fill="#F59E0B"/>
        </svg>
        <div>
            <h3>Important Medical Disclaimer</h3>
            <p>This AI-powered analysis is a diagnostic aid and should not replace professional medical evaluation. The predictions shown are based on machine learning algorithms trained on dermatological images and may not account for all clinical factors. Always consult a qualified dermatologist or healthcare provider for definitive diagnosis, personalized treatment plans, and medical advice. If you are experiencing a medical emergency, seek immediate medical attention.</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Print report function
function printReport() {
    window.print();
}
</script>
@endsection
