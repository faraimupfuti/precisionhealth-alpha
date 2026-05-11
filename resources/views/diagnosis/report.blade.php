<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinical Report - {{ $diagnosis_id }} - Precision Health</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #1a1a1a;
            background: #ffffff;
            padding: 20px;
        }

        .report-container {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            padding: 40px;
        }

        .report-header {
            border-bottom: 3px solid #0066CC;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .report-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: #0066CC;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .logo-text h1 {
            font-size: 24px;
            color: #0066CC;
            font-weight: 700;
        }

        .logo-text p {
            font-size: 12px;
            color: #666;
        }

        .report-title {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 10px;
        }

        .report-meta {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .meta-item {
            display: flex;
            flex-direction: column;
        }

        .meta-label {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .meta-value {
            font-size: 14px;
            color: #1a1a1a;
            font-weight: 600;
        }

        .patient-section {
            background: #f0f9ff;
            border-left: 4px solid #0066CC;
            padding: 20px;
            margin: 30px 0;
        }

        .patient-section h2 {
            font-size: 16px;
            color: #0066CC;
            margin-bottom: 15px;
        }

        .patient-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .image-section {
            margin: 30px 0;
            text-align: center;
        }

        .image-section h2 {
            font-size: 16px;
            color: #1a1a1a;
            margin-bottom: 15px;
            text-align: left;
        }

        .image-section img {
            max-width: 400px;
            height: auto;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
        }

        .diagnosis-section {
            margin: 40px 0;
            page-break-inside: avoid;
        }

        .diagnosis-header {
            background: #1e40af;
            color: white;
            padding: 15px 20px;
            border-radius: 8px 8px 0 0;
            margin-bottom: 0;
        }

        .diagnosis-header h2 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .diagnosis-header .confidence {
            font-size: 14px;
            opacity: 0.9;
        }

        .diagnosis-body {
            border: 2px solid #1e40af;
            border-top: none;
            border-radius: 0 0 8px 8px;
            padding: 25px;
        }

        .severity-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .severity-critical {
            background: #fee2e2;
            color: #991b1b;
        }

        .severity-high {
            background: #fed7aa;
            color: #9a3412;
        }

        .severity-moderate {
            background: #fef3c7;
            color: #92400e;
        }

        .severity-low {
            background: #d1fae5;
            color: #065f46;
        }

        .urgency-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
        }

        .urgency-box strong {
            color: #92400e;
            display: block;
            margin-bottom: 5px;
        }

        .clinical-subsection {
            margin: 25px 0;
        }

        .clinical-subsection h3 {
            font-size: 16px;
            color: #1e40af;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5e7eb;
        }

        .clinical-description {
            background: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .clinical-list {
            list-style: none;
            padding-left: 0;
        }

        .clinical-list li {
            padding: 8px 0 8px 30px;
            position: relative;
            border-bottom: 1px solid #f3f4f6;
        }

        .clinical-list li:before {
            content: "●";
            position: absolute;
            left: 10px;
            color: #0066CC;
            font-weight: bold;
        }

        .clinical-list li:last-child {
            border-bottom: none;
        }

        .treatment-box {
            background: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 15px;
            margin: 15px 0;
        }

        .treatment-box h4 {
            color: #065f46;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .referral-box {
            background: #eff6ff;
            border: 2px solid #3b82f6;
            padding: 20px;
            border-radius: 8px;
            margin-top: 25px;
        }

        .referral-box strong {
            color: #1e40af;
            font-size: 16px;
            display: block;
            margin-bottom: 8px;
        }

        .disclaimer {
            background: #fef3c7;
            border: 2px solid #f59e0b;
            padding: 20px;
            border-radius: 8px;
            margin: 40px 0;
            page-break-inside: avoid;
        }

        .disclaimer h3 {
            color: #92400e;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .disclaimer p {
            color: #78350f;
            line-height: 1.7;
        }

        .report-footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            color: #666;
            font-size: 12px;
        }

        .print-button {
            background: #0066CC;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin: 20px auto;
            display: block;
        }

        .print-button:hover {
            background: #0052a3;
        }

        @media print {
            body {
                padding: 0;
            }

            .print-button {
                display: none;
            }

            .diagnosis-section {
                page-break-inside: avoid;
            }

            .report-container {
                max-width: 100%;
                padding: 20px;
            }
        }

        .differential-diagnosis {
            background: #f8f9fa;
            border-left: 4px solid #6b7280;
        }

        .differential-diagnosis .diagnosis-header {
            background: #6b7280;
        }

        .differential-diagnosis .diagnosis-body {
            border-color: #6b7280;
        }

        .differential-diagnosis .clinical-subsection h3 {
            color: #4b5563;
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="print-button">🖨️ Print Report</button>

    <div class="report-container">
        <!-- Header -->
        <div class="report-header">
            <div class="report-logo">
                <div class="logo-icon">P</div>
                <div class="logo-text">
                    <h1>Precision Health</h1>
                    <p>AI-Powered Dermatology Diagnosis Platform</p>
                </div>
            </div>
            <h2 class="report-title">Clinical Diagnosis Report</h2>
        </div>

        <!-- Report Metadata -->
        <div class="report-meta">
            <div class="meta-item">
                <span class="meta-label">Report ID</span>
                <span class="meta-value">{{ $diagnosis_id }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Date & Time</span>
                <span class="meta-value">{{ $diagnosis_date }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Analysis Method</span>
                <span class="meta-value">Machine Learning Classification</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Total Predictions</span>
                <span class="meta-value">{{ count($predictions) }}</span>
            </div>
        </div>

        <!-- Patient Information -->
        @if($patient_name || $patient_age || $patient_gender)
        <div class="patient-section">
            <h2>Patient Information</h2>
            <div class="patient-grid">
                @if($patient_name)
                <div class="meta-item">
                    <span class="meta-label">Full Name</span>
                    <span class="meta-value">{{ $patient_name }}</span>
                </div>
                @endif
                @if($patient_age)
                <div class="meta-item">
                    <span class="meta-label">Age</span>
                    <span class="meta-value">{{ $patient_age }} years</span>
                </div>
                @endif
                @if($patient_gender)
                <div class="meta-item">
                    <span class="meta-label">Gender</span>
                    <span class="meta-value">{{ ucfirst($patient_gender) }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Analyzed Image -->
        <div class="image-section">
            <h2>Analyzed Image</h2>
            <img src="{{ asset('storage/' . $image_path) }}" alt="Analyzed skin condition">
        </div>

        <!-- Diagnoses -->
        @foreach($predictions as $index => $prediction)
        <div class="diagnosis-section {{ $index > 0 ? 'differential-diagnosis' : '' }}">
            <div class="diagnosis-header">
                <h2>
                    @if($index === 0)
                        Primary Diagnosis: {{ $prediction['clinical_info']['name'] }}
                    @else
                        Differential Diagnosis #{{ $index }}: {{ $prediction['clinical_info']['name'] }}
                    @endif
                </h2>
                <div class="confidence">AI Confidence: {{ number_format($prediction['confidence'] * 100, 1) }}%</div>
            </div>

            <div class="diagnosis-body">
                <div>
                    <span class="severity-badge severity-{{ strtolower($prediction['clinical_info']['severity']) }}">
                        Severity: {{ $prediction['clinical_info']['severity'] }}
                    </span>
                </div>

                <!-- Urgency -->
                <div class="urgency-box">
                    <strong>⚠️ Clinical Urgency</strong>
                    <p>{{ $prediction['clinical_info']['urgency'] }}</p>
                </div>

                <!-- Description -->
                <div class="clinical-subsection">
                    <h3>Clinical Description</h3>
                    <div class="clinical-description">
                        {{ $prediction['clinical_info']['description'] }}
                    </div>
                </div>

                <!-- Symptoms -->
                <div class="clinical-subsection">
                    <h3>Common Symptoms & Presentation</h3>
                    <ul class="clinical-list">
                        @foreach($prediction['clinical_info']['symptoms'] as $symptom)
                        <li>{{ $symptom }}</li>
                        @endforeach
                    </ul>
                </div>

                <!-- Risk Factors -->
                <div class="clinical-subsection">
                    <h3>Risk Factors & Predisposing Conditions</h3>
                    <ul class="clinical-list">
                        @foreach($prediction['clinical_info']['risk_factors'] as $factor)
                        <li>{{ $factor }}</li>
                        @endforeach
                    </ul>
                </div>

                <!-- Treatment -->
                <div class="clinical-subsection">
                    <h3>Treatment Recommendations</h3>
                    
                    <div class="treatment-box">
                        <h4>Immediate Action Required</h4>
                        <p>{{ $prediction['treatment']['immediate_action'] }}</p>
                    </div>

                    <div class="treatment-box">
                        <h4>Primary Treatment Options</h4>
                        <ul class="clinical-list">
                            @foreach($prediction['treatment']['primary_treatment'] as $treatment)
                            <li>{{ $treatment }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="treatment-box">
                        <h4>Follow-Up Care & Monitoring</h4>
                        <ul class="clinical-list">
                            @foreach($prediction['treatment']['follow_up'] as $followup)
                            <li>{{ $followup }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="treatment-box">
                        <h4>Lifestyle Modifications & Prevention</h4>
                        <ul class="clinical-list">
                            @foreach($prediction['treatment']['lifestyle'] as $lifestyle)
                            <li>{{ $lifestyle }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Specialist Referral -->
                <div class="referral-box">
                    <strong>🏥 Specialist Referral</strong>
                    <p>{{ $prediction['treatment']['specialist_referral'] }}</p>
                </div>
            </div>
        </div>
        @endforeach

        <!-- Disclaimer -->
        <div class="disclaimer">
            <h3>⚠️ Important Medical Disclaimer</h3>
            <p>
                This report has been generated by an artificial intelligence system trained on dermatological images. 
                While the system uses advanced machine learning algorithms, it is intended as a diagnostic aid only 
                and should NOT replace professional medical evaluation. The predictions and recommendations provided 
                are based on visual analysis and do not account for patient history, laboratory results, or other 
                clinical factors that are essential for accurate diagnosis.
            </p>
            <p style="margin-top: 10px;">
                <strong>ALWAYS consult a qualified dermatologist or healthcare provider for:</strong>
                Definitive diagnosis, personalized treatment plans, medication prescriptions, and ongoing medical care. 
                If you are experiencing a medical emergency or severe symptoms, seek immediate medical attention.
            </p>
        </div>

        <!-- Footer -->
        <div class="report-footer">
            <p><strong>Precision Health - AI Dermatology Platform</strong></p>
            <p>This report is confidential and intended for medical professionals and patients only.</p>
            <p>Generated on {{ now()->format('Y-m-d H:i:s') }} (UTC)</p>
        </div>
    </div>
</body>
</html>
