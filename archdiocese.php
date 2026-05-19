<?php include 'includes/header.php'; ?>

<style>
/* Page Header */
.page-header {
    position: relative;
    min-height: 40vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #FFFFFF;
    overflow: hidden;
}

.page-header-bg {
    position: absolute;
    inset: 0;
    background-image: url('assets/slides/back1.png');
    background-size: cover;
    background-position: center 30%;
    background-repeat: no-repeat;
    filter: brightness(0.95) contrast(1.15);
    z-index: 0;
}

.page-header-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(15,90,52,0.7) 0%, rgba(0,0,0,0.5) 100%);
    z-index: 1;
}

.page-header-content {
    position: relative;
    z-index: 10;
    max-width: 800px;
    margin: 0 auto;
    padding: 0 24px;
}

.page-title {
    font-family: 'Cinzel', serif;
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 15px;
    letter-spacing: 2px;
    color: #FFFFFF;
    text-shadow: 0 2px 15px rgba(0,0,0,0.4);
}

.gold-divider-small {
    width: 60px;
    height: 3px;
    background: #D4A017;
    margin: 16px auto;
    border-radius: 4px;
}

.page-subtitle {
    font-size: 1.1rem;
    opacity: 0.95;
    color: #E8F0E6;
    text-shadow: 0 1px 5px rgba(0,0,0,0.3);
}

/* Content Sections */
.content-section {
    padding: 60px 0;
    border-bottom: 1px solid rgba(15,90,52,0.1);
}

.content-section:last-child {
    border-bottom: none;
}

.section-title {
    font-family: 'Cinzel', serif;
    font-size: 2rem;
    color: #0F5A34;
    text-align: center;
    margin-bottom: 15px;
}

.gold-divider {
    width: 70px;
    height: 3px;
    background: #D4A017;
    margin: 0 auto 40px;
    border-radius: 4px;
}

.intro-text {
    text-align: center;
    font-size: 1.1rem;
    line-height: 1.8;
    color: #4A5B5B;
    max-width: 900px;
    margin: 0 auto;
}

/* Stats Row */
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
    margin: 40px 0;
}

.stat-box {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 20px;
    padding: 30px 20px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.4);
    transition: all 0.3s ease;
}

.stat-box:hover {
    transform: translateY(-5px);
    border-color: #D4A017;
}

.stat-number {
    font-family: 'Cinzel', serif;
    font-size: 2.5rem;
    font-weight: 800;
    color: #D4A017;
    display: block;
}

.stat-label {
    font-size: 0.85rem;
    color: #4A5B5B;
    margin-top: 8px;
}

/* Two Column Layout */
.two-column {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin: 40px 0;
}

.info-card {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 24px;
    padding: 30px;
    border: 1px solid rgba(255,255,255,0.4);
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateY(-5px);
    border-color: #D4A017;
}

.info-card h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.3rem;
    color: #0F5A34;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-card h3 i {
    color: #D4A017;
}

.info-card p {
    color: #4A5B5B;
    line-height: 1.7;
    margin-bottom: 15px;
}

.info-card ul {
    list-style: none;
    padding-left: 0;
}

.info-card ul li {
    padding: 8px 0 8px 24px;
    position: relative;
    color: #4A5B5B;
}

.info-card ul li::before {
    content: '\f054';
    font-family: 'Font Awesome 6 Free';
    font-weight: 600;
    position: absolute;
    left: 0;
    color: #D4A017;
    font-size: 0.7rem;
}

/* Timeline */
.timeline {
    position: relative;
    padding: 20px 0;
    max-width: 800px;
    margin: 0 auto;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    width: 3px;
    height: 100%;
    background: linear-gradient(to bottom, #D4A017, #0F5A34);
}

.timeline-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 40px;
    position: relative;
}

.timeline-item:nth-child(odd) {
    flex-direction: row;
}

.timeline-item:nth-child(even) {
    flex-direction: row-reverse;
}

.timeline-year {
    width: 45%;
    text-align: right;
    padding-right: 30px;
}

