<?php include 'includes/header.php'; ?>

<?php
// Get news ID from URL parameter
$news_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Sample news data (in real implementation, this would come from a database)
$news_data = [
    1 => [
        'title' => 'Archbishop issues call for peace ahead of fiesta',
        'category' => 'Pastoral Letter',
        'date' => 'October 1, 2026',
        'author' => 'Chancery Office',
        'author_role' => 'Archdiocesan Chancery',
        'author_avatar' => 'https://ui-avatars.com/api/?background=0F5A34&color=fff&name=Chancery',
        'image' => 'https://files01.pna.gov.ph/category-list/2023/05/25/img1150.jpeg',
        'read_time' => '4 min read',
        'content' => '<p>In a pastoral letter released today, Archbishop Julius S. Tonel, D.D. urged the faithful to be instruments of reconciliation and unity as the city prepares for the annual Fiesta Pilar.</p>
        <p>The Archbishop emphasized that the feast of Our Lady of the Pillar is not only a time for celebration but also an opportunity to reflect on our call to be peacemakers in our communities.</p>
        <blockquote>"As we honor our Patroness, Nuestra Señora del Pilar, let us remember that she is also the Queen of Peace. In a world torn by division and conflict, we are called to be like her - instruments of God\'s peace and reconciliation."</blockquote>
        <p>The pastoral letter was read during all Masses across the Archdiocese last Sunday. It also called for special prayers for peace in the region and for the success of the upcoming fiesta celebrations.</p>
        <p>The Fiesta Pilar, which will take place on October 12, will feature novena masses, a grand procession, and various cultural activities highlighting the rich heritage of Zamboanga City.</p>
        <p>All parishioners are encouraged to participate in the nine-day novena leading to the feast day. The theme for this year\'s celebration is "Mary, Our Lady of the Pillar: Mother of Unity and Peace."</p>'
    ],
    2 => [
        'title' => 'New Formation House to be established for seminarians',
        'category' => 'Archdiocesan',
        'date' => 'September 28, 2026',
        'author' => 'Vocations Office',
        'author_role' => 'Commission on Vocations',
        'author_avatar' => 'https://ui-avatars.com/api/?background=0F5A34&color=fff&name=Vocations',
        'image' => 'https://scontent-mnl3-1.xx.fbcdn.net/v/t39.30808-6/623153981_839257082505661_2467663713297988208_n.jpg?stp=cp6_dst-jpg_tt6&_nc_cat=104&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeGCHIiL3Llo7P_YkA9la3PVAElQb7OD8ZMASVBvs4Pxk4P3twmTmJEKwG5WFd2yFf0wZTvnhueai8AJrlzizzPg&_nc_ohc=7-ym-3mFOCMQ7kNvwEv6_dJ&_nc_oc=AdqVdYazUtnS0fVTYG7D5q40_RW1-2MXRGDUi2k8Ja98QkMRnuhEMjy0vGtQRIKk1eQ&_nc_zt=23&_nc_ht=scontent-mnl3-1.xx&_nc_gid=-ZfGwa7QVaONlZVD4WPvlQ&_nc_ss=7b2a8&oh=00_Af76xcvOu0GwHRVa9i4zkx2ZBwFG6_8XvbOmAG0g3lx6Vg&oe=6A0A7133',
        'read_time' => '3 min read',
        'content' => '<p>The Archdiocese of Zamboanga has officially broken ground for a new formation house dedicated to the spiritual and academic formation of future priests.</p>
        <p>The facility, located within the seminary complex, will accommodate up to 50 seminarians and will include a chapel, library, classrooms, and dormitory facilities.</p>
        <p>"Investing in the formation of our future priests is investing in the future of our Church," said Archbishop Tonel during the groundbreaking ceremony.</p>
        <p>The project is expected to be completed by early 2027 and will cost approximately PHP 50 million, funded through the generosity of the faithful and various benefactors.</p>
        <p>The new formation house is part of the Archdiocese\'s ongoing commitment to provide quality formation for men responding to the call of priestly vocation.</p>
        <p>Those interested in discerning a vocation to the priesthood may contact the Vocations Office for more information about the formation program.</p>'
    ],
    3 => [
        'title' => 'Caritas Zamboanga launches "KALINGA" food bank',
        'category' => 'Social Action',
        'date' => 'September 20, 2026',
        'author' => 'Social Action Center',
        'author_role' => 'Caritas Zamboanga',
        'author_avatar' => 'https://ui-avatars.com/api/?background=0F5A34&color=fff&name=Caritas',
        'image' => 'https://scontent-mnl1-1.xx.fbcdn.net/v/t39.30808-6/591730297_790080130756690_4943581870035248196_n.jpg?_nc_cat=106&ccb=1-7&_nc_sid=f727a1&_nc_eui2=AeG61enFaaRr162gOMdJFP4xADUsNPhWC9UANSw0-FYL1etYTkjAjsvFMGVS5l5jlx5TLfSJA0fWkUDLanua3T0L&_nc_ohc=j0xhAep6oW4Q7kNvwGkW8j4&_nc_oc=AdpERn94h-EMP6IerDH9ebF9U2fgRS0hdex8lqf-mohH2LuNavyexd0-eTQgPrGdVvc&_nc_zt=23&_nc_ht=scontent-mnl1-1.xx&_nc_gid=sGgr_gmfybp1lgo-ADei2g&_nc_ss=7b2a8&oh=00_Af6yz7qvG6lYNgrNAj1oxR79cQj_KnR5YDd34rKuXOtV0w&oe=6A0A6CAF',
        'read_time' => '5 min read',
        'content' => '<p>Caritas Zamboanga, the social action arm of the Archdiocese, has launched "KALINGA" — a community-based food bank initiative aimed at reducing hunger among urban poor communities.</p>
        <p>The program will distribute food packs to over 500 families weekly, with provisions sourced from donations, local farmers, and partner organizations.</p>
        <p>"KALINGA, which means care in Filipino, is our concrete response to the Gospel call to feed the hungry," said Fr. Michael Reyes, director of Caritas Zamboanga.</p>
        <p>The food bank will also serve as a community pantry where residents can receive fresh produce, rice, and other basic necessities.</p>
        <p>Volunteers are being trained to manage the distribution and ensure that assistance reaches the most vulnerable members of the community.</p>
        <p>Those interested in donating or volunteering may contact the Social Action Center at (062) 991-2541 local 105.</p>
        <p>The program is currently accepting donations of canned goods, rice, noodles, and other non-perishable food items at the Caritas office located at the Archbishop\'s Residence compound.</p>'
    ]
];

