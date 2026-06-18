<?php
include 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - EventMaster</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .about-hero {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
            padding: 100px 10%;
            text-align: center;
            clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
        }

        .counter-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-top: -10px;
            padding: 0 10%;
        }

        .counter-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            text-align: center;
            transition: 0.3s;
        }

        .counter-card:hover { transform: translateY(-10px); }
        .counter-card i { font-size: 2.5rem; color: #6366f1; margin-bottom: 15px; }
        .counter-card h2 { font-size: 2.2rem; color: #1e293b; margin-bottom: 5px; }
        .counter-card p { color: #64748b; font-weight: 500; }

        .about-content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            padding: 100px 10%;
            align-items: center;
        }

        .value-item {
            margin-bottom: 25px;
            display: flex;
            gap: 20px;
        }

        .value-item i {
            width: 45px;
            height: 45px;
            background: #f0f0ff;
            color: #6366f1;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        /* Infinite Testimonial Slider */
        .testimonial-slider {
            background: #1e293b;
            padding: 80px 0;
            overflow: hidden;
            position: relative;
        }

        .slider-track {
            display: flex;
            width: calc(300px * 10);
            animation: scroll 30s linear infinite;
        }

        .slide {
            width: 350px;
            background: rgba(255,255,255,0.05);
            margin: 0 15px;
            padding: 30px;
            border-radius: 20px;
            color: white;
            border: 1px solid rgba(255,255,255,0.1);
        }

        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(-350px * 5)); }
        }

        .cta-section {
            background: linear-gradient(rgb(93 96 249 / 48%), rgb(29 15 253 / 70%)), url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            padding: 100px 10%;
            text-align: center;
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- About Hero -->
    <section class="about-hero">
        <h1 style="font-size: 3.5rem; margin-top: -30px; margin-bottom: 30px;">Redefining Excellence</h1>
        <p style="font-size: 1.2rem; opacity: 0.9; max-width: 700px; margin: auto;">We are West Bengal's #1 Event Management partner, dedicated to turning your dreams into spectacular realities.</p>
    </section>

    <!-- Counter Section -->
    <section class="counter-section">
        <div class="counter-card">
            <i class="fas fa-users"></i>
            <h2>1k+</h2>
            <p>Happy Customers</p>
        </div>
        <div class="counter-card">
            <i class="fas fa-star"></i>
            <h2>4.9</h2>
            <p>Google Rating</p>
        </div>
        <div class="counter-card">
            <i class="fas fa-medal"></i>
            <h2>#1</h2>
            <p>In West Bengal</p>
        </div>
    </section>

    <!-- Values & Goal Section -->
    <div class="about-content-grid">
        <div>
            <h2 style="font-size: 2.5rem; color: #1e293b; margin-bottom: 30px;">Our Core Values</h2>
            <div class="value-item">
                <i class="fas fa-heart"></i>
                <div>
                    <h4 style="margin-bottom: 5px;">Passion for People</h4>
                    <p style="color: #64748b; font-size: 0.9rem;">We put our hearts into every event, treating your celebration as if it were our own.</p>
                </div>
            </div>
            <div class="value-item">
                <i class="fas fa-lightbulb"></i>
                <div>
                    <h4 style="margin-bottom: 5px;">Creative Innovation</h4>
                    <p style="color: #64748b; font-size: 0.9rem;">Bringing fresh, unique ideas to the table that make your event stand out from the rest.</p>
                </div>
            </div>
            <div class="value-item">
                <i class="fas fa-shield-alt"></i>
                <div>
                    <h4 style="margin-bottom: 5px;">Unwavering Integrity</h4>
                    <p style="color: #64748b; font-size: 0.9rem;">Transparent pricing and honest communication are the pillars of our success.</p>
                </div>
            </div>
        </div>
        <div style="background: #f8fafc; padding: 50px; border-radius: 30px;">
            <h2 style="font-size: 2.5rem; color: #1e293b; margin-bottom: 20px;">Our Goal</h2>
            <p style="line-height: 1.8; color: #475569; font-size: 1.1rem; font-style: italic;">
                "To become the heartbeat of celebrations in India, where technology meets tradition. We aim to simplify event planning so you can focus on making memories while we handle the magic behind the scenes."
            </p>
            <hr style="margin: 30px 0; border: none; border-top: 1px solid #e2e8f0;">
            <p style="color: #64748b;">By 2025, we aim to have successfully managed 10,000+ events across multiple cities, maintaining our signature high-fidelity service quality.</p>
        </div>
    </div>

    <!-- Infinite Testimonial Slider -->
    <section class="testimonial-slider">
        <div style="text-align: center; margin-bottom: 50px;">
            <h2 style="color: white;">Trust & Reliability</h2>
            <p style="color: #94a3b8;">Join hundreds of satisfied clients who chose EventMaster.</p>
        </div>
        <div class="slider-track">
            <!-- Duplicate items for seamless loop -->
            <div class="slide">
                <p>"Simply the best! They handled our corporate gala perfectly."</p>
                <div style="margin-top: 20px; font-weight: 600;">- Rajesh Mehta</div>
            </div>
            <div class="slide">
                <p>"Our wedding was a fairytale thanks to the EventMaster team."</p>
                <div style="margin-top: 20px; font-weight: 600;">- Sneha Roy</div>
            </div>
            <div class="slide">
                <p>"Incredible attention to detail. The photography was top-notch!"</p>
                <div style="margin-top: 20px; font-weight: 600;">- Vikram Singh</div>
            </div>
            <div class="slide">
                <p>"Hassle-free booking and perfect execution. Highly recommend."</p>
                <div style="margin-top: 20px; font-weight: 600;">- Ananya Das</div>
            </div>
            <div class="slide">
                <p>"Professional staff and stunning decor. Best in West Bengal."</p>
                <div style="margin-top: 20px; font-weight: 600;">- Rahul Gupta</div>
            </div>
            <!-- Repeat -->
            <div class="slide">
                <p>"Simply the best! They handled our corporate gala perfectly."</p>
                <div style="margin-top: 20px; font-weight: 600;">- Rajesh Mehta</div>
            </div>
            <div class="slide">
                <p>"Our wedding was a fairytale thanks to the EventMaster team."</p>
                <div style="margin-top: 20px; font-weight: 600;">- Sneha Roy</div>
            </div>
        </div>
    </section>

    <!-- Let's Talk CTA -->
    <section class="cta-section">
        <h2 style="font-size: 3rem; margin-bottom: 20px;">Have an Event in Mind?</h2>
        <p style="font-size: 1.2rem; margin-bottom: 40px; opacity: 0.9;">Let's discuss how we can make your next celebration unforgettable.</p>
        <a href="contact.php" class="btn-primary" style="background: white; color: #6366f1; padding: 15px 50px; font-size: 1.2rem; font-weight: 700;">
            Let's Talk <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
        </a>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
