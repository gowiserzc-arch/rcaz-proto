<?php include 'includes/header.php'; ?>

<?php
// Sample news data (in real implementation, this would come from a database)
$all_news = [
    1 => [
        'title' => 'Archbishop issues call for peace ahead of fiesta',
        'category' => 'Pastoral Letter',
        'date' => 'October 1, 2026',
        'author' => 'Chancery Office',
        'image' => 'https://files01.pna.gov.ph/category-list/2023/05/25/img1150.jpeg',
        'excerpt' => 'In a pastoral letter released today, Archbishop Julius S. Tonel, D.D. urged the faithful to be instruments of reconciliation and unity as the city prepares for the annual Fiesta Pilar.',
        'read_time' => '4 min read'
    ],
    2 => [
        'title' => 'New Formation House to be established for seminarians',
        'category' => 'Archdiocesan',
        'date' => 'September 28, 2026',
        'author' => 'Vocations Office',
        'image' => 'https://scontent-mnl3-1.xx.fbcdn.net/v/t39.30808-6/623153981_839257082505661_2467663713297988208_n.jpg?stp=cp6_dst-jpg_tt6&_nc_cat=104&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeGCHIiL3Llo7P_YkA9la3PVAElQb7OD8ZMASVBvs4Pxk4P3twmTmJEKwG5WFd2yFf0wZTvnhueai8AJrlzizzPg&_nc_ohc=7-ym-3mFOCMQ7kNvwEv6_dJ&_nc_oc=AdqVdYazUtnS0fVTYG7D5q40_RW1-2MXRGDUi2k8Ja98QkMRnuhEMjy0vGtQRIKk1eQ&_nc_zt=23&_nc_ht=scontent-mnl3-1.xx&_nc_gid=-ZfGwa7QVaONlZVD4WPvlQ&_nc_ss=7b2a8&oh=00_Af76xcvOu0GwHRVa9i4zkx2ZBwFG6_8XvbOmAG0g3lx6Vg&oe=6A0A7133',
        'excerpt' => 'The Archdiocese of Zamboanga has officially broken ground for a new formation house dedicated to the spiritual and academic formation of future priests.',
        'read_time' => '3 min read'
    ],
    3 => [
        'title' => 'Caritas Zamboanga launches "KALINGA" food bank',
        'category' => 'Social Action',
        'date' => 'September 20, 2026',
        'author' => 'Social Action Center',
        'image' => 'https://scontent-mnl1-1.xx.fbcdn.net/v/t39.30808-6/591730297_790080130756690_4943581870035248196_n.jpg?_nc_cat=106&ccb=1-7&_nc_sid=f727a1&_nc_eui2=AeG61enFaaRr162gOMdJFP4xADUsNPhWC9UANSw0-FYL1etYTkjAjsvFMGVS5l5jlx5TLfSJA0fWkUDLanua3T0L&_nc_ohc=j0xhAep6oW4Q7kNvwGkW8j4&_nc_oc=AdpERn94h-EMP6IerDH9ebF9U2fgRS0hdex8lqf-mohH2LuNavyexd0-eTQgPrGdVvc&_nc_zt=23&_nc_ht=scontent-mnl1-1.xx&_nc_gid=sGgr_gmfybp1lgo-ADei2g&_nc_ss=7b2a8&oh=00_Af6yz7qvG6lYNgrNAj1oxR79cQj_KnR5YDd34rKuXOtV0w&oe=6A0A6CAF',
        'excerpt' => 'Caritas Zamboanga, the social action arm of the Archdiocese, has launched "KALINGA" — a community-based food bank initiative aimed at reducing hunger among urban poor communities.',
        'read_time' => '5 min read'
    ],
    4 => [
        'title' => 'Archdiocese celebrates 114th foundation anniversary',
        'category' => 'Archdiocesan',
        'date' => 'September 15, 2026',
        'author' => 'Chancery Office',
        'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=600&q=80',
        'excerpt' => 'The Archdiocese of Zamboanga celebrated its 114th foundation anniversary with a solemn Mass and various activities highlighting its rich history and contributions to the local community.',
        'read_time' => '3 min read'
    ],
    5 => [
        'title' => 'New pastoral assignments announced for 2027',
        'category' => 'Clergy',
        'date' => 'September 10, 2026',
        'author' => 'Clergy Office',
        'image' => 'https://images.unsplash.com/photo-1585829365295-ab7cd400c167?w=600&q=80',
        'excerpt' => 'The Archdiocese has announced new pastoral assignments for priests effective January 2027, including several new parish priests and vicars.',
        'read_time' => '2 min read'
    ],
    6 => [
        'title' => 'Youth leaders gather for annual formation seminar',
        'category' => 'Youth Ministry',
        'date' => 'September 5, 2026',
        'author' => 'Youth Ministry',
        'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=600&q=80',
        'excerpt' => 'Over 300 youth leaders from across the archdiocese gathered for the annual formation seminar focused on leadership and evangelization.',
        'read_time' => '4 min read'
    ]
];