.timeline-year h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.5rem;
    color: #D4A017;
    margin-bottom: 5px;
}

.timeline-year p {
    font-size: 0.85rem;
    color: #4A5B5B;
}

.timeline-content {
    width: 45%;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 16px;
    padding: 20px;
    border: 1px solid rgba(255,255,255,0.4);
    position: relative;
}

.timeline-content::before {
    content: '';
    position: absolute;
    top: 20px;
    width: 16px;
    height: 16px;
    background: #D4A017;
    border-radius: 50%;
}

.timeline-item:nth-child(odd) .timeline-content::before {
    left: -28px;
}

.timeline-item:nth-child(even) .timeline-content::before {
    right: -28px;
}

.timeline-content h4 {
    font-family: 'Cinzel', serif;
    font-size: 1rem;
    color: #0F5A34;
    margin-bottom: 10px;
}

.timeline-content p {
    font-size: 0.85rem;
    color: #4A5B5B;
    line-height: 1.6;
}

/* Back to Top Button */
.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: #D4A017;
    color: #0F5A34;
    border: none;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 100;
    font-size: 1.1rem;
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
    .stats-row {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .two-column {
        grid-template-columns: 1fr;
    }
    
    .timeline::before {
        left: 30px;
    }
    
    .timeline-item,
    .timeline-item:nth-child(odd),
    .timeline-item:nth-child(even) {
        flex-direction: column;
        margin-left: 50px;
    }
    
    .timeline-year {
        width: 100%;
        text-align: left;
        padding-right: 0;
        margin-bottom: 10px;
    }
    
    .timeline-content {
        width: 100%;
    }
    
    .timeline-content::before {
        left: -40px !important;
        right: auto !important;
    }
}

