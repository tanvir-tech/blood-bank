# 🚀 Deployment Guide - Blood Bank Management System

**Last Updated**: December 16, 2025

---

## 📋 Table of Contents

1. [Prerequisites](#prerequisites)
2. [Local Deployment](#local-deployment)
3. [Production Deployment](#production-deployment)
4. [Environment Configuration](#environment-configuration)
5. [Database Setup](#database-setup)
6. [Security Hardening](#security-hardening)
7. [Monitoring & Logging](#monitoring--logging)
8. [Troubleshooting](#troubleshooting)

---

## Prerequisites

### System Requirements

**Minimum**:
- PHP 8.2+
- MySQL 8.0+
- 512MB RAM
- 1GB disk space
- Composer 2.2+
- Git

**Recommended**:
- PHP 8.3+
- MySQL 8.4+
- 2GB+ RAM
- 5GB+ disk space
- Nginx or Apache 2.4+
- SSL Certificate
- Node.js 18+

### Required PHP Extensions

```
- bcmath
- ctype
- curl
- dom
- fileinfo
- filter
- hash
- json
- mbstring
- openssl
- pcre
- pdo
- tokenizer
- xml
```

Check with:
```bash
php -m
```

---

## Local Deployment

### Quick Local Setup (5 minutes)

**1. Clone Repository**
```bash
git clone https://github.com/tanvir-tech/blood-bank.git
cd blood-bank
```

**2. Install Dependencies**
```bash
composer install
npm install
```

**3. Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Configure Database**
Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blood_bank_local
DB_USERNAME=root
DB_PASSWORD=
```

Create database:
```bash
mysql -u root -p -e "CREATE DATABASE blood_bank_local;"
```

**5. Run Migrations & Seeds**
```bash
php artisan migrate --seed
```

**6. Start Development Server**
```bash
php artisan serve
```

Access at: `http://localhost:8000`

### Build Assets (If Modified)
```bash
npm run build
# or for development with watch
npm run dev
```

---

## Production Deployment

### Step 1: Server Setup

**Create Application Directory**
```bash
sudo mkdir -p /var/www/blood-bank
sudo chown -R www-data:www-data /var/www/blood-bank
```

**Upload Code**
```bash
git clone https://github.com/tanvir-tech/blood-bank.git /var/www/blood-bank
cd /var/www/blood-bank
```

### Step 2: Install Dependencies

**PHP Dependencies**
```bash
composer install --no-dev --optimize-autoloader
```

**Frontend Dependencies** (if assets need rebuilding)
```bash
npm install
npm run build
rm -rf node_modules
```

### Step 3: Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` for production:
```env
APP_NAME=BloodBank
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=blood_bank_prod
DB_USERNAME=blood_user
DB_PASSWORD=strong-password-here

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-server
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS=noreply@bloodbank.bd
```

### Step 4: Database Setup

**Create Database**
```bash
mysql -u root -p -e "CREATE DATABASE blood_bank_prod CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p -e "CREATE USER 'blood_user'@'localhost' IDENTIFIED BY 'strong-password';"
mysql -u root -p -e "GRANT ALL PRIVILEGES ON blood_bank_prod.* TO 'blood_user'@'localhost';"
mysql -u root -p -e "FLUSH PRIVILEGES;"
```

**Run Migrations**
```bash
php artisan migrate --force
```

**Seed Data** (optional)
```bash
php artisan db:seed
```

### Step 5: File Permissions

```bash
chmod -R 755 /var/www/blood-bank
chmod -R 777 /var/www/blood-bank/storage
chmod -R 777 /var/www/blood-bank/bootstrap/cache
```

### Step 6: Web Server Configuration

**Nginx Configuration**
Create `/etc/nginx/sites-available/blood-bank`:

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/blood-bank/public;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/blood-bank /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

**Apache Configuration**
Ensure `.htaccess` is in place at `/var/www/blood-bank/public/.htaccess` (already included)

Enable `mod_rewrite`:
```bash
sudo a2enmod rewrite
sudo systemctl reload apache2
```

### Step 7: SSL Certificate (HTTPS)

**Using Let's Encrypt (Recommended)**
```bash
sudo apt-get install certbot python3-certbot-nginx
sudo certbot certonly --nginx -d yourdomain.com -d www.yourdomain.com
```

Update Nginx to use SSL:
```nginx
server {
    listen 443 ssl http2;
    server_name yourdomain.com www.yourdomain.com;
    
    ssl_certificate /etc/letsencrypt/live/yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/yourdomain.com/privkey.pem;
    
    # ... rest of configuration
}

# Redirect HTTP to HTTPS
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    return 301 https://$server_name$request_uri;
}
```

### Step 8: Optimization

**Cache Configuration**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**Clear Old Caches**
```bash
php artisan cache:clear
php artisan optimize:clear
```

### Step 9: Scheduled Tasks (Optional)

Add to Crontab:
```bash
crontab -e
```

Add:
```
* * * * * cd /var/www/blood-bank && php artisan schedule:run >> /dev/null 2>&1
```

---

## Environment Configuration

### Key Environment Variables

```env
# Application
APP_NAME=BloodBank
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=blood_bank_prod
DB_USERNAME=blood_user
DB_PASSWORD=secure_password

# Cache
CACHE_DRIVER=redis
SESSION_DRIVER=redis

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=username
MAIL_PASSWORD=password
MAIL_FROM_ADDRESS=noreply@bloodbank.bd
MAIL_FROM_NAME="Blood Bank"

# Redis (if used)
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Logging
LOG_CHANNEL=single
LOG_LEVEL=error
```

---

## Database Setup

### Backup & Restore

**Backup Database**
```bash
mysqldump -u blood_user -p blood_bank_prod > backup-$(date +%Y%m%d).sql
```

**Restore Database**
```bash
mysql -u blood_user -p blood_bank_prod < backup-20251216.sql
```

### Migration & Seeding

**Run Pending Migrations**
```bash
php artisan migrate --force
```

**Rollback (if needed)**
```bash
php artisan migrate:rollback
```

**Fresh Install** (WARNING: Deletes data!)
```bash
php artisan migrate:fresh --seed
```

---

## Security Hardening

### 1. Firewall Configuration

**UFW (Ubuntu)**
```bash
sudo ufw allow 22/tcp      # SSH
sudo ufw allow 80/tcp      # HTTP
sudo ufw allow 443/tcp     # HTTPS
sudo ufw enable
```

### 2. Password Security

**Create strong database password**:
```bash
openssl rand -base64 32
```

**Update .env** with strong password

### 3. File Permissions

```bash
# Correct ownership
sudo chown -R www-data:www-data /var/www/blood-bank

# Correct permissions
sudo chmod -R 755 /var/www/blood-bank
sudo chmod -R 777 /var/www/blood-bank/storage
sudo chmod -R 777 /var/www/blood-bank/bootstrap/cache
```

### 4. Disable Directory Listing

Already configured in `.htaccess` and nginx config

### 5. Update Dependencies

Regular security updates:
```bash
composer update
npm update
```

### 6. Monitor Error Logs

```bash
tail -f /var/www/blood-bank/storage/logs/laravel.log
```

---

## Monitoring & Logging

### Enable Logging

In `.env`:
```env
LOG_CHANNEL=daily
LOG_LEVEL=error
```

### View Logs

```bash
# Last 50 lines
tail -50 /var/www/blood-bank/storage/logs/laravel.log

# Follow log in real-time
tail -f /var/www/blood-bank/storage/logs/laravel.log

# Search for errors
grep "ERROR" /var/www/blood-bank/storage/logs/laravel.log
```

### Setup Log Rotation

Create `/etc/logrotate.d/blood-bank`:
```
/var/www/blood-bank/storage/logs/*.log {
    daily
    rotate 7
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
    postrotate
        systemctl reload php-fpm > /dev/null 2>&1 || true
    endscript
}
```

### Database Backups

**Daily Automated Backup**
```bash
# Create backup script
vi /usr/local/bin/backup-bloodbank.sh

#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/blood-bank"
mkdir -p $BACKUP_DIR
mysqldump -u blood_user -p$DB_PASSWORD blood_bank_prod | \
    gzip > $BACKUP_DIR/backup_$DATE.sql.gz

# Keep last 30 days only
find $BACKUP_DIR -mtime +30 -delete
```

Add to Crontab:
```bash
0 2 * * * /usr/local/bin/backup-bloodbank.sh
```

---

## Performance Optimization

### PHP Configuration

Edit `/etc/php/8.3/fpm/php.ini`:
```ini
memory_limit = 256M
upload_max_filesize = 100M
post_max_size = 100M
max_execution_time = 300
opcache.enable = 1
opcache.memory_consumption = 128
```

### MySQL Optimization

Edit `/etc/mysql/mysql.conf.d/mysqld.cnf`:
```ini
max_connections = 1000
query_cache_size = 256M
innodb_buffer_pool_size = 1G
```

### Nginx Performance

Already configured in server block with:
- `gzip` compression
- Proper caching headers
- Connection pooling

---

## Troubleshooting

### Common Issues

**1. 500 Error**
```bash
# Check logs
tail -f /var/www/blood-bank/storage/logs/laravel.log

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

**2. Database Connection Error**
```bash
# Test connection
php artisan tinker
>>> DB::connection()->getPDO();

# Check .env credentials
cat .env | grep DB_
```

**3. Permission Denied Errors**
```bash
sudo chown -R www-data:www-data /var/www/blood-bank
sudo chmod -R 775 /var/www/blood-bank/storage
```

**4. CSS/JS Not Loading**
```bash
# Rebuild assets
npm run build

# Clear cache
php artisan view:clear
php artisan cache:clear
```

**5. Slow Performance**
```bash
# Enable caching
php artisan config:cache
php artisan route:cache

# Check slow queries
mysql > SET GLOBAL slow_query_log = 'ON';
```

---

## Health Check

### Pre-Deployment Checklist

```bash
# Check PHP version
php -v

# Check extensions
php -m | grep -E 'bcmath|ctype|curl'

# Test database
php artisan migrate --dry-run

# Test cache
php artisan tinker
>>> Cache::put('test', 'value'); Cache::get('test');

# Check file permissions
ls -la /var/www/blood-bank/storage/logs

# Test email (if configured)
php artisan tinker
>>> Mail::raw('Test', fn($msg) => $msg->to('admin@example.com'));
```

---

## Post-Deployment Tasks

1. **Update Admin Password** (if using default)
   ```bash
   php artisan tinker
   >>> \App\Models\User::find(1)->update(['password' => Hash::make('new-password')]);
   ```

2. **Verify Email Configuration**
   - Send test email
   - Check spam folder

3. **Setup Monitoring**
   - Monitor error logs
   - Monitor disk space
   - Monitor database size

4. **Document Access Details**
   - Admin credentials
   - Database credentials
   - Backup locations
   - Support contacts

5. **Create Support Documentation**
   - How to add admins
   - How to backup
   - How to restore
   - Common issues

---

## Maintenance Schedule

| Task | Frequency | Command |
|------|-----------|---------|
| Update dependencies | Monthly | `composer update` |
| Database backup | Daily | Auto-scheduled |
| Log rotation | Daily | Auto-scheduled |
| Security patches | As needed | `php artisan update` |
| Cache clearing | Weekly | `php artisan cache:clear` |
| Performance review | Monthly | Check logs & metrics |

---

## Support & Help

For deployment issues:
1. Check `QUICK_START.md` for quick setup
2. Review `README.md` for technical details
3. Check error logs: `/var/www/blood-bank/storage/logs/laravel.log`
4. Contact system administrator

---

**Deployment Guide Version**: 1.0
**Last Updated**: December 16, 2025
**Status**: Ready for Production

*Blood Bank Management System - Ready to Deploy! 🚀*
