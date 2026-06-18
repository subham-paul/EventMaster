<?php
include 'config/db.php';
$sql = "SELECT * FROM events";
$result = $conn->query($sql);

// Get unique categories for buttons
$cat_sql = "SELECT DISTINCT category FROM events";
$cat_res = $conn->query($cat_sql);
$categories = [];
while($c = $cat_res->fetch_assoc()) { $categories[] = $c['category']; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Services - EventMaster</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .filter-container { display: flex; justify-content: center; gap: 15px; margin-bottom: 50px; flex-wrap: wrap; }
        .filter-btn { padding: 10px 25px; border: 2px solid #e2e8f0; background: white; border-radius: 30px; font-weight: 600; color: #64748b; cursor: pointer; transition: 0.3s; }
        .filter-btn.active, .filter-btn:hover { background: #6366f1; border-color: #6366f1; color: white; transform: translateY(-3px); box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); }

        /* Fixed Grid Layout: Prevents stretching when only 1 or 2 items exist */
        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            justify-content: start;
        }

        .event-card { transition: 0.4s ease; max-width: 400px; } /* Ensures consistent sizing */
        .event-card.hidden { display: none; transform: scale(0.9); opacity: 0; }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="section">
        <div class="section-title">
            <h2>Our Specialized Services</h2>
            <p>Explore our wide range of professional event services.</p>
        </div>

        <!-- Filter Buttons -->
        <div class="filter-container">
            <button class="filter-btn active" onclick="filterEvents('all', this)">All Services</button>
            <?php foreach($categories as $category): ?>
                <button class="filter-btn" onclick="filterEvents('<?php echo strtolower($category); ?>', this)"><?php echo $category; ?></button>
            <?php endforeach; ?>
        </div>

        <div class="event-grid" id="event-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="event-card" data-category="<?php echo strtolower($row['category']); ?>">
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
                            <span style="font-size: 0.8rem; background: var(--secondary-color); color: white; padding: 2px 8px; border-radius: 10px;"><?php echo $row['category']; ?></span>
                            <h3 style="margin: 10px 0;"><?php echo $row['title']; ?></h3>
                            <p style="font-size: 0.9rem; color: #666; height: 60px; overflow: hidden;"><?php echo substr($row['description'], 0, 100); ?>...</p>

                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; border-top: 1px solid #eee; padding-top: 15px;">
                                <span style="font-weight: 700; color: var(--primary-color); font-size: 1.2rem;">₹<?php echo number_format($row['price'], 2); ?></span>
                                <a href="book.php?id=<?php echo $row['id']; ?>" class="btn-primary" style="padding: 8px 15px; font-size: 0.9rem;">View & Book</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1/-1;">No services found.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        function filterEvents(category, btn) {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const cards = document.querySelectorAll('.event-card');
            cards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.classList.remove('hidden');
                    card.style.display = 'block';
                } else {
                    card.classList.add('hidden');
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
