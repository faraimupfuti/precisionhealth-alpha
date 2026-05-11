# Precision Health - AI Dermatology Diagnosis Platform

![Precision Health](https://img.shields.io/badge/Version-1.0.0-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-10.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.1+-purple.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)

## 🏥 Overview

Precision Health is a clinical-grade AI-powered dermatology diagnosis platform designed specifically for African patients. The system uses advanced machine learning to detect and classify 20+ skin conditions, providing healthcare professionals and patients with detailed clinical information, treatment recommendations, and printable diagnostic reports.

### Key Features

- 🔬 **AI-Powered Diagnosis**: Machine learning classification trained on diverse African skin tones
- 📊 **Clinical-Grade Reports**: Comprehensive diagnostic reports with severity indicators
- 💊 **Treatment Recommendations**: Evidence-based treatment options and specialist referrals
- 📄 **Printable Reports**: Professional clinical reports for healthcare provider consultation
- 🎯 **Multi-Condition Detection**: Supports 20+ skin conditions including:
  - Melanoma
  - Basal Cell Carcinoma
  - Actinic Keratosis
  - Acne Vulgaris
  - Eczema
  - Dermatitis (multiple types)
  - Rosacea
  - Vitiligo
  - And many more...

## 🚀 Technology Stack

- **Backend**: Laravel 10.x (PHP 8.1+)
- **Frontend**: Blade Templates, Vanilla JavaScript
- **Styling**: Custom CSS with Medical Design System
- **AI/ML**: Roboflow Computer Vision API
- **Storage**: File system for images
- **Database**: MySQL (optional for user management)

## 📋 Prerequisites

Before installing Precision Health, ensure you have the following installed:

- PHP >= 8.1
- Composer
- MySQL >= 5.7 (optional)
- Node.js & NPM (optional, for asset compilation)
- Web server (Apache/Nginx)

## 🛠️ Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/precision-health.git
cd precision-health
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

```bash
# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Environment Variables

Edit `.env` file and update the following:

```env
APP_NAME="Precision Health"
APP_URL=http://localhost

# Optional: Database configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=precision_health
DB_USERNAME=root
DB_PASSWORD=

# Roboflow API (Already configured)
ROBOFLOW_API_KEY=cmnlsaDgw7FTB0sVFZx2
ROBOFLOW_API_URL=https://serverless.roboflow.com/precisionhealth-skin-condition-classification/9
```

### 5. Create Storage Symlink

```bash
php artisan storage:link
```

### 6. Set Permissions

```bash
chmod -R 775 storage bootstrap/cache
```

### 7. Run the Application

```bash
# Development server
php artisan serve

# Access at: http://localhost:8000
```

## 📁 Project Structure

```
precision-health/
├── app/
│   └── Http/
│       └── Controllers/
│           └── DiagnosisController.php  # Main diagnosis logic
├── config/
├── database/
├── public/
│   ├── css/
│   │   └── app.css                      # Professional medical styling
│   ├── js/
│   │   └── app.js                       # Client-side interactions
│   └── storage/                         # Image uploads (symlink)
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php            # Main layout template
│       └── diagnosis/
│           ├── index.blade.php          # Upload form
│           ├── results.blade.php        # Diagnosis results
│           └── report.blade.php         # Printable clinical report
├── routes/
│   └── web.php                          # Application routes
├── storage/
│   └── app/
│       └── public/
│           └── diagnoses/               # Uploaded images
├── .env.example                         # Environment template
├── composer.json                        # PHP dependencies
└── README.md                            # This file
```

## 🎨 Design System

The application uses a custom medical design system with:

- **Primary Color**: #0066CC (Medical Blue)
- **Typography**: Inter (Sans-serif), IBM Plex Mono (Monospace)
- **Components**: Custom-designed for medical UI/UX
- **Responsive**: Mobile-first responsive design
- **Print-Optimized**: Clinical reports optimized for printing

## 🔬 How It Works

### 1. Image Upload
Users upload a clear image of the affected skin area through an intuitive drag-and-drop interface.

### 2. AI Analysis
The image is sent to the Roboflow API which:
- Converts the image to base64
- Analyzes using trained ML model
- Returns top predictions with confidence scores

### 3. Clinical Processing
The system:
- Retrieves detailed clinical information for each prediction
- Generates evidence-based treatment recommendations
- Calculates severity and urgency levels

### 4. Results Display
Users receive:
- Visual confidence indicators
- Detailed clinical descriptions
- Symptoms and risk factors
- Comprehensive treatment plans
- Specialist referral guidance

### 5. Report Generation
Professional clinical reports can be:
- Viewed online
- Printed for healthcare providers
- Shared with medical professionals

## 📊 Supported Skin Conditions

The platform detects and provides clinical information for:

1. **Cancerous/Precancerous**
   - Melanoma
   - Basal Cell Carcinoma
   - Actinic Keratosis

2. **Inflammatory**
   - Acne Vulgaris
   - Eczema
   - Atopic Dermatitis
   - Contact Dermatitis
   - Allergic Contact Dermatitis
   - Seborrheic Dermatitis
   - Rosacea

3. **Infectious**
   - Folliculitis
   - Scabies
   - Tinea Corporis (Ringworm)

4. **Pigmentation Disorders**
   - Vitiligo
   - Urticaria Pigmentosa

5. **Other Conditions**
   - Keloid
   - Xanthomas
   - Urticaria (Hives)
   - Xeroderma Pigmentosum

## 🔐 Security Considerations

- Input validation on all file uploads
- File type restrictions (JPG, JPEG, PNG only)
- File size limits (10MB maximum)
- CSRF protection on all forms
- Secure API communication
- No storage of sensitive patient data

## ⚠️ Medical Disclaimer

**IMPORTANT**: This application is a diagnostic aid and should NOT replace professional medical evaluation. The AI predictions are based on machine learning algorithms and may not account for all clinical factors. Always consult a qualified dermatologist or healthcare provider for:

- Definitive diagnosis
- Personalized treatment plans
- Medication prescriptions
- Ongoing medical care

If experiencing a medical emergency, seek immediate medical attention.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request. For major changes, please open an issue first to discuss what you would like to change.

### Development Guidelines

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Farai**
- Location: Harare, Zimbabwe
- Focus: AI/ML solutions for African healthcare
- Ventures: BioSynth AI, Precision Health, Spadeworks Automation

## 🙏 Acknowledgments

- Roboflow for the Computer Vision API
- Medical professionals who provided clinical information guidance
- Open-source community for Laravel and dependencies

## 📧 Contact & Support

For support, questions, or collaboration opportunities:
- Email: [Your Email]
- GitHub Issues: [Repository Issues Page]

## 🔄 Version History

### Version 1.0.0 (2026-05-06)
- Initial release
- 20+ skin condition detection
- Clinical-grade reporting system
- Treatment recommendations
- Printable diagnostic reports
- Responsive medical UI/UX

## 🎯 Future Roadmap

- [ ] User authentication and patient history
- [ ] Multiple language support
- [ ] Mobile application (iOS/Android)
- [ ] Telemedicine integration
- [ ] Advanced analytics dashboard
- [ ] API for third-party integration
- [ ] Expanded condition database
- [ ] Integration with EHR systems

---

**Built with ❤️ for African healthcare innovation**
