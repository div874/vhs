<?php include('header.php'); ?>

<style>
/* Nav override — light hero */
.main-header .main-menu .navigation > li > a { color: #0d1e34 !important; }
.main-header .main-menu .navigation > li:hover > a,
.main-header .main-menu .navigation > li.current > a { color: #1a6fcc !important; }
.main-header .mobile-nav-toggler { color: #0d1e34 !important; }
.main-header.fixed-header .main-menu .navigation > li > a { color: #0d1e34 !important; }

:root {
    --c-dark:   #0d1620;
    --c-mid:    #0d1e34;
    --c-blue:   #1a6fcc;
    --c-sky:    #38bdf8;
    --c-orange: #f5892a;
    --c-white:  #eef2f8;
    --c-text:   #b4c1d4;
    --c-copy:   #475a72;
    --c-ink:    #0d1e34;
    --c-line:   rgba(18,38,59,0.12);
}

/* ── Hero ── */
.cr-hero {
    position: relative;
    padding: 110px 0 88px;
    background: #F7F6F3;
    overflow: hidden;
    border-bottom: 1px solid #E5E7EB;
}
.cr-hero-inner {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 48px;
    align-items: center;
    position: relative;
    z-index: 2;
}
.cr-kicker {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    color: var(--main-color);
    margin-bottom: 18px;
}
.cr-kicker::before {
    content: "";
    width: 20px;
    height: 2px;
    background: var(--main-color);
}
.cr-hero h1 {
    margin: 0 0 18px;
    color: #0B1220;
    font-size: clamp(36px, 4.2vw, 58px);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.8px;
}
.cr-hero h1 span { color: var(--c-blue); }
.cr-hero-desc {
    color: #6B7280;
    font-size: 17px;
    line-height: 1.82;
    max-width: 600px;
    margin: 0 0 28px;
}
.cr-hero-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.cr-pill {
    border: 1px solid #D1D5DB;
    color: #374151;
    background: #ffffff;
    border-radius: 999px;
    padding: 9px 16px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.cr-hero-visual {
    background: url('images/about.png') center/cover no-repeat;
    background-color: #E8ECF0;
    border-radius: 20px;
    border: 1px solid #D1D5DB;
    min-height: 380px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 28px rgba(0,0,0,0.08);
}
.cr-hero-visual::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 40%, rgba(7,20,33,0.55));
}
.cr-hero-badge {
    position: absolute;
    bottom: 18px;
    left: 18px;
    right: 18px;
    background: rgba(8,24,41,0.5);
    border: 1px solid rgba(255,255,255,0.22);
    border-radius: 10px;
    padding: 12px 16px;
    color: #e9f4ff;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    z-index: 2;
}

.cr-section-head {
    text-align: center;
    margin-bottom: 50px;
}
.cr-section-head .cr-kicker-dark,
.cr-kicker-dark {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--c-blue);
    margin-bottom: 14px;
}
.cr-section-head .cr-kicker-dark::before,
.cr-kicker-dark::before {
    content: "";
    width: 24px;
    height: 2px;
    background: var(--c-sky);
    display: inline-block;
}
.cr-section-head h2 {
    font-size: 38px;
    color: var(--c-ink);
    margin: 0 0 14px;
    letter-spacing: -0.4px;
    line-height: 1.2;
}
.cr-section-head p {
    font-size: 16px;
    color: var(--c-copy);
    max-width: 640px;
    margin: 0 auto;
    line-height: 1.8;
}

/* ── Open Positions ── */
.cr-positions {
    background: #f4f8fd;
    padding: 88px 0;
    border-top: 1px solid rgba(26,111,204,0.10);
    border-bottom: 1px solid rgba(26,111,204,0.10);
}
.cr-positions .cr-section-head h2 { color: #0d1e34; }
.cr-positions .cr-section-head p { color: #475a72; }
.cr-positions .cr-section-head .cr-kicker-dark { color: #1a6fcc; }
.cr-positions .cr-section-head .cr-kicker-dark::before { background: #1a6fcc; }
.cr-jobs {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}
.cr-job {
    background: #f4f8fd;
    border: 1.5px solid rgba(26,111,204,0.28);
    border-radius: 16px;
    padding: 28px 26px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    transition: all 0.28s ease;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 14px rgba(26,111,204,0.07);
}
.cr-job::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, #1a6fcc, #38bdf8);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease;
}
.cr-job:hover { transform: translateY(-5px); border-color: #1a6fcc; box-shadow: 0 16px 40px rgba(26,111,204,0.20); }
.cr-job:hover::before { transform: scaleX(1); }
.cr-job-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
.cr-job-title { font-size: 19px; font-weight: 700; color: #0d1e34; margin: 0; line-height: 1.3; }
.cr-job-dept {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #1a6fcc;
    background: rgba(26,111,204,0.09);
    border: 1px solid rgba(26,111,204,0.28);
    border-radius: 20px;
    padding: 5px 12px;
    white-space: nowrap;
    flex-shrink: 0;
}
.cr-job-desc { font-size: 14px; color: #475a72; line-height: 1.75; margin: 0; }
.cr-job-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.cr-meta-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #475a72;
    background: rgba(26,111,204,0.06);
    border: 1px solid rgba(26,111,204,0.18);
    border-radius: 8px;
    padding: 5px 10px;
}
.cr-meta-tag i { font-size: 11px; color: #1a6fcc; }
.cr-job-footer { display: flex; align-items: center; justify-content: space-between; margin-top: 4px; }
.cr-apply-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #1a6fcc;
    text-decoration: none;
    letter-spacing: 0.4px;
    transition: gap 0.2s ease;
}
.cr-apply-btn:hover { color: #0f5db5; gap: 12px; }
.cr-apply-btn i { font-size: 11px; }
.cr-job-type {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #475a72;
}

/* ── How to Apply ── */
.cr-apply {
    background: #f4f8fd;
    padding: 80px 0;
    border-top: 1px solid rgba(26,111,204,0.10);
    border-bottom: 1px solid rgba(26,111,204,0.10);
}
.cr-apply-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}
.cr-apply-copy h2 {
    font-size: 36px;
    color: var(--c-ink);
    margin: 0 0 16px;
    letter-spacing: -0.4px;
    line-height: 1.2;
}
.cr-apply-copy p {
    font-size: 15px;
    color: var(--c-copy);
    line-height: 1.85;
    margin: 0 0 28px;
}
.cr-apply-steps {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.cr-apply-step {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    background: #ffffff;
    border: 1px solid rgba(24,128,218,0.14);
    border-radius: 12px;
    padding: 18px 20px;
}
.cr-step-num {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--c-sky), var(--c-blue));
    color: #fff;
    font-size: 14px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.cr-apply-step h4 { margin: 0 0 4px; font-size: 15px; color: var(--c-ink); font-weight: 700; }
.cr-apply-step p { margin: 0; font-size: 13.5px; color: var(--c-copy); line-height: 1.7; }
.cr-cta-box {
    background: #f4f8fd;
    border: 1.5px solid rgba(26,111,204,0.28);
    border-radius: 20px;
    padding: 40px 36px;
    text-align: center;
    box-shadow: 0 4px 14px rgba(26,111,204,0.07);
}
.cr-cta-box h3 { font-size: 26px; color: #0d1e34; margin: 0 0 12px; }
.cr-cta-box p { font-size: 15px; color: #475a72; margin: 0 0 28px; line-height: 1.8; }
.cr-cta-email {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #ffffff;
    font-size: 17px;
    font-weight: 700;
    text-decoration: none;
    background: linear-gradient(135deg, var(--c-blue), #0f5db5);
    border-radius: 50px;
    padding: 14px 32px;
    transition: opacity 0.2s ease, transform 0.2s ease;
}
.cr-cta-email:hover { opacity: 0.88; transform: translateY(-2px); color: #fff; }
.cr-cta-email i { font-size: 16px; }
.cr-cta-note { margin-top: 16px; font-size: 12.5px; color: #475a72; }

/* ── Life at VHS ── */
.cr-life {
    background: #ffffff;
    padding: 150px 0 90px;
}
.cr-life-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 72px;
    align-items: center;
}
.cr-life-copy h2 {
    font-size: 36px;
    color: var(--c-ink);
    margin: 0 0 16px;
    letter-spacing: -0.4px;
    line-height: 1.2;
}
.cr-life-copy p {
    font-size: 15px;
    color: var(--c-copy);
    line-height: 1.85;
    margin: 0 0 20px;
}
.cr-life-values {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 28px;
}
.cr-value-chip {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f4f8ff;
    border: 1px solid rgba(24,128,218,0.14);
    border-radius: 10px;
    padding: 12px 14px;
    font-size: 13px;
    font-weight: 600;
    color: var(--c-ink);
}
.cr-value-chip i { color: var(--c-sky); font-size: 14px; flex-shrink: 0; }
.cr-culture-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}
.cr-culture-stat {
    padding: 36px 28px;
    text-align: center;
    background: #f4f8fd;
    border: 1.5px solid rgba(26,111,204,0.22);
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(26,111,204,0.06);
}
.cr-culture-stat h3 {
    margin: 0 0 8px;
    font-size: 48px;
    font-weight: 800;
    color: var(--c-blue);
    line-height: 1;
    letter-spacing: -1.5px;
}
.cr-culture-stat h3 sup { font-size: 22px; color: var(--c-orange); vertical-align: super; }
.cr-culture-stat p {
    margin: 0;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: var(--c-copy);
}

/* ── Responsive ── */
@media (max-width: 991px) {
    .cr-hero-inner, .cr-life-grid, .cr-apply-grid { grid-template-columns: 1fr; }
    .cr-hero-visual { min-height: 260px; }
    .cr-jobs { grid-template-columns: 1fr; }
    .cr-apply-grid { gap: 36px; }
}
@media (max-width: 767px) {
    .cr-life-values { grid-template-columns: 1fr; }
    .cr-hero h1 { font-size: 34px; }
    .cr-section-head h2, .cr-life-copy h2, .cr-apply-copy h2 { font-size: 28px; }
}
</style>

<!-- Life at VHS -->
<section class="cr-life">
    <div class="auto-container">
        <div class="cr-life-grid">
            <div class="cr-life-copy">
                <span class="cr-kicker-dark">Our Culture</span>
                <h2>Life at VHS Engineering</h2>
                <p>We are a tight-knit team of engineers who take quality seriously and support each other to deliver. You'll work on real global projects from your first week, with senior mentors and structured review processes to help you grow fast.</p>
                <p>We operate across time zones with remote-first flexibility, a flat structure, and a direct line to project leads — no bureaucracy, just good engineering and clear communication.</p>
                <div class="cr-life-values">
                    <div class="cr-value-chip"><i class="fa-solid fa-circle-check"></i> Quality-First Culture</div>
                    <div class="cr-value-chip"><i class="fa-solid fa-circle-check"></i> Remote-Friendly</div>
                    <div class="cr-value-chip"><i class="fa-solid fa-circle-check"></i> Mentorship & Growth</div>
                    <div class="cr-value-chip"><i class="fa-solid fa-circle-check"></i> Global Project Work</div>
                    <div class="cr-value-chip"><i class="fa-solid fa-circle-check"></i> ISO-Certified Processes</div>
                    <div class="cr-value-chip"><i class="fa-solid fa-circle-check"></i> Fast Career Progression</div>
                </div>
            </div>
            <div class="cr-culture-stats">
                <div class="cr-culture-stat">
                    <h3>50<sup>+</sup></h3>
                    <p>Engineering Experts</p>
                </div>
                <div class="cr-culture-stat">
                    <h3>10<sup>+</sup></h3>
                    <p>Countries Served</p>
                </div>
                <div class="cr-culture-stat">
                    <h3>7<sup>+</sup></h3>
                    <p>Years in Business</p>
                </div>
                <div class="cr-culture-stat">
                    <h3>100<sup>+</sup></h3>
                    <p>Projects Delivered</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Life at VHS -->

<!-- Open Positions -->
<section class="cr-positions">
    <div class="auto-container">
        <div class="cr-section-head">
            <div class="cr-kicker-dark">Open Roles</div>
            <h2>Current Openings</h2>
            <p>We're actively hiring across multiple disciplines. If you bring technical depth and a delivery-first mindset, we want to hear from you.</p>
        </div>
        <div class="cr-jobs">

            <div class="cr-job">
                <div class="cr-job-top">
                    <h3 class="cr-job-title">Senior Steel Detailer — Tekla Structures</h3>
                    <span class="cr-job-dept">Detailing</span>
                </div>
                <p class="cr-job-desc">Lead the production of complex shop drawings, GA plans, and erection drawings for multi-storey and industrial steel structures using Tekla Structures.</p>
                <div class="cr-job-meta">
                    <span class="cr-meta-tag"><i class="fa-solid fa-location-dot"></i> Remote / Hybrid</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-briefcase"></i> 4–8 Years Exp.</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-clock"></i> Full-Time</span>
                </div>
                <div class="cr-job-footer">
                    <a href="contact.php" class="cr-apply-btn">Apply Now <i class="fa-solid fa-arrow-right"></i></a>
                    <span class="cr-job-type">Permanent</span>
                </div>
            </div>

            <div class="cr-job">
                <div class="cr-job-top">
                    <h3 class="cr-job-title">BIM Coordinator — Revit / Navisworks</h3>
                    <span class="cr-job-dept">BIM</span>
                </div>
                <p class="cr-job-desc">Manage multi-discipline BIM models, conduct clash detection reviews, and produce LOD 300–400 coordinated structural models for global clients.</p>
                <div class="cr-job-meta">
                    <span class="cr-meta-tag"><i class="fa-solid fa-location-dot"></i> Dombivli, MH / Remote</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-briefcase"></i> 3–6 Years Exp.</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-clock"></i> Full-Time</span>
                </div>
                <div class="cr-job-footer">
                    <a href="contact.php" class="cr-apply-btn">Apply Now <i class="fa-solid fa-arrow-right"></i></a>
                    <span class="cr-job-type">Permanent</span>
                </div>
            </div>

            <div class="cr-job">
                <div class="cr-job-top">
                    <h3 class="cr-job-title">Structural Design Engineer</h3>
                    <span class="cr-job-dept">Design</span>
                </div>
                <p class="cr-job-desc">Perform structural analysis and design of steel-framed buildings to AISC, CISC, BS, and IS codes using StaadPro or ETABS. Prepare calculation packages and design reports.</p>
                <div class="cr-job-meta">
                    <span class="cr-meta-tag"><i class="fa-solid fa-location-dot"></i> Remote</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-briefcase"></i> 3–7 Years Exp.</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-clock"></i> Full-Time</span>
                </div>
                <div class="cr-job-footer">
                    <a href="contact.php" class="cr-apply-btn">Apply Now <i class="fa-solid fa-arrow-right"></i></a>
                    <span class="cr-job-type">Permanent</span>
                </div>
            </div>

            <div class="cr-job">
                <div class="cr-job-top">
                    <h3 class="cr-job-title">Connection Design Engineer</h3>
                    <span class="cr-job-dept">Connections</span>
                </div>
                <p class="cr-job-desc">Design and document bolted and welded steel connections to AISC 360, CISC, and BS 5950 standards. Produce complete calculation packages with drawing markup.</p>
                <div class="cr-job-meta">
                    <span class="cr-meta-tag"><i class="fa-solid fa-location-dot"></i> Remote / Hybrid</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-briefcase"></i> 2–5 Years Exp.</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-clock"></i> Full-Time</span>
                </div>
                <div class="cr-job-footer">
                    <a href="contact.php" class="cr-apply-btn">Apply Now <i class="fa-solid fa-arrow-right"></i></a>
                    <span class="cr-job-type">Permanent</span>
                </div>
            </div>

            <div class="cr-job">
                <div class="cr-job-top">
                    <h3 class="cr-job-title">Pre-Bid Estimator / EstiModeller</h3>
                    <span class="cr-job-dept">Pre-Bid</span>
                </div>
                <p class="cr-job-desc">Build 3D estimation models and generate accurate bill-of-material takeoffs from IFC documents for contractor bid submissions. Experience with Tekla or SDS/2 preferred.</p>
                <div class="cr-job-meta">
                    <span class="cr-meta-tag"><i class="fa-solid fa-location-dot"></i> Remote</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-briefcase"></i> 2–4 Years Exp.</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-clock"></i> Full-Time / Contract</span>
                </div>
                <div class="cr-job-footer">
                    <a href="contact.php" class="cr-apply-btn">Apply Now <i class="fa-solid fa-arrow-right"></i></a>
                    <span class="cr-job-type">Contract / Perm</span>
                </div>
            </div>

            <div class="cr-job">
                <div class="cr-job-top">
                    <h3 class="cr-job-title">Junior Steel Detailer — Entry Level</h3>
                    <span class="cr-job-dept">Detailing</span>
                </div>
                <p class="cr-job-desc">Ideal for fresh graduates or candidates with up to 1 year of experience. You will be trained on Tekla Structures and mentored by senior detailers on live projects.</p>
                <div class="cr-job-meta">
                    <span class="cr-meta-tag"><i class="fa-solid fa-location-dot"></i> Dombivli, MH</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-briefcase"></i> 0–1 Year Exp.</span>
                    <span class="cr-meta-tag"><i class="fa-solid fa-clock"></i> Full-Time</span>
                </div>
                <div class="cr-job-footer">
                    <a href="contact.php" class="cr-apply-btn">Apply Now <i class="fa-solid fa-arrow-right"></i></a>
                    <span class="cr-job-type">Permanent</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- How to Apply -->
<section class="cr-apply">
    <div class="auto-container">
        <div class="cr-apply-grid">
            <div class="cr-apply-copy">
                <span class="cr-kicker-dark">How to Apply</span>
                <h2>Simple 3-Step Application Process</h2>
                <p>We keep our hiring process straightforward. No unnecessary rounds — just a clear evaluation of your technical capability and fit for the role.</p>
                <div class="cr-apply-steps">
                    <div class="cr-apply-step">
                        <div class="cr-step-num">01</div>
                        <div>
                            <h4>Send Your CV</h4>
                            <p>Email your resume and a brief note about the role you're applying for to our HR team at the address below.</p>
                        </div>
                    </div>
                    <div class="cr-apply-step">
                        <div class="cr-step-num">02</div>
                        <div>
                            <h4>Technical Assessment</h4>
                            <p>Shortlisted candidates complete a short technical task relevant to the role — typically 1–2 hours.</p>
                        </div>
                    </div>
                    <div class="cr-apply-step">
                        <div class="cr-step-num">03</div>
                        <div>
                            <h4>Interview & Offer</h4>
                            <p>A final video call with our engineering lead. Successful candidates receive an offer within 5 working days.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cr-cta-box">
                <i class="fa-solid fa-envelope-open-text" style="font-size:42px;color:#38bdf8;margin-bottom:20px;display:block;"></i>
                <h3>Ready to Apply?</h3>
                <p>Send your CV and the role you're interested in. We review every application and respond within 3–5 working days.</p>
                <a href="mailto:careers@vhsengg.com" class="cr-cta-email">
                    <i class="fa-solid fa-paper-plane"></i> careers@vhsengg.com
                </a>
                <p class="cr-cta-note">Don't see your role listed? Send a general application — we hire on an ongoing basis.</p>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php'); ?>
