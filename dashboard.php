<?php
/**
 * Dashboard Page
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */

// Bootstrap the application
require_once __DIR__ . '/bootstrap.php';

// Require authentication
require_auth();

// Get current user
$user = get_current_user();

if (!$user) {
    redirect(APP_URL . '/login.php');
}

// Get flash messages
$flash_messages = get_flash_messages();

// Set page data
$page_title = get_page_title('Dashboard - Welcome ' . $user['full_name']);
$page_description = 'PatmoGPS Tanzania Dashboard - Manage your GPS tracking, view vehicle locations, and monitor your fleet.';
$page_keywords = 'GPS dashboard, vehicle tracking, fleet management, PatmoGPS Tanzania';
$body_class = 'dashboard-page';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #667eea;
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-color: #764ba2;
            --success-color: #22c55e;
            --danger-color: #dc2626;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8fafc;
        }
        
        .dashboard-card {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .dashboard-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        .stat-icon {
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: white;
        }
        
        .btn-primary {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body class="<?php echo htmlspecialchars($body_class); ?>">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?php echo APP_URL; ?>/" class="text-2xl font-bold text-transparent bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text">
                        <i class="fas fa-satellite-dish mr-2"></i>
                        <?php echo APP_NAME; ?>
                    </a>
                </div>
                
                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Welcome, <strong><?php echo htmlspecialchars($user['full_name']); ?></strong></span>
                    <a href="<?php echo APP_URL; ?>/php/logout.php" class="text-red-600 hover:text-red-800">
                        <i class="fas fa-sign-out-alt mr-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if (!empty($flash_messages)): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <?php foreach ($flash_messages as $message): ?>
                <div class="bg-<?php echo $message['type'] === 'success' ? 'green' : ($message['type'] === 'error' ? 'red' : ($message['type'] === 'warning' ? 'yellow' : 'blue')); ?>-100 border-l-4 border-<?php echo $message['type'] === 'success' ? 'green' : ($message['type'] === 'error' ? 'red' : ($message['type'] === 'warning' ? 'yellow' : 'blue')); ?>-500 p-4 mb-4 rounded">
                    <p class="text-<?php echo $message['type'] === 'success' ? 'green' : ($message['type'] === 'error' ? 'red' : ($message['type'] === 'warning' ? 'yellow' : 'blue')); ?>-700">
                        <?php echo htmlspecialchars($message['message']); ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h1>
            <p class="text-gray-600">Welcome to your PatmoGPS Tanzania control center</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Active Vehicles -->
            <div class="dashboard-card p-6">
                <div class="flex items-center">
                    <div class="stat-icon" style="background: var(--primary-gradient);">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Active Vehicles</p>
                        <p class="text-2xl font-bold text-gray-900">0</p>
                    </div>
                </div>
            </div>

            <!-- Total Distance -->
            <div class="dashboard-card p-6">
                <div class="flex items-center">
                    <div class="stat-icon" style="background: var(--success-color);">
                        <i class="fas fa-route"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Distance</p>
                        <p class="text-2xl font-bold text-gray-900">0 km</p>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            <div class="dashboard-card p-6">
                <div class="flex items-center">
                    <div class="stat-icon" style="background: var(--warning-color);">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Active Alerts</p>
                        <p class="text-2xl font-bold text-gray-900">0</p>
                    </div>
                </div>
            </div>

            <!-- Fuel Consumption -->
            <div class="dashboard-card p-6">
                <div class="flex items-center">
                    <div class="stat-icon" style="background: var(--info-color);">
                        <i class="fas fa-gas-pump"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Fuel Used</p>
                        <p class="text-2xl font-bold text-gray-900">0 L</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Get Started -->
            <div class="dashboard-card p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Get Started</h2>
                <p class="text-gray-600 mb-6">Welcome to PatmoGPS Tanzania! Start managing your fleet by adding your first vehicle.</p>
                <div class="space-y-3">
                    <button class="btn-primary w-full">
                        <i class="fas fa-plus mr-2"></i>Add Your First Vehicle
                    </button>
                    <button class="bg-gray-100 text-gray-700 border border-gray-300 px-4 py-2 rounded-md hover:bg-gray-200 transition duration-300 w-full">
                        <i class="fas fa-book mr-2"></i>View Documentation
                    </button>
                </div>
            </div>

            <!-- Account Information -->
            <div class="dashboard-card p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Account Information</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Full Name:</span>
                        <span class="font-medium"><?php echo htmlspecialchars($user['full_name']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Email:</span>
                        <span class="font-medium"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    <?php if ($user['phone']): ?>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Phone:</span>
                        <span class="font-medium"><?php echo htmlspecialchars($user['phone']); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($user['company']): ?>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Company:</span>
                        <span class="font-medium"><?php echo htmlspecialchars($user['company']); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Member Since:</span>
                        <span class="font-medium"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="mt-8 text-center">
            <p class="text-gray-600">Need help? Contact our support team</p>
            <div class="mt-4 space-x-4">
                <a href="tel:<?php echo COMPANY_PHONE_PRIMARY; ?>" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-300">
                    <i class="fas fa-phone mr-2"></i><?php echo COMPANY_PHONE_PRIMARY; ?>
                </a>
                <a href="<?php echo whatsapp_url(COMPANY_WHATSAPP_1, 'Hello! I need help with PatmoGPS.'); ?>" target="_blank" class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 transition duration-300">
                    <i class="fab fa-whatsapp mr-2"></i>WhatsApp Support
                </a>
            </div>
        </div>
    </div>

    <script>
        // Add some interactivity
        document.querySelectorAll('.dashboard-card').forEach(card => {
            card.addEventListener('click', function() {
                // Add click effect
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 100);
            });
        });
    </script>
</body>
</html>
