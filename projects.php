<?php include('header.php'); ?>

<!-- About Sidebar -->
<div class="about-sidebar">
    <div class="gradient-layer"></div>
    <div class="close-sidebar-widget close-button">
        <span class="fa-solid fa-xmark fa-fw"></span>
    </div>
    <div class="sidebar-inner">
        <div class="upper-box">
            <div class="image">
                <img src="assets/images/section/placeholder-structure-a.svg" alt="VHS Engineering office" />
            </div>
            <div class="content-box">
                <h3>About <span>VHS Engineering</span></h3>
                <div class="text">ISO 9001-2015 certified structural steel design and detailing company delivering world-class engineering solutions across diverse project types.</div>
                <ul class="about-sidebar_list">
                    <li>Commercial Projects</li>
                    <li>Industrial &amp; Offshore</li>
                    <li>Hospitality</li>
                    <li>Distribution</li>
                    <li>Most Recent Projects</li>
                </ul>
            </div>
        </div>
        <div class="social-box">
            <a href="https://www.facebook.com/Vilas-Suryawanshi-108669764340120/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/in/vhs-engineering-70272417a/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        </div>
    </div>
</div>
<!-- End About Sidebar -->

<!-- Page Title -->
<section class="page-title" style="background-image:url('images/projects-banner.jpg')">
    <div class="auto-container">
        <h2>Our Projects</h2>
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <ul class="bread-crumb clearfix">
                <li><a href="index.php">Home</a></li>
                <li>Projects</li>
            </ul>
        </div>
    </div>
</section>
<!-- End Page Title -->

<style>
/* ── Projects Section ── */
.pj-section {
    background: #ffffff;
    padding: 88px 0 100px;
}

.pj-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 30px;
    margin-bottom: 48px;
    flex-wrap: wrap;
}

.pj-title {
    font-size: clamp(32px, 3.6vw, 48px);
    font-weight: 800;
    color: #0d1e34;
    line-height: 1.15;
    letter-spacing: -0.6px;
    margin: 0;
    max-width: 460px;
}