// Get current news data or fallback to first item
$news = isset($news_data[$news_id]) ? $news_data[$news_id] : $news_data[1];
?>

<style>
/* Modern Blog Style */
.hero-blog {
    background: linear-gradient(135deg, #0F5A34 0%, #0A3D25 100%);
    padding: 80px 0 60px;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.hero-blog::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(212,160,23,0.15), transparent);
    border-radius: 50%;
}

.hero-blog::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -10%;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(212,160,23,0.1), transparent);
    border-radius: 50%;
}

.hero-blog h1 {
    font-family: 'Cinzel', serif;
    font-size: 3rem;
    margin-bottom: 15px;
    position: relative;
    z-index: 2;
}

.hero-blog p {
    font-size: 1rem;
    opacity: 0.9;
    position: relative;
    z-index: 2;
}

/* Breadcrumb */
.breadcrumb {
    background: transparent;
    padding: 20px 0;
    font-size: 0.85rem;
}

.breadcrumb a {
    color: #0F5A34;
    text-decoration: none;
    transition: color 0.3s;
}

.breadcrumb a:hover {
    color: #D4A017;
}

.breadcrumb .separator {
    margin: 0 10px;
    color: #D4A017;
}

.breadcrumb .current {
    color: #4A5B5B;
}

/* Blog Layout */
.blog-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

.blog-layout {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 50px;
    margin: 40px 0 60px;
}

/* Main Content */
.article-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
}

