<?php include('header.php'); ?>


	<!-- About Sidebar -->
	<div class="about-sidebar">
		<div class="gradient-layer"></div>
		<!-- Close Button -->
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
					<div class="text">VHS Engineering delivers reliable structural engineering solutions with a strong focus on quality, coordination, and project outcomes.</div>
					<ul class="about-sidebar_list">
<li>Structural Design & Consultancy</li>
<li>BIM Services</li>
<li>Estimodelling & Pre-Bid Services</li>
<li>Connection Design Services</li>
<li>Steel Detailing Services</li>
<li>Deputation Services</li>
<li>Other Engineering Services</li>
</ul>
				</div>
			</div>
			<!-- Social Box -->
			<div class="social-box">
				<a href="https://facebook.com/"><i class="fa-brands fa-facebook-f"></i></a>
				<a href="https://twitter.com/"><i class="fa-brands fa-twitter"></i></a>
				<a href="https://youtube.com/"><i class="fa-brands fa-youtube"></i></a>
				<a href="https://instagram.com/"><i class="fa-brands fa-instagram"></i></a>
			</div>
		</div>
	</div>
	<!-- End About Sidebar -->

<!-- Hero Video Background -->
<section class="hero-video-section">
	<video class="hero-video-bg" autoplay muted loop playsinline>
		<source src="images/background_video/bg.mp4" type="video/mp4">
	</video>
	<div class="hero-overlay"></div>
	<div class="hero-content">
		<div class="auto-container">
			<h1 class="hero-heading">ISO-Certified Steel Detailing Experts<br>Trusted Across 10+ Countries.</h1>
			<a href="about.php" class="hero-btn">About Us</a>
		</div>
	</div>
</section>

<!-- KPI Bar -->
<section class="vhs-kpi-bar">
	<div class="auto-container">
		<div class="vhs-kpi-grid">
			<div class="vhs-kpi-item">
				<h3><span class="kpi-count" data-target="100">0</span><sup>+</sup></h3>
				<p>Projects Delivered</p>
			</div>
			<div class="vhs-kpi-item">
				<h3><span class="kpi-count" data-target="7">0</span><sup>+</sup></h3>
				<p>Years of Excellence</p>
			</div>
			<div class="vhs-kpi-item">
				<h3><span class="kpi-count" data-target="50">0</span><sup>+</sup></h3>
				<p>Expert Engineers</p>
			</div>
			<div class="vhs-kpi-item">
				<h3><span class="kpi-count" data-target="10">0</span><sup>+</sup></h3>
				<p>Countries Served</p>
			</div>
		</div>
	</div>
</section>
<!-- End KPI Bar -->

<style>
.hero-video-section {
	position: relative;
	overflow: hidden;
	width: 100%;
	height: 100vh;
}

.hero-video-bg {
	position: absolute;
	top: 0; left: 0;
	width: 100%; height: 100%;
	object-fit: cover;
	z-index: 0;
	pointer-events: none;
}

.hero-overlay {
	position: absolute;
	inset: 0;
	background: rgba(5, 14, 25, 0.40);
	z-index: 1;
}

.hero-content {
	position: absolute;
	inset: 0;
	z-index: 2;
	display: flex;
	align-items: center;
}

.hero-heading {
	margin: 0 0 36px;
	color: #ffffff;
	font-family: 'Lexend Deca', sans-serif;
	font-size: clamp(38px, 5.2vw, 76px);
	font-weight: 500;
	line-height: 1.12;
	letter-spacing: -0.3px;
	max-width: 1060px;
}

.hero-btn {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	padding: 16px 38px;
	background: #0f2a48;
	color: #ffffff;
	font-size: 16px;
	font-weight: 700;
	border-radius: 50px;
	text-decoration: none;
	letter-spacing: 0.3px;
	transition: background 0.25s ease, transform 0.2s ease;
}

.hero-btn:hover {
	background: #1880da;
	color: #ffffff;
	transform: translateY(-2px);
}