.pj-nav {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

.pj-view-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #0d1e34;
    color: #ffffff;
    font-size: 14px;
    font-weight: 700;
    padding: 13px 26px;
    border-radius: 50px;
    text-decoration: none;
    transition: background 0.25s ease;
    letter-spacing: 0.2px;
}
.pj-view-btn:hover { background: #1a6fcc; color: #fff; }

.pj-arrow {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 2px solid #1a6fcc;
    background: transparent;
    color: #1a6fcc;
    font-size: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.22s ease;
    flex-shrink: 0;
}
.pj-arrow:hover { background: #1a6fcc; color: #fff; }

/* ── Swiper ── */
.pj-slider { overflow: hidden; }

.pj-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid rgba(16,35,58,0.09);
    overflow: hidden;
    box-shadow: 0 8px 28px rgba(12,30,54,0.08);
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.pj-card:hover { box-shadow: 0 20px 48px rgba(12,30,54,0.16); transform: translateY(-4px); }

.pj-card-img {
    position: relative;
    overflow: hidden;
}
.pj-card-img img {
    display: block;
    width: 100%;
    height: 300px;
    object-fit: cover;
    transition: transform 0.45s ease;
}
.pj-card:hover .pj-card-img img { transform: scale(1.05); }

.pj-card-arrow {
    position: absolute;
    bottom: 16px;
    right: 16px;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #1a6fcc;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(26,111,204,0.35);
    transition: background 0.2s ease, transform 0.2s ease;
    z-index: 2;
}
.pj-card-arrow:hover { background: #0f5db5; transform: scale(1.1); color: #fff; }

.pj-card-body {
    padding: 20px 22px 24px;
}
.pj-card-title {
    font-size: 18px;
    font-weight: 700;
    color: #0d1e34;
    margin: 0 0 8px;
    line-height: 1.3;
}
.pj-card-location {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: #6b7f96;
    margin: 0;
}
.pj-card-location i { font-size: 12px; color: #1a6fcc; }
.pj-card-tag {
    display: inline-block;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #1a6fcc;
    background: rgba(26,111,204,0.08);
    border: 1px solid rgba(26,111,204,0.2);
    border-radius: 20px;
    padding: 3px 10px;
    margin-bottom: 10px;
}

/* ── Responsive ── */
@media (max-width: 767px) {
    .pj-header { flex-direction: column; align-items: flex-start; }
    .pj-card-img img { height: 230px; }
}
</style>

<?php
$projects = [
    [
        'image'    => 'images/PARK-MANOR-STORAGE.jpg',
        'title'    => 'Park Manor Storage Facility',
        'location' => 'United States',
        'tag'      => 'Commercial',
    ],
    [
        'image'    => 'images/caterpillar.jpg',
        'title'    => 'Caterpillar Business Park',
        'location' => 'North America',
        'tag'      => 'Industrial',
    ],
    [
        'image'    => 'images/The-Watermark-At-Napa-Valley.jpg',
        'title'    => 'The Watermark at Napa Valley',
        'location' => 'Napa Valley, California, USA',
        'tag'      => 'Hospitality',
    ],
    [
        'image'    => 'images/DISTRIBUTION BUILDING.jpg',
        'title'    => 'Distribution Centre',
        'location' => 'United States',
        'tag'      => 'Industrial',
    ],
    [
        'image'    => 'images/Courtyard-Marriott-Santa-Cruz.jpg',
        'title'    => 'Courtyard Marriott',
        'location' => 'Santa Cruz, California, USA',
        'tag'      => 'Hospitality',
    ],
    [
        'image'    => 'images/TRYP-Hotel.jpg',
        'title'    => 'TRYP Hotel',
        'location' => 'United States',
        'tag'      => 'Hospitality',
    ],
    [
        'image'    => 'images/PTAP.jpg',
        'title'    => '1500 MTPD Ammonia Plant',
        'location' => 'Middle East',
        'tag'      => 'Industrial',
    ],
    [
        'image'    => 'images/Chalet-Hotel-Phase-3_Resize1.jpg',
        'title'    => 'Chalet Hotel — Phase 3',
        'location' => 'Europe',
        'tag'      => 'Hospitality',
    ],
];
?>

<!-- Projects Slider -->
<section class="pj-section">
    <div class="auto-container">

        <div class="pj-header">
            <h2 class="pj-title">Landmark Projects<br>We've Delivered</h2>
            <div class="pj-nav">
                <a href="contact.php" class="pj-view-btn">View All Projects</a>
                <button class="pj-arrow" id="pjPrev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
                <button class="pj-arrow" id="pjNext" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>

        <div class="swiper pj-slider" id="pjSwiper">
            <div class="swiper-wrapper">
                <?php foreach ($projects as $p): ?>
                <div class="swiper-slide">
                    <div class="pj-card">
                        <div class="pj-card-img">
                            <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>">
                            <a href="contact.php" class="pj-card-arrow"><i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                        <div class="pj-card-body">
                            <span class="pj-card-tag"><?php echo htmlspecialchars($p['tag']); ?></span>
                            <h3 class="pj-card-title"><?php echo htmlspecialchars($p['title']); ?></h3>
                            <p class="pj-card-location"><i class="fa-solid fa-location-dot"></i><?php echo htmlspecialchars($p['location']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>
<!-- End Projects Slider -->

<script>
window.addEventListener('load', function () {
    if (typeof Swiper === 'undefined') return;

    var swiper = new Swiper('#pjSwiper', {
        slidesPerView: 3,
        spaceBetween: 24,
        loop: true,
        speed: 500,
        autoplay: {
            delay: 1500,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        breakpoints: {
            0:   { slidesPerView: 1, spaceBetween: 16 },
            640: { slidesPerView: 2, spaceBetween: 20 },
            992: { slidesPerView: 3, spaceBetween: 24 },
        },
    });

    document.getElementById('pjPrev').addEventListener('click', function () { swiper.slidePrev(); });
    document.getElementById('pjNext').addEventListener('click', function () { swiper.slideNext(); });
});
</script>

<?php include('footer.php'); ?>
