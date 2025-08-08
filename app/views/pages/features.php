<?php
/**
 * Features Page View
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */
?>

<!-- Hero Section -->
<section class="hero-section features-hero">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-12 text-center">
                <h1 class="display-3 mb-4 text-white font-weight-bold">
                    Advanced GPS Tracking <span class="text-primary">Features</span>
                </h1>
                <p class="lead text-light mb-5 mx-auto" style="max-width: 700px;">
                    Discover the comprehensive suite of GPS tracking features designed to revolutionize your fleet management experience in Tanzania and beyond.
                </p>
                <div class="hero-buttons">
                    <a href="/contact" class="btn btn-primary btn-lg mr-3">
                        <i class="fas fa-rocket mr-2"></i>Get Started
                    </a>
                    <a href="/demo" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-play mr-2"></i>View Demo
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Overview Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-title">Complete Fleet Management Solution</h2>
                <p class="section-subtitle">
                    Our GPS tracking system offers everything you need to manage your fleet efficiently, reduce costs, and improve safety.
                </p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card h-100">
                    <div class="feature-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4>Real-Time Tracking</h4>
                    <p>Monitor your vehicles' exact locations in real-time with precise GPS coordinates and live updates every few seconds.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card h-100">
                    <div class="feature-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h4>Route History</h4>
                    <p>Access detailed historical routes and playback journeys to analyze driving patterns and optimize operations.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card h-100">
                    <div class="feature-icon">
                        <i class="fas fa-gas-pump"></i>
                    </div>
                    <h4>Fuel Monitoring</h4>
                    <p>Track fuel consumption, detect theft, and monitor refueling activities with advanced fuel sensor integration.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card h-100">
                    <div class="feature-icon">
                        <i class="fas fa-map-pin"></i>
                    </div>
                    <h4>Geofencing</h4>
                    <p>Create virtual boundaries and receive instant alerts when vehicles enter or exit designated areas.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card h-100">
                    <div class="feature-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h4>Smart Alerts</h4>
                    <p>Get instant notifications for speeding, unauthorized usage, maintenance reminders, and security breaches.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card h-100">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Detailed Reports</h4>
                    <p>Generate comprehensive reports on vehicle usage, driver behavior, fuel consumption, and fleet performance.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Features Detail Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <h2 class="mb-4">Real-Time Vehicle Tracking</h2>
                <p class="mb-4">
                    Our advanced GPS tracking technology provides accurate, real-time location data for your entire fleet. 
                    Monitor vehicle movements, speed, and status with precision and reliability.
                </p>
                <ul class="feature-list">
                    <li><i class="fas fa-check text-primary mr-2"></i>Live GPS location updates</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Speed monitoring and alerts</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Engine status and ignition tracking</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Driver identification</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Mobile app access</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="feature-image">
                    <img src="<?= asset('images/features/real-time-tracking.jpg') ?>" alt="Real-time GPS tracking dashboard" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
        
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 order-lg-2">
                <h2 class="mb-4">Advanced Fuel Management</h2>
                <p class="mb-4">
                    Optimize fuel costs and prevent theft with our comprehensive fuel monitoring system. 
                    Track consumption patterns, detect anomalies, and manage refueling activities efficiently.
                </p>
                <ul class="feature-list">
                    <li><i class="fas fa-check text-primary mr-2"></i>Fuel level monitoring</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Fuel theft detection</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Consumption analysis</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Refueling alerts</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Cost calculation reports</li>
                </ul>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="feature-image">
                    <img src="<?= asset('images/features/fuel-monitoring.jpg') ?>" alt="Fuel monitoring system" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
        
        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <h2 class="mb-4">Intelligent Geofencing</h2>
                <p class="mb-4">
                    Create virtual boundaries around specific locations and receive instant notifications when vehicles 
                    enter or exit these zones. Perfect for monitoring job sites, restricted areas, and customer locations.
                </p>
                <ul class="feature-list">
                    <li><i class="fas fa-check text-primary mr-2"></i>Unlimited geofences</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Custom shapes and sizes</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Entry/exit notifications</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Time-based restrictions</li>
                    <li><i class="fas fa-check text-primary mr-2"></i>Violation reporting</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="feature-image">
                    <img src="<?= asset('images/features/geofencing.jpg') ?>" alt="Geofencing feature" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Advanced Features Section -->
