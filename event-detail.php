<?php include 'includes/header.php'; ?>

<?php
// Get event ID from URL parameter
$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Sample event data (in real implementation, this would come from a database)
$event_data = [
    1 => [
        'title' => 'Fiesta Pilar 2025',
        'category' => 'Feast Day',
        'date' => 'October 12, 2025',
        'end_date' => 'October 12, 2025',
        'time' => '5:00 AM - 8:00 PM',
        'location' => 'Fort Pilar Shrine, Zamboanga City',
        'organizer' => 'Archdiocesan Shrine Committee',
        'contact' => '(062) 991-2541',
        'email' => 'fiestapilar@archdiocesezamboanga.org',
        'image' => 'https://www.vigattintourism.com/assets/tourist_spots_photos/optimize/13496891865Y3Z6UPv.jpg',
        'description' => '<p>The Fiesta Pilar is the grandest religious celebration in Zamboanga City, honoring the patroness of the city and the archdiocese, Nuestra Señora del Pilar (Our Lady of the Pillar). This annual event draws thousands of devotees from across the Philippines and abroad.</p>
        <p>The feast day celebration features a nine-day novena leading to the main fiesta, with masses held throughout the day at the historic Fort Pilar Shrine. The highlight of the celebration is the grand procession in the evening, where the miraculous image of Our Lady of the Pillar is carried through the streets of Zamboanga City, accompanied by thousands of devotees holding candles and singing Marian hymns.</p>
        <p>Other activities include cultural presentations, a food fair showcasing local delicacies, a trade fair featuring local products, and various religious activities such as confessions, healing masses, and baptismal celebrations.</p>',
        'highlights' => [
            'Grand Procession with the Miraculous Image',
            'Solemn Pontifical Mass',
            'Cultural Presentations & Food Fair',
            'Nine-Day Novena Masses',
            'Traditional Fluvial Parade'
        ]
    ],
    2 => [
        'title' => 'Zamboanga Youth Summit 2025',
        'category' => 'Youth',
        'date' => 'November 25, 2025',
        'end_date' => 'November 27, 2025',
        'time' => '8:00 AM - 6:00 PM',
        'location' => 'Ateneo de Zamboanga University, Zamboanga City',
        'organizer' => 'Archdiocesan Youth Commission',
        'contact' => '(062) 991-2541 loc 108',
        'email' => 'youth@archdiocesezamboanga.org',
        'image' => 'https://www.vigattintourism.com/assets/tourist_spots_photos/optimize/13496891865Y3Z6UPv.jpg',
        'description' => '<p>The Zamboanga Youth Summit is a three-day gathering of young Catholic leaders from all parishes, schools, and organizations within the Archdiocese. This year\'s theme is "Youth: Called to be Pilgrims of Hope in the Digital Age."</p>
        <p>The summit aims to empower young people to become active evangelizers in their communities, equipped with the necessary skills and spiritual formation to face the challenges of modern society.</p>
        <p>Activities include inspirational talks from youth leaders and clergy, workshops on leadership and social media evangelization, praise and worship sessions, confession and adoration, fellowship night, and community outreach.</p>',
        'highlights' => [
            'Keynote Address by Archbishop Tonel',
            'Leadership & Social Media Workshops',
            'Youth Festival & Concert',
            'Praise and Worship Sessions',
            'Community Outreach Activity'
        ]
    ],
    3 => [
        'title' => 'Priestly Ordination 2025',
        'category' => 'Ordination',
        'date' => 'December 8, 2025',
        'end_date' => 'December 8, 2025',
        'time' => '9:00 AM',
        'location' => 'Metropolitan Cathedral of the Immaculate Conception, Zamboanga City',
        'organizer' => 'Archdiocesan Vocation Office',
        'contact' => '(062) 991-2541 loc 106',
        'email' => 'vocations@archdiocesezamboanga.org',
        'image' => 'https://www.vigattintourism.com/assets/tourist_spots_photos/optimize/13496891865Y3Z6UPv.jpg',
        'description' => '<p>By the grace of God and the authority of the Holy See, the Archdiocese of Zamboanga will ordain new priests to serve the people of God. The Solemn Mass of Ordination will be presided by the Most Rev. Julius S. Tonel, D.D., Metropolitan Archbishop of Zamboanga.</p>
        <p>The ordination will take place on the Solemnity of the Immaculate Conception, a fitting day as we entrust our new priests to the maternal care of the Blessed Virgin Mary.</p>
        <p>All clergy, religious, and lay faithful are invited to witness this joyous occasion and to pray for the newly ordained priests as they begin their ministry.</p>',
        'highlights' => [
            'Solemn Mass of Ordination',
            'Laying on of Hands',
            'Anointing with Sacred Chrism',
            'First Blessing of the New Priests',
            'Reception at Archbishop\'s Residence'
        ]
    ]
];

