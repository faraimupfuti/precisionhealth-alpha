# Precision Health - Deployment Guide

## 📤 Deploying to GitHub

### Initial Setup

```bash
# Navigate to project directory
cd precision-health

# Initialize git repository
git init

# Add all files
git add .

# Create initial commit
git commit -m "Initial commit: Precision Health AI Dermatology Platform v1.0.0"

# Add remote repository (replace with your GitHub repo URL)
git remote add origin https://github.com/yourusername/precision-health.git

# Push to GitHub
git branch -M main
git push -u origin main
```

### What Gets Pushed to GitHub

The `.gitignore` file ensures sensitive and unnecessary files are excluded:
- ❌ `/vendor` (Composer dependencies - installed via `composer install`)
- ❌ `.env` (Environment configuration - use `.env.example` as template)
- ❌ `/node_modules` (if using npm)
- ❌ IDE configuration files
- ✅ All application code
- ✅ `.env.example` (template for environment variables)
- ✅ Documentation files

### Collaborator Setup

Team members can clone and set up:

```bash
# Clone repository
git clone https://github.com/yourusername/precision-health.git
cd precision-health

# Install dependencies
composer install

# Set up environment
cp .env.example .env
php artisan key:generate
php artisan storage:link

# Run application
php artisan serve
```

## 🌐 Production Deployment

### Option 1: Shared Hosting (cPanel)

1. **Upload Files**
   - Compress project: `tar -czf precision-health.tar.gz precision-health/`
   - Upload via cPanel File Manager or FTP
   - Extract in desired directory

2. **Configure Environment**
   ```bash
   cp .env.example .env
   # Edit .env with production settings
   ```

3. **Install Dependencies**
   ```bash
   composer install --optimize-autoloader --no-dev
   ```

4. **Set Permissions**
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

5. **Point Domain**
   - Set document root to `/public` directory
   - Example: `/home/username/precision-health/public`

### Option 2: VPS (Ubuntu/Debian)

#### Install Prerequisites

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP 8.1 and extensions
sudo apt install -y php8.1-fpm php8.1-cli php8.1-mbstring php8.1-xml \
    php8.1-curl php8.1-zip php8.1-gd php8.1-mysql php8.1-pgsql

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Nginx
sudo apt install -y nginx

# Install MySQL (optional)
sudo apt install -y mysql-server
```

#### Deploy Application

```bash
# Clone repository
cd /var/www
sudo git clone https://github.com/yourusername/precision-health.git
cd precision-health

# Install dependencies
sudo composer install --optimize-autoloader --no-dev

# Set up environment
sudo cp .env.example .env
sudo nano .env  # Edit with production settings
sudo php artisan key:generate

# Set permissions
sudo chown -R www-data:www-data /var/www/precision-health
sudo chmod -R 755 /var/www/precision-health/storage
sudo chmod -R 755 /var/www/precision-health/bootstrap/cache

# Create storage link
sudo php artisan storage:link

# Optimize for production
sudo php artisan config:cache
sudo php artisan route:cache
sudo php artisan view:cache
```

#### Configure Nginx

```bash
sudo nano /etc/nginx/sites-available/precision-health
```

Add configuration:

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/precision-health/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable site and restart Nginx:

```bash
sudo ln -s /etc/nginx/sites-available/precision-health /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

#### SSL Certificate (Let's Encrypt)

```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-nginx

# Obtain certificate
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Auto-renewal is configured by default
sudo certbot renew --dry-run
```

### Option 3: Docker Deployment

Create `Dockerfile`:

```dockerfile
FROM php:8.1-fpm

# Install dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy application
COPY . /var/www

# Install dependencies
RUN composer install --optimize-autoloader --no-dev

# Set permissions
RUN chown -R www-data:www-data /var/www
RUN chmod -R 755 /var/www/storage

EXPOSE 9000
CMD ["php-fpm"]
```

Create `docker-compose.yml`:

```yaml
version: '3.8'

services:
  app:
    build: .
    volumes:
      - .:/var/www
    networks:
      - precision-health

  nginx:
    image: nginx:alpine
    ports:
      - "80:80"
    volumes:
      - .:/var/www
      - ./docker/nginx:/etc/nginx/conf.d
    networks:
      - precision-health

networks:
  precision-health:
    driver: bridge
```

Deploy:

```bash
docker-compose up -d
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan storage:link
```

## 🔒 Production Security Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Generate new `APP_KEY`
- [ ] Use HTTPS/SSL certificate
- [ ] Set proper file permissions (755 directories, 644 files)
- [ ] Disable directory listing
- [ ] Configure firewall (UFW/iptables)
- [ ] Set up regular backups
- [ ] Configure error logging
- [ ] Implement rate limiting
- [ ] Keep dependencies updated
- [ ] Monitor disk space (images can accumulate)

## 📊 Performance Optimization

### Enable OPcache

Edit `php.ini`:

```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=60
opcache.fast_shutdown=1
```

### Laravel Optimization

```bash
# Production optimizations
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev

# After code changes, clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Image Optimization

Consider implementing:
- Image compression before storage
- CDN for static assets
- Lazy loading for images
- Regular cleanup of old diagnoses

## 🔄 Continuous Deployment

### GitHub Actions Example

Create `.github/workflows/deploy.yml`:

```yaml
name: Deploy to Production

on:
  push:
    branches: [ main ]

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      
      - name: Deploy to server
        uses: appleboy/ssh-action@master
        with:
          host: ${{ secrets.HOST }}
          username: ${{ secrets.USERNAME }}
          key: ${{ secrets.SSH_KEY }}
          script: |
            cd /var/www/precision-health
            git pull origin main
            composer install --no-dev --optimize-autoloader
            php artisan migrate --force
            php artisan config:cache
            php artisan route:cache
            php artisan view:cache
```

## 📱 Monitoring & Maintenance

### Log Monitoring

```bash
# View latest logs
tail -f storage/logs/laravel.log

# Monitor error logs
grep ERROR storage/logs/laravel.log
```

### Database Backups (if using MySQL)

```bash
# Manual backup
mysqldump -u username -p precision_health > backup_$(date +%Y%m%d).sql

# Automated daily backups (crontab)
0 2 * * * mysqldump -u username -p precision_health > /backups/precision_health_$(date +\%Y\%m\%d).sql
```

### Storage Management

```bash
# Check storage usage
du -sh storage/app/public/diagnoses

# Clean old images (older than 30 days)
find storage/app/public/diagnoses -type f -mtime +30 -delete
```

## 🆘 Troubleshooting Production Issues

### Application Errors

```bash
# Check logs
tail -100 storage/logs/laravel.log

# Check web server logs
tail -100 /var/log/nginx/error.log

# Check PHP-FPM logs
tail -100 /var/log/php8.1-fpm.log
```

### Permission Issues

```bash
# Fix permissions
sudo chown -R www-data:www-data /var/www/precision-health
sudo chmod -R 755 storage bootstrap/cache
```

### Clear All Caches

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
composer dump-autoload
```

## 📞 Support

For deployment issues:
1. Check application logs: `storage/logs/laravel.log`
2. Verify environment configuration: `.env` file
3. Confirm file permissions
4. Test API connectivity to Roboflow
5. Verify PHP version and extensions

---

**Ready for Production!** 🚀

Your Precision Health platform is now deployed and helping bridge the gap between patients and specialists in dermatological care.