.article-header {
    position: relative;
}

.article-category {
    position: absolute;
    top: 20px;
    left: 20px;
    background: #D4A017;
    color: #0F5A34;
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    z-index: 2;
}

.article-image {
    width: 100%;
    height: 450px;
    object-fit: cover;
}

.article-body {
    padding: 40px;
}

.article-title {
    font-family: 'Cinzel', serif;
    font-size: 2.2rem;
    color: #0F5A34;
    margin-bottom: 20px;
    line-height: 1.3;
}

.article-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #E8E8E8;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #6B7280;
    font-size: 0.85rem;
}

.meta-item i {
    color: #D4A017;
    font-size: 0.9rem;
}

.article-content {
    color: #374151;
    line-height: 1.8;
}

.article-content p {
    margin-bottom: 20px;
    font-size: 1rem;
}

.article-content blockquote {
    background: linear-gradient(135deg, #F8F9FA, #E8F1E7);
    border-left: 4px solid #D4A017;
    padding: 25px 30px;
    margin: 30px 0;
    font-style: italic;
    font-size: 1.1rem;
    color: #0F5A34;
    border-radius: 12px;
    font-weight: 500;
}

/* Author Box */
.author-box {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #F8F9FA;
    padding: 25px;
    border-radius: 16px;
    margin: 40px 0;
}

.author-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0F5A34, #D4A017);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.author-info h4 {
    font-family: 'Cinzel', serif;
    font-size: 1.1rem;
    color: #0F5A34;
    margin-bottom: 5px;
}

.author-info p {
    font-size: 0.85rem;
    color: #6B7280;
}

/* Share Section */
.share-section {
    text-align: center;
    padding: 30px;
    background: #F8F9FA;
    border-radius: 16px;
    margin-top: 30px;
}

.share-section h4 {
    font-family: 'Cinzel', serif;
    font-size: 1rem;
    color: #0F5A34;
    margin-bottom: 15px;
}

.share-links {
    display: flex;
    justify-content: center;
    gap: 12px;
}

.share-links a {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    text-decoration: none;
}

