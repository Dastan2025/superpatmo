<?php
/**
 * PatmoGPS Database Management Script
 * Usage: php db_manager.php [action] [parameters]
 * 
 * Actions:
 * - backup: Create database backup
 * - restore: Restore database from backup
 * - reset: Reset database (drop and recreate tables)
 * - test: Test database connection
 * - status: Show database status
 */

require_once '../config/app.php';
require_once '../includes/functions/core.php';

class DatabaseManager {
    private $pdo;
    
    public function __construct() {
        $this->pdo = get_db_connection();
    }
    
    public function testConnection() {
        try {
            $stmt = $this->pdo->query("SELECT 1");
            echo "✅ Database connection successful!\n";
            echo "Database: " . DB_NAME . "\n";
            echo "Host: " . DB_HOST . "\n";
            echo "User: " . DB_USER . "\n";
            return true;
        } catch (PDOException $e) {
            echo "❌ Database connection failed: " . $e->getMessage() . "\n";
            return false;
        }
    }
    
    public function showStatus() {
        echo "=== PatmoGPS Database Status ===\n";
        
        try {
            // Count records in each table
            $tables = ['users', 'vehicles', 'gps_data', 'alerts', 'contacts'];
            
            foreach ($tables as $table) {
                $stmt = $this->pdo->query("SELECT COUNT(*) FROM $table");
                $count = $stmt->fetchColumn();
                echo sprintf("%-15s: %d records\n", ucfirst($table), $count);
            }
            
            // Show recent activity
            echo "\n=== Recent Activity ===\n";
            $stmt = $this->pdo->query("
                SELECT v.vehicle_name, g.latitude, g.longitude, g.speed, g.timestamp 
                FROM gps_data g 
                JOIN vehicles v ON g.vehicle_id = v.id 
                ORDER BY g.timestamp DESC 
                LIMIT 5
            ");
            
            while ($row = $stmt->fetch()) {
                echo sprintf("%s: %.6f, %.6f (%.1f km/h) at %s\n", 
                    $row['vehicle_name'], 
                    $row['latitude'], 
                    $row['longitude'], 
                    $row['speed'], 
                    $row['timestamp']
                );
            }
            
        } catch (PDOException $e) {
            echo "Error retrieving status: " . $e->getMessage() . "\n";
        }
    }
    
    public function backup($filename = null) {
        if (!$filename) {
            $filename = 'patmogps_backup_' . date('Y-m-d_H-i-s') . '.sql';
        }
        
        $command = sprintf(
            'mysqldump -h%s -u%s -p%s %s > %s',
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME,
            $filename
        );
        
        echo "Creating backup: $filename\n";
        system($command, $return_code);
        
        if ($return_code === 0) {
            echo "✅ Backup created successfully!\n";
            echo "File: $filename\n";
            echo "Size: " . number_format(filesize($filename)) . " bytes\n";
        } else {
            echo "❌ Backup failed!\n";
        }
    }
    
    public function resetDatabase() {
        echo "⚠️  WARNING: This will delete all data and recreate the database!\n";
        echo "Are you sure? (y/N): ";
        $handle = fopen("php://stdin", "r");
        $line = fgets($handle);
        fclose($handle);
        
        if (trim(strtolower($line)) !== 'y') {
            echo "Operation cancelled.\n";
            return;
        }
        
        try {
            // Execute the database schema
            $sql = file_get_contents('database.sql');
            $this->pdo->exec($sql);
            echo "✅ Database reset successfully!\n";
            
            // Load sample data
            if (file_exists('sample_data.sql')) {
                $sql = file_get_contents('sample_data.sql');
                $this->pdo->exec($sql);
                echo "✅ Sample data loaded successfully!\n";
            }
            
        } catch (PDOException $e) {
            echo "❌ Reset failed: " . $e->getMessage() . "\n";
        }
    }
}

// CLI interface
if ($argc < 2) {
    echo "Usage: php db_manager.php [action]\n";
    echo "Actions: test, status, backup, reset\n";
    exit(1);
}

$manager = new DatabaseManager();
$action = $argv[1];

switch ($action) {
    case 'test':
        $manager->testConnection();
        break;
        
    case 'status':
        $manager->showStatus();
        break;
        
    case 'backup':
        $filename = isset($argv[2]) ? $argv[2] : null;
        $manager->backup($filename);
        break;
        
    case 'reset':
        $manager->resetDatabase();
        break;
        
    default:
        echo "Unknown action: $action\n";
        echo "Available actions: test, status, backup, reset\n";
        exit(1);
}
?>
