<?php
// Simple session management for standalone version
session_start();

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['full_name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patmo Tanzania Ltd - Advanced GPS Fleet Tracking Solutions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --kubio-color-1: 18, 155, 186;
            --kubio-color-2: 165, 82, 224;
            --kubio-color-3: 204, 75, 0;
            --kubio-color-4: 167, 198, 83;
            --kubio-color-5: 255, 255, 255;
            --kubio-color-6: 4, 31, 37;
            --kubio-color-1-variant-1: 142, 177, 185;
            --kubio-color-1-variant-2: 80, 166, 185;
            --kubio-color-1-variant-4: 9, 84, 100;
            --kubio-color-6-variant-3: 28, 35, 36;
            --kubio-color-6-variant-4: 16, 33, 36;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Mulish', Helvetica, Arial, sans-serif;
            font-weight: 300;
            font-size: 16px;
            line-height: 1.4;
            color: rgba(var(--kubio-color-6-variant-4), 1);
            background: #ffffff;
        }

        /* Header Navigation */
        .header {
            background: linear-gradient(135deg, rgba(var(--kubio-color-1), 1) 0%, rgba(var(--kubio-color-6), 1) 100%);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 20px 0;
            transition: all 0.3s ease;
        }

        .header.scrolled {
            background: #ffffff;
            box-shadow: 0px 0px 4px 0px rgba(0,0,0,0.5);
            padding: 10px 0;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5em;
            font-weight: bold;
            color: #ffffff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo::before {
            content: "🚛";
            font-size: 1.2em;
        }

        .header.scrolled .logo {
            color: #000000;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 40px;
            align-items: center;
        }

        .nav-menu a {
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            text-transform: uppercase;
            color: rgba(var(--kubio-color-5), 1);
            padding: 10px 0;
            transition: color 0.3s ease;
        }

        .nav-menu a:hover {
            color: rgba(var(--kubio-color-1-variant-1), 1);
        }

        .header.scrolled .nav-menu a {
            color: rgba(var(--kubio-color-1-variant-4), 1);
        }

        .header.scrolled .nav-menu a:hover {
            color: rgba(var(--kubio-color-1), 1);
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            border: 2px solid;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: rgba(var(--kubio-color-1), 1);
            color: white;
            border-color: rgba(var(--kubio-color-1), 1);
        }

        .btn-primary:hover {
            background: rgba(var(--kubio-color-1-variant-4), 1);
            border-color: rgba(var(--kubio-color-1-variant-4), 1);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(18, 155, 186, 0.3);
        }

        .btn-outline {
            background: transparent;
            color: white;
            border-color: white;
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .header.scrolled .btn-outline {
            color: rgba(var(--kubio-color-1), 1);
            border-color: rgba(var(--kubio-color-1), 1);
        }

        .header.scrolled .btn-outline:hover {
            background: rgba(var(--kubio-color-1), 0.1);
        }

        /* Mobile Menu Toggle */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5em;
            cursor: pointer;
        }

        .header.scrolled .mobile-toggle {
            color: rgba(var(--kubio-color-1), 1);
        }

        /* Hero Section */
        .hero {
            background: rgba(var(--kubio-color-1-variant-4), 1);
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 300"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.05)"/><circle cx="50" cy="80" r="1.5" fill="rgba(255,255,255,0.08)"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grain)"/></svg>');
            padding: 200px 0 150px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(var(--kubio-color-1), 0.1) 0%, rgba(var(--kubio-color-6), 0.3) 100%);
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-weight: 600;
            font-size: 4.5em;
            line-height: 1.26;
            margin-bottom: 30px;
            color: rgba(var(--kubio-color-5), 1);
        }

        .hero p {
            font-size: 1.2em;
            line-height: 1.5;
            margin-bottom: 40px;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background: rgba(var(--kubio-color-6), 0.05);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-header h2 {
            font-weight: 700;
            font-size: 3em;
            line-height: 1.143;
            color: rgba(var(--kubio-color-6), 1);
            margin-bottom: 20px;
        }

        .section-header p {
            font-size: 1.2em;
            color: rgba(var(--kubio-color-6-variant-4), 1);
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            margin-bottom: 60px;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0px 19px 38px 0px rgba(0, 0, 0, 0.16);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            border-bottom: 3px solid;
        }

        .feature-card:nth-child(1) {
            border-bottom-color: rgba(var(--kubio-color-1), 1);
        }

        .feature-card:nth-child(2) {
            border-bottom-color: rgba(var(--kubio-color-2), 1);
        }

        .feature-card:nth-child(3) {
            border-bottom-color: rgba(var(--kubio-color-3), 1);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0px 25px 50px 0px rgba(0, 0, 0, 0.2);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2em;
            color: white;
            margin: -70px auto 30px;
            position: relative;
            z-index: 2;
        }

        .feature-card:nth-child(1) .feature-icon {
            background: linear-gradient(135deg, rgba(var(--kubio-color-1), 1), rgba(var(--kubio-color-1-variant-1), 1));
        }

        .feature-card:nth-child(2) .feature-icon {
            background: linear-gradient(135deg, rgba(var(--kubio-color-2), 1), rgba(var(--kubio-color-2), 0.8));
        }

        .feature-card:nth-child(3) .feature-icon {
            background: linear-gradient(135deg, rgba(var(--kubio-color-3), 1), rgba(var(--kubio-color-3), 0.8));
        }

        .feature-card h3 {
            font-weight: 700;
            font-size: 1.8em;
            color: rgba(var(--kubio-color-6), 1);
            margin-bottom: 15px;
        }

        .feature-card p {
            color: rgba(var(--kubio-color-6-variant-4), 1);
            line-height: 1.6;
        }

        /* Services Section */
        .services {
            padding: 100px 0;
            background: white;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0px 19px 38px 0px rgba(0, 0, 0, 0.16);
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-image {
            height: 200px;
            background: linear-gradient(135deg, rgba(var(--kubio-color-1), 0.8), rgba(var(--kubio-color-6), 0.9));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3em;
            color: white;
        }

        .service-content {
            padding: 30px;
        }

        .service-content h3 {
            font-weight: 700;
            font-size: 1.4em;
            color: rgba(var(--kubio-color-6), 1);
            margin-bottom: 15px;
        }

        .service-content p {
            color: rgba(var(--kubio-color-6-variant-4), 1);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        /* Pricing Section */
        .pricing {
            padding: 100px 0;
            background: linear-gradient(90deg, rgba(var(--kubio-color-1), 1) 0%, rgba(var(--kubio-color-6), 1) 100%);
            color: white;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .pricing-card {
            background: white;
            color: rgba(var(--kubio-color-6), 1);
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0px 19px 38px 0px rgba(0, 0, 0, 0.16);
            position: relative;
            transition: transform 0.3s ease;
        }

        .pricing-card:hover {
            transform: translateY(-10px);
        }

        .pricing-card.featured {
            border: 3px solid rgba(var(--kubio-color-1), 1);
            transform: scale(1.05);
        }

        .pricing-card.featured::before {
            content: 'Most Popular';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(var(--kubio-color-1), 1);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .pricing-card h3 {
            font-weight: 700;
            font-size: 1.8em;
            margin-bottom: 10px;
            color: rgba(var(--kubio-color-1), 1);
        }

        .pricing-price {
            font-size: 3em;
            font-weight: 700;
            color: rgba(var(--kubio-color-6), 1);
            margin-bottom: 10px;
        }

        .pricing-period {
            color: rgba(var(--kubio-color-6-variant-4), 1);
            margin-bottom: 30px;
        }

        .pricing-features {
            list-style: none;
            margin-bottom: 30px;
        }

        .pricing-features li {
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .pricing-features li:last-child {
            border-bottom: none;
        }

        .pricing-features li::before {
            content: "✓";
            color: rgba(var(--kubio-color-1), 1);
            font-weight: bold;
            margin-right: 10px;
        }

        /* CTA Section */
        .cta {
            padding: 80px 0;
            background: rgba(var(--kubio-color-6), 0.05);
            text-align: center;
        }

        .cta h2 {
            font-weight: 700;
            font-size: 2.5em;
            color: rgba(var(--kubio-color-6), 1);
            margin-bottom: 20px;
        }

        .cta p {
            font-size: 1.2em;
            color: rgba(var(--kubio-color-6-variant-4), 1);
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Footer */
        .footer {
            background: rgba(var(--kubio-color-6), 1);
            color: white;
            padding: 60px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h3 {
            font-weight: 700;
            font-size: 1.4em;
            margin-bottom: 20px;
            color: rgba(var(--kubio-color-1), 1);
        }

        .footer-section p, .footer-section a {
            color: rgba(var(--kubio-color-5), 0.8);
            text-decoration: none;
            line-height: 1.6;
        }

        .footer-section a:hover {
            color: rgba(var(--kubio-color-1), 1);
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            padding: 5px 0;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 30px;
            text-align: center;
            color: rgba(var(--kubio-color-5), 0.6);
        }

        .social-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(var(--kubio-color-1), 1);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .social-links a:hover {
            background: rgba(var(--kubio-color-1-variant-2), 1);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .mobile-toggle {
                display: block;
            }

            .nav-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: rgba(var(--kubio-color-6), 0.95);
                flex-direction: column;
                padding: 20px;
                gap: 20px;
            }

            .nav-menu.active {
                display: flex;
            }

            .hero {
                padding: 150px 0 100px;
            }

            .hero h1 {
                font-size: 2.5em;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            .pricing-grid {
                grid-template-columns: 1fr;
            }

            .pricing-card.featured {
                transform: none;
            }

            .section-header h2 {
                font-size: 2em;
            }

            .features, .services, .pricing {
                padding: 60px 0;
            }
        }

        /* Animation Classes */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .slide-in-left {
            opacity: 0;
            transform: translateX(-30px);
            transition: all 0.6s ease;
        }

        .slide-in-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .slide-in-right {
            opacity: 0;
            transform: translateX(30px);
            transition: all 0.6s ease;
        }

        .slide-in-right.visible {
            opacity: 1;
            transform: translateX(0);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header" id="header">
        <div class="header-content">
            <a href="#" class="logo">Patmo GPS</a>
            
            <nav class="nav-menu" id="navMenu">
                <a href="#home">Home</a>
                <a href="#features">Features</a>
                <a href="#services">Services</a>
                <a href="#pricing">Pricing</a>
                <a href="#contact">Contact</a>
            </nav>

            <div class="auth-buttons">
                <?php if ($is_logged_in): ?>
                    <span style="color: white; margin-right: 15px;">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
                    <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Login</a>
                    <a href="register.php" class="btn btn-primary">Get Started</a>
                <?php endif; ?>
            </div>

            <button class="mobile-toggle" id="mobileToggle">☰</button>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content fade-in">
            <h1>Advanced GPS Fleet Tracking for Tanzania</h1>
            <p>Monitor your vehicles in real-time with our cutting-edge GPS tracking technology. Optimize routes, reduce fuel costs, and enhance fleet security across Tanzania.</p>
            <div class="hero-buttons">
                <a href="register.php" class="btn btn-primary">Start Free Trial</a>
                <a href="#features" class="btn btn-outline">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-header fade-in">
                <h2>Why Choose Patmo GPS?</h2>
                <p>Our comprehensive GPS tracking solution is designed specifically for Tanzanian businesses, offering advanced features and local support.</p>
            </div>

            <div class="features-grid">
                <div class="feature-card fade-in">
                    <div class="feature-icon">🌍</div>
                    <h3>Real-Time Tracking</h3>
                    <p>Monitor your entire fleet in real-time with accurate GPS positioning, live route tracking, and instant location updates across Tanzania and East Africa.</p>
                </div>

                <div class="feature-card fade-in">
                    <div class="feature-icon">⚡</div>
                    <h3>Smart Alerts</h3>
                    <p>Receive instant notifications for speeding, unauthorized use, maintenance schedules, and security breaches to keep your fleet safe and efficient.</p>
                </div>

                <div class="feature-card fade-in">
                    <div class="feature-icon">📊</div>
                    <h3>Advanced Analytics</h3>
                    <p>Generate comprehensive reports on fuel consumption, driver behavior, route efficiency, and vehicle performance to optimize your operations.</p>
                </div>
            </div>

            <div class="text-center fade-in">
                <a href="register.php" class="btn btn-primary">Start Your Free Trial</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-header fade-in">
                <h2>Our GPS Tracking Services</h2>
                <p>Comprehensive fleet management solutions tailored for businesses across Tanzania.</p>
            </div>

            <div class="services-grid">
                <div class="service-card slide-in-left">
                    <div class="service-image">🚚</div>
                    <div class="service-content">
                        <h3>Fleet Management</h3>
                        <p>Complete fleet oversight with real-time tracking, route optimization, and vehicle maintenance scheduling for maximum efficiency.</p>
                        <a href="register.php" class="btn btn-primary">Learn More</a>
                    </div>
                </div>

                <div class="service-card fade-in">
                    <div class="service-image">⛽</div>
                    <div class="service-content">
                        <h3>Fuel Monitoring</h3>
                        <p>Advanced fuel consumption tracking and anti-theft protection to reduce costs and prevent fuel pilferage.</p>
                        <a href="register.php" class="btn btn-primary">Learn More</a>
                    </div>
                </div>

                <div class="service-card slide-in-right">
                    <div class="service-image">🛡️</div>
                    <div class="service-content">
                        <h3>Security Solutions</h3>
                        <p>Comprehensive vehicle security with theft alerts, immobilization features, and 24/7 monitoring support.</p>
                        <a href="register.php" class="btn btn-primary">Learn More</a>
                    </div>
                </div>

                <div class="service-card slide-in-left">
                    <div class="service-image">📱</div>
                    <div class="service-content">
                        <h3>Mobile App</h3>
                        <p>Monitor your fleet on-the-go with our mobile application available for Android and iOS devices.</p>
                        <a href="register.php" class="btn btn-primary">Learn More</a>
                    </div>
                </div>

                <div class="service-card fade-in">
                    <div class="service-image">📈</div>
                    <div class="service-content">
                        <h3>Business Intelligence</h3>
                        <p>Data-driven insights and analytics to improve fleet performance and reduce operational costs.</p>
                        <a href="register.php" class="btn btn-primary">Learn More</a>
                    </div>
                </div>

                <div class="service-card slide-in-right">
                    <div class="service-image">🔧</div>
                    <div class="service-content">
                        <h3>24/7 Support</h3>
                        <p>Round-the-clock technical support and maintenance services from our experienced team in Tanzania.</p>
                        <a href="register.php" class="btn btn-primary">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing" id="pricing">
        <div class="container">
            <div class="section-header fade-in">
                <h2>Choose Your Plan</h2>
                <p>Flexible pricing options designed for businesses of all sizes in Tanzania.</p>
            </div>

            <div class="pricing-grid">
                <div class="pricing-card fade-in">
                    <h3>Starter</h3>
                    <div class="pricing-price">Free</div>
                    <div class="pricing-period">30-day trial</div>
                    <ul class="pricing-features">
                        <li>Up to 2 vehicles</li>
                        <li>Real-time tracking</li>
                        <li>Basic reports</li>
                        <li>Mobile app access</li>
                        <li>Email support</li>
                    </ul>
                    <a href="register.php?plan=free" class="btn btn-primary">Start Free Trial</a>
                </div>

                <div class="pricing-card featured fade-in">
                    <h3>Professional</h3>
                    <div class="pricing-price">150,000</div>
                    <div class="pricing-period">TZS per month</div>
                    <ul class="pricing-features">
                        <li>Up to 10 vehicles</li>
                        <li>Advanced tracking</li>
                        <li>Fuel monitoring</li>
                        <li>Detailed analytics</li>
                        <li>SMS alerts</li>
                        <li>Phone support</li>
                    </ul>
                    <a href="register.php?plan=professional" class="btn btn-primary">Choose Professional</a>
                </div>

                <div class="pricing-card fade-in">
                    <h3>Enterprise</h3>
                    <div class="pricing-price">450,000</div>
                    <div class="pricing-period">TZS per month</div>
                    <ul class="pricing-features">
                        <li>Unlimited vehicles</li>
                        <li>All features included</li>
                        <li>Custom integrations</li>
                        <li>Dedicated support</li>
                        <li>On-site training</li>
                        <li>Priority assistance</li>
                    </ul>
                    <a href="register.php?plan=enterprise" class="btn btn-primary">Choose Enterprise</a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="contact">
        <div class="container fade-in">
            <h2>Ready to Transform Your Fleet Management?</h2>
            <p>Join hundreds of businesses across Tanzania who trust Patmo GPS for their fleet tracking needs. Start your free trial today and experience the difference.</p>
            <a href="register.php" class="btn btn-primary">Get Started Now</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Patmo GPS Tanzania</h3>
                    <p>Leading GPS tracking solutions for businesses across Tanzania. Advanced technology, local support, and competitive pricing.</p>
                    <div class="social-links">
                        <a href="#">📘</a>
                        <a href="#">🐦</a>
                        <a href="#">📸</a>
                        <a href="#">💼</a>
                    </div>
                </div>

                <div class="footer-section">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="#services">Fleet Management</a></li>
                        <li><a href="#services">Fuel Monitoring</a></li>
                        <li><a href="#services">Security Solutions</a></li>
                        <li><a href="#services">Mobile App</a></li>
                        <li><a href="#services">24/7 Support</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="#features">About Us</a></li>
                        <li><a href="#pricing">Pricing</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p>📍 Dar es Salaam, Tanzania</p>
                    <p>📞 +255 XXX XXX XXX</p>
                    <p>✉️ info@patmogps.co.tz</p>
                    <p>🕒 24/7 Support Available</p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 Patmo Tanzania Ltd. All rights reserved. | Advanced GPS Fleet Tracking Solutions</p>
            </div>
        </div>
    </footer>

    <script>
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        document.getElementById('mobileToggle').addEventListener('click', function() {
            const navMenu = document.getElementById('navMenu');
            navMenu.classList.toggle('active');
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Animation on scroll
        function handleScrollAnimations() {
            const elements = document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right');
            
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('visible');
                }
            });
        }

        // Initial animation check
        handleScrollAnimations();
        
        // Animation on scroll
        window.addEventListener('scroll', handleScrollAnimations);

        // Add loading animation to buttons
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (this.href && !this.href.includes('#')) {
                    this.style.opacity = '0.7';
                    this.textContent = 'Loading...';
                }
            });
        });

        // Auto-hide mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const navMenu = document.getElementById('navMenu');
            const mobileToggle = document.getElementById('mobileToggle');
            
            if (!navMenu.contains(event.target) && !mobileToggle.contains(event.target)) {
                navMenu.classList.remove('active');
            }
        });

        // Add hover effects to cards
        document.querySelectorAll('.feature-card, .service-card, .pricing-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        console.log('Patmo GPS - Advanced Fleet Tracking System Loaded Successfully');
    </script>
</body>
</html>