@media (max-width: 767px) {
	.hero-heading {
		font-size: clamp(28px, 7vw, 44px);
		letter-spacing: 0px;
	}
	.hero-btn {
		padding: 14px 28px;
		font-size: 15px;
	}
}

/* KPI Bar */
.vhs-kpi-bar {
	background: #ffffff;
	padding: 60px 0;
	border-bottom: 1px solid rgba(14,90,160,0.08);
}
.vhs-kpi-grid {
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	gap: 0;
}
.vhs-kpi-item {
	text-align: center;
	padding: 20px 24px;
	border-right: 1px solid rgba(14,90,160,0.1);
}
.vhs-kpi-item:last-child { border-right: none; }
.vhs-kpi-item h3 {
	margin: 0 0 10px;
	font-size: clamp(56px, 6vw, 80px);
	font-weight: 800;
	line-height: 1;
	color: var(--vhs-blue);
	letter-spacing: -2px;
}
.vhs-kpi-item h3 sup {
	font-size: 32px;
	color: var(--vhs-orange);
	vertical-align: super;
	letter-spacing: 0;
}
.vhs-kpi-item p {
	margin: 0;
	font-size: 12px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 1.2px;
	color: var(--vhs-text-l);
}
@media (max-width: 767px) {
	.vhs-kpi-grid { grid-template-columns: 1fr 1fr; }
	.vhs-kpi-item { border-right: 0; border-bottom: 1px solid rgba(14,90,160,0.1); padding: 24px 16px; }
	.vhs-kpi-item:nth-child(2n) { border-right: 0; }
	.vhs-kpi-item:nth-last-child(-n+2) { border-bottom: 0; }
}
</style>

<style>
/* ===== HOME PAGE PREMIUM SECTIONS ===== */
:root {
	--vhs-dark:    #0d1620;
	--vhs-darker:  #0a1018;
	--vhs-mid:     #14202e;
	--vhs-light:   #f0f6ff;
	--vhs-border:  rgba(255,255,255,0.09);
	--vhs-border-l: rgba(14,90,160,0.14);
	--vhs-blue:    #1a6fcc;
	--vhs-sky:     #38bdf8;
	--vhs-orange:  #f5892a;
	--vhs-text:    #b4c1d4;
	--vhs-text-l:  #475a72;
	--vhs-head-l:  #0d1e34;
	--vhs-white:   #eef2f8;
}

