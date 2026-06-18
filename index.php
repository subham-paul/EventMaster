<?php
include 'config/db.php';
session_start();

// Fetch 5 random event images for carousel
$carousel_sql = "SELECT image, title FROM events ORDER BY RAND() LIMIT 5";
$carousel_res = $conn->query($carousel_sql);
$carousel_images = [];
while ($row = $carousel_res->fetch_assoc()) {
    $img = $row['image'];
    if (strpos($img, 'assets/images/') === false && strpos($img, 'uploads/') === false) {
        $img = 'assets/images/' . $img;
    }
    $carousel_images[] = $img;
}

// Fetch all events for services section
$sql = "SELECT * FROM events";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventMaster - Professional Event Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <!-- Full Screen Hero Carousel -->
    <header class="hero-carousel">
        <?php foreach ($carousel_images as $index => $img_path): ?>
            <div class="carousel-slide <?php echo $index === 0 ? 'active' : ''; ?>" style="background-image: url('<?php echo $img_path; ?>');"></div>
        <?php endforeach; ?>

        <div class="hero-content">
            <h1>Create Unforgettable Memories</h1>
            <p style="font-size: 1.4rem; margin-bottom: 2rem; opacity: 0.9;">Your one-stop destination for professional event planning and management.</p>
            <a href="#services" class="btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">Explore Services</a>
        </div>
    </header>

    <!-- Mission Section (Scroll-Triggered) -->
    <section class="parallax-section" id="mission">
        <div class="parallax-img">
            <img src="./assets/images/1776518666_proff_ph.jpg" alt="Mission" style="width: 100%;">
        </div>
        <div class="parallax-text">
            <h2 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 20px;">Our Mission</h2>
            <p style="line-height: 1.8; color: #555;">At EventMaster, our mission is to transform your vision into reality. We strive to provide seamless, creative, and professional event management services that exceed expectations. Every event we manage is treated with the utmost care, ensuring that every detail is perfect and every guest leaves with a smile.</p>
        </div>
    </section>

    <!-- Vision Section (Scroll-Triggered) -->
    <section class="parallax-section" id="vision">
        <div class="parallax-img">
            <img src="./assets/images/1776518736_engg_cer.jpg" alt="Vision" style="width: 100%;">
        </div>
        <div class="parallax-text">
            <h2 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 20px;">Our Vision</h2>
            <p style="line-height: 1.8; color: #555;">To be the most trusted and innovative event management partner globally. We envision a future where every celebration, whether a grand wedding or a corporate summit, is powered by our technology and passion for excellence. We aim to set the gold standard in hospitality and event aesthetics.</p>
        </div>
    </section>

    <!-- Services Section with Bubble Animation -->
    <section id="services" class="services-wrapper section">
        <div class="bubbles">
            <?php for ($i = 0; $i < 15; $i++): ?>
                <div class="bubble" style="left: <?php echo rand(0, 100); ?>%; width: <?php echo $w = rand(20, 80); ?>px; height: <?php echo $w; ?>px; animation-delay: <?php echo rand(0, 10); ?>s; animation-duration: <?php echo rand(8, 15); ?>s;"></div>
            <?php endfor; ?>
        </div>

        <div class="section-title" style="position: relative; z-index: 1;">
            <h2>Our Premium Services</h2>
            <p>We provide a wide range of event management services tailored to your needs.</p>
        </div>

        <div class="event-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="event-card">
                        <?php
                        $image_src = $row['image'];
                        if (!empty($image_src)) {
                            if (strpos($image_src, 'assets/images/') === false && strpos($image_src, 'uploads/') === false) {
                                $image_src = 'assets/images/' . $image_src;
                            }
                        }
                        ?>
                        <img src="<?php echo $image_src; ?>" onerror="this.src='https://via.placeholder.com/300x200?text=<?php echo urlencode($row['title']); ?>'">
                        <div class="event-content">
                            <h3><?php echo $row['title']; ?></h3>
                            <p><strong><?php echo $row['category']; ?></strong></p>
                            <p><?php echo substr($row['description'], 0, 100); ?>...</p>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                                <span style="font-weight: 700; color: var(--primary-color); font-size: 1.2rem;">₹<?php echo number_format($row['price'], 2); ?></span>
                                <a href="book.php?id=<?php echo $row['id']; ?>" class="btn-primary" style="padding: 8px 15px;">Book Now</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No events found.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="section-title">
            <h2 style="color: white;">What Our Clients Say</h2>
            <p style="color: #aaa;">Trusted by thousands of happy couples and companies.</p>
        </div>
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <p>"EventMaster made our wedding dream a reality. The attention to detail was incredible. Highly recommended for any grand event!"</p>
                <div class="user-info">
                    <img src="https://randomuser.me/api/portraits/women/8.jpg" alt="User">
                    <div>
                        <h4 style="margin:0;">Priya Sharma</h4>
                        <small style="color: var(--primary-color);">Happy Bride</small>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <p>"Professional, punctual, and creative. Our corporate annual meet was a huge success thanks to the EventMaster team."</p>
                <div class="user-info">
                    <img src="https://randomuser.me/api/portraits/men/4.jpg" alt="User">
                    <div>
                        <h4 style="margin:0;">Amit Chatterjee</h4>
                        <small style="color: var(--primary-color);">CEO, Tech Solutions</small>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <p>"The best photography service I've ever experienced. Every shot was a masterpiece. Thank you for the memories!"</p>
                <div class="user-info">
                    <img src="https://randomuser.me/api/portraits/men/9.jpg" alt="User">
                    <div>
                        <h4 style="margin:0;">Rahul Das</h4>
                        <small style="color: var(--primary-color);">Event Host</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Hero Carousel Logic
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-slide');

        function nextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }
        setInterval(nextSlide, 5000);

        // Scroll Observer for Mission/Vision
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.2
        });

        document.querySelectorAll('.parallax-section').forEach(section => {
            observer.observe(section);
        });
    </script>
</body>

</html>