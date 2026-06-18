<?php
include 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - EventMaster</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .contact-hero {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
            padding: 80px 10%;
            text-align: center;
        }

        .side-by-side-wrapper {
            max-width: 1200px;
            margin: -60px auto 100px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        .contact-form-panel {
            background: white;
            padding: 50px;
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.1);
            animation: jog-in 1.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .map-panel {
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(58, 58, 58, 0.1);
            background: white;
            height: 100%;
        }

        .map-frame {
            width: 100%;
            height: 100%;
            border: none;
            /* filter: grayscale(5%) invert(92%) contrast(83%); */
        }

        @keyframes jog-in {
            0% { transform: translateY(50px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        .floating-field {
            position: relative;
            margin-bottom: 25px;
        }

        .field-input {
            width: 100%;
            padding: 12px 0;
            border: none;
            border-bottom: 2px solid #e2e8f0;
            outline: none;
            font-size: 1rem;
            transition: 0.3s;
            background: transparent;
        }

        .field-label {
            position: absolute;
            top: 12px;
            left: 0;
            color: #94a3b8;
            pointer-events: none;
            transition: 0.3s;
        }

        .field-input:focus ~ .field-label,
        .field-input:not(:placeholder-shown) ~ .field-label {
            top: -15px;
            font-size: 0.85rem;
            color: #6366f1;
            font-weight: 600;
        }

        .field-input:focus {
            border-bottom-color: #6366f1;
        }

        .contact-info-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto 50px;
            padding: 0 20px;
        }

        .info-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.3s;
        }

        .info-card:hover { transform: translateY(-5px); }
        .info-card i { font-size: 1.5rem; color: #6366f1; }

        @media (max-width: 900px) {
            .side-by-side-wrapper, .contact-info-cards { grid-template-columns: 1fr; }
            .map-panel { height: 400px; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Contact Hero -->
    <section class="contact-hero">
        <h1 style="font-size: 3.5rem; margin-bottom: 15px; font-weight: 700;">Get In Touch</h1>
        <p style="font-size: 1.2rem; opacity: 0.9;">Have a question or a project? We are here to help you.</p>
    </section>

    <!-- Side-by-Side Content -->
    <div class="side-by-side-wrapper">
        <!-- Form Side -->
        <div class="contact-form-panel">
            <h2 style="font-size: 1.8rem; color: #1e293b; margin-bottom: 10px;">Send a Message</h2>
            <p style="color: #64748b; margin-bottom: 35px;">Fill out the form and our team will reach out within 24h.</p>

            <form action="" method="POST">
                <div class="floating-field">
                    <input type="text" name="name" class="field-input" placeholder=" " required>
                    <label class="field-label">Full Name</label>
                </div>
                <div class="floating-field">
                    <input type="email" name="email" class="field-input" placeholder=" " required>
                    <label class="field-label">Email Address</label>
                </div>
                <div class="floating-field">
                    <input type="text" name="subject" class="field-input" placeholder=" " required>
                    <label class="field-label">Subject</label>
                </div>
                <div class="floating-field">
                    <textarea name="message" class="field-input" rows="4" placeholder=" " required></textarea>
                    <label class="field-label">How can we help you?</label>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; padding: 18px; border-radius: 12px; font-weight: 700; background: #6366f1;">
                    Submit Message <i class="fas fa-paper-plane" style="margin-left: 10px;"></i>
                </button>
            </form>
        </div>

        <!-- Map Side -->
        <div class="map-panel">
            <iframe class="map-frame" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3684.3418579069153!2d88.35174037530062!3d22.547631979509426!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a02771143a3528b%3A0x6a165187e597621c!2sPark%20St%2C%20Kolkata%2C%20West%20Bengal!5e0!3m2!1sen!2sin!4v1698774212932!5m2!1sen!2sin" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="contact-info-cards">
        <div class="info-card">
            <i class="fas fa-phone-alt"></i>
            <div>
                <small style="color: #64748b;">Phone</small>
                <p style="margin:0; font-weight: 600;">+91 98765 43210</p>
            </div>
        </div>
        <div class="info-card">
            <i class="fas fa-envelope"></i>
            <div>
                <small style="color: #64748b;">Email Us</small>
                <p style="margin:0; font-weight: 600;">hello@eventmaster.com</p>
            </div>
        </div>
        <div class="info-card">
            <i class="fas fa-map-marker-alt"></i>
            <div>
                <small style="color: #64748b;">Office Address</small>
                <p style="margin:0; font-weight: 600;">Ground Floor, 25B, Free School St, Taltala, Kolkata, West Bengal 700016</p>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