// Get current event data or fallback to first item
$event = isset($event_data[$event_id]) ? $event_data[$event_id] : $event_data[1];
?>

<style>
/* Unique Event Detail Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.event-hero {
    position: relative;
    min-height: 50vh;
    background: linear-gradient(135deg, #0F5A34 0%, #0A3D25 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
}

.event-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('https://www.transparenttextures.com/patterns/cubes.png');
    opacity: 0.05;
}

.event-hero-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    padding: 60px 20px;
}

.event-hero-category {
    display: inline-block;
    background: rgba(212,160,23,0.2);
    backdrop-filter: blur(10px);
    padding: 8px 24px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    color: #D4A017;
    margin-bottom: 20px;
    border: 1px solid rgba(212,160,23,0.4);
}

.event-hero h1 {
    font-family: 'Cinzel', serif;
    font-size: 3rem;
    color: white;
    margin-bottom: 20px;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.event-hero-date {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    padding: 10px 25px;
    border-radius: 50px;
    color: white;
    font-size: 0.9rem;
}

/* Breadcrumb */
.event-breadcrumb {
    background: white;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.event-breadcrumb .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.event-breadcrumb a {
    color: #0F5A34;
    text-decoration: none;
    transition: color 0.3s;
}

.event-breadcrumb a:hover {
    color: #D4A017;
}

.event-breadcrumb .separator {
    margin: 0 10px;
    color: #D4A017;
}

.event-breadcrumb .current {
    color: #6B7280;
}

/* Main Container */
.event-main {
    max-width: 1200px;
    margin: 0 auto;
    padding: 60px 20px;
}

/* Two Column Layout */
.event-two-column {
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
}

.event-content {
    flex: 2;
    min-width: 280px;
}

.event-sidebar {
    flex: 1;
    min-width: 280px;
    display: flex;
    flex-direction: column;
    gap: 25px;
}

/* Event Image */
.event-featured-image {
    width: 100%;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 30px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.event-featured-image img {
    width: 100%;
    height: auto;
    display: block;
}

/* Event Description */
.event-description {
    background: white;
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.event-description h2 {
    font-family: 'Cinzel', serif;
    font-size: 1.5rem;
    color: #0F5A34;
    margin-bottom: 15px;
}

.event-description p {
    color: #4B5563;
    line-height: 1.8;
    margin-bottom: 20px;
}

.event-description p:last-child {
    margin-bottom: 0;
}

/* Highlights Section */
.event-highlights {
    background: linear-gradient(135deg, #F8F9FA, #E8F1E7);
    border-radius: 20px;
    padding: 30px;
}

.event-highlights h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.2rem;
    color: #0F5A34;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.event-highlights ul {
    list-style: none;
    padding: 0;
}

.event-highlights li {
    padding: 12px 0 12px 30px;
    position: relative;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    color: #4B5563;
}

.event-highlights li:last-child {
    border-bottom: none;
}

.event-highlights li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #D4A017;
    font-weight: bold;
    font-size: 1rem;
}

/* Sidebar Cards */
.event-info-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    border-left: 4px solid #D4A017;
}

.event-info-card h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.1rem;
    color: #0F5A34;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.event-info-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 18px;
    padding-bottom: 18px;
    border-bottom: 1px solid #F0F0F0;
}

.event-info-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.event-info-icon {
    width: 40px;
    height: 40px;
    background: rgba(212,160,23,0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.event-info-icon i {
    color: #D4A017;
    font-size: 1rem;
}

.event-info-text {
    flex: 1;
}

.event-info-text strong {
    display: block;
    font-size: 0.7rem;
    color: #9CA3AF;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.event-info-text span {
    font-size: 0.85rem;
    color: #1F2937;
    font-weight: 500;
    line-height: 1.4;
}

.event-info-text a {
    color: #0F5A34;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
}

.event-info-text a:hover {
    color: #D4A017;
}

/* Map Card */
.event-map-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    text-align: center;
}

.event-map-card h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.1rem;
    color: #0F5A34;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.map-placeholder {
    background: #F3F4F6;
    border-radius: 12px;
    padding: 30px 20px;
    margin: 15px 0;
}

.map-placeholder i {
    font-size: 2.5rem;
    color: #D4A017;
    margin-bottom: 10px;
}