/* ---- Credibility Bar ---- */
.cred-bar { background: #11202f; border-top: 3px solid var(--vhs-sky); border-bottom: 1px solid rgba(56,189,248,0.15); padding: 0; overflow: hidden; }
.cred-bar-inner { display: flex; align-items: stretch; flex-wrap: wrap; }
.cred-item { display: flex; align-items: center; gap: 10px; padding: 15px 26px; border-right: 1px solid rgba(56,189,248,0.12); flex: 1 1 auto; min-width: 160px; }
.cred-item:last-child { border-right: 0; }
.cred-item i { font-size: 17px; color: var(--vhs-sky); min-width: 20px; text-align: center; }
.cred-item span { font-size: 12.5px; color: #8fa8c8; letter-spacing: 0.2px; line-height: 1.4; }
.cred-item strong { color: #e0ecff; }

.vhs-label { display: inline-flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--vhs-blue); margin-bottom: 14px; }
.vhs-label::before { content: ""; width: 24px; height: 2px; background: var(--vhs-sky); display: inline-block; }

/* ---- Services Grid  (WHITE section) ---- */
.vhs-services { background: #ffffff; padding: 90px 0; border-top: 1px solid rgba(14,90,160,0.08); }
.vhs-section-head { text-align: center; margin-bottom: 50px; }
.vhs-section-head h2 { font-size: 40px; color: var(--vhs-head-l); margin: 10px 0 14px; letter-spacing: -0.4px; }
.vhs-section-head p { font-size: 16px; color: var(--vhs-text-l); max-width: 680px; margin: 0 auto; line-height: 1.8; }
.vhs-services .vhs-label { color: var(--vhs-blue); }
.vhs-services .vhs-label::before { background: var(--vhs-sky); }
.vhs-services-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
.vhs-svc-card { background: #f4f8fd; border: 1.5px solid rgba(26,111,204,0.28); border-radius: 14px; padding: 26px 22px; transition: all 0.3s ease; position: relative; overflow: hidden; }
.vhs-svc-card::after { content: ""; position: absolute; bottom: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, #1a6fcc, #38bdf8); transform: scaleX(0); transform-origin: left; transition: transform 0.35s ease; }
.vhs-svc-card:hover { transform: translateY(-6px); background: #1a6fcc; border-color: #1a6fcc; box-shadow: 0 16px 40px rgba(26,111,204,0.35); }
.vhs-svc-card:hover::after { transform: scaleX(1); }
.vhs-svc-card .num { font-size: 11px; font-weight: 700; letter-spacing: 1.2px; color: #1a6fcc; margin-bottom: 14px; transition: color 0.3s; }
.vhs-svc-card:hover .num { color: rgba(255,255,255,0.75); }
.vhs-svc-card .icon { width: 46px; height: 46px; background: rgba(26,111,204,0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 14px; transition: background 0.3s; }
.vhs-svc-card:hover .icon { background: rgba(255,255,255,0.18); }
.vhs-svc-card .icon img { width: 24px; height: 24px; }
.vhs-svc-card h4 { font-size: 17px; color: #0d1e34; margin: 0 0 8px; line-height: 1.3; transition: color 0.3s; }
.vhs-svc-card:hover h4 { color: #ffffff; }
.vhs-svc-card p { font-size: 13.5px; color: #475a72; margin: 0 0 16px; line-height: 1.7; transition: color 0.3s; }
.vhs-svc-card:hover p { color: rgba(255,255,255,0.85); }
.vhs-svc-card a.svc-link { font-size: 12px; font-weight: 700; color: #1a6fcc; text-decoration: none; letter-spacing: 0.5px; display: flex; align-items: center; gap: 6px; transition: color 0.3s; }
.vhs-svc-card:hover a.svc-link { color: #ffffff; }
.vhs-svc-card a.svc-link i { font-size: 10px; transition: transform 0.25s; }
.vhs-svc-card:hover a.svc-link i { transform: translateX(4px); }

/* ---- Process  (SKY-BLUE LIGHT section) ---- */
.vhs-process { background: linear-gradient(160deg, #e8f4ff 0%, #dceeff 100%); padding: 90px 0; border-top: 1px solid rgba(56,189,248,0.18); border-bottom: 1px solid rgba(56,189,248,0.18); }
.vhs-process .vhs-section-head h2 { color: var(--vhs-head-l); }
.vhs-process .vhs-section-head p { color: var(--vhs-text-l); }
.vhs-process .vhs-label { color: var(--vhs-blue); }
.vhs-process .vhs-label::before { background: var(--vhs-sky); }
.vhs-process-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; position: relative; margin-top: 50px; }
.vhs-process-steps::before { content: ""; position: absolute; top: 38px; left: 12.5%; right: 12.5%; height: 2px; background: linear-gradient(90deg, transparent, var(--vhs-sky), var(--vhs-blue), var(--vhs-sky), transparent); z-index: 0; }
.vhs-step { text-align: center; padding: 0 16px; position: relative; z-index: 1; }
.vhs-step-num { width: 76px; height: 76px; border-radius: 50%; background: linear-gradient(135deg, var(--vhs-sky), var(--vhs-blue)); border: none; box-shadow: 0 6px 24px rgba(56,189,248,0.35); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 22px; font-weight: 800; color: #fff; }
.vhs-step h4 { font-size: 17px; color: var(--vhs-head-l); margin: 0 0 8px; }
.vhs-step p { font-size: 13.5px; color: var(--vhs-text-l); line-height: 1.7; margin: 0; }


/* ---- Standards & Software  (WHITE section) ---- */
.vhs-standards { background: #ffffff; padding: 80px 0; border-top: 1px solid rgba(14,90,160,0.1); }
.vhs-std-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: start; }
.vhs-std-panel { background: var(--vhs-light); border: 1px solid var(--vhs-border-l); border-radius: 16px; padding: 30px 28px; }
.vhs-std-panel h3 { font-size: 20px; color: var(--vhs-head-l); margin: 0 0 18px; padding-bottom: 14px; border-bottom: 2px solid var(--vhs-sky); display: inline-block; }
.vhs-std-tags { display: flex; flex-wrap: wrap; gap: 10px; }
.vhs-std-tag { padding: 8px 16px; border: 1px solid rgba(26,111,204,0.2); border-radius: 8px; font-size: 13px; font-weight: 600; color: var(--vhs-text-l); background: #ffffff; letter-spacing: 0.3px; }
.vhs-std-tag.primary { border-color: var(--vhs-sky); background: rgba(56,189,248,0.08); color: var(--vhs-blue); }
.vhs-standards .vhs-section-head h2 { color: var(--vhs-head-l); }
.vhs-standards .vhs-section-head p { color: var(--vhs-text-l); }
.vhs-standards .vhs-label { color: var(--vhs-blue); }
.vhs-standards .vhs-label::before { background: var(--vhs-sky); }

/* ---- Stats CTA  (DARK with sky accents) ---- */
.vhs-stats-cta { background: #f4f8fd; padding: 80px 0; border-top: 1px solid rgba(26,111,204,0.10); border-bottom: 1px solid rgba(26,111,204,0.10); }
.vhs-stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 60px; }
.vhs-stat { text-align: center; padding: 28px 16px; border-radius: 14px; background: #ffffff; border: 1.5px solid rgba(26,111,204,0.28); position: relative; overflow: hidden; box-shadow: 0 4px 14px rgba(26,111,204,0.07); }
.vhs-stat::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, #1a6fcc, #38bdf8); }
.vhs-stat h3 { margin: 0; font-size: 46px; line-height: 1; color: #1a6fcc; }
.vhs-stat h3 sup { font-size: 22px; color: #f5892a; }
.vhs-stat p { margin: 10px 0 0; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; color: #475a72; }
.vhs-cta-banner { background: linear-gradient(90deg, rgba(56,189,248,0.12), rgba(26,111,204,0.18)); border: 1px solid rgba(56,189,248,0.25); border-radius: 16px; padding: 40px 50px; display: flex; align-items: center; justify-content: space-between; gap: 30px; flex-wrap: wrap; }
.vhs-cta-banner h3 { font-size: 28px; color: var(--vhs-head-l); margin: 0 0 6px; }
.vhs-cta-banner p { font-size: 15px; color: var(--vhs-text-l); margin: 0; max-width: 560px; }

/* ---- Testimonials  (LIGHT section) ---- */
.vhs-testimonials { background: linear-gradient(180deg, #f3f6fb 0%, #ecf2f9 100%); padding: 90px 0; border-top: 1px solid rgba(56,189,248,0.15); }
.vhs-testimonials .vhs-section-head h2 { color: var(--vhs-head-l); }
.vhs-testimonials .vhs-section-head p { color: var(--vhs-text-l); max-width: 760px; margin-left: auto; margin-right: auto; }
.vhs-testimonials .vhs-label { color: var(--vhs-blue); }
.vhs-testimonials .vhs-label::before { background: var(--vhs-sky); }
.vhs-testimonials .testimonial-one_carousel { max-width: 980px; margin: 42px auto 0; }
.vhs-testimonials .testimonial-block_one-inner { position: relative; background: #ffffff; border: 1px solid rgba(16,35,58,0.1); border-radius: 20px; padding: 52px 56px 36px; box-shadow: 0 18px 36px rgba(16,35,58,0.12); }
.vhs-testimonials .testimonial-block_one-inner::before { content: "\201C"; position: absolute; top: 14px; left: 22px; font-size: 66px; line-height: 1; font-weight: 700; color: rgba(24,128,218,0.2); }
.vhs-testimonials .testimonial-block_one-text { font-size: 34px; line-height: 1.32; letter-spacing: -0.01em; font-weight: 700; color: #111827; margin: 0 0 24px; }
.vhs-testimonials .testimonial-block_one-designation { display: inline-flex; flex-direction: column; gap: 2px; padding-top: 16px; border-top: 1px solid rgba(16,35,58,0.14); font-size: 24px; line-height: 1.3; font-weight: 700; color: #0f172a; }
.vhs-testimonials .testimonial-block_one-designation span { font-size: 17px; line-height: 1.5; font-weight: 500; color: #64748b; }
.vhs-testimonials .single-item_carousel-pagination { position: static; margin-top: 24px; text-align: center; }
.vhs-testimonials .single-item_carousel-pagination .swiper-pagination-bullet { width: 9px; height: 9px; background: rgba(16,35,58,0.28); opacity: 1; margin: 0 4px; }
.vhs-testimonials .single-item_carousel-pagination .swiper-pagination-bullet-active { width: 24px; border-radius: 999px; background: #1880da; }


/* ---- Responsive ---- */
@media (max-width: 1199px) {
	.vhs-services-grid { grid-template-columns: repeat(3, 1fr); }
	.vhs-std-grid { gap: 24px; }
}
@media (max-width: 991px) {
	.vhs-std-grid { grid-template-columns: 1fr; }
	.vhs-services-grid { grid-template-columns: repeat(2, 1fr); }
	.vhs-process-steps { grid-template-columns: repeat(2, 1fr); gap: 30px; }
	.vhs-process-steps::before { display: none; }
	.vhs-stats-grid { grid-template-columns: repeat(2, 1fr); }
	.vhs-cta-banner { flex-direction: column; text-align: center; padding: 30px; }
	.vhs-testimonials .testimonial-block_one-inner { padding: 44px 28px 30px; }
	.vhs-testimonials .testimonial-block_one-text { font-size: 30px; }
	.vhs-testimonials .testimonial-block_one-designation { font-size: 21px; }
	.vhs-testimonials .testimonial-block_one-designation span { font-size: 15px; }
}
@media (max-width: 767px) {
	.vhs-services-grid { grid-template-columns: 1fr; }
	.vhs-process-steps { grid-template-columns: 1fr; }
	.vhs-stats-grid { grid-template-columns: repeat(2, 1fr); }
	.vhs-img-mosaic { grid-template-columns: 1fr; grid-template-rows: auto; }
	.vhs-img-mosaic .main-img { grid-row: auto; }
	.cred-item { min-width: 50%; }
	.vhs-section-head h2 { font-size: 30px; }
	.vhs-testimonials .testimonial-one_carousel { margin-top: 34px; }
	.vhs-testimonials .testimonial-block_one-inner { padding: 34px 18px 22px; border-radius: 14px; }
	.vhs-testimonials .testimonial-block_one-inner::before { top: 8px; left: 14px; font-size: 44px; }
	.vhs-testimonials .testimonial-block_one-text { font-size: 20px; line-height: 1.45; margin-bottom: 16px; }
	.vhs-testimonials .testimonial-block_one-designation { font-size: 18px; padding-top: 10px; }
	.vhs-testimonials .testimonial-block_one-designation span { font-size: 13px; }
}
</style>



	<!-- Services Grid -->
	<section class="vhs-services">
		<div class="auto-container">
			<div class="vhs-section-head">
				<div class="vhs-label" style="justify-content:center;">Our Capabilities</div>
				<h2>Complete Structural Steel Engineering Services</h2>
				<p>From pre-bid estimation to fabrication-ready shop drawings, every service we offer is purpose-built for the steel detailing and structural engineering industry.</p>
			</div>
			<div class="vhs-services-grid">
				<div class="vhs-svc-card">
					<div class="num">01 &mdash; DESIGN</div>
					<div class="icon"><img src="assets/images/icons/service-1.svg" alt="Structural Design" /></div>
					<h4>Structural Design &amp; Consultancy</h4>
					<p>Code-compliant structural analysis and design for steel-framed buildings and industrial structures. AISC, CISC, BS &amp; IS standards.</p>
					<a href="structural-design-and-consultancy.php" class="svc-link">Explore Service <i class="fa-solid fa-arrow-right"></i></a>
				</div>
				<div class="vhs-svc-card">
					<div class="num">02 &mdash; BIM</div>
					<div class="icon"><img src="assets/images/icons/service-2.svg" alt="BIM Services" /></div>
					<h4>BIM Services</h4>
					<p>3D information models in Tekla &amp; Revit for clash detection, multi-discipline coordination, and LOD 300–500 deliverables.</p>
					<a href="bim-services.php" class="svc-link">Explore Service <i class="fa-solid fa-arrow-right"></i></a>
				</div>
				<div class="vhs-svc-card">
					<div class="num">03 &mdash; DETAILING</div>
					<div class="icon"><img src="assets/images/icons/service-5.svg" alt="Steel Detailing" /></div>
					<h4>Steel Detailing Services</h4>
					<p>Accurate anchor plans, general arrangement drawings, shop drawings, and erection drawings for complex structural steel projects.</p>
					<a href="Steel-Detailing-Services.php" class="svc-link">Explore Service <i class="fa-solid fa-arrow-right"></i></a>
				</div>
				<div class="vhs-svc-card">
					<div class="num">04 &mdash; CONNECTIONS</div>
					<div class="icon"><img src="assets/images/icons/service-4.svg" alt="Connection Design" /></div>
					<h4>Connection Design Services</h4>
					<p>Engineered bolted and welded connection designs validated against AISC 360, CISC, and BS 5950 with complete calculation packages.</p>
					<a href="Connection-Design-Services.php" class="svc-link">Explore Service <i class="fa-solid fa-arrow-right"></i></a>
				</div>
				<div class="vhs-svc-card">
					<div class="num">05 &mdash; PRE-BID</div>
					<div class="icon"><img src="assets/images/icons/service-3.svg" alt="EstiModelling" /></div>
					<h4>EstiModelling &amp; Pre-Bid</h4>
					<p>3D estimation models and bill-of-material takeoffs that give contractors accurate, bid-winning quantities before project award.</p>
					<a href="Estimodelling-and-Pre-Bid-Services.php" class="svc-link">Explore Service <i class="fa-solid fa-arrow-right"></i></a>
				</div>
				<div class="vhs-svc-card">
					<div class="num">06 &mdash; DEPUTATION</div>
					<div class="icon"><img src="assets/images/icons/service-6.svg" alt="Deputation" /></div>
					<h4>Deputation Services</h4>
					<p>Dedicated steel detailers and engineers embedded in your team — on-site or remote — to scale capacity without overhead.</p>
					<a href="Deputation-Services.php" class="svc-link">Explore Service <i class="fa-solid fa-arrow-right"></i></a>
				</div>
				<div class="vhs-svc-card" style="grid-column: span 2;">
					<div class="num">07 &mdash; ADDITIONAL</div>
					<div class="icon"><img src="assets/images/icons/service-1.svg" alt="Other Services" /></div>
					<h4>Other Engineering Services</h4>
					<p>Plate nesting, stud layout drawings, anchor bolt plans, erection sequence planning, and custom engineering drafting tailored to fabricator needs.</p>
					<a href="Other-Engineering-Services.php" class="svc-link">Explore Service <i class="fa-solid fa-arrow-right"></i></a>
				</div>
			</div>
		</div>
	</section>
	<!-- End Services Grid -->

	<!-- Delivery Process -->



	<!-- CTA -->
	<section class="vhs-stats-cta">
		<div class="auto-container">
			<div class="vhs-cta-banner">
				<div>
					<h3>Ready to Start Your Next Steel Project?</h3>
					<p>Share your IFC drawings and project scope — we'll send a tailored proposal within 24 hours.</p>
				</div>
				<div style="display:flex;gap:16px;flex-wrap:wrap;align-items:center;">
					<a href="contact.php" class="theme-btn btn-style-two">
						<span class="btn-wrap">
							<span class="text-one">Get a Free Quote</span>
							<span class="text-two">Get a Free Quote</span>
						</span>
					</a>
					<a href="tel:+917588639200" style="display:flex;align-items:center;gap:10px;color:var(--vhs-head-l);text-decoration:none;font-weight:600;font-size:15px;">
						<span style="width:42px;height:42px;background:rgba(70,144,255,0.15);border:1px solid rgba(70,144,255,0.4);border-radius:50%;display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-phone" style="color:#4690ff;"></i></span>
						+91 7588639200
					</a>
				</div>
			</div>
		</div>
	</section>
	<!-- End Stats + CTA -->

	<!-- Testimonials -->
	<section class="vhs-testimonials">
		<div class="auto-container">
			<div class="vhs-section-head">
				<div class="vhs-label" style="justify-content:center;">Client Feedback</div>
				<h2>What Our Clients Say</h2>
				<p>Trusted by fabricators, contractors, and engineering firms across North America, Europe, Australia, and the Middle East.</p>
			</div>
			<div class="testimonial-one_carousel" style="margin-top:40px;">
				<div class="single-item_carousel swiper-container">
					<div class="swiper-wrapper">
						<div class="swiper-slide">
							<div class="testimonial-block_one">
								<div class="testimonial-block_one-inner">
									<div class="testimonial-block_one-text">"They know their business and their approach — professional efforts and manner of doing business works well as a team player with the owners and their other consultants."</div>
									<div class="testimonial-block_one-designation">Ralph Adams <span>Assistant Project Manager, Steel Fabrication</span></div>
								</div>
							</div>
						</div>
						<div class="swiper-slide">
							<div class="testimonial-block_one">
								<div class="testimonial-block_one-inner">
									<div class="testimonial-block_one-text">"VHS Engineering delivered extremely accurate shop drawings on a very tight schedule. Their BIM coordination caught critical clashes before fabrication — saving us significant rework cost."</div>
									<div class="testimonial-block_one-designation">David Mitchell <span>Senior Structural Engineer, Commercial Developer</span></div>
								</div>
							</div>
						</div>
						<div class="swiper-slide">
							<div class="testimonial-block_one">
								<div class="testimonial-block_one-inner">
									<div class="testimonial-block_one-text">"The EstiModelling service helped us win a major industrial bid. The quantity takeoff was detailed, accurate, and submitted well ahead of the tender deadline."</div>
									<div class="testimonial-block_one-designation">Sarah Chen <span>Estimating Manager, Steel Contractor</span></div>
								</div>
							</div>
						</div>
					</div>
					<div class="single-item_carousel-pagination"></div>
				</div>
			</div>
		</div>
	</section>
	<!-- End Testimonials -->

<script>
(function () {
    var counters = document.querySelectorAll('.kpi-count');
    var started = false;

    function animateCount(el) {
        var target = parseInt(el.getAttribute('data-target'), 10);
        var duration = 1800;
        var start = null;
        function step(ts) {
            if (!start) start = ts;
            var progress = Math.min((ts - start) / duration, 1);
            var ease = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(ease * target);
            if (progress < 1) requestAnimationFrame(step);
            else el.textContent = target;
        }
        requestAnimationFrame(step);
    }

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting && !started) {
                started = true;
                counters.forEach(animateCount);
            }
        });
    }, { threshold: 0.4 });

    var section = document.querySelector('.vhs-kpi-bar');
    if (section) observer.observe(section);
})();
</script>

<?php include('footer.php'); ?>
