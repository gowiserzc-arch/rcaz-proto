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

/* Archbishop Profile Section */
.archbishop-profile {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 50px;
    margin: 50px 0;
    align-items: start;
}

.archbishop-image-card {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 24px;
    padding: 30px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.4);
    position: sticky;
    top: 100px;
}

.archbishop-photo {
    width: 100%;
    max-width: 300px;
    height: auto;
    margin: 0 auto 20px;
    border-radius: 20px;
    border: 3px solid #D4A017;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.archbishop-title {
    font-family: 'Cinzel', serif;
    font-size: 1rem;
    color: #D4A017;
    margin: 15px 0 5px;
}

.archbishop-name {
    font-family: 'Cinzel', serif;
    font-size: 1.3rem;
    color: #0F5A34;
    margin-bottom: 10px;
}

.archbishop-motto {
    font-style: italic;
    color: #4A5B5B;
    font-size: 0.85rem;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid rgba(15,90,52,0.1);
}

.archbishop-info-card {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 24px;
    padding: 30px;
    border: 1px solid rgba(255,255,255,0.4);
}

.section-subtitle-card {
    font-family: 'Cinzel', serif;
    font-size: 1.3rem;
    color: #0F5A34;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 10px;
    border-bottom: 2px solid rgba(212,160,23,0.3);
}

.section-subtitle-card i {
    color: #D4A017;
}

.info-text {
    color: #4A5B5B;
    line-height: 1.8;
    margin-bottom: 20px;
}

.info-list {
    list-style: none;
    padding-left: 0;
}

.info-list li {
    padding: 10px 0 10px 28px;
    position: relative;
    color: #4A5B5B;
    border-bottom: 1px solid rgba(15,90,52,0.05);
}

.info-list li:last-child {
    border-bottom: none;
}

.info-list li::before {
    content: '\f054';
    font-family: 'Font Awesome 6 Free';
    font-weight: 600;
    position: absolute;
    left: 0;
    color: #D4A017;
    font-size: 0.7rem;
}

.info-list strong {
    color: #0F5A34;
}

/* Biographical Timeline */
.bio-section {
    margin: 50px 0;
}

.bio-timeline {
    position: relative;
    padding: 20px 0;
    max-width: 800px;
    margin: 0 auto;
}

.bio-timeline::before {
    content: '';
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    width: 3px;
    height: 100%;
    background: linear-gradient(to bottom, #D4A017, #0F5A34);
}

.bio-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 40px;
    position: relative;
}

.bio-item:nth-child(odd) {
    flex-direction: row;
}

.bio-item:nth-child(even) {
    flex-direction: row-reverse;
}

.bio-year {
    width: 45%;
    text-align: right;
    padding-right: 30px;
}

.bio-year h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.3rem;
    color: #D4A017;
    margin-bottom: 5px;
}

.bio-year p {
    font-size: 0.8rem;
    color: #4A5B5B;
}

.bio-content {
    width: 45%;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 16px;
    padding: 18px;
    border: 1px solid rgba(255,255,255,0.4);
    position: relative;
}

.bio-content::before {
    content: '';
    position: absolute;
    top: 18px;
    width: 14px;
    height: 14px;
    background: #D4A017;
    border-radius: 50%;
}

.bio-item:nth-child(odd) .bio-content::before {
    right: -27px;
}

.bio-item:nth-child(even) .bio-content::before {
    left: -27px;
}

.bio-content h4 {
    font-family: 'Cinzel', serif;
    font-size: 1rem;
    color: #0F5A34;
    margin-bottom: 8px;
}

.bio-content p {
    font-size: 0.8rem;
    color: #4A5B5B;
    line-height: 1.6;
}

/* Episcopal Coat of Arms */
.episcopal-section {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 24px;
    padding: 40px;
    margin: 50px 0;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.4);
}

.episcopal-title {
    font-family: 'Cinzel', serif;
    font-size: 1.5rem;
    color: #0F5A34;
    margin-bottom: 20px;
}

.episcopal-coa {
    max-width: 250px;
    margin: 0 auto 25px;
}

.episcopal-coa img {
    width: 100%;
    height: auto;
    border-radius: 16px;
}

.episcopal-desc {
    max-width: 700px;
    margin: 0 auto;
    color: #4A5B5B;
    line-height: 1.7;
    font-size: 0.9rem;
}

/* Pastoral Letters Section */
.letters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 25px;
    margin-top: 30px;
}

.letter-card {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 20px;
    padding: 25px;
    transition: all 0.3s ease;
    border: 1px solid rgba(255,255,255,0.4);
}

.letter-card:hover {
    transform: translateY(-5px);
    border-color: #D4A017;
}

.letter-icon {
    font-size: 2rem;
    color: #D4A017;
    margin-bottom: 15px;
}

.letter-card h3 {
    font-family: 'Cinzel', serif;
    font-size: 1rem;
    color: #0F5A34;
    margin-bottom: 8px;
}

.letter-card p {
    font-size: 0.8rem;
    color: #4A5B5B;
    line-height: 1.5;
    margin-bottom: 15px;
}

