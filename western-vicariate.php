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

/* Main Container */
.container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
}

/* Vicariate Section */
.vicariate-section {
    margin-bottom: 60px;
}

.vicariate-section:last-child {
    margin-bottom: 0;
}

.vicariate-title {
    font-family: 'Cinzel', serif;
    font-size: 1.8rem;
    color: #0F5A34;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.vicariate-title i {
    color: #D4A017;
    font-size: 1.6rem;
}

.vicariate-desc {
    color: #4A5B5B;
    margin-bottom: 30px;
    font-size: 0.95rem;
    border-left: 3px solid #D4A017;
    padding-left: 15px;
    line-height: 1.6;
}

/* Parish Grid */
.parish-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin-top: 10px;
}

.parish-card {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid rgba(255,255,255,0.4);
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
}

.parish-card:hover {
    transform: translateY(-5px);
    border-color: #D4A017;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.parish-img {
    height: 200px;
    overflow: hidden;
    flex-shrink: 0;
}

.parish-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s;
}

.parish-card:hover .parish-img img {
    transform: scale(1.05);
}

.parish-body {
    padding: 20px;
    position: relative;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.parish-icon {
    position: absolute;
    top: -20px;
    right: 20px;
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #0F5A34, #D4A017);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

.parish-name {
    font-family: 'Cinzel', serif;
    font-size: 1.1rem;
    color: #0F5A34;
    margin-bottom: 8px;
    padding-right: 45px;
    line-height: 1.3;
}

.parish-location {
    font-size: 0.75rem;
    color: #D4A017;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.parish-location i {
    font-size: 0.7rem;
}

.parish-priest {
    font-size: 0.8rem;
    color: #4A5B5B;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.parish-priest i {
    color: #D4A017;
    width: 18px;
}

.parish-description {
    font-size: 0.8rem;
    color: #6B7280;
    line-height: 1.5;
    margin-bottom: 15px;
    flex: 1;
}

.parish-stats {
    display: flex;
    gap: 15px;
    font-size: 0.7rem;
    color: #6B7280;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

.parish-stats span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.parish-stats i {
    color: #D4A017;
}

.btn-parish {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #0F5A34;
    color: white;
    padding: 8px 18px;
    border-radius: 30px;
    text-decoration: none;
    font-size: 0.75rem;
    font-weight: 600;
    transition: all 0.3s;
    align-self: flex-start;
}

.btn-parish:hover {
    background: #D4A017;
    transform: translateX(3px);
    color: #0F5A34;
}

/* Vicariate Info Box */
.vicariate-info {
    background: linear-gradient(135deg, #0F5A34, #0A3D25);
    border-radius: 20px;
    padding: 35px;
    margin-bottom: 50px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    color: white;
}

.info-box h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.2rem;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-box h3 i {
    color: #D4A017;
}

.info-box p {
    font-size: 0.9rem;
    line-height: 1.7;
    opacity: 0.9;
}

.info-stats {
    display: flex;
    gap: 30px;
    margin-top: 15px;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-family: 'Cinzel', serif;
    font-size: 2rem;
    font-weight: 700;
    color: #D4A017;
}

.stat-label {
    font-size: 0.7rem;
    opacity: 0.8;
}

/* Map Section */
.map-section {
    margin: 50px 0 60px;
}

.map-container {
    background: rgba(255,255,255,0.85);
    border-radius: 20px;
    padding: 20px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.4);
}

.map-placeholder {
    background: linear-gradient(135deg, #E8F1E7, #D4A01720);
    border-radius: 12px;
    padding: 60px 20px;
    text-align: center;
}

.map-placeholder i {
    font-size: 3rem;
    color: #D4A017;
    margin-bottom: 15px;
}

.map-placeholder p {
    color: #4A5B5B;
    font-size: 0.85rem;
}

.map-caption {
    margin-top: 15px;
    font-size: 0.75rem;
    color: #6B7280;
}

/* Back to Top Button */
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
    transition: all 0.3s ease;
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
    .container {
        padding: 0 20px;
    }
    
    .vicariate-info {
        grid-template-columns: 1fr;
        gap: 25px;
        padding: 25px;
    }
    
    .parish-grid {
        gap: 25px;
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
    
    .vicariate-title {
        font-size: 1.4rem;
    }
    
    .vicariate-desc {
        font-size: 0.85rem;
        margin-bottom: 25px;
    }
    
    .vicariate-section {
        margin-bottom: 45px;
    }
    
    .parish-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
    
    .parish-name {
        font-size: 1rem;
    }
    
    .info-stats {
        justify-content: flex-start;
    }
    
    .map-container {
        padding: 15px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 16px;
    }
    
    .page-header {
        min-height: 30vh;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
    
    .gold-divider-small {
        width: 50px;
        margin: 12px auto;
    }
    
    .vicariate-title {
        font-size: 1.2rem;
    }
    
    .vicariate-title i {
        font-size: 1.2rem;
    }
    
    .vicariate-desc {
        font-size: 0.8rem;
        padding-left: 12px;
    }
    
    .vicariate-info {
        padding: 20px;
        margin-bottom: 35px;
    }
    
    .info-box h3 {
        font-size: 1rem;
    }
    
    .info-box p {
        font-size: 0.8rem;
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .parish-body {
        padding: 15px;
    }
    
    .parish-name {
        font-size: 0.95rem;
        padding-right: 40px;
    }
    
    .parish-icon {
        width: 40px;
        height: 40px;
        font-size: 1rem;
        top: -18px;
        right: 15px;
    }
    
    .parish-description {
        font-size: 0.75rem;
    }
    
    .parish-stats {
        gap: 12px;
        font-size: 0.65rem;
    }
    
    .btn-parish {
        padding: 6px 16px;
        font-size: 0.7rem;
    }
    
    .map-placeholder {
        padding: 40px 15px;
    }
    
    .map-placeholder i {
        font-size: 2.5rem;
    }
    
    .back-to-top {
        bottom: 20px;
        right: 20px;
        width: 42px;
        height: 42px;
        font-size: 1rem;
    }
}
</style>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="page-header-bg"></div>
    <div class="page-header-overlay"></div>
    <div class="page-header-content">
        <h1 class="page-title">Western Vicariate</h1>
        <div class="gold-divider-small"></div>
        <p class="page-subtitle">The Parishes of the Western District of the Archdiocese of Zamboanga</p>
    </div>
</section>

<div class="container">
    <br>
    <!-- Vicariate Information -->
    <div class="vicariate-info">
        <div class="info-box">
            <h3><i class="fas fa-map-marker-alt"></i> About the Western Vicariate</h3>
            <p>The Western Vicariate is one of the three vicariates of the Archdiocese of Zamboanga, covering the western barangays of Zamboanga City and extending to the nearby islands. Known for its coastal communities and vibrant fishing villages, this vicariate is home to parishes dedicated to maritime saints and Our Lady.</p>
        </div>
        <div class="info-box">
            <h3><i class="fas fa-church"></i> Vicariate Statistics</h3>
            <div class="info-stats">
                <div class="stat-item">
                    <div class="stat-number">10</div>
                    <div class="stat-label">Parishes</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">14</div>
                    <div class="stat-label">Priests</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">12+</div>
                    <div class="stat-label">Mission Stations</div>
                </div>
            </div>
            <p style="margin-top: 15px;">The western vicariate is divided into two districts: Western Vicariate I and Western Vicariate II, each coordinated by a Vicar Forane.</p>
        </div>
    </div>
    
    <!-- WESTERN VICARIATE I -->
    <div class="vicariate-section">
        <div class="vicariate-title">
            <i class="fas fa-church"></i>
            Western Vicariate I
        </div>
        <div class="vicariate-desc">
            Comprising the coastal parishes in the western part of Zamboanga City, including the fishing communities of Ayala, Zambowood, and Recodo.
        </div>
        
        <div class="parish-grid">
            <!-- St. Joseph the Patriarch Parish -->
            <div class="parish-card">
                <div class="parish-img">
                    <img src="https://www.vigattintourism.com/assets/tourist_spots_photos/optimize/13496891865Y3Z6UPv.jpg" alt="St. Joseph the Patriarch" loading="lazy">
                </div>
                <div class="parish-body">
                    <div class="parish-icon"><i class="fas fa-church"></i></div>
                    <h3 class="parish-name">St. Joseph the Patriarch Parish</h3>
                    <div class="parish-location"><i class="fas fa-map-pin"></i> Ayala, Zamboanga City</div>
                    <div class="parish-priest"><i class="fas fa-user"></i> Rev. Fr. Joseph Fernandez</div>
                    <p class="parish-description">A growing parish serving the coastal community of Ayala, known for its devotion to St. Joseph and active fishermen's apostolate.</p>
                    <div class="parish-stats">
                        <span><i class="fas fa-users"></i> 7,500+ parishioners</span>
                        <span><i class="fas fa-calendar"></i> Established 1985</span>
                    </div>
                    <a href="#" class="btn-parish">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- Our Lady of the Rosary Parish -->
            <div class="parish-card">
                <div class="parish-img">
                    <img src="https://www.vigattintourism.com/assets/tourist_spots_photos/optimize/13496891865Y3Z6UPv.jpg" alt="Our Lady of the Rosary" loading="lazy">
                </div>
                <div class="parish-body">
                    <div class="parish-icon"><i class="fas fa-church"></i></div>
                    <h3 class="parish-name">Our Lady of the Rosary Parish</h3>
                    <div class="parish-location"><i class="fas fa-map-pin"></i> Zambowood, Zamboanga City</div>
                    <div class="parish-priest"><i class="fas fa-user"></i> Rev. Fr. Rosario Cruz</div>
                    <p class="parish-description">A vibrant parish dedicated to Our Lady of the Rosary, known for its annual Flores de Mayo celebration and family catechism programs.</p>
                    <div class="parish-stats">
                        <span><i class="fas fa-users"></i> 6,800+ parishioners</span>
                        <span><i class="fas fa-calendar"></i> Established 1990</span>
                    </div>
                    <a href="#" class="btn-parish">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- St. Peter the Apostle Parish -->
            <div class="parish-card">
                <div class="parish-img">
                    <img src="https://www.vigattintourism.com/assets/tourist_spots_photos/optimize/13496891865Y3Z6UPv.jpg" alt="St. Peter the Apostle" loading="lazy">
                </div>
                <div class="parish-body">
                    <div class="parish-icon"><i class="fas fa-church"></i></div>
                    <h3 class="parish-name">St. Peter the Apostle Parish</h3>
                    <div class="parish-location"><i class="fas fa-map-pin"></i> Recodo, Zamboanga City</div>
                    <div class="parish-priest"><i class="fas fa-user"></i> Rev. Fr. Pedro Dela Cruz</div>
                    <p class="parish-description">A historic fishing parish dedicated to St. Peter, known for its annual Fishermen's Festival and blessing of the fishing fleet.</p>
                    <div class="parish-stats">
                        <span><i class="fas fa-users"></i> 9,200+ parishioners</span>
                        <span><i class="fas fa-calendar"></i> Established 1978</span>
                    </div>
                    <a href="#" class="btn-parish">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- St. Nicholas of Tolentino Parish -->
            <div class="parish-card">
                <div class="parish-img">
                    <img src="https://www.vigattintourism.com/assets/tourist_spots_photos/optimize/13496891865Y3Z6UPv.jpg" alt="St. Nicholas of Tolentino" loading="lazy">
                </div>
                <div class="parish-body">
                    <div class="parish-icon"><i class="fas fa-church"></i></div>
                    <h3 class="parish-name">St. Nicholas of Tolentino Parish</h3>
                    <div class="parish-location"><i class="fas fa-map-pin"></i> Tolosa, Zamboanga City</div>
                    <div class="parish-priest"><i class="fas fa-user"></i> Rev. Fr. Nicolas Reyes</div>
                    <p class="parish-description">A parish dedicated to St. Nicholas of Tolentino, known for its devotion to the Souls in Purgatory and charitable works.</p>
                    <div class="parish-stats">
                        <span><i class="fas fa-users"></i> 5,500+ parishioners</span>
                        <span><i class="fas fa-calendar"></i> Established 1995</span>
                    </div>
                    <a href="#" class="btn-parish">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- WESTERN VICARIATE II -->
    <div class="vicariate-section">
        <div class="vicariate-title">
            <i class="fas fa-church"></i>
            Western Vicariate II
        </div>
        <div class="vicariate-desc">
            Covering the western-most barangays and island communities, including the pilgrimage site of Limpapa and the coastal villages of Manalipa.
        </div>
        
        <div class="parish-grid">
            <!-- Our Lady of Peace and Good Voyage Parish -->
            <div class="parish-card">
                <div class="parish-img">
                    <img src="https://www.vigattintourism.com/assets/tourist_spots_photos/optimize/13496891865Y3Z6UPv.jpg" alt="Our Lady of Peace" loading="lazy">
                </div>
                <div class="parish-body">
                    <div class="parish-icon"><i class="fas fa-church"></i></div>
                    <h3 class="parish-name">Our Lady of Peace and Good Voyage Parish</h3>
                    <div class="parish-location"><i class="fas fa-map-pin"></i> Limpapa, Zamboanga City</div>
                    <div class="parish-priest"><i class="fas fa-user"></i> Rev. Fr. Marino Santos</div>
                    <p class="parish-description">A pilgrimage parish dedicated to Our Lady of Peace and Good Voyage, known for its miraculous image and annual fiesta in May.</p>
                    <div class="parish-stats">
                        <span><i class="fas fa-users"></i> 4,500+ parishioners</span>
                        <span><i class="fas fa-calendar"></i> Established 1988</span>
                    </div>
                    <a href="#" class="btn-parish">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- St. Anne Parish -->
            <div class="parish-card">
                <div class="parish-img">
                    <img src="https://www.vigattintourism.com/assets/tourist_spots_photos/optimize/13496891865Y3Z6UPv.jpg" alt="St. Anne Parish" loading="lazy">
                </div>
                <div class="parish-body">
                    <div class="parish-icon"><i class="fas fa-church"></i></div>
                    <h3 class="parish-name">St. Anne Parish</h3>
                    <div class="parish-location"><i class="fas fa-map-pin"></i> Manalipa, Zamboanga City</div>
                    <div class="parish-priest"><i class="fas fa-user"></i> Rev. Fr. Anne Fernandez</div>
                    <p class="parish-description">A parish serving the island community of Manalipa, dedicated to St. Anne, known for its strong family-oriented ministries.</p>
                    <div class="parish-stats">
                        <span><i class="fas fa-users"></i> 3,800+ parishioners</span>
                        <span><i class="fas fa-calendar"></i> Established 1992</span>
                    </div>
                    <a href="#" class="btn-parish">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- St. Michael the Archangel Parish -->
            <div class="parish-card">
                <div class="parish-img">
                    <img src="https://www.vigattintourism.com/assets/tourist_spots_photos/optimize/13496891865Y3Z6UPv.jpg" alt="St. Michael the Archangel" loading="lazy">
                </div>
                <div class="parish-body">
                    <div class="parish-icon"><i class="fas fa-church"></i></div>
                    <h3 class="parish-name">St. Michael the Archangel Parish</h3>
                    <div class="parish-location"><i class="fas fa-map-pin"></i> Sinunuc, Zamboanga City</div>
                    <div class="parish-priest"><i class="fas fa-user"></i> Rev. Fr. Michael Angelo</div>
                    <p class="parish-description">A parish dedicated to St. Michael the Archangel, known for its spiritual warfare ministry and healing masses.</p>
                    <div class="parish-stats">
                        <span><i class="fas fa-users"></i> 6,500+ parishioners</span>
                        <span><i class="fas fa-calendar"></i> Established 1983</span>
                    </div>
                    <a href="#" class="btn-parish">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- St. Lorenzo Ruiz Parish -->
            <div class="parish-card">
                <div class="parish-img">
                    <img src="https://www.vigattintourism.com/assets/tourist_spots_photos/optimize/13496891865Y3Z6UPv.jpg" alt="St. Lorenzo Ruiz" loading="lazy">
                </div>
                <div class="parish-body">
                    <div class="parish-icon"><i class="fas fa-church"></i></div>
                    <h3 class="parish-name">St. Lorenzo Ruiz Parish</h3>
                    <div class="parish-location"><i class="fas fa-map-pin"></i> Sangali, Zamboanga City</div>
                    <div class="parish-priest"><i class="fas fa-user"></i> Rev. Fr. Lorenzo Ruiz</div>
                    <p class="parish-description">A parish honoring the first Filipino saint, known for its vibrant youth ministry and catechism programs.</p>
                    <div class="parish-stats">
                        <span><i class="fas fa-users"></i> 5,200+ parishioners</span>
                        <span><i class="fas fa-calendar"></i> Established 2000</span>
                    </div>
                    <a href="#" class="btn-parish">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Vicariate Map Section -->
    <div class="map-section">
        <div class="vicariate-title">
            <i class="fas fa-map-marked-alt"></i>
            Vicariate Map
        </div>
        <div class="vicariate-desc">
            Location of parishes within the Western Vicariate of the Archdiocese of Zamboanga.
        </div>
        
        <div class="map-container">
            <div class="map-placeholder">
                <i class="fas fa-map"></i>
                <p>Western Vicariate Map</p>
                <p style="font-size: 0.7rem;">(Interactive map will be added here)</p>
            </div>
            <div class="map-caption">
                <i class="fas fa-info-circle"></i> Map showing the parishes of Western Vicariate I and Western Vicariate II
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