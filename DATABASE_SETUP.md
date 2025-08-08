# PatmoGPS Database Setup Documentation

## Database Information

**Database Name:** `patmogps_db`  
**Database User:** `patmogps_user`  
**Password:** `PatmoGPS2025!`  
**Host:** `localhost`  
**Port:** `3306` (default)

## Tables Structure

### 1. Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    subscription_plan VARCHAR(50),
    access_level ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 2. Vehicles Table
```sql
CREATE TABLE vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    vehicle_name VARCHAR(100),
    gps_device_id VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

### 3. GPS Data Table
```sql
CREATE TABLE gps_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_id INT,
    latitude DECIMAL(9,6),
    longitude DECIMAL(9,6),
    speed DECIMAL(5,2),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
);
```

### 4. Alerts Table
```sql
CREATE TABLE alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_id INT,
    alert_type ENUM('geofence', 'maintenance', 'speed'),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
);
```

### 5. Contacts Table
```sql
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Sample Data

The database includes sample data:
- **4 Users:** admin, john_doe, jane_smith, patmo_demo
- **6 Vehicles:** Various types (Toyota Hiace, Isuzu Truck, Land Cruiser, etc.)
- **18 GPS Data Points:** Recent tracking data for all vehicles
- **6 Alerts:** Speed, maintenance, and geofence alerts
- **5 Contact Messages:** Sample inquiries from potential customers

## Default Login Credentials

All sample users have the password: **`password`** (hashed with bcrypt)

### Admin Account:
- **Username:** `admin`
- **Email:** `admin@patmogps.co.tz`
- **Password:** `password`
- **Access Level:** `admin`

### Demo Account:
- **Username:** `patmo_demo`
- **Email:** `demo@patmogps.co.tz`
- **Password:** `password`
- **Access Level:** `user`

## Database Management

### Using the Management Script
```bash
cd /var/www/patmogps.co.tz/sql
php db_manager.php [action]
```

**Available Actions:**
- `test` - Test database connection
- `status` - Show database status and record counts
- `backup` - Create database backup
- `reset` - Reset database (with confirmation)

### Manual Database Operations

#### Connect to Database:
```bash
mysql -u patmogps_user -p patmogps_db
```

#### Create Backup:
```bash
mysqldump -u patmogps_user -p patmogps_db > backup.sql
```

#### Restore from Backup:
```bash
mysql -u patmogps_user -p patmogps_db < backup.sql
```

## File Locations

- **Database Schema:** `/var/www/patmogps.co.tz/sql/database.sql`
- **Sample Data:** `/var/www/patmogps.co.tz/sql/sample_data.sql`
- **Management Script:** `/var/www/patmogps.co.tz/sql/db_manager.php`
- **PHP Configuration:** `/var/www/patmogps.co.tz/php/config.php`

## Security Considerations

1. **Database User:** Limited to localhost connections only
2. **Password:** Strong password with special characters
3. **SQL Directory:** Protected by Apache (access denied)
4. **Error Logging:** Database errors logged to system log
5. **PDO:** Prepared statements used to prevent SQL injection

## Services Status

- **MariaDB:** Running on port 3306
- **Apache2:** Running on port 80
- **PHP:** Version 8.3 with MySQL extension

## Troubleshooting

### Database Connection Issues:
1. Check if MariaDB is running: `sudo systemctl status mariadb`
2. Verify user permissions: `mysql -u root -e "SHOW GRANTS FOR 'patmogps_user'@'localhost';"`
3. Test PHP connection: `php db_manager.php test`

### Apache/PHP Issues:
1. Check Apache status: `sudo systemctl status apache2`
2. View error logs: `sudo tail -f /var/log/apache2/patmogps_error.log`
3. Test PHP: `php -v`

### Permission Issues:
```bash
sudo chown -R www-data:www-data /var/www/patmogps.co.tz
sudo chmod -R 755 /var/www/patmogps.co.tz
```

## Backup Recommendations

1. **Daily Backups:** Set up automated daily backups using cron
2. **Before Updates:** Always backup before making changes
3. **Location:** Store backups outside the web directory
4. **Retention:** Keep at least 7 days of backups

Example cron job for daily backups:
```bash
0 2 * * * cd /var/www/patmogps.co.tz/sql && php db_manager.php backup /backups/patmogps_$(date +\%Y\%m\%d).sql
```

---

**Created:** August 6, 2025  
**Database Version:** MariaDB 10.11.13  
**PHP Version:** 8.3.6  
**Apache Version:** 2.4.58
