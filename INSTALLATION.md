# Precision Health - Quick Installation Guide

## 📦 What's Included

This package contains a complete Laravel application for AI-powered dermatology diagnosis.

## 🚀 Quick Start (3 Steps)

### Step 1: Install Dependencies

```bash
cd precision-health
composer install
```

### Step 2: Configure Environment

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create storage symlink
php artisan storage:link
```

### Step 3: Run the Application

```bash
# Start development server
php artisan serve

# Open in browser: http://localhost:8000
```

## 🔧 Detailed Setup

### Requirements
- PHP >= 8.1
- Composer
- MySQL (optional)
- Web server (Apache/Nginx)

### File Permissions

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Apache Configuration

Enable mod_rewrite:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

Update Apache VirtualHost:
```apache
<VirtualHost *:80>
    ServerName precision-health.local
    DocumentRoot /path/to/precision-health/public
    
    <Directory /path/to/precision-health/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name precision-health.local;
    root /path/to/precision-health/public;
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## 🎯 Features to Test

1. **Upload Image**: Navigate to homepage and upload a skin condition image
2. **View Results**: See AI predictions with clinical information
3. **Generate Report**: Click "View Printable Report" for clinical documentation
4. **Print Report**: Use browser print or save as PDF

## 📊 API Configuration

The Roboflow API is pre-configured in `.env.example`:

```env
ROBOFLOW_API_KEY=cmnlsaDgw7FTB0sVFZx2
ROBOFLOW_API_URL=https://serverless.roboflow.com/precisionhealth-skin-condition-classification/9
```

## 🐛 Troubleshooting

### Error: "Class not found"
```bash
composer dump-autoload
```

### Error: "Permission denied"
```bash
chmod -R 775 storage bootstrap/cache
```

### Error: "No application encryption key"
```bash
php artisan key:generate
```

### Error: "Storage link not found"
```bash
php artisan storage:link
```

### Images not displaying
- Ensure storage symlink is created: `php artisan storage:link`
- Check file permissions: `chmod -R 775 storage`
- Verify uploads directory exists: `storage/app/public/diagnoses`

## 📱 Production Deployment

### 1. Environment Settings

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

### 2. Optimize Application

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
```

### 3. Security

- Set proper file permissions (644 for files, 755 for directories)
- Use HTTPS/SSL certificate
- Configure CORS if needed
- Set up rate limiting
- Enable CSRF protection (already enabled)

## 🔒 Security Checklist

- [x] CSRF protection enabled
- [x] File upload validation
- [x] File size limits (10MB)
- [x] File type restrictions (JPG, JPEG, PNG)
- [x] Input sanitization
- [ ] SSL certificate (production)
- [ ] Rate limiting (optional)
- [ ] User authentication (optional)

## 📞 Support

For issues or questions:
- Check README.md for detailed documentation
- Review error logs: `storage/logs/laravel.log`
- Verify PHP version: `php -v`
- Check installed extensions: `php -m`

## 🎉 You're Ready!

Visit `http://localhost:8000` to start diagnosing skin conditions with AI!

---

**Important**: This is a diagnostic aid, not a replacement for professional medical advice. Always consult qualified healthcare providers for diagnosis and treatment.