.letter-date {
    font-size: 0.7rem;
    color: #D4A017;
    display: block;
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
    .archbishop-profile {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .archbishop-image-card {
        position: relative;
        top: 0;
        max-width: 400px;
        margin: 0 auto;
    }
    
    .bio-timeline::before {
        left: 30px;
    }
    
    .bio-item,
    .bio-item:nth-child(odd),
    .bio-item:nth-child(even) {
        flex-direction: column;
        margin-left: 50px;
    }
    
    .bio-year {
        width: 100%;
        text-align: left;
        padding-right: 0;
        margin-bottom: 10px;
    }
    
    .bio-content {
        width: 100%;
    }
    
    .bio-content::before {
        left: -27px !important;
        right: auto !important;
    }
}

@media (max-width: 768px) {
    .page-header {
        min-height: 35vh;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .page-subtitle {
        font-size: 0.9rem;
    }
    
    .archbishop-name {
        font-size: 1.1rem;
    }
    
    .section-subtitle-card {
        font-size: 1.1rem;
    }
    
    .episcopal-title {
        font-size: 1.2rem;
    }
    
    .letters-grid {
        grid-template-columns: 1fr;
    }
    
    .container {
        padding: 0 16px;
    }
}

@media (max-width: 480px) {
    .page-header {
        min-height: 30vh;
    }
    
    .page-title {
        font-size: 1.5rem;
        letter-spacing: 1px;
    }
    
    .archbishop-image-card {
        padding: 20px;
    }
    
    .archbishop-photo {
        max-width: 220px;
    }
    
    .archbishop-info-card {
        padding: 20px;
    }
    
    .info-text {
        font-size: 0.85rem;
    }
    
    .info-list li {
        font-size: 0.8rem;
    }
    
    .bio-item {
        margin-left: 35px;
    }
    
    .bio-year h3 {
        font-size: 1rem;
    }
    
    .bio-content {
        padding: 12px;
    }
    
    .bio-content h4 {
        font-size: 0.9rem;
    }
    
    .episcopal-section {
        padding: 25px;
    }
    
    .back-to-top {
        bottom: 20px;
        right: 20px;
        width: 40px;
        height: 40px;
        font-size: 0.9rem;
    }
    
    .container {
        padding: 0 12px;
    }
}
</style>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="page-header-bg"></div>
    <div class="page-header-overlay"></div>
    <div class="page-header-content">
        <h1 class="page-title">The Archbishop</h1>
        <div class="gold-divider-small"></div>
        <p class="page-subtitle">Most Rev. Julius S. Tonel, D.D. — 5th Metropolitan Archbishop of Zamboanga</p>
    </div>
</section>

<div class="container">
    
    <!-- ARCHBISHOP PROFILE -->
    <div class="archbishop-profile">
        <div class="archbishop-image-card">
            <img src="assets/archbishop-tonel.jpg" alt="Archbishop Julius S. Tonel" class="archbishop-photo" onerror="this.src='https://placehold.co/400x500/0F5A34/D4A017?text=Archbishop+Julius+S.+Tonel';">
            <div class="archbishop-title">Metropolitan Archbishop</div>
            <div class="archbishop-name">Most Rev. Julius S. Tonel, D.D.</div>
            <div class="archbishop-motto">"Ut Omnes Unum Sint" — That They May Be One (John 17:21)</div>
        </div>
        
        <div class="archbishop-info-card">
            <h2 class="section-subtitle-card"><i class="fas fa-user- mitre"></i> Biography</h2>
            <p class="info-text">Most Rev. Julius S. Tonel, D.D. was born on March 15, 1965 in Iligan City, Philippines. He was ordained a priest on April 25, 1992 and served in various capacities within the Diocese of Ipil before being appointed as its bishop.</p>
            <p class="info-text">On October 9, 2024, he was installed as the 5th Metropolitan Archbishop of Zamboanga, succeeding Archbishop Romulo Valles who retired. His episcopal motto, "Ut Omnes Unum Sint" (That They May Be One), reflects his commitment to unity and reconciliation in a diverse archdiocese.</p>
            
            <h2 class="section-subtitle-card" style="margin-top: 30px;"><i class="fas fa-info-circle"></i> Personal Information</h2>
            <ul class="info-list">
                <li><strong>Birth Date:</strong> March 15, 1965</li>
                <li><strong>Birth Place:</strong> Iligan City, Philippines</li>
                <li><strong>Ordained Priest:</strong> April 25, 1992</li>
                <li><strong>Ordained Bishop:</strong> August 22, 2014</li>
                <li><strong>Installed Archbishop:</strong> October 9, 2024</li>
            </ul>
            
            <h2 class="section-subtitle-card" style="margin-top: 30px;"><i class="fas fa-graduation-cap"></i> Education</h2>
            <ul class="info-list">
                <li><strong>Philosophy:</strong> St. Mary's Seminary, Iligan City</li>
                <li><strong>Theology:</strong> St. John Vianney Theological Seminary, Cagayan de Oro</li>
                <li><strong>Licentiate in Sacred Theology:</strong> Loyola School of Theology, Ateneo de Manila University</li>
            </ul>
        </div>
    </div>
    
    <!-- EPISCOPAL MINISTRY TIMELINE -->
    <div class="bio-section">
        <h2 class="section-title">Episcopal Ministry Timeline</h2>
        <div class="gold-divider"></div>
        
        <div class="bio-timeline">
            <div class="bio-item">
                <div class="bio-year">
                    <h3>2014</h3>
                    <p>August 22</p>
                </div>
                <div class="bio-content">
                    <h4>Ordained as Bishop of Ipil</h4>
                    <p>Pope Francis appointed him as the second Bishop of the Diocese of Ipil. He was ordained at the St. Joseph Cathedral in Ipil, Zamboanga Sibugay.</p>
                </div>
            </div>
            
            <div class="bio-item">
                <div class="bio-year">
                    <h3>2024</h3>
                    <p>October 9</p>
                </div>
                <div class="bio-content">
                    <h4>Installed as Archbishop of Zamboanga</h4>
                    <p>Pope Francis appointed him as the 5th Metropolitan Archbishop of Zamboanga. The installation took place at the Metropolitan Cathedral of the Immaculate Conception.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- EPISCOPAL COAT OF ARMS -->
    <div class="episcopal-section">
        <h2 class="episcopal-title">Episcopal Coat of Arms</h2>
        <div class="episcopal-coa">
            <img src="assets/archbishop-coa.png" alt="Archbishop's Coat of Arms" onerror="this.src='https://placehold.co/300x350/0F5A34/D4A017?text=Archbishop+Coat+of+Arms';">
        </div>
        <p class="episcopal-desc">The Archbishop's personal coat of arms combines the symbols of the Archdiocese of Zamboanga with personal emblems representing his episcopal ministry and devotion to the Blessed Sacrament and the Virgin Mary. The shield features a Eucharistic host, a Marian symbol, and a book representing his commitment to teaching and formation. The green galero with six tassels signifies his archiepiscopal rank.</p>
    </div>
    
    <!-- PASTORAL LETTERS & HOMILIES -->
    <div class="content-section">
        <h2 class="section-title">Pastoral Letters & Homilies</h2>
        <div class="gold-divider"></div>
        
        <div class="letters-grid">
            <div class="letter-card">
                <div class="letter-icon"><i class="fas fa-envelope-open-text"></i></div>
                <h3>First Pastoral Letter as Archbishop</h3>
                <p>A call for unity, peace, and renewed evangelization in the Archdiocese of Zamboanga.</p>
                <span class="letter-date">October 15, 2024</span>
            </div>
            <div class="letter-card">
                <div class="letter-icon"><i class="fas fa-church"></i></div>
                <h3>Homily for the Installation Mass</h3>
                <p>"That They May Be One" — Reflections on unity and service as the new Shepherd of Zamboanga.</p>
                <span class="letter-date">October 9, 2024</span>
            </div>
            <div class="letter-card">
                <div class="letter-icon"><i class="fas fa-hand-peace"></i></div>
                <h3>Message for the Fiesta Pilar 2024</h3>
                <p>Invitation to deepen devotion to Our Lady of the Pillar and work for peace in the community.</p>
                <span class="letter-date">October 12, 2024</span>
            </div>
        </div>
    </div>
    
    <!-- PREVIOUS ARCHBISHOPS -->
    <div class="content-section">
        <h2 class="section-title">Previous Archbishops of Zamboanga</h2>
        <div class="gold-divider"></div>
        
        <div class="letters-grid">
            <div class="letter-card">
                <div class="letter-icon"><i class="fas fa-cross"></i></div>
                <h3>Most Rev. Luis del Rosario, S.J., D.D.</h3>
                <p>First Metropolitan Archbishop (1958-1974). Known for his leadership during the elevation of the diocese to an archdiocese.</p>
                <span class="letter-date">1958 - 1974</span>
            </div>
            <div class="letter-card">
                <div class="letter-icon"><i class="fas fa-cross"></i></div>
                <h3>Most Rev. Francisco Raval Cruces, D.D.</h3>
                <p>Second Metropolitan Archbishop (1974-1984). Focused on social action and formation of clergy.</p>
                <span class="letter-date">1974 - 1984</span>
            </div>
            <div class="letter-card">
                <div class="letter-icon"><i class="fas fa-cross"></i></div>
                <h3>Most Rev. Jesus B. Tuquib, D.D.</h3>
                <p>Third Metropolitan Archbishop (1984-2014). Served for nearly 30 years, overseeing significant growth.</p>
                <span class="letter-date">1984 - 2014</span>
            </div>
            <div class="letter-card">
                <div class="letter-icon"><i class="fas fa-cross"></i></div>
                <h3>Most Rev. Romulo G. Valles, D.D.</h3>
                <p>Fourth Metropolitan Archbishop (2014-2024). Later appointed Archbishop of Davao.</p>
                <span class="letter-date">2014 - 2024</span>
            </div>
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
</script>

<?php include 'includes/footer.php'; ?>