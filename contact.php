<?php include('header.php'); ?>

<style>
/* Contact page has a light banner — override transparent-header white text to dark */
.main-header:not(.fixed-header) .main-menu .navigation > li > a {
	color: #0d1e34 !important;
}
.main-header:not(.fixed-header) .mobile-nav-toggler {
	color: #0d1e34 !important;
}
</style>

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
					<div class="text">ISO 9001-2015 certified structural steel design and detailing company delivering world-class engineering solutions across diverse project types.</div>
					<ul class="about-sidebar_list">
						<li>Steel Detailing</li>
						<li>BIM Services</li>
						<li>Connection Design</li>
						<li>Structural Design</li>
						<li>Engineering Solutions</li>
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

	<!-- Page Title -->
	<section class="page-title contact-page-title" style="background-image:url('images/contact%20us%20%281%29.png')">
        <div class="auto-container">
			<h2>Contact Us</h2>
			<div class="d-flex justify-content-between align-items-center flex-wrap">
				<ul class="bread-crumb clearfix">
					<li><a href="index.php">Home</a></li>
					<li>Contact Us</li>
				</ul>
				</div>
        </div>
    </section>
    <!-- End Page Title -->
	
	<!-- Contact Three -->
	<section class="contact-three contact-page-section" id="contact">
		<div class="page-top_pattern" style="background-image:url(assets/images/background/pattern-13.png)"></div>
		<div class="auto-container">
			<div class="row clearfix">
				
				<!-- Form Column -->
				<div class="contact-three_form-column col-lg-7 col-md-6 col-sm-12">
					<div class="contact-three_form-outer">
						<!-- Sec Title -->
						<div class="sec-title">
							<div class="sec-title_title">
								Keep In Touch
							</div>
							<h3 class="sec-title_heading">Connect with our <br> engineering team </h3>
						</div>
						
						<!-- Contact Form -->
					<div class="contact-form">
						<form method="post" action="sendemail.php" id="contact-form">
							<div class="row clearfix">
							
								<div class="form-group col-lg-6 col-md-6 col-sm-12">
									<input type="text" name="username" placeholder="First Name" required>
								</div>
								
								<div class="form-group col-lg-6 col-md-6 col-sm-12">
									<input type="text" name="lastname" placeholder="Last Name" required>
								</div>
								
								<div class="form-group col-lg-6 col-md-6 col-sm-12">
									<input type="email" name="email" placeholder="Email address" required>
								</div>
								
								<div class="form-group col-lg-6 col-md-6 col-sm-12">
									<input type="text" name="services" placeholder="Services" required>
								</div>
								
								<div class="form-group col-lg-12 col-md-12 col-sm-12">
									<textarea class="" name="message" placeholder="Your Message"></textarea>
								</div>
								
								<div class="form-group">
									<!-- Button Box -->
									<button class="theme-btn btn-style-three">
										<span class="btn-wrap">
											<span class="text-one">Submit Now <i><img src="assets/images/icons/arrow-1.svg" alt="" /></i></span>
											<span class="text-two">Submit Now <i><img src="assets/images/icons/arrow-1.svg" alt="" /></i></span>
										</span>
									</button>
								</div>
							
							</div>
						</form>
					</div>
						
					</div>
				</div>
				
				<!-- Info Column -->
				<div class="contact-three_info-column col-lg-5 col-md-6 col-sm-12">
					<div class="contact-three_info-outer">
						<h3>Contact <br> Information</h3>
						<div class="contact-info_text">ISO 9001-2015 certified structural steel design and detailing company delivering world-class engineering solutions.</div>

						<!-- Info Block -->
						<div class="contact-info_block">
							<div class="contact-info_block-inner">
								<div class="contact-info_block-icon">
									<i class="fa-classic fa-solid fa-location-dot fa-fw"></i>
								</div>
								<h4>Location</h4>
								<p>Omkar, Unit#301, 3rd floor,<br>Maulana Azad Road, Cross Phadke Road,<br>Subhas Nagar, Dombivli(East),<br>Thane - 421 201, Maharashtra</p>
							</div>
						</div>

						<!-- Info Block -->
						<div class="contact-info_block">
							<div class="contact-info_block-inner">
								<div class="contact-info_block-icon">
									<i class="fa-classic fa-solid fa-phone fa-fw"></i>
								</div>
								<h4>Phone & Email</h4>
								<p>+91 7588639200<br>contact@vhsengg.com</p>
							</div>
						</div>

					</div>
				</div>
				
			</div>
			
		</div>
	</section>
	<!-- End Faq One -->
	
	<!-- Map One -->
	<section class="map-one">
		<div class="auto-container">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.123456789012!2d73.0833!3d19.2167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b9c0c0c0c0c0%3A0x0!2sOmkar%2C%20Unit%23301%2C%203rd%20floor%2C%20Maulana%20Azad%20Road%2C%20Cross%20Phadke%20Road%2C%20Subhas%20Nagar%2C%20Dombivli%28East%29%2C%20Thane%20-%20421%20201%2C%20Maharashtra!5e0!3m2!1sen!2s!4v1634567890123!5m2!1sen!2s" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
	</section>
	<!-- End Map One -->

