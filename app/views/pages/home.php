<?php
/**
 * Homepage View
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */
?>

<!-- Hero Section -->
<section class="hero section">
    <div class="floating-shapes">
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
    </div>
    
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content animate-fade-in-up">
                    <h1 class="hero-title">
                        Professional <span class="gradient-text">GPS Tracking</span> 
                        <br>Solutions in Tanzania
                    </h1>
                    <p class="hero-subtitle">
                        Secure your fleet, monitor your vehicles, and optimize your business operations with our advanced GPS tracking technology. Trusted by businesses across Tanzania.
                    </p>
                    
                    <div class="hero-buttons">
                        <a href="<?php echo APP_URL; ?>/features.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-star"></i>
                            <span>Explore Features</span>
                        </a>
                        <a href="<?php echo APP_URL; ?>/contact.php" class="btn btn-outline btn-lg">
                            <i class="fas fa-phone"></i>
                            <span>Get Quote</span>
                        </a>
                    </div>
                    
                    <!-- Trust Indicators -->
                    <div class="trust-indicators">
                        <div class="row">
                            <div class="col-4">
                                <div class="trust-item">
                                    <div class="trust-number"><?php echo STATS_ACTIVE_VEHICLES; ?></div>
                                    <div class="trust-label">Active Vehicles</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="trust-item">
                                    <div class="trust-number"><?php echo STATS_SUPPORT_HOURS; ?></div>
                                    <div class="trust-label">Support Available</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="trust-item">
                                    <div class="trust-number"><?php echo STATS_YEARS_EXPERIENCE; ?></div>
                                    <div class="trust-label">Years Experience</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="hero-visual animate-fade-in-right">
                    <div class="hero-image-container">
                        <div class="hero-image-bg"></div>
                        <div class="hero-features">
                            <div class="feature-bubble" style="top: 10%; left: 10%;" data-tooltip="Real-time tracking">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="feature-bubble" style="top: 20%; right: 15%;" data-tooltip="Fuel monitoring">
                                <i class="fas fa-gas-pump"></i>
                            </div>
                            <div class="feature-bubble" style="bottom: 25%; left: 20%;" data-tooltip="Route optimization">
                                <i class="fas fa-route"></i>
                            </div>
                            <div class="feature-bubble" style="bottom: 15%; right: 10%;" data-tooltip="24/7 support">
                                <i class="fas fa-headset"></i>
                            </div>
                        </div>
                        <div class="hero-main-visual">
                            <i class="fas fa-satellite-dish"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features section bg-light">
    <div class="container">
        <div class="section-header text-center">
            <h2>Why Choose PatmoGPS Tanzania?</h2>
            <p class="lead">Comprehensive GPS tracking solutions designed for Tanzanian businesses</p>
        </div>
        
        <div class="row">
            <?php 
            $features = [
                [
                    'icon' => 'fas fa-map-marked-alt',
                    'title' => 'Real-Time Tracking',
                    'description' => 'Monitor your vehicles in real-time with precise location data and live updates every few seconds.',
                    'link' => APP_URL . '/features.php'
                ],
                [
                    'icon' => 'fas fa-gas-pump',
                    'title' => 'Fuel Management',
                    'description' => 'Track fuel consumption, detect fuel theft, and optimize fuel efficiency across your entire fleet.',
                    'link' => APP_URL . '/fuel-monitoring.php'
                ],
                [
                    'icon' => 'fas fa-shield-alt',
                    'title' => 'Security Alerts',
                    'description' => 'Receive instant notifications for unauthorized vehicle usage, speeding, and security breaches.',
                    'link' => APP_URL . '/features.php'
                ],
                [
                    'icon' => 'fas fa-chart-line',
                    'title' => 'Analytics & Reports',
                    'description' => 'Comprehensive reporting tools to analyze vehicle performance, driver behavior, and operational efficiency.',
                    'link' => APP_URL . '/features.php'
                ],
                [
                    'icon' => 'fas fa-mobile-alt',
                    'title' => 'Mobile App',
                    'description' => 'Access your GPS tracking system anywhere, anytime with our user-friendly mobile application.',
                    'link' => APP_URL . '/features.php'
                ],
                [
                    'icon' => 'fas fa-headset',
                    'title' => '24/7 Support',
                    'description' => 'Round-the-clock technical support and customer service in Swahili and English.',
                    'link' => APP_URL . '/contact.php'
                ],
            ];
            ?>

            <?php foreach ($features as $index => $feature): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                        <div class="card-icon animate-pulse">
                            <i class="<?php echo $feature['icon']; ?>"></i>
                        </div>
                        <h4><?php echo $feature['title']; ?></h4>
                        <p><?php echo $feature['description']; ?></p>
                        <a href="<?php echo $feature['link']; ?>" class="btn btn-primary btn-sm">
                            <span>Learn More</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