@media (max-width: 768px) {
    .page-title {
        font-size: 2rem;
    }
    
    .stats-row {
        grid-template-columns: 1fr;
    }
    
    .section-title {
        font-size: 1.5rem;
    }
    
    .intro-text {
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .info-card {
        padding: 20px;
    }
}
</style>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="page-header-bg"></div>
    <div class="page-header-overlay"></div>
    <div class="page-header-content">
        <h1 class="page-title">The Archdiocese</h1>
        <div class="gold-divider-small"></div>
        <p class="page-subtitle">Metropolitan See of Zamboanga — History, Heritage, and Mission</p>
    </div>
</section>

<div class="container">
    
    <!-- INTRODUCTION -->
    <div class="content-section">
        <div class="intro-text">
            The Archdiocese of Zamboanga is a metropolitan see of the Roman Catholic Church in Western Mindanao, Philippines. 
            Erected as a diocese on April 10, 1910, and elevated to an archdiocese on February 12, 1958, it stands as a beacon of faith, 
            serving the spiritual needs of the faithful across the Zamboanga Peninsula and beyond.
        </div>
    </div>
    
    <!-- STATISTICS -->
    <div class="stats-row">
        <div class="stat-box">
            <span class="stat-number">1910</span>
            <span class="stat-label">Year Established</span>
        </div>
        <div class="stat-box">
            <span class="stat-number">45+</span>
            <span class="stat-label">Parishes & Missions</span>
        </div>
        <div class="stat-box">
            <span class="stat-number">85</span>
            <span class="stat-label">Active Priests</span>
        </div>
        <div class="stat-box">
            <span class="stat-number">1.2M</span>
            <span class="stat-label">Catholic Faithful</span>
        </div>
    </div>
    
    <!-- MISSION & TERRITORY -->
    <div class="two-column">
        <div class="info-card">
            <h3><i class="fas fa-church"></i> Our Mission</h3>
            <p>As a metropolitan see, the Archdiocese of Zamboanga is called to be a living testimony of God's love, serving as a beacon of hope and unity in a diverse and multi-cultural society.</p>
            <ul>
                <li>Proclaiming the Gospel with courage and creativity</li>
                <li>Celebrating the Sacraments with reverence and devotion</li>
                <li>Serving the poor and marginalized through social action</li>
                <li>Forming lay leaders for active participation</li>
                <li>Promoting interreligious dialogue and peacebuilding</li>
            </ul>
        </div>
        <div class="info-card">
            <h3><i class="fas fa-globe"></i> Territory & Suffragans</h3>
            <p>The Archdiocese encompasses Zamboanga City, Isabela City, and parts of Zamboanga del Sur, Zamboanga Sibugay, and Basilan. As a metropolitan see, it oversees:</p>
            <ul>
                <li><strong>Diocese of Ipil</strong> — Established 2010</li>
                <li><strong>Prelature of Isabela</strong> — Established 1963</li>
                <li><strong>Prelature of Marawi</strong> — Established 1976</li>
                <li><strong>Diocese of Pagadian</strong> — Established 1971</li>
            </ul>
        </div>
    </div>
    
    <!-- HISTORY TIMELINE -->
    <div class="content-section">
        <h2 class="section-title">Historical Timeline</h2>
        <div class="gold-divider"></div>
        
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>1910</h3>
                    <p>April 10</p>
                </div>
                <div class="timeline-content">
                    <h4>Erection of the Diocese of Zamboanga</h4>
                    <p>The Diocese of Zamboanga was established by Pope Pius X, separating from the Archdiocese of Cebu.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>1958</h3>
                    <p>February 12</p>
                </div>
                <div class="timeline-content">
                    <h4>Elevation to Metropolitan Archdiocese</h4>
                    <p>Pope Pius XII elevated the Diocese of Zamboanga to a Metropolitan Archdiocese.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>1971</h3>
                    <p>September 10</p>
                </div>
                <div class="timeline-content">
                    <h4>Fort Pilar Declared National Shrine</h4>
                    <p>Our Lady of the Pillar Shrine at Fort Pilar was declared a National Shrine.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>2024</h3>
                    <p>October 9</p>
                </div>
                <div class="timeline-content">
                    <h4>Installation of Archbishop Tonel</h4>
                    <p>Most Rev. Julius S. Tonel, D.D. was installed as the 5th Metropolitan Archbishop of Zamboanga.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- PATRON SAINTS & CATHEDRAL -->
    <div class="two-column" style="margin-bottom: 60px;">
        <div class="info-card">
            <h3><i class="fas fa-person-prayer"></i> Patron Saints</h3>
            <p>The Archdiocese of Zamboanga is under the patronage of:</p>
            <ul>
                <li><strong>Our Lady of the Pillar</strong> — Principal Patroness (Feast: October 12)</li>
                <li><strong>St. Joseph</strong> — Secondary Patron</li>
                <li><strong>St. Pius X</strong> — Titular of the Metropolitan Cathedral</li>
            </ul>
        </div>
        <div class="info-card">
            <h3><i class="fas fa-map-pin"></i> Metropolitan Cathedral</h3>
            <p>The Metropolitan Cathedral of the Immaculate Conception, located in Zamboanga City, serves as the seat of the Archbishop. It stands as a historic landmark and the spiritual heart of the archdiocese, welcoming thousands of faithful for worship and pilgrimage.</p>
        </div>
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
    
    // Ensure mobile menu works with any dynamically added content
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile menu toggle is already in header.php, but ensure it works
        const hamburger = document.getElementById('hamburgerBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const overlay = document.getElementById('overlay');
        
        if (hamburger && mobileMenu && overlay) {
            // Remove any existing listeners to avoid duplicates
            const newHamburger = hamburger.cloneNode(true);
            hamburger.parentNode.replaceChild(newHamburger, hamburger);
            
            newHamburger.addEventListener('click', function() {
                this.classList.toggle('active');
                mobileMenu.classList.toggle('active');
                overlay.classList.toggle('active');
                document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
            });
            
            overlay.addEventListener('click', function() {
                newHamburger.classList.remove('active');
                mobileMenu.classList.remove('active');
                this.classList.remove('active');
                document.body.style.overflow = '';
            });
        }
    });
</script>

<?php include 'includes/footer.php'; ?>