<style>
.vhs-faq { background: #f4f8fd; padding: 90px 0; border-top: 1px solid rgba(26,111,204,0.10); }
.vhs-faq-grid { display: grid; grid-template-columns: 1fr 1.6fr; gap: 60px; align-items: start; }
.vhs-faq-aside h3 { font-size: 32px; color: #0d1e34; margin: 0 0 16px; }
.vhs-faq-aside p { font-size: 15px; color: #475a72; line-height: 1.8; margin: 0 0 28px; }
.vhs-faq-image { margin-top: 8px; border-radius: 14px; overflow: hidden; border: 1.5px solid rgba(26,111,204,0.28); }
.vhs-faq-image img { width: 100%; height: 420px; object-fit: cover; display: block; }
.vhs-label-faq { display: inline-flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #1a6fcc; margin-bottom: 14px; }
.vhs-label-faq::before { content: ""; width: 24px; height: 2px; background: #1a6fcc; display: inline-block; }
@media (max-width: 991px) { .vhs-faq-grid { grid-template-columns: 1fr; } }
</style>

<!-- FAQ -->
<section class="vhs-faq">
    <div class="auto-container">
        <div class="vhs-faq-grid">
            <div class="vhs-faq-aside">
                <div class="vhs-label-faq">Common Questions</div>
                <h3>Frequently Asked Questions</h3>
                <p>Everything you need to know about working with VHS Engineering — from scope of services to delivery timelines and quality standards.</p>
                <div class="vhs-faq-image">
                    <img src="images/faq_home.png" alt="FAQ support visual" />
                </div>
            </div>
            <div>
                <ul class="accordion-box">
                    <li class="accordion block active-block">
                        <div class="acc-btn active"><div class="icon-outer"><span class="icon fa-classic fa-solid fa-arrow-right fa-fw"></span></div>What services does VHS Engineering provide?</div>
                        <div class="acc-content current"><div class="content"><div class="text">We provide structural design and consultancy, BIM modelling, steel detailing, connection design, EstiModelling and pre-bid support, deputation services, and other engineering solutions — all focused exclusively on the structural steel industry.</div></div></div>
                    </li>
                    <li class="accordion block">
                        <div class="acc-btn"><div class="icon-outer"><span class="icon fa-classic fa-solid fa-arrow-right fa-fw"></span></div>Which design codes and standards do you work to?</div>
                        <div class="acc-content"><div class="content"><div class="text">We work to AISC 360, AISC 341 (seismic), CISC/CSA S16, BS 5950, Eurocode 3 (EN 1993), IS 800, and AS 4100. Our quality processes are certified to ISO 9001-2015.</div></div></div>
                    </li>
                    <li class="accordion block">
                        <div class="acc-btn"><div class="icon-outer"><span class="icon fa-classic fa-solid fa-arrow-right fa-fw"></span></div>What software do you use for steel detailing and BIM?</div>
                        <div class="acc-content"><div class="content"><div class="text">Our primary tools are Tekla Structures, Autodesk Revit, SDS/2, and AutoCAD. We also use StaadPro, ETABS, Navisworks, and Bluebeam Revu depending on project requirements.</div></div></div>
                    </li>
                    <li class="accordion block">
                        <div class="acc-btn"><div class="icon-outer"><span class="icon fa-classic fa-solid fa-arrow-right fa-fw"></span></div>How do you ensure drawing quality and on-time delivery?</div>
                        <div class="acc-content"><div class="content"><div class="text">Every deliverable passes through a structured ISO 9001-2015 quality check including a senior engineer review before submission. We maintain detailed project schedules and communicate proactively on any changes.</div></div></div>
                    </li>
                    <li class="accordion block">
                        <div class="acc-btn"><div class="icon-outer"><span class="icon fa-classic fa-solid fa-arrow-right fa-fw"></span></div>How do I start a project with VHS Engineering?</div>
                        <div class="acc-content"><div class="content"><div class="text">Simply send us your IFC drawings, project specification, and schedule. We'll review the scope, prepare a proposal, and confirm a project timeline — typically within 24 hours of receiving your documents.</div></div></div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- End FAQ -->

<?php include('footer.php'); ?>




