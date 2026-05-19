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

/* Timeline - Full History */
.timeline-full {
    position: relative;
    padding: 40px 0;
    max-width: 900px;
    margin: 0 auto;
}

.timeline-full::before {
    content: '';
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    width: 3px;
    height: 100%;
    background: linear-gradient(to bottom, #D4A017, #0F5A34, #D4A017);
}

.timeline-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 50px;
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
    padding-right: 40px;
}

.timeline-year h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.6rem;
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
    border-radius: 20px;
    padding: 25px;
    border: 1px solid rgba(255,255,255,0.4);
    position: relative;
    transition: all 0.3s ease;
}

.timeline-content:hover {
    transform: translateY(-3px);
    border-color: #D4A017;
}

.timeline-content::before {
    content: '';
    position: absolute;
    top: 25px;
    width: 16px;
    height: 16px;
    background: #D4A017;
    border-radius: 50%;
    border: 2px solid #0F5A34;
}

.timeline-item:nth-child(odd) .timeline-content::before {
    right: -38px;
}

.timeline-item:nth-child(even) .timeline-content::before {
    left: -38px;
}

.timeline-content h4 {
    font-family: 'Cinzel', serif;
    font-size: 1.1rem;
    color: #0F5A34;
    margin-bottom: 12px;
}

.timeline-content p {
    font-size: 0.85rem;
    color: #4A5B5B;
    line-height: 1.7;
}

/* Heritage Cards */
.heritage-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin-top: 30px;
}

.heritage-card {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid rgba(255,255,255,0.4);
}

.heritage-card:hover {
    transform: translateY(-5px);
    border-color: #D4A017;
}

.heritage-image {
    height: 200px;
    overflow: hidden;
}

.heritage-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s;
}

.heritage-card:hover .heritage-image img {
    transform: scale(1.05);
}

.heritage-content {
    padding: 25px;
}

.heritage-content h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.1rem;
    color: #0F5A34;
    margin-bottom: 12px;
}

.heritage-content p {
    font-size: 0.85rem;
    color: #4A5B5B;
    line-height: 1.6;
    margin-bottom: 15px;
}

.heritage-year {
    display: inline-block;
    background: rgba(212,160,23,0.15);
    color: #D4A017;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 20px;
}

/* Historic Churches Section */
.churches-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 30px;
}

.church-card {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 20px;
    padding: 25px;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid rgba(255,255,255,0.4);
}

.church-card:hover {
    transform: translateY(-5px);
    border-color: #D4A017;
}

.church-icon {
    width: 70px;
    height: 70px;
    margin: 0 auto 15px;
    background: linear-gradient(135deg, rgba(15,90,52,0.1), rgba(212,160,23,0.1));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: #D4A017;
}

.church-card h3 {
    font-family: 'Cinzel', serif;
    font-size: 1rem;
    color: #0F5A34;
    margin-bottom: 8px;
}