<section class="py-5 bg-gradient">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-title text-white">Advanced Analytics & Reporting</h2>
                <p class="section-subtitle text-light">
                    Gain valuable insights into your fleet operations with our comprehensive reporting and analytics tools.
                </p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="analytics-card text-center">
                    <div class="analytics-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h5 class="text-white">Performance Metrics</h5>
                    <p class="text-light">Detailed vehicle and driver performance analytics</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="analytics-card text-center">
                    <div class="analytics-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <h5 class="text-white">Route Optimization</h5>
                    <p class="text-light">Analyze routes and optimize for efficiency</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="analytics-card text-center">
                    <div class="analytics-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h5 class="text-white">Time Tracking</h5>
                    <p class="text-light">Monitor working hours and overtime</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="analytics-card text-center">
                    <div class="analytics-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h5 class="text-white">Custom Reports</h5>
                    <p class="text-light">Generate tailored reports for your needs</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Security Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-title">Security & Safety Features</h2>
                <p class="section-subtitle">
                    Protect your assets and ensure driver safety with our comprehensive security features.
                </p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="security-feature">
                    <div class="security-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="security-content">
                        <h4>Anti-Theft Protection</h4>
                        <p>Advanced security features including remote immobilization, panic buttons, and theft alerts to protect your valuable assets.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="security-feature">
                    <div class="security-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="security-content">
                        <h4>Driver Safety</h4>
                        <p>Monitor driver behavior, detect harsh driving, and receive emergency alerts to ensure the safety of your drivers and vehicles.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="security-feature">
                    <div class="security-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="security-content">
                        <h4>Secure Data</h4>
                        <p>All data is encrypted and stored securely with regular backups and compliance with international security standards.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="security-feature">
                    <div class="security-icon">
                        <i class="fas fa-wrench"></i>
                    </div>
                    <div class="security-content">
                        <h4>Maintenance Alerts</h4>
                        <p>Scheduled maintenance reminders and diagnostic alerts help prevent breakdowns and extend vehicle lifespan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Integration Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-title">Seamless Integration</h2>
                <p class="section-subtitle">
                    Connect our GPS tracking system with your existing business tools and workflows.
                </p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="integration-card text-center">
                    <div class="integration-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h5>Mobile Apps</h5>
                    <p>iOS and Android apps for on-the-go fleet management</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="integration-card text-center">
                    <div class="integration-icon">
                        <i class="fas fa-plug"></i>
                    </div>
                    <h5>API Access</h5>
                    <p>RESTful APIs for custom integrations and third-party applications</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="integration-card text-center">
                    <div class="integration-icon">
                        <i class="fas fa-cloud"></i>
                    </div>
                    <h5>Cloud Platform</h5>
                    <p>Secure cloud-based platform accessible from anywhere</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-8 mx-auto">
                <h2 class="mb-4">Ready to Experience These Features?</h2>
                <p class="lead mb-5">
                    Join hundreds of businesses in Tanzania who trust PatmoGPS for their fleet management needs.
                </p>
                <div class="cta-buttons">
                    <a href="/contact" class="btn btn-light btn-lg mr-3">
                        <i class="fas fa-phone mr-2"></i>Contact Us
                    </a>
                    <a href="/pricing" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-tag mr-2"></i>View Pricing
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.features-hero {
    background: linear-gradient(135deg, rgba(0,123,255,0.9) 0%, rgba(0,86,179,0.9) 100%), url('<?= asset('images/hero/features-bg.jpg') ?>') center/cover no-repeat;
    min-height: 70vh;
    position: relative;
}

.feature-card {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #007bff, #0056b3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
}

.feature-icon i {
    font-size: 2rem;
    color: white;
}

.feature-card h4 {
    color: #333;
    margin-bottom: 1rem;
}

.feature-list {
    list-style: none;
    padding: 0;
}

.feature-list li {
    margin-bottom: 0.5rem;
    color: #666;
}

.feature-image {
    position: relative;
}

.analytics-card {
    background: rgba(255,255,255,0.1);
    padding: 2rem;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s ease;
}

.analytics-card:hover {
    transform: translateY(-5px);
    background: rgba(255,255,255,0.15);
}

.analytics-icon {
    width: 70px;
    height: 70px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
}

.analytics-icon i {
    font-size: 1.5rem;
    color: white;
}

.security-feature {
    display: flex;
    align-items: flex-start;
    padding: 1.5rem;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.security-feature:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

.security-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #28a745, #20c997);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    flex-shrink: 0;
}

.security-icon i {
    font-size: 1.5rem;
    color: white;
}

.security-content h4 {
    color: #333;
    margin-bottom: 0.5rem;
}

.security-content p {
    color: #666;
    margin: 0;
}

.integration-card {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.integration-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

.integration-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #17a2b8, #138496);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
}

.integration-icon i {
    font-size: 1.5rem;
    color: white;
}

.integration-card h5 {
    color: #333;
    margin-bottom: 0.5rem;
}

.integration-card p {
    color: #666;
    margin: 0;
    font-size: 0.9rem;
}

.bg-gradient {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

@media (max-width: 768px) {
    .features-hero .display-3 {
        font-size: 2.5rem;
    }
    
    .hero-buttons .btn {
        display: block;
        width: 100%;
        margin: 0.5rem 0;
    }
    
    .security-feature {
        flex-direction: column;
        text-align: center;
    }
    
    .security-icon {
        margin: 0 auto 1rem;
    }
}
</style>
