<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/helpers.php';

$settings = [
    'main_image' => '',
    'main_quote' => 'Youth is the strength of our nation.',
    'about_text' => 'Irfan Shah works on youth empowerment, civic participation, and citizen-focused governance.',
    'phone' => '+92 300 0000000',
    'fax' => '+92 91 0000000',
    'office_address' => 'Office of Youth Affairs, Peshawar, Khyber Pakhtunkhwa, Pakistan',
    'map_embed_url' => 'https://www.google.com/maps?q=Pakistan&output=embed',
];

$sectionByForm = [
    'appointment' => 'appointments',
    'complaint' => 'complaints',
    'review' => 'reviews',
];

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($requestMethod === 'POST') {
    $formType = $_POST['form_type'] ?? '';
    $anchor = $sectionByForm[$formType] ?? 'home';

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('public_notice', 'Security verification failed. Please submit again.', 'error');
        redirect('index.php#' . $anchor);
    }

    if ($formType === 'appointment') {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $appointmentDate = trim($_POST['appointment_date'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $errors = [];

        if ($name === '') {
            $errors[] = 'Name is required.';
        }
        if ($phone === '') {
            $errors[] = 'Phone is required.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required.';
        }
        if ($appointmentDate === '') {
            $errors[] = 'Appointment date is required.';
        }
        if ($message === '') {
            $errors[] = 'Message is required.';
        }
        if (strlen($message) > 1200) {
            $errors[] = 'Message must be 1200 characters or fewer.';
        }

        if ($errors === []) {
            $stmt = $pdo->prepare(
                'INSERT INTO appointments (name, phone, email, appointment_date, message) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$name, $phone, $email, $appointmentDate, $message]);
            set_flash('public_notice', 'Appointment request submitted successfully.', 'success');
        } else {
            set_flash('public_notice', implode(' ', $errors), 'error');
        }

        redirect('index.php#appointments');
    }

    if ($formType === 'complaint') {
        $name = trim($_POST['name'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $complaintText = trim($_POST['complaint'] ?? '');
        $errors = [];

        if ($name === '') {
            $errors[] = 'Name is required.';
        }
        if ($city === '') {
            $errors[] = 'City is required.';
        }
        if ($complaintText === '') {
            $errors[] = 'Complaint details are required.';
        }
        if (strlen($complaintText) > 2000) {
            $errors[] = 'Complaint must be 2000 characters or fewer.';
        }

        $imagePath = store_uploaded_image('complaint_image', 'uploads/complaints', $errors, false);

        if ($errors === []) {
            $stmt = $pdo->prepare(
                'INSERT INTO complaints (name, city, complaint, image) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$name, $city, $complaintText, $imagePath]);
            set_flash('public_notice', 'Complaint submitted successfully.', 'success');
        } else {
            set_flash('public_notice', implode(' ', $errors), 'error');
        }

        redirect('index.php#complaints');
    }

    if ($formType === 'review') {
        $name = trim($_POST['name'] ?? '');
        $rating = (int) ($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');
        $errors = [];

        if ($name === '') {
            $errors[] = 'Name is required.';
        }
        if ($rating < 1 || $rating > 5) {
            $errors[] = 'Rating must be between 1 and 5.';
        }
        if ($comment === '') {
            $errors[] = 'Comment is required.';
        }
        if (strlen($comment) > 1000) {
            $errors[] = 'Comment must be 1000 characters or fewer.';
        }

        if ($errors === []) {
            $stmt = $pdo->prepare(
                'INSERT INTO reviews (name, rating, comment) VALUES (?, ?, ?)'
            );
            $stmt->execute([$name, $rating, $comment]);
            set_flash('public_notice', 'Thank you! Your review was submitted.', 'success');
        } else {
            set_flash('public_notice', implode(' ', $errors), 'error');
        }

        redirect('index.php#reviews');
    }

    set_flash('public_notice', 'Invalid request submitted.', 'error');
    redirect('index.php#home');
}

$settingsStmt = $pdo->query('SELECT * FROM settings ORDER BY id ASC LIMIT 1');
$settingsRow = $settingsStmt->fetch();
if ($settingsRow) {
    $settings = array_merge($settings, $settingsRow);
}

$settings['phone'] = trim((string) ($settings['phone'] ?? '')) !== ''
    ? (string) $settings['phone']
    : '+92 300 0000000';
$settings['fax'] = trim((string) ($settings['fax'] ?? '')) !== ''
    ? (string) $settings['fax']
    : '+92 91 0000000';
$settings['office_address'] = trim((string) ($settings['office_address'] ?? '')) !== ''
    ? (string) $settings['office_address']
    : 'Office of Youth Affairs, Peshawar, Khyber Pakhtunkhwa, Pakistan';
$settings['map_embed_url'] = trim((string) ($settings['map_embed_url'] ?? '')) !== ''
    ? (string) $settings['map_embed_url']
    : 'https://www.google.com/maps?q=Pakistan&output=embed';

$galleryStmt = $pdo->query('SELECT id, image, title, description, location, event_date FROM gallery ORDER BY event_date DESC, id DESC');
$galleryItems = $galleryStmt->fetchAll();

$heroSlides = $pdo->query('SELECT image FROM hero_slides ORDER BY display_order ASC, id ASC')->fetchAll();
$heroSlideImages = [];
foreach ($heroSlides as $slide) {
    $imagePath = trim((string) ($slide['image'] ?? ''));
    if ($imagePath !== '') {
        $heroSlideImages[] = $imagePath;
    }
}

if ($heroSlideImages === []) {
    $fallbackImage = trim((string) ($settings['main_image'] ?? ''));
    if ($fallbackImage !== '') {
        $heroSlideImages[] = $fallbackImage;
    }

    foreach ($galleryItems as $item) {
        $imagePath = trim((string) ($item['image'] ?? ''));
        if ($imagePath === '' || in_array($imagePath, $heroSlideImages, true)) {
            continue;
        }
        $heroSlideImages[] = $imagePath;
        if (count($heroSlideImages) >= 3) {
            break;
        }
    }
}

$reviewsStmt = $pdo->query('SELECT id, name, rating, comment, created_at FROM reviews ORDER BY created_at DESC, id DESC LIMIT 9');
$reviews = $reviewsStmt->fetchAll();

$publicNotice = get_flash('public_notice');
$aboutImage = $heroSlideImages[0] ?? (!empty($galleryItems[0]['image']) ? (string) $galleryItems[0]['image'] : '');
$mapEmbedUrl = trim((string) ($settings['map_embed_url'] ?? ''));
if (!filter_var($mapEmbedUrl, FILTER_VALIDATE_URL)) {
    $mapEmbedUrl = 'https://www.google.com/maps?q=Pakistan&output=embed';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Irfan Shah - Public Service Portal</title>
    <meta name="description" content="Official portal for Irfan Shah with public highlights, appointments, complaints, reviews, and contact details.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="#home">
            <span class="brand-title">Irfan Shah</span>
            <span class="brand-subtitle">Youth Affairs</span>
        </a>
        <button type="button" class="nav-toggle" aria-label="Toggle menu" data-nav-toggle>Menu</button>
        <nav class="main-nav" data-nav-menu>
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#gallery">Gallery</a>
            <a href="#appointments">Appointments</a>
            <a href="#complaints">Complaints</a>
            <a href="#reviews">Reviews</a>
            <a href="#contact">Contact</a>
        </nav>
    </div>
</header>

<main>
    <section id="home" class="hero">
        <div class="hero-slider" data-hero-slider>
            <?php if ($heroSlideImages !== []): ?>
                <?php foreach ($heroSlideImages as $index => $slideImage): ?>
                    <div
                        class="hero-slide<?php echo $index === 0 ? ' is-active' : ''; ?>"
                        data-hero-slide
                        style="background-image: url('<?php echo e($slideImage); ?>');"
                    ></div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="hero-slide is-active" data-hero-slide></div>
            <?php endif; ?>
        </div>
        <div class="hero-overlay"></div>
        <div class="container hero-content reveal">
            <p class="hero-kicker">Public Service | Leadership | Youth Empowerment</p>
            <h1>Irfan Shah</h1>
            <h2>Focal Person - Youth Affairs</h2>
            <blockquote>"<?php echo e((string) $settings['main_quote']); ?>"</blockquote>
        </div>
        <?php if (count($heroSlideImages) > 1): ?>
            <div class="hero-dots" data-hero-dots>
                <?php foreach ($heroSlideImages as $index => $unused): ?>
                    <button
                        type="button"
                        class="hero-dot<?php echo $index === 0 ? ' is-active' : ''; ?>"
                        data-hero-dot
                        data-slide-index="<?php echo e((string) $index); ?>"
                        aria-label="Show slide <?php echo e((string) ($index + 1)); ?>"
                    ></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <?php if ($publicNotice): ?>
        <section class="notice-wrap">
            <div class="container">
                <div class="notice notice-<?php echo e($publicNotice['type']); ?>">
                    <?php echo e($publicNotice['message']); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section id="about" class="section">
        <div class="container about-grid">
            <div class="about-media reveal">
                <?php if ($aboutImage !== ''): ?>
                    <img src="<?php echo e($aboutImage); ?>" alt="Irfan Shah portrait">
                <?php else: ?>
                    <div class="media-placeholder">Public Leadership</div>
                <?php endif; ?>
            </div>
            <div class="about-content reveal">
                <p class="section-label">About</p>
                <h3>Dedicated to Youth and Public Service</h3>
                <div class="about-points">
                    <article>
                        <h4>Introduction</h4>
                        <p><?php echo e((string) $settings['about_text']); ?></p>
                    </article>
                    <article>
                        <h4>Mission</h4>
                        <p>To build a people-first platform where youth voices are heard and every public concern receives timely attention.</p>
                    </article>
                    <article>
                        <h4>Vision</h4>
                        <p>A modern and transparent civic ecosystem where leadership stays connected to citizens through direct communication.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="section section-alt">
        <div class="container">
            <div class="section-head reveal">
                <p class="section-label">Gallery</p>
                <h3>Events and Public Meetings</h3>
            </div>
            <div class="gallery-grid">
                <?php foreach ($galleryItems as $item): ?>
                    <article class="gallery-card reveal">
                        <div class="gallery-image">
                            <img src="<?php echo e((string) $item['image']); ?>" alt="<?php echo e((string) $item['title']); ?>">
                        </div>
                        <div class="gallery-content">
                            <h4><?php echo e((string) $item['title']); ?></h4>
                            <p><?php echo e((string) $item['description']); ?></p>
                            <div class="meta">
                                <span>Location: <?php echo e((string) $item['location']); ?></span>
                                <span>Date: <?php echo e(format_date((string) $item['event_date'])); ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>

                <?php if ($galleryItems === []): ?>
                    <div class="empty-state reveal">
                        Gallery images will appear here once added from the admin panel.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="appointments" class="section">
        <div class="container split-grid">
            <div class="section-head reveal">
                <p class="section-label">Appointments</p>
                <h3>Book an Official Appointment</h3>
                <p>Share your details and preferred date. The team will review and contact you.</p>
            </div>
            <form class="form-card reveal" method="post" action="index.php#appointments">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <input type="hidden" name="form_type" value="appointment">
                <label>
                    Full Name
                    <input type="text" name="name" required>
                </label>
                <label>
                    Phone
                    <input type="tel" name="phone" required>
                </label>
                <label>
                    Email
                    <input type="email" name="email" required>
                </label>
                <label>
                    Preferred Date
                    <input type="date" name="appointment_date" required>
                </label>
                <label>
                    Message
                    <textarea name="message" rows="4" required></textarea>
                </label>
                <button class="btn btn-primary" type="submit">Submit Appointment</button>
            </form>
        </div>
    </section>

    <section id="complaints" class="section section-alt">
        <div class="container split-grid">
            <div class="section-head reveal">
                <p class="section-label">Complaints</p>
                <h3>Report a Public Issue</h3>
                <p>Send local concerns with optional evidence image. Every complaint is logged in the system.</p>
            </div>
            <form class="form-card reveal" method="post" action="index.php#complaints" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <input type="hidden" name="form_type" value="complaint">
                <label>
                    Full Name
                    <input type="text" name="name" required>
                </label>
                <label>
                    City
                    <input type="text" name="city" required>
                </label>
                <label>
                    Complaint Details
                    <textarea name="complaint" rows="5" required></textarea>
                </label>
                <label>
                    Evidence Image (Optional)
                    <input type="file" name="complaint_image" accept="image/*">
                </label>
                <button class="btn btn-primary" type="submit">Submit Complaint</button>
            </form>
        </div>
    </section>

    <section id="reviews" class="section">
        <div class="container">
            <div class="section-head reveal">
                <p class="section-label">Reviews</p>
                <h3>Public Feedback</h3>
            </div>
            <form class="form-card review-form reveal" method="post" action="index.php#reviews">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <input type="hidden" name="form_type" value="review">
                <label>
                    Name
                    <input type="text" name="name" required>
                </label>
                <label>
                    Rating
                    <select name="rating" required>
                        <option value="5">5 - Excellent</option>
                        <option value="4">4 - Very Good</option>
                        <option value="3">3 - Good</option>
                        <option value="2">2 - Fair</option>
                        <option value="1">1 - Poor</option>
                    </select>
                </label>
                <label>
                    Comment
                    <textarea name="comment" rows="3" required></textarea>
                </label>
                <button class="btn btn-primary" type="submit">Submit Review</button>
            </form>

            <div class="reviews-grid">
                <?php foreach ($reviews as $review): ?>
                    <article class="review-card reveal">
                        <div class="review-head">
                            <h4><?php echo e((string) $review['name']); ?></h4>
                            <span class="stars"><?php echo e(render_stars((int) $review['rating'])); ?></span>
                        </div>
                        <p><?php echo e((string) $review['comment']); ?></p>
                        <small><?php echo e(format_date((string) $review['created_at'])); ?></small>
                    </article>
                <?php endforeach; ?>

                <?php if ($reviews === []): ?>
                    <div class="empty-state reveal">
                        No reviews yet. Be the first to share your feedback.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="contact" class="section section-alt">
        <div class="container contact-grid">
            <div class="section-head reveal">
                <p class="section-label">Contact Us</p>
                <h3>Official Office Contact Details</h3>
                <div class="contact-cards">
                    <article class="contact-card">
                        <h4>Phone</h4>
                        <p><?php echo e((string) ($settings['phone'] ?? 'N/A')); ?></p>
                    </article>
                    <article class="contact-card">
                        <h4>Fax</h4>
                        <p><?php echo e((string) ($settings['fax'] ?? 'N/A')); ?></p>
                    </article>
                    <article class="contact-card">
                        <h4>Office Address</h4>
                        <p><?php echo nl2br(e((string) ($settings['office_address'] ?? 'N/A'))); ?></p>
                    </article>
                </div>
            </div>
            <div class="map-wrap reveal">
                <iframe
                    src="<?php echo e($mapEmbedUrl); ?>"
                    width="100%"
                    height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Office location map"
                ></iframe>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-wrap">
        <p>&copy; <?php echo date('Y'); ?> Irfan Shah. All rights reserved.</p>
        <div class="footer-links">
            <a href="#home">Back to Top</a>
            <a class="admin-footer-link" href="admin/login.php">Admin Panel</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
