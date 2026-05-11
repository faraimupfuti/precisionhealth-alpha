# 🚀 Precision Health - Quick Start Guide

Welcome to **Precision Health**, your AI-powered dermatology diagnosis platform for African patients!

## ⚡ 60-Second Setup

```bash
# 1. Navigate to project
cd precision-health

# 2. Install dependencies
composer install

# 3. Set up environment
cp .env.example .env
php artisan key:generate
php artisan storage:link

# 4. Run the application
php artisan serve
```

**Open your browser**: http://localhost:8000

That's it! 🎉

## 📝 What Just Happened?

1. **Composer install**: Downloaded all PHP dependencies (Laravel framework, etc.)
2. **Environment setup**: Created configuration file and generated security key
3. **Storage link**: Connected public folder to storage for image uploads
4. **Development server**: Started Laravel's built-in web server

## 🎯 Your First Diagnosis

1. **Visit**: http://localhost:8000
2. **Upload**: Click the upload area and select a skin condition image
3. **Analyze**: Click "Analyze Skin Condition"
4. **Results**: View AI predictions with clinical information
5. **Report**: Click "View Printable Report" for clinical documentation

## 📦 What's Included

- ✅ AI skin condition detection (20+ conditions)
- ✅ Clinical-grade diagnostic reports
- ✅ Treatment recommendations
- ✅ Specialist referral guidance
- ✅ Printable clinical reports
- ✅ Professional medical UI/UX

## 🔑 Key Features

### Detected Conditions
- **Cancerous/Precancerous**: Melanoma, Basal Cell Carcinoma, Actinic Keratosis
- **Inflammatory**: Acne, Eczema, Dermatitis, Rosacea
- **Infectious**: Folliculitis, Scabies, Ringworm
- **Pigmentation**: Vitiligo
- **And more**...

### Clinical Information
- Detailed symptom descriptions
- Risk factor analysis
- Severity indicators
- Urgency assessments

### Treatment Guidance
- Immediate action steps
- Primary treatment options
- Follow-up care recommendations
- Lifestyle modifications
- Specialist referrals

## 🛠️ Common Commands

```bash
# Start development server
php artisan serve

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Recreate storage link
php artisan storage:link

# View Laravel version
php artisan --version
```

## 📁 Project Structure

```
precision-health/
├── app/Http/Controllers/
│   └── DiagnosisController.php    # Main diagnosis logic
├── public/
│   ├── css/app.css                # Professional medical styling
│   ├── js/app.js                  # Client-side interactions
│   └── storage/                   # Uploaded images (symlink)
├── resources/views/
│   ├── layouts/app.blade.php      # Main layout
│   └── diagnosis/
│       ├── index.blade.php        # Upload form
│       ├── results.blade.php      # Diagnosis results
│       └── report.blade.php       # Printable report
├── routes/web.php                 # Application routes
├── .env                           # Your configuration
└── README.md                      # Full documentation
```

## 🎨 Test Images

For testing, use clear, well-lit images of:
- Common skin conditions (acne, eczema, etc.)
- Close-up shots with good focus
- Natural lighting
- Affected area fills frame

## 🐛 Quick Troubleshooting

### "Class not found" error
```bash
composer dump-autoload
```

### "Permission denied" error
```bash
chmod -R 775 storage bootstrap/cache
```

### "No application encryption key"
```bash
php artisan key:generate
```

### Images not displaying
```bash
php artisan storage:link
chmod -R 775 storage
```

### Server won't start
```bash
# Try different port
php artisan serve --port=8080
```

## 📚 Next Steps

1. **Read README.md**: Full documentation and features
2. **Check INSTALLATION.md**: Detailed setup instructions
3. **See DEPLOYMENT.md**: Production deployment guide
4. **Test the app**: Upload test images and explore features

## ⚠️ Important Reminder

**Medical Disclaimer**: This AI tool is for informational purposes only and does NOT replace professional medical advice. Always consult qualified healthcare providers for diagnosis and treatment.

## 🆘 Need Help?

- Check `README.md` for comprehensive documentation
- Review `storage/logs/laravel.log` for error messages
- Verify PHP version: `php -v` (need >= 8.1)
- Confirm Composer is installed: `composer --version`

## 🎓 Learning Resources

- **Laravel Docs**: https://laravel.com/docs
- **PHP Docs**: https://php.net/docs
- **Roboflow API**: https://roboflow.com/docs

## 🌟 Features to Explore

✅ Upload skin condition images
✅ View AI predictions with confidence scores
✅ Read detailed clinical information
✅ Get evidence-based treatment recommendations
✅ Generate printable clinical reports
✅ Professional medical interface design

---

## 🚀 Ready to Go!

You're all set! Start helping bridge the gap between patients and dermatology specialists.

**Need more details?** Check out the README.md file for comprehensive documentation.

**Deploying to production?** See DEPLOYMENT.md for hosting instructions.

---

Built with ❤️ for African healthcare innovation
