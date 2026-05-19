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

/* Coat of Arms Grid */
.coatofarms-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 50px;
    align-items: start;
    margin-bottom: 60px;
}

.coatofarms-image {
    position: sticky;
    top: 100px;
}

.coatofarms-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(12px);
    border-radius: 24px;
    padding: 30px;
    text-align: center;
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
}

.coatofarms-img {
    width: 100%;
    max-width: 400px;
    height: auto;
    margin: 0 auto;
    border-radius: 16px;
    display: block;
}

.coatofarms-caption {
    margin-top: 20px;
    font-size: 0.8rem;
    color: #4A5B5B;
    font-style: italic;
}

.coatofarms-caption i {
    color: #D4A017;
    margin-right: 6px;
}

/* Description Section */
.coatofarms-description {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(8px);
    border-radius: 24px;
    padding: 30px;
    border: 1px solid rgba(255, 255, 255, 0.4);
}

.desc-title {
    font-family: 'Cinzel', serif;
    font-size: 1.5rem;
    color: #0F5A34;
    margin-bottom: 8px;
}

.gold-divider-small-left {
    width: 50px;
    height: 3px;
    background: #D4A017;
    margin: 12px 0 20px;
    border-radius: 4px;
}

.heraldic-section {
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(15, 90, 52, 0.12);
}

.heraldic-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.heraldic-section h3 {
    font-family: 'Cinzel', serif;
    font-size: 1rem;
    color: #0F5A34;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.heraldic-section h3 i {
    color: #D4A017;
    font-size: 0.9rem;
}

.heraldic-section p {
    color: #4A5B5B;
    line-height: 1.7;
    margin-bottom: 10px;
    font-size: 0.9rem;
}

.heraldic-section ul {
    list-style: none;
    padding-left: 0;
}

.heraldic-section ul li {
    padding: 6px 0 6px 22px;
    position: relative;
    color: #4A5B5B;
    font-size: 0.85rem;
}

.heraldic-section ul li::before {
    content: '\f054';
    font-family: 'Font Awesome 6 Free';
    font-weight: 600;
    position: absolute;
    left: 0;
    color: #D4A017;
    font-size: 0.65rem;
}

/* Symbolism Section */
.symbolism-section {
    margin-top: 60px;
}

.section-title {
    font-family: 'Cinzel', serif;
    font-size: 2rem;
    color: #0F5A34;
    text-align: center;
    margin-bottom: 10px;
}

.gold-divider {
    width: 70px;
    height: 3px;
    background: #D4A017;
    margin: 16px auto 40px;
    border-radius: 4px;
}

.symbolism-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 20px;
}

.symbol-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(8px);
    border-radius: 20px;
    padding: 25px 20px;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.4);
}

.symbol-card:hover {
    transform: translateY(-5px);
    border-color: #D4A017;
}

.symbol-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 15px;
    background: linear-gradient(135deg, rgba(15,90,52,0.1), rgba(212,160,23,0.1));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    color: #D4A017;
}

.symbol-card h4 {
    font-family: 'Cinzel', serif;
    font-size: 1rem;
    color: #0F5A34;
    margin-bottom: 8px;
}

.symbol-card p {
    font-size: 0.8rem;
    color: #4A5B5B;
    line-height: 1.6;
}

/* Archbishop's Coat of Arms */
.archbishop-coa {
    margin-top: 60px;
}

.archbishop-grid {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 40px;
    align-items: start;
}

.archbishop-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(8px);
    border-radius: 24px;
    padding: 25px;
    text-align: center;
    border: 1px solid rgba(255, 255, 255, 0.4);
}

.archbishop-coa-img {
    width: 100%;
    max-width: 280px;
    height: auto;
    margin: 0 auto 20px;
    border-radius: 16px;
}

.archbishop-info h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.1rem;
    color: #0F5A34;
    margin-bottom: 5px;
}

.archbishop-info p {
    font-size: 0.8rem;
    color: #4A5B5B;
}

.archbishop-motto {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid rgba(15, 90, 52, 0.12);
}

.archbishop-description {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(8px);
    border-radius: 24px;
    padding: 25px;
    border: 1px solid rgba(255, 255, 255, 0.4);
}

.archbishop-description h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.1rem;
    color: #0F5A34;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.archbishop-description h3 i {
    color: #D4A017;
}