// Get filter parameters
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Filter news based on category and search
$filtered_news = $all_news;
if (!empty($category_filter)) {
    $filtered_news = array_filter($all_news, function($item) use ($category_filter) {
        return strtolower($item['category']) == strtolower($category_filter);
    });
}
if (!empty($search_query)) {
    $filtered_news = array_filter($all_news, function($item) use ($search_query) {
        return stripos($item['title'], $search_query) !== false || stripos($item['excerpt'], $search_query) !== false;
    });
}

// Pagination (simple example)
$items_per_page = 4;
$total_items = count($filtered_news);
$total_pages = ceil($total_items / $items_per_page);
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$current_page = max(1, min($current_page, $total_pages));
$offset = ($current_page - 1) * $items_per_page;
$paginated_news = array_slice($filtered_news, $offset, $items_per_page, true);

// Get unique categories for sidebar
$categories = array_unique(array_column($all_news, 'category'));
?>

<style>
/* Modern News Listing Styles */
.hero-news {
    background: linear-gradient(135deg, #0F5A34 0%, #0A3D25 100%);
    padding: 80px 0 60px;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.hero-news::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(212,160,23,0.15), transparent);
    border-radius: 50%;
}

.hero-news::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -10%;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(212,160,23,0.1), transparent);
    border-radius: 50%;
}

.hero-news h1 {
    font-family: 'Cinzel', serif;
    font-size: 3rem;
    margin-bottom: 15px;
    position: relative;
    z-index: 2;
}

