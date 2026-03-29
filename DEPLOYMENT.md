# Deployment Guide - iPhone Torino (Plesk)

## Server Requirements
- PHP 8.2+
- MySQL 8.0+
- Apache with mod_rewrite
- Composer
- Node.js 18+ (for build)

## italy-ai.it Server IP: 46.105.28.162

## Initial Setup

1. **Clone the repo:**
   ```bash
   git clone https://github.com/m-tech-29/iphonetorino.git
   cd iphonetorino
   ```

2. **Install dependencies:**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm ci
   npm run build
   ```

3. **Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure .env:**
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://iphonetorino.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=iphonetorino
   DB_USERNAME=your_user
   DB_PASSWORD=your_password

   MAIL_MAILER=smtp
   MAIL_HOST=mail.iphonetorino.com
   MAIL_PORT=587
   MAIL_USERNAME=info@iphonetorino.com
   MAIL_PASSWORD=your_mail_password
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS=info@iphonetorino.com
   MAIL_FROM_NAME="iPhone Torino"
   ```

5. **Run migrations:**
   ```bash
   php artisan migrate --force
   ```

6. **Cache for production:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

## Plesk Configuration

- **Document Root:** Set to `/path/to/iphonetorino/public`
- **PHP Version:** 8.2+
- **PHP Mode:** FPM

## Cron Job (add in Plesk Cron)
```
* * * * * php /path/to/iphonetorino/artisan schedule:run >> /dev/null 2>&1
```

## DNS Configuration
Point iphonetorino.com A record to: **46.105.28.162**

## Post-Deploy
```bash
php artisan config:clear && php artisan config:cache
php artisan route:clear && php artisan route:cache
php artisan view:clear && php artisan view:cache
```