.map-placeholder p {
    color: #6B7280;
    font-size: 0.85rem;
}

.map-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #D4A017;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 600;
    transition: gap 0.3s;
}

.map-link:hover {
    gap: 12px;
}

/* Share Card */
.event-share-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.event-share-card h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.1rem;
    color: #0F5A34;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.share-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.share-btn {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    text-decoration: none;
}

.share-btn.facebook { background: #1877F2; color: white; }
.share-btn.twitter { background: #1DA1F2; color: white; }
.share-btn.email { background: #EA4335; color: white; }
.share-btn.whatsapp { background: #25D366; color: white; }

.share-btn:hover {
    transform: translateY(-5px);
    filter: brightness(1.05);
}

/* Register Card */
.register-card {
    background: linear-gradient(135deg, #0F5A34, #0A3D25);
    border-radius: 20px;
    padding: 30px 25px;
    text-align: center;
    color: white;
}

.register-card h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.2rem;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.register-card p {
    font-size: 0.85rem;
    opacity: 0.9;
    margin-bottom: 20px;
    line-height: 1.5;
}

.btn-register {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #D4A017;
    color: #0F5A34;
    padding: 12px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s;
}

.btn-register:hover {
    background: #B8860B;
    transform: scale(1.02);
    color: white;
}

/* Back Button */
.back-to-events {
    text-align: center;
    margin-top: 50px;
    padding-top: 30px;
    border-top: 1px solid #E5E7EB;
}

.btn-back-events {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #F3F4F6;
    color: #0F5A34;
    padding: 12px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-back-events:hover {
    background: #D4A017;
    color: white;
    transform: translateX(-5px);
}

/* Back to Top */
.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #D4A017;
    color: #0F5A34;
    border: none;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
    z-index: 1000;
    font-size: 1.2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
}

.back-to-top.visible {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    background: #B8860B;
    transform: translateY(-3px);
    color: white;
}

/* Responsive */
@media (max-width: 992px) {
    .event-hero h1 {
        font-size: 2.5rem;
    }
    
    .event-two-column {
        flex-direction: column;
        gap: 30px;
    }
    
    .event-sidebar {
        gap: 20px;
    }
}

@media (max-width: 768px) {
    .event-hero {
        min-height: 40vh;
    }
    
    .event-hero-content {
        padding: 40px 20px;
    }
    
    .event-hero h1 {
        font-size: 1.8rem;
    }
    
    .event-hero-date {
        font-size: 0.75rem;
        padding: 8px 18px;
    }
    
    .event-main {
        padding: 40px 20px;
    }
    
    .event-description {
        padding: 20px;
    }
    
    .event-description h2 {
        font-size: 1.3rem;
    }
    
    .event-description p {
        font-size: 0.9rem;
    }
    
    .event-highlights {
        padding: 20px;
    }
    
    .event-info-card {
        padding: 20px;
    }
    
    .register-card {
        padding: 25px 20px;
    }
    
    .back-to-top {
        bottom: 20px;
        right: 20px;
        width: 42px;
        height: 42px;
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .event-hero h1 {
        font-size: 1.4rem;
    }
    
    .event-hero-category {
        font-size: 0.7rem;
        padding: 5px 16px;
    }
    
    .event-breadcrumb {
        font-size: 0.7rem;
    }
    
    .event-breadcrumb .container {
        padding: 0 15px;
    }
    
    .event-main {
        padding: 30px 15px;
    }
    
    .event-description {
        padding: 15px;
    }
    
    .event-highlights {
        padding: 15px;
    }
    
    .event-highlights li {
        font-size: 0.8rem;
        padding: 10px 0 10px 25px;
    }
    
    .event-info-text span {
        font-size: 0.75rem;
    }
    
    .share-buttons {
        gap: 10px;
    }
    
    .share-btn {
        width: 38px;
        height: 38px;
    }
    
    .btn-register {
        padding: 10px 20px;
        font-size: 0.85rem;
    }
    
    .btn-back-events {
        padding: 10px 20px;
        font-size: 0.85rem;
    }
}
</style>

<!-- EVENT HERO SECTION -->
<section class="event-hero">
    <div class="event-hero-content">
        <div class="event-hero-category"><?php echo $event['category']; ?></div>
        <h1><?php echo $event['title']; ?></h1>
        <div class="event-hero-date">
            <i class="fas fa-calendar-alt"></i>
            <span><?php echo date('F j, Y', strtotime($event['date'])); ?></span>
        </div>
    </div>
</section>

<!-- BREADCRUMB -->
<div class="event-breadcrumb">
    <div class="container">
        <a href="index.php">Home</a>
        <span class="separator">/</span>
        <a href="index.php#events">Events</a>
        <span class="separator">/</span>
        <span class="current"><?php echo $event['title']; ?></span>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="event-main">
    <div class="event-two-column">
        <!-- LEFT COLUMN - MAIN CONTENT -->
        <div class="event-content">
            <!-- Featured Image -->
            <div class="event-featured-image">
                <img src="<?php echo $event['image']; ?>" alt="<?php echo $event['title']; ?>">
            </div>
            
            <!-- Description -->
            <div class="event-description">
                <h2>About This Event</h2>
                <?php echo $event['description']; ?>
            </div>
            
            <!-- Highlights -->
            <div class="event-highlights">
                <h3><i class="fas fa-star"></i> Event Highlights</h3>
                <ul>
                    <?php foreach ($event['highlights'] as $highlight): ?>
                    <li><?php echo $highlight; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        
        <!-- RIGHT COLUMN - SIDEBAR -->
        <div class="event-sidebar">
            <!-- Info Card -->
            <div class="event-info-card">
                <h3><i class="fas fa-info-circle"></i> Event Details</h3>
                
                <div class="event-info-item">
                    <div class="event-info-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="event-info-text">
                        <strong>Date</strong>
                        <span><?php echo $event['date']; ?></span>
                    </div>
                </div>
                
                <div class="event-info-item">
                    <div class="event-info-icon"><i class="fas fa-clock"></i></div>
                    <div class="event-info-text">
                        <strong>Time</strong>
                        <span><?php echo $event['time']; ?></span>
                    </div>
                </div>
                
                <div class="event-info-item">
                    <div class="event-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="event-info-text">
                        <strong>Location</strong>
                        <span><?php echo $event['location']; ?></span>
                    </div>
                </div>
                
                <div class="event-info-item">
                    <div class="event-info-icon"><i class="fas fa-users"></i></div>
                    <div class="event-info-text">
                        <strong>Organizer</strong>
                        <span><?php echo $event['organizer']; ?></span>
                    </div>
                </div>
                
                <div class="event-info-item">
                    <div class="event-info-icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="event-info-text">
                        <strong>Contact</strong>
                        <span><?php echo $event['contact']; ?></span>
                    </div>
                </div>
                
                <div class="event-info-item">
                    <div class="event-info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="event-info-text">
                        <strong>Email</strong>
                        <span><a href="mailto:<?php echo $event['email']; ?>"><?php echo $event['email']; ?></a></span>
                    </div>
                </div>
            </div>
            
            <!-- Map Card -->
            <div class="event-map-card">
                <h3><i class="fas fa-map-marked-alt"></i> Location Map</h3>
                <div class="map-placeholder">
                    <i class="fas fa-map-marker-alt"></i>
                    <p><?php echo $event['location']; ?></p>
                </div>
                <a href="#" class="map-link">View on Google Maps <i class="fas fa-arrow-right"></i></a>
            </div>
            
            <!-- Share Card -->
            <div class="event-share-card">
                <h3><i class="fas fa-share-alt"></i> Share This Event</h3>
                <div class="share-buttons">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="share-btn facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($event['title']); ?>" target="_blank" class="share-btn twitter"><i class="fab fa-twitter"></i></a>
                    <a href="https://wa.me/?text=<?php echo urlencode($event['title'] . ' - ' . 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="share-btn whatsapp"><i class="fab fa-whatsapp"></i></a>
                    <a href="mailto:?subject=<?php echo urlencode($event['title']); ?>&body=<?php echo urlencode('Check out this event: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" class="share-btn email"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
            
            <!-- Register Card -->
            <div class="register-card">
                <h3><i class="fas fa-ticket-alt"></i> Join Us!</h3>
                <p>Be part of this meaningful celebration. Register now to secure your spot.</p>
                <a href="#" class="btn-register">Register Now <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
    
    <!-- Back Button -->
    <div class="back-to-events">
        <a href="index.php#events" class="btn-back-events"><i class="fas fa-arrow-left"></i> Back to All Events</a>
    </div>
</div>

<!-- BACK TO TOP BUTTON -->
<button class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></button>

<script>
    // Back to Top functionality
    const backToTopBtn = document.getElementById('backToTop');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            backToTopBtn.classList.add('visible');
        } else {
            backToTopBtn.classList.remove('visible');
        }
    });
    
    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>

<?php include 'includes/footer.php'; ?>