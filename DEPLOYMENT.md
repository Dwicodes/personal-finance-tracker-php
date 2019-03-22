# Deployment Guide

## Persiapan untuk Production

### 1. Environment Configuration

1. **Copy environment file:**
   ```bash
   cp .env.example .env
   ```

2. **Edit file .env dan sesuaikan untuk production:**
   ```env
   # Database Configuration
   DB_HOST=your-database-host
   DB_USERNAME=your-database-username
   DB_PASSWORD=your-secure-password
   DB_DATABASE=finance_tracker
   
   # Application Configuration
   APP_DEBUG=false
   APP_URL=https://yourdomain.com
   
   # Security Configuration
   APP_KEY=your-very-secure-secret-key-here
   SESSION_SECURE=true
   ```

### 2. Database Setup

1. **Buat database:**
   ```sql
   CREATE DATABASE finance_tracker;
   ```

2. **Import schema:**
   ```bash
   mysql -u username -p finance_tracker < finance_tracker.sql
   ```

### 3. File Permissions

```bash
# Set proper permissions
chmod 755 config/
chmod 644 config/*.php
chmod 600 .env
chmod 755 logs/
chmod 666 logs/
```

### 4. Web Server Configuration

#### Apache (.htaccess sudah tersedia)

Pastikan mod_rewrite, mod_headers aktif:
```apache
LoadModule rewrite_module modules/mod_rewrite.so
LoadModule headers_module modules/mod_headers.so
```

#### Nginx

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/personal-finance-tracker;
    index index.php;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    # PHP processing
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    # Hide sensitive files
    location ~ /\. {
        deny all;
    }
    
    location ~* \.(sql|log|ini|conf)$ {
        deny all;
    }

    # Static files caching
    location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1M;
        add_header Cache-Control "public, immutable";
    }
}
```

### 5. SSL Certificate (Recommended)

#### Using Let's Encrypt:
```bash
# Install certbot
sudo apt install certbot python3-certbot-apache

# Generate certificate
sudo certbot --apache -d yourdomain.com

# Auto-renewal
sudo crontab -e
# Add: 0 12 * * * /usr/bin/certbot renew --quiet
```

### 6. Security Checklist

- [ ] Ganti APP_KEY dengan key yang unik dan aman
- [ ] Set APP_DEBUG=false
- [ ] Set SESSION_SECURE=true (jika menggunakan HTTPS)
- [ ] Pastikan .env tidak dapat diakses public
- [ ] Aktifkan HTTPS
- [ ] Update PHP ke versi terbaru
- [ ] Install security updates
- [ ] Setup firewall
- [ ] Backup database secara berkala

### 7. Monitoring & Maintenance

#### Log Monitoring:
```bash
# Cek error logs
tail -f logs/error-$(date +%Y-%m-%d).log

# Cek application logs
tail -f logs/app-$(date +%Y-%m-%d).log
```

#### Database Backup:
```bash
# Daily backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u username -p finance_tracker > backup_$DATE.sql
```

#### Cron job untuk backup harian:
```bash
# Add to crontab
0 2 * * * /path/to/backup-script.sh
```

### 8. Performance Optimization

#### PHP Configuration (php.ini):
```ini
# Memory & Execution
memory_limit = 128M
max_execution_time = 30
max_input_time = 60

# File uploads
upload_max_filesize = 5M
post_max_size = 8M

# Session security
session.cookie_httponly = 1
session.cookie_secure = 1
session.use_only_cookies = 1

# Opcache (recommended)
opcache.enable = 1
opcache.memory_consumption = 128
opcache.max_accelerated_files = 4000
```

#### Database Optimization:
```sql
-- Add indexes for better performance
CREATE INDEX idx_user_tanggal ON transaksi(user_id, tanggal);
CREATE INDEX idx_jenis ON transaksi(jenis);
CREATE INDEX idx_created_at ON activity_log(created_at);
```

### 9. Troubleshooting

#### Common Issues:

1. **Database connection error:**
   - Cek kredensial di .env
   - Pastikan database service berjalan
   - Cek firewall/port access

2. **Permission denied:**
   - Cek file permissions
   - Cek ownership (www-data:www-data)

3. **Session not working:**
   - Cek session.save_path
   - Cek disk space
   - Cek permissions

4. **500 Internal Server Error:**
   - Cek error logs
   - Cek .htaccess syntax
   - Cek PHP syntax errors

### 10. Backup & Recovery

#### Files to backup:
- Database (daily)
- .env file
- Uploaded files (if any)
- Application logs (weekly)

#### Recovery procedure:
1. Restore database dari backup
2. Restore files
3. Set proper permissions
4. Test functionality

### 11. Updates & Maintenance

#### Monthly tasks:
- [ ] Update dependencies
- [ ] Check security advisories
- [ ] Review error logs
- [ ] Clean old log files
- [ ] Test backup/restore procedure

#### Update procedure:
1. Backup current version
2. Test updates on staging
3. Deploy during maintenance window
4. Monitor for issues
5. Rollback if necessary