.archbishop-description p {
    color: #4A5B5B;
    line-height: 1.7;
    margin-bottom: 15px;
    font-size: 0.85rem;
}

.archbishop-description ul {
    list-style: none;
    padding-left: 0;
}

.archbishop-description ul li {
    padding: 6px 0 6px 22px;
    position: relative;
    color: #4A5B5B;
    font-size: 0.8rem;
}

.archbishop-description ul li::before {
    content: '\f054';
    font-family: 'Font Awesome 6 Free';
    font-weight: 600;
    position: absolute;
    left: 0;
    color: #D4A017;
    font-size: 0.65rem;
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
    .coatofarms-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .coatofarms-image {
        position: relative;
        top: 0;
    }
    
    .archbishop-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .page-title {
        font-size: 2rem;
    }
}

@media (max-width: 768px) {
    .page-header {
        min-height: 35vh;
    }
    
    .page-title {
        font-size: 1.6rem;
    }
    
    .section-title {
        font-size: 1.5rem;
    }
    
    .desc-title {
        font-size: 1.2rem;
    }
    
    .symbolism-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .coatofarms-card, .coatofarms-description {
        padding: 20px;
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
        font-size: 1.3rem;
        letter-spacing: 1px;
    }
    
    .page-subtitle {
        font-size: 0.9rem;
    }
    
    .section-title {
        font-size: 1.2rem;
    }
    
    .coatofarms-card {
        padding: 15px;
    }
    
    .coatofarms-description {
        padding: 15px;
    }
    
    .heraldic-section h3 {
        font-size: 0.9rem;
    }
    
    .heraldic-section p {
        font-size: 0.8rem;
    }
    
    .heraldic-section ul li {
        font-size: 0.75rem;
    }
    
    .symbol-card {
        padding: 18px 15px;
    }
    
    .archbishop-card {
        padding: 18px;
    }
    
    .archbishop-description {
        padding: 18px;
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
        <h1 class="page-title">Coat of Arms</h1>
        <div class="gold-divider-small"></div>
        <p class="page-subtitle">The Heraldic Symbol of the Archdiocese of Zamboanga</p>
    </div>
</section>

<div class="container">
    
    <!-- COAT OF ARMS MAIN SECTION -->
    <div class="coatofarms-grid">
        <!-- Left Column - Image -->
        <div class="coatofarms-image">
            <div class="coatofarms-card">
                <img src="assets/coat-of-arms.png" alt="Archdiocese of Zamboanga Coat of Arms" class="coatofarms-img" onerror="this.src='https://placehold.co/600x700/0F5A34/D4A017?text=Archdiocese+of+Zamboanga+Coat+of+Arms';">
                <div class="coatofarms-caption">
                    <p><i class="fas fa-cross"></i> Official Coat of Arms of the Archdiocese of Zamboanga</p>
                </div>
            </div>
        </div>

        <!-- Right Column - Description -->
        <div class="coatofarms-description">
            <h2 class="desc-title">Heraldic Description</h2>
            <div class="gold-divider-small-left"></div>
            
            <div class="heraldic-section">
                <h3><i class="fas fa-shield-alt"></i> Shield</h3>
                <p>The shield is divided into three sections representing the three key aspects of the Archdiocese's identity:</p>
                <ul>
                    <li><strong>The Cross and Waves</strong> — The upper section features a golden cross above blue and white wavy lines, symbolizing Christ's dominion over the seas and the coastal nature of Zamboanga City known as the "City of Flowers."</li>
                    <li><strong>The Fortress</strong> — The middle section depicts the historic Fort Pilar, a symbol of the enduring Catholic faith that has protected and nurtured the faithful since the 17th century.</li>
                    <li><strong>The Three Stars</strong> — The lower section contains three golden stars representing Mindanao, where the Archdiocese is located, and the virtues of Faith, Hope, and Charity.</li>
                </ul>
            </div>

            <div class="heraldic-section">
                <h3><i class="fas fa-water"></i> Wavy Bars</h3>
                <p>The wavy bars at the bottom represent the Basilan Strait and the rich maritime heritage of the archdiocese, connecting the faithful across the islands of Western Mindanao.</p>
            </div>

            <div class="heraldic-section">
                <h3><i class="fas fa-crown"></i> External Ornaments</h3>
                <p>The shield is surmounted by a processional cross and a green ecclesiastical hat (<em>galero</em>) with six tassels on each side, signifying the archiepiscopal rank of the Ordinary.</p>
            </div>

            <div class="heraldic-section">
                <h3><i class="fas fa-scroll"></i> Motto</h3>
                <p><strong>"COR UNUM ET ANIMA UNA"</strong> — "One Heart and One Soul" (Acts 4:32), reflects the unity and communion of the faithful under the pastoral care of the Archbishop.</p>
            </div>
        </div>
    </div>

    <!-- MEANING & SYMBOLISM SECTION -->
    <div class="symbolism-section">
        <h2 class="section-title">Symbolism & Meaning</h2>
        <div class="gold-divider"></div>
        
        <div class="symbolism-grid">
            <div class="symbol-card">
                <div class="symbol-icon"><i class="fas fa-cross"></i></div>
                <h4>The Cross</h4>
                <p>Represents the centrality of Christ in the life of the Archdiocese and the salvation offered to all peoples through His sacrifice.</p>
            </div>
            <div class="symbol-card">
                <div class="symbol-icon"><i class="fas fa-church"></i></div>
                <h4>Fort Pilar</h4>
                <p>A historic Marian shrine and fortress, symbolizes the protective embrace of Our Lady of the Pillar over the archdiocese.</p>
            </div>
            <div class="symbol-card">
                <div class="symbol-icon"><i class="fas fa-star"></i></div>
                <h4>Three Stars</h4>
                <p>Represent Mindanao, and also the theological virtues: Faith, Hope, and Charity.</p>
            </div>
            <div class="symbol-card">
                <div class="symbol-icon"><i class="fas fa-water"></i></div>
                <h4>Waves</h4>
                <p>Symbolize the Moro Gulf and Celebes Sea, reminding the faithful of their call to be "fishers of men."</p>
            </div>
            <div class="symbol-card">
                <div class="symbol-icon"><i class="fas fa-palette"></i></div>
                <h4>Colors</h4>
                <p><strong>Gold/Yellow:</strong> Faith, divinity, and the glory of God.<br>
                <strong>Green:</strong> Hope, growth, and the lush lands of Zamboanga.<br>
                <strong>Blue:</strong> Heavenly grace and the surrounding seas.<br>
                <strong>Red:</strong> The blood of martyrs and the love of Christ.</p>
            </div>
            <div class="symbol-card">
                <div class="symbol-icon"><i class="fas fa-history"></i></div>
                <h4>Historical Context</h4>
                <p>The coat of arms was adopted upon the elevation of Zamboanga to a Metropolitan See on February 12, 1958.</p>
            </div>
        </div>
    </div>

    <!-- ARCHBISHOP'S COAT OF ARMS -->
    <div class="archbishop-coa">
        <h2 class="section-title">The Archbishop's Personal Coat of Arms</h2>
        <div class="gold-divider"></div>
        
        <div class="archbishop-grid">
            <div class="archbishop-card">
                <img src="assets/archbishop-coa.png" alt="Archbishop Julius S. Tonel Coat of Arms" class="archbishop-coa-img" onerror="this.src='https://placehold.co/400x500/0F5A34/D4A017?text=Archbishop+Tonel+Coat+of+Arms';">
                <div class="archbishop-info">
                    <h3>Most Rev. Julius S. Tonel, D.D.</h3>
                    <p>Metropolitan Archbishop of Zamboanga</p>
                    <p class="archbishop-motto"><strong>Personal Motto:</strong> "UT OMNES UNUM SINT" — "That They May Be One" (John 17:21)</p>
                </div>
            </div>
            <div class="archbishop-description">
                <h3><i class="fas fa-info-circle"></i> Description</h3>
                <p>The Archbishop's personal coat of arms combines the symbols of the Archdiocese with personal emblems representing his episcopal ministry and devotion to the Blessed Sacrament and the Virgin Mary.</p>
                <ul>
                    <li><strong>Chief:</strong> Features the Eucharistic host, representing his devotion to the Holy Eucharist.</li>
                    <li><strong>Dexter Base:</strong> Contains a Marian symbol, honoring Our Lady of the Pillar.</li>
                    <li><strong>Sinister Base:</strong> Displays a book and quill, representing his commitment to teaching and formation.</li>
                </ul>
                <p>The shield is surmounted by the green galero with six tassels, the archiepiscopal cross, and the crosier, signifying his pastoral authority as Metropolitan Archbishop.</p>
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