.share-links a.facebook { background: #1877F2; color: white; }
.share-links a.twitter { background: #1DA1F2; color: white; }
.share-links a.linkedin { background: #0077B5; color: white; }
.share-links a.email { background: #EA4335; color: white; }

.share-links a:hover {
    transform: translateY(-3px);
    filter: brightness(1.05);
}

/* Sidebar */
.sidebar {
    position: sticky;
    top: 100px;
    height: fit-content;
}

.sidebar-widget {
    background: white;
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.widget-title {
    font-family: 'Cinzel', serif;
    font-size: 1.1rem;
    color: #0F5A34;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #D4A017;
    display: inline-block;
}

.search-widget input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #E5E7EB;
    border-radius: 12px;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.search-widget input:focus {
    outline: none;
    border-color: #D4A017;
    box-shadow: 0 0 0 3px rgba(212,160,23,0.1);
}

.search-widget button {
    width: 100%;
    margin-top: 10px;
    padding: 12px;
    background: #0F5A34;
    color: white;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s;
}

.search-widget button:hover {
    background: #D4A017;
}

.categories-list {
    list-style: none;
    padding: 0;
}

.categories-list li {
    margin-bottom: 12px;
}

.categories-list a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    text-decoration: none;
    color: #4B5563;
    transition: all 0.3s;
    padding: 8px 0;
}

.categories-list a:hover {
    color: #D4A017;
    transform: translateX(5px);
}

.categories-list span {
    background: #F3F4F6;
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
}

.recent-post {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #F0F0F0;
}

.recent-post:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.recent-post-img {
    width: 70px;
    height: 70px;
    border-radius: 12px;
    object-fit: cover;
}

.recent-post-info h5 {
    font-size: 0.85rem;
    margin-bottom: 5px;
    line-height: 1.4;
}

.recent-post-info a {
    text-decoration: none;
    color: #1F2937;
    transition: color 0.3s;
}

.recent-post-info a:hover {
    color: #D4A017;
}

.recent-post-info span {
    font-size: 0.7rem;
    color: #9CA3AF;
}

/* Back Button */
.back-button {
    text-align: center;
    margin: 40px 0 60px;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #0F5A34;
    color: white;
    padding: 14px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-back:hover {
    background: #D4A017;
    transform: translateY(-2px);
}

/* ===== BACK TO TOP BUTTON STYLES ===== */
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
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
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
    .blog-layout {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .sidebar {
        position: static;
    }
    
    .article-title {
        font-size: 1.8rem;
    }
    
    .article-image {
        height: 350px;
    }
}

@media (max-width: 768px) {
    .hero-blog {
        padding: 50px 0 40px;
    }
    
    .hero-blog h1 {
        font-size: 2rem;
    }
    
    .article-body {
        padding: 25px;
    }
    
    .article-title {
        font-size: 1.5rem;
    }
    
    .article-image {
        height: 250px;
    }
    
    .article-content p {
        font-size: 0.9rem;
    }
    
    .article-content blockquote {
        padding: 15px 20px;
        font-size: 0.9rem;
    }
    
    .author-box {
        flex-direction: column;
        text-align: center;
    }
    
    .breadcrumb {
        font-size: 0.75rem;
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
    .hero-blog h1 {
        font-size: 1.5rem;
    }
    
    .article-title {
        font-size: 1.2rem;
    }
    
    .article-meta {
        gap: 12px;
        font-size: 0.7rem;
    }
    
    .blog-container {
        padding: 0 16px;
    }
    
    .share-links a {
        width: 36px;
        height: 36px;
    }
    
    .back-to-top {
        width: 38px;
        height: 38px;
        font-size: 0.9rem;
        bottom: 15px;
        right: 15px;
    }
}
</style>

<!-- Modern Blog Hero -->
<section class="hero-blog">
    <div class="container">
        <h1>News & Updates</h1>
        <p>Stay informed with the latest happenings from the Archdiocese of Zamboanga</p>
    </div>
</section>

<!-- Breadcrumb -->
<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Home</a>
        <span class="separator">/</span>
        <a href="news-updates.php">News & Updates</a>
        <span class="separator">/</span>
        <span class="current"><?php echo $news['title']; ?></span>
    </div>
</div>

<!-- Blog Content -->
<div class="blog-container">
    <div class="blog-layout">
        <!-- Main Article -->
        <main class="article-card">
            <div class="article-header">
                <span class="article-category"><?php echo $news['category']; ?></span>
                <img src="<?php echo $news['image']; ?>" alt="<?php echo $news['title']; ?>" class="article-image">
            </div>
            
            <div class="article-body">
                <h1 class="article-title"><?php echo $news['title']; ?></h1>
                
                <div class="article-meta">
                    <div class="meta-item"><i class="far fa-calendar-alt"></i> <?php echo $news['date']; ?></div>
                    <div class="meta-item"><i class="far fa-user"></i> <?php echo $news['author']; ?></div>
                    <div class="meta-item"><i class="far fa-clock"></i> <?php echo $news['read_time']; ?></div>
                </div>
                
                <div class="article-content">
                    <?php echo $news['content']; ?>
                </div>
                
                <!-- Author Box -->
                <div class="author-box">
                    <div class="author-avatar"><?php echo substr($news['author'], 0, 1); ?></div>
                    <div class="author-info">
                        <h4><?php echo $news['author']; ?></h4>
                        <p><?php echo $news['author_role']; ?></p>
                        <p>Official news and announcements from the Archdiocese of Zamboanga. For inquiries, contact the Chancery Office.</p>
                    </div>
                </div>
                
                <!-- Share Section -->
                <div class="share-section">
                    <h4><i class="fas fa-share-alt"></i> Share this article</h4>
                    <div class="share-links">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($news['title']); ?>" target="_blank" class="twitter"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="linkedin"><i class="fab fa-linkedin-in"></i></a>
                        <a href="mailto:?subject=<?php echo urlencode($news['title']); ?>&body=<?php echo urlencode('Check out this article: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" class="email"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>
        </main>
        
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-widget search-widget">
                <h3 class="widget-title">Search</h3>
                <form action="news-updates.php" method="get">
                    <input type="text" name="search" placeholder="Search articles...">
                    <button type="submit"><i class="fas fa-search"></i> Search</button>
                </form>
            </div>
            
            <div class="sidebar-widget">
                <h3 class="widget-title">Categories</h3>
                <ul class="categories-list">
                    <li><a href="#">Pastoral Letters <span>5</span></a></li>
                    <li><a href="#">Archdiocesan <span>8</span></a></li>
                    <li><a href="#">Social Action <span>6</span></a></li>
                    <li><a href="#">Youth Ministry <span>4</span></a></li>
                    <li><a href="#">Liturgical <span>3</span></a></li>
                </ul>
            </div>
            
            <div class="sidebar-widget">
                <h3 class="widget-title">Recent Posts</h3>
                <div class="recent-post">
                    <img src="https://files01.pna.gov.ph/category-list/2023/05/25/img1150.jpeg" alt="News" class="recent-post-img">
                    <div class="recent-post-info">
                        <h5><a href="news-detail.php?id=1">Archbishop issues call for peace ahead of fiesta</a></h5>
                        <span>October 1, 2026</span>
                    </div>
                </div>
                <div class="recent-post">
                    <img src="https://scontent-mnl3-1.xx.fbcdn.net/v/t39.30808-6/623153981_839257082505661_2467663713297988208_n.jpg?stp=cp6_dst-jpg_tt6&_nc_cat=104&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeGCHIiL3Llo7P_YkA9la3PVAElQb7OD8ZMASVBvs4Pxk4P3twmTmJEKwG5WFd2yFf0wZTvnhueai8AJrlzizzPg&_nc_ohc=7-ym-3mFOCMQ7kNvwEv6_dJ&_nc_oc=AdqVdYazUtnS0fVTYG7D5q40_RW1-2MXRGDUi2k8Ja98QkMRnuhEMjy0vGtQRIKk1eQ&_nc_zt=23&_nc_ht=scontent-mnl3-1.xx&_nc_gid=-ZfGwa7QVaONlZVD4WPvlQ&_nc_ss=7b2a8&oh=00_Af76xcvOu0GwHRVa9i4zkx2ZBwFG6_8XvbOmAG0g3lx6Vg&oe=6A0A7133" alt="News" class="recent-post-img">
                    <div class="recent-post-info">
                        <h5><a href="news-detail.php?id=2">New Formation House to be established for seminarians</a></h5>
                        <span>September 28, 2026</span>
                    </div>
                </div>
                <div class="recent-post">
                    <img src="https://scontent-mnl1-1.xx.fbcdn.net/v/t39.30808-6/591730297_790080130756690_4943581870035248196_n.jpg?_nc_cat=106&ccb=1-7&_nc_sid=f727a1&_nc_eui2=AeG61enFaaRr162gOMdJFP4xADUsNPhWC9UANSw0-FYL1etYTkjAjsvFMGVS5l5jlx5TLfSJA0fWkUDLanua3T0L&_nc_ohc=j0xhAep6oW4Q7kNvwGkW8j4&_nc_oc=AdpERn94h-EMP6IerDH9ebF9U2fgRS0hdex8lqf-mohH2LuNavyexd0-eTQgPrGdVvc&_nc_zt=23&_nc_ht=scontent-mnl1-1.xx&_nc_gid=sGgr_gmfybp1lgo-ADei2g&_nc_ss=7b2a8&oh=00_Af6yz7qvG6lYNgrNAj1oxR79cQj_KnR5YDd34rKuXOtV0w&oe=6A0A6CAF" alt="News" class="recent-post-img">
                    <div class="recent-post-info">
                        <h5><a href="news-detail.php?id=3">Caritas Zamboanga launches 'KALINGA' food bank</a></h5>
                        <span>September 20, 2026</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
    
    <!-- Back Button -->
    <div class="back-button">
        <a href="news-updates.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to News</a>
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