.church-card p {
    font-size: 0.8rem;
    color: #4A5B5B;
    line-height: 1.5;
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
    .timeline-full::before {
        left: 30px;
    }
    
    .timeline-item,
    .timeline-item:nth-child(odd),
    .timeline-item:nth-child(even) {
        flex-direction: column;
        margin-left: 50px;
        margin-bottom: 35px;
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
        left: -38px !important;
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
    
    .section-title {
        font-size: 1.5rem;
    }
    
    .intro-text {
        font-size: 0.9rem;
        padding: 0 16px;
    }
    
    .timeline-year h3 {
        font-size: 1.3rem;
    }
    
    .timeline-content {
        padding: 20px;
    }
    
    .timeline-content h4 {
        font-size: 1rem;
    }
    
    .heritage-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .churches-grid {
        grid-template-columns: 1fr;
        gap: 20px;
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
    
    .section-title {
        font-size: 1.3rem;
    }
    
    .intro-text {
        font-size: 0.85rem;
    }
    
    .timeline-full {
        padding: 20px 0;
    }
    
    .timeline-item {
        margin-left: 40px;
        margin-bottom: 25px;
    }
    
    .timeline-year h3 {
        font-size: 1.1rem;
    }
    
    .timeline-content {
        padding: 15px;
    }
    
    .timeline-content h4 {
        font-size: 0.9rem;
    }
    
    .timeline-content p {
        font-size: 0.75rem;
    }
    
    .heritage-content {
        padding: 18px;
    }
    
    .heritage-content h3 {
        font-size: 1rem;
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
        <h1 class="page-title">History & Heritage</h1>
        <div class="gold-divider-small"></div>
        <p class="page-subtitle">A Journey Through Faith — The Rich History of the Archdiocese of Zamboanga</p>
    </div>
</section>

<div class="container">
    
    <!-- INTRODUCTION -->
    <div class="content-section">
        <div class="intro-text">
            The Archdiocese of Zamboanga carries a rich legacy of faith that spans over a century. From its humble beginnings as a mission station to becoming a Metropolitan See, the history of this archdiocese is intertwined with the growth of Catholicism in Western Mindanao.
        </div>
    </div>
    
    <!-- COMPLETE HISTORICAL TIMELINE -->
    <div class="content-section">
        <h2 class="section-title">Historical Timeline</h2>
        <div class="gold-divider"></div>
        
        <div class="timeline-full">
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>1635</h3>
                    <p>Foundation</p>
                </div>
                <div class="timeline-content">
                    <h4>Establishment of Fort Pilar</h4>
                    <p>The Spanish established Fort Pilar, which would become the cradle of Catholicism in Zamboanga. The fort housed a shrine dedicated to Our Lady of the Pillar.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>1910</h3>
                    <p>April 10</p>
                </div>
                <div class="timeline-content">
                    <h4>Erection of the Diocese of Zamboanga</h4>
                    <p>Pope Pius X established the Diocese of Zamboanga, separating it from the Archdiocese of Cebu. Rt. Rev. Michael J. O'Doherty was appointed as the first bishop.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>1911</h3>
                    <p>January</p>
                </div>
                <div class="timeline-content">
                    <h4>First Bishop Arrives</h4>
                    <p>Bishop Michael J. O'Doherty arrived in Zamboanga, marking the formal establishment of the diocese's administrative and spiritual structure.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>1952</h3>
                    <p>July 15</p>
                </div>
                <div class="timeline-content">
                    <h4>Metropolitan Cathedral Consecrated</h4>
                    <p>The Metropolitan Cathedral of the Immaculate Conception was consecrated, becoming the seat of the Archbishop.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>1958</h3>
                    <p>February 12</p>
                </div>
                <div class="timeline-content">
                    <h4>Elevation to Metropolitan Archdiocese</h4>
                    <p>Pope Pius XII elevated the Diocese of Zamboanga to a Metropolitan Archdiocese. Most Rev. Luis del Rosario, S.J., D.D. became the first Archbishop.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>1971</h3>
                    <p>September 10</p>
                </div>
                <div class="timeline-content">
                    <h4>Fort Pilar Declared National Shrine</h4>
                    <p>Our Lady of the Pillar Shrine at Fort Pilar was officially declared a National Shrine by the Catholic Bishops' Conference of the Philippines.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>1998</h3>
                    <p>June 29</p>
                </div>
                <div class="timeline-content">
                    <h4>Centennial of Fort Pilar Devotion</h4>
                    <p>Celebration of the 100th anniversary of the canonical coronation of Our Lady of the Pillar, drawing thousands of pilgrims.</p>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-year">
                    <h3>2024</h3>
                    <p>October 9</p>
                </div>
                <div class="timeline-content">
                    <h4>Installation of Archbishop Tonel</h4>
                    <p>Most Rev. Julius S. Tonel, D.D. was installed as the 5th Metropolitan Archbishop of Zamboanga, ushering in a new era of evangelization.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- CULTURAL & RELIGIOUS HERITAGE -->
    <div class="content-section">
        <h2 class="section-title">Cultural & Religious Heritage</h2>
        <div class="gold-divider"></div>
        
        <div class="heritage-grid">
            <div class="heritage-card">
                <div class="heritage-image">
                    <img src="https://images.unsplash.com/photo-1584551246679-258d5e7e7af5?w=600&q=80" alt="Fort Pilar" loading="lazy">
                </div>
                <div class="heritage-content">
                    <span class="heritage-year">1635 - Present</span>
                    <h3>Fort Pilar Shrine</h3>
                    <p>A historic fortress turned national shrine, Fort Pilar stands as a testament to the enduring faith of the Zamboangueño people. The shrine houses the miraculous image of Nuestra Señora del Pilar.</p>
                </div>
            </div>
            
            <div class="heritage-card">
                <div class="heritage-image">
                    <img src="https://images.unsplash.com/photo-1600612253971-422e7f7faeb6?w=600&q=80" alt="Metropolitan Cathedral" loading="lazy">
                </div>
                <div class="heritage-content">
                    <span class="heritage-year">1952 - Present</span>
                    <h3>Metropolitan Cathedral of the Immaculate Conception</h3>
                    <p>The seat of the Archbishop, this cathedral is the spiritual heart of the archdiocese, known for its stunning architecture and vibrant liturgical life.</p>
                </div>
            </div>
            
            <div class="heritage-card">
                <div class="heritage-image">
                    <img src="https://images.unsplash.com/photo-1544856355-2e580a5f58c0?w=600&q=80" alt="Pasonanca Church" loading="lazy">
                </div>
                <div class="heritage-content">
                    <span class="heritage-year">Historic Parish</span>
                    <h3>Pasonanca Parish</h3>
                    <p>One of the oldest parishes in the archdiocese, known for its unique architecture and strong community devotion to St. Joseph.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- HISTORIC CHURCHES AND LANDMARKS -->
    <div class="content-section">
        <h2 class="section-title">Historic Churches & Landmarks</h2>
        <div class="gold-divider"></div>
        
        <div class="churches-grid">
            <div class="church-card">
                <div class="church-icon"><i class="fas fa-church"></i></div>
                <h3>Fort Pilar Shrine</h3>
                <p>National Shrine dedicated to Our Lady of the Pillar. A pilgrimage site housing the miraculous image since the 1700s.</p>
            </div>
            <div class="church-card">
                <div class="church-icon"><i class="fas fa-church"></i></div>
                <h3>Metropolitan Cathedral</h3>
                <p>The Immaculate Conception Cathedral — architectural gem and seat of the Archbishop, built in 1952.</p>
            </div>
            <div class="church-card">
                <div class="church-icon"><i class="fas fa-church"></i></div>
                <h3>San Jose Parish</h3>
                <p>A historic parish serving the eastern part of Zamboanga City, known for its active lay communities.</p>
            </div>
            <div class="church-card">
                <div class="church-icon"><i class="fas fa-church"></i></div>
                <h3>Santa Maria Parish</h3>
                <p>One of the oldest mission stations, now a vibrant parish dedicated to the Blessed Virgin Mary.</p>
            </div>
            <div class="church-card">
                <div class="church-icon"><i class="fas fa-church"></i></div>
                <h3>Sacred Heart Parish</h3>
                <p>Located in Tumaga, this parish has grown from a small chapel to a full-fledged parish serving thousands.</p>
            </div>
            <div class="church-card">
                <div class="church-icon"><i class="fas fa-church"></i></div>
                <h3>Sto. Niño Parish</h3>
                <p>Embracing the devotion to the Holy Child Jesus, this parish is a center for youth and family ministry.</p>
            </div>
        </div>
    </div>
    
    <!-- NOTABLE FIGURES -->
    <div class="content-section">
        <h2 class="section-title">Notable Figures in History</h2>
        <div class="gold-divider"></div>
        
        <div class="heritage-grid">
            <div class="heritage-card">
                <div class="heritage-content">
                    <span class="heritage-year">First Bishop</span>
                    <h3>Most Rev. Michael J. O'Doherty</h3>
                    <p>The first bishop of Zamboanga (1910-1916), instrumental in establishing the diocese's foundational structures and evangelization efforts.</p>
                </div>
            </div>
            <div class="heritage-card">
                <div class="heritage-content">
                    <span class="heritage-year">First Archbishop</span>
                    <h3>Most Rev. Luis del Rosario, S.J., D.D.</h3>
                    <p>The first Metropolitan Archbishop of Zamboanga (1958-1974), known for his leadership during the elevation of the diocese to an archdiocese.</p>
                </div>
            </div>
            <div class="heritage-card">
                <div class="heritage-content">
                    <span class="heritage-year">Longest Serving</span>
                    <h3>Most Rev. Jesus B. Tuquib</h3>
                    <p>Served as Archbishop for nearly 30 years (1984-2014), overseeing significant growth in parishes and social services.</p>
                </div>
            </div>
            <div class="heritage-card">
                <div class="heritage-content">
                    <span class="heritage-year">Current Archbishop</span>
                    <h3>Most Rev. Julius S. Tonel, D.D.</h3>
                    <p>The 5th Metropolitan Archbishop, installed in 2024, continuing the mission of faith and service.</p>
                </div>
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