.hero-news p {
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

/* News Layout */
.news-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

.news-layout {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 50px;
    margin: 40px 0 60px;
}

/* Filter Bar */
.filter-bar {
    background: white;
    border-radius: 60px;
    padding: 8px 8px 8px 24px;
    margin-bottom: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.filter-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.filter-tab {
    padding: 8px 20px;
    border-radius: 40px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s;
    background: #F3F4F6;
    color: #4B5563;
}

.filter-tab:hover,
.filter-tab.active {
    background: #D4A017;
    color: #0F5A34;
}

.filter-tab.all {
    background: #0F5A34;
    color: white;
}

.filter-tab.all:hover,
.filter-tab.all.active {
    background: #D4A017;
    color: #0F5A34;
}

.filter-results {
    font-size: 0.8rem;
    color: #6B7280;
    padding-right: 20px;
}

/* News Grid */
.news-grid {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.news-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    gap: 0;
    transition: all 0.3s;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.news-card-image {
    width: 280px;
    flex-shrink: 0;
    overflow: hidden;
}

.news-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.news-card:hover .news-card-image img {
    transform: scale(1.05);
}

.news-card-content {
    padding: 25px;
    flex: 1;
}

.news-category {
    display: inline-block;
    background: rgba(212,160,23,0.15);
    color: #D4A017;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 20px;
    margin-bottom: 12px;
}

.news-card-title {
    font-family: 'Cinzel', serif;
    font-size: 1.2rem;
    color: #0F5A34;
    margin-bottom: 12px;
    line-height: 1.4;
}

.news-card-title a {
    text-decoration: none;
    color: inherit;
    transition: color 0.3s;
}

.news-card-title a:hover {
    color: #D4A017;
}

.news-card-excerpt {
    color: #6B7280;
    font-size: 0.85rem;
    line-height: 1.6;
    margin-bottom: 15px;
}

.news-card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #F0F0F0;
}

.news-date {
    font-size: 0.75rem;
    color: #9CA3AF;
}

.news-date i {
    margin-right: 5px;
    color: #D4A017;
}

.read-more-btn {
    background: #0F5A34;
    color: white;
    padding: 6px 16px;
    border-radius: 30px;
    text-decoration: none;
    font-size: 0.7rem;
    font-weight: 600;
    transition: all 0.3s;
}

.read-more-btn:hover {
    background: #D4A017;
    transform: translateX(3px);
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

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    margin: 50px 0 30px;
    flex-wrap: wrap;
}

.pagination a, .pagination span {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 0 12px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.pagination a {
    background: white;
    color: #0F5A34;
    border: 1px solid #E5E7EB;
}

.pagination a:hover {
    background: #D4A017;
    color: #0F5A34;
    border-color: #D4A017;
}

.pagination .active {
    background: #0F5A34;
    color: white;
    border-color: #0F5A34;
}

.pagination .disabled {
    background: #F3F4F6;
    color: #9CA3AF;
    cursor: not-allowed;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 20px;
}

.empty-state i {
    font-size: 3rem;
    color: #D4A017;
    margin-bottom: 20px;
}

.empty-state h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.3rem;
    color: #0F5A34;
    margin-bottom: 10px;
}

.empty-state p {
    color: #6B7280;
}

/* Responsive */
@media (max-width: 992px) {
    .news-layout {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .sidebar {
        position: static;
    }
    
    .news-card {
        flex-direction: column;
    }
    
    .news-card-image {
        width: 100%;
        height: 220px;
    }
}

@media (max-width: 768px) {
    .hero-news {
        padding: 50px 0 40px;
    }
    
    .hero-news h1 {
        font-size: 2rem;
    }
    
    .filter-bar {
        border-radius: 20px;
        flex-direction: column;
        align-items: stretch;
        padding: 15px;
    }
    
    .filter-tabs {
        justify-content: center;
    }
    
    .filter-results {
        text-align: center;
    }
    
    .news-card-title {
        font-size: 1rem;
    }
    
    .breadcrumb {
        font-size: 0.75rem;
    }
}

@media (max-width: 480px) {
    .hero-news h1 {
        font-size: 1.5rem;
    }
    
    .filter-tabs {
        gap: 8px;
    }
    
    .filter-tab {
        padding: 6px 14px;
        font-size: 0.7rem;
    }
    
    .news-container {
        padding: 0 16px;
    }
    
    .pagination a, .pagination span {
        min-width: 35px;
        height: 35px;
        font-size: 0.8rem;
    }
}
</style>

<!-- Modern News Hero -->
<section class="hero-news">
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
        <span class="current">News & Updates</span>
    </div>
</div>

<!-- News Content -->
<div class="news-container">
    <!-- Filter Bar -->
    <div class="filter-bar">
        <div class="filter-tabs">
            <a href="news-updates.php" class="filter-tab all <?php echo empty($category_filter) ? 'active' : ''; ?>">All News</a>
            <?php foreach ($categories as $cat): ?>
            <a href="news-updates.php?category=<?php echo urlencode($cat); ?>" class="filter-tab <?php echo $category_filter == $cat ? 'active' : ''; ?>"><?php echo $cat; ?></a>
            <?php endforeach; ?>
        </div>
        <div class="filter-results">
            Showing <?php echo count($paginated_news); ?> of <?php echo $total_items; ?> articles
        </div>
    </div>
    
    <div class="news-layout">
        <!-- Main News Grid -->
        <main class="news-grid">
            <?php if (count($paginated_news) > 0): ?>
                <?php foreach ($paginated_news as $id => $news): ?>
                <article class="news-card">
                    <div class="news-card-image">
                        <img src="<?php echo $news['image']; ?>" alt="<?php echo $news['title']; ?>" loading="lazy">
                    </div>
                    <div class="news-card-content">
                        <span class="news-category"><?php echo $news['category']; ?></span>
                        <h2 class="news-card-title"><a href="news-detail.php?id=<?php echo $id; ?>"><?php echo $news['title']; ?></a></h2>
                        <p class="news-card-excerpt"><?php echo substr($news['excerpt'], 0, 150); ?>...</p>
                        <div class="news-card-meta">
                            <span class="news-date"><i class="far fa-calendar-alt"></i> <?php echo $news['date']; ?></span>
                            <a href="news-detail.php?id=<?php echo $id; ?>" class="read-more-btn">Read More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <h3>No articles found</h3>
                    <p>Try adjusting your search or filter to find what you're looking for.</p>
                    <a href="news-updates.php" class="read-more-btn" style="margin-top: 15px; display: inline-block;">View all articles</a>
                </div>
            <?php endif; ?>
        </main>
        
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-widget search-widget">
                <h3 class="widget-title">Search</h3>
                <form action="news-updates.php" method="get">
                    <input type="text" name="search" placeholder="Search articles..." value="<?php echo htmlspecialchars($search_query); ?>">
                    <button type="submit"><i class="fas fa-search"></i> Search</button>
                </form>
            </div>
            
            <div class="sidebar-widget">
                <h3 class="widget-title">Categories</h3>
                <ul class="categories-list">
                    <li><a href="news-updates.php">All News <span><?php echo count($all_news); ?></span></a></li>
                    <?php foreach ($categories as $cat): ?>
                    <li><a href="news-updates.php?category=<?php echo urlencode($cat); ?>"><?php echo $cat; ?> <span><?php echo count(array_filter($all_news, function($item) use ($cat) { return $item['category'] == $cat; })); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="sidebar-widget">
                <h3 class="widget-title">Recent Posts</h3>
                <?php $recent = array_slice($all_news, 0, 3, true); ?>
                <?php foreach ($recent as $id => $news): ?>
                <div class="recent-post" style="display: flex; gap: 15px; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #F0F0F0;">
                    <img src="<?php echo $news['image']; ?>" alt="News" style="width: 70px; height: 70px; border-radius: 12px; object-fit: cover;">
                    <div class="recent-post-info">
                        <h5 style="font-size: 0.85rem; margin-bottom: 5px;"><a href="news-detail.php?id=<?php echo $id; ?>" style="text-decoration: none; color: #1F2937;"><?php echo substr($news['title'], 0, 50); ?>...</a></h5>
                        <span style="font-size: 0.7rem; color: #9CA3AF;"><?php echo $news['date']; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
    
    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="pagination">
        <a href="?page=<?php echo max(1, $current_page - 1); ?>&<?php echo http_build_query(array_filter(['category' => $category_filter, 'search' => $search_query])); ?>" class="<?php echo $current_page <= 1 ? 'disabled' : ''; ?>"><i class="fas fa-chevron-left"></i> Prev</a>
        
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?page=<?php echo $i; ?>&<?php echo http_build_query(array_filter(['category' => $category_filter, 'search' => $search_query])); ?>" class="<?php echo $current_page == $i ? 'active' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
        
        <a href="?page=<?php echo min($total_pages, $current_page + 1); ?>&<?php echo http_build_query(array_filter(['category' => $category_filter, 'search' => $search_query])); ?>" class="<?php echo $current_page >= $total_pages ? 'disabled' : ''; ?>">Next <i class="fas fa-chevron-right"></i></a>
    </div>
    <?php endif; ?>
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