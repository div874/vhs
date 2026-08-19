<?php include('header.php'); ?>

<style>
/* ── Fabrication page — nav overrides (light hero) ── */
.main-header .main-menu .navigation > li > a {
    color: #0d1e34 !important;
    font-family: 'Manrope', 'Lexend Deca', sans-serif;
    font-weight: 600;
    letter-spacing: 0.2px;
}
.main-header .main-menu .navigation > li:hover > a,
.main-header .main-menu .navigation > li.current > a {
    color: #1a6fcc !important;
}
.main-header .mobile-nav-toggler {
    color: #0d1e34 !important;
}
.main-header.fixed-header .main-menu .navigation > li > a {
    color: #0d1e34 !important;
}

/* ── Variables ── */
:root {
    --fb-dark:  #0d1620;
    --fb-mid:   #0d1e34;
    --fb-blue:  #1a6fcc;
    --fb-sky:   #38bdf8;
    --fb-ink:   #0d1e34;
    --fb-copy:  #475a72;
    --fb-light: #f8faff;
    --fb-line:  rgba(18,38,59,0.10);
    --fb-text:  #b4c1d4;
}

/* ── Banner ── */
.fb-banner {
    background: #ffffff;
    padding: 100px 0 84px;
    position: relative;
    overflow: hidden;
    border-bottom: 1px solid rgba(26,111,204,0.10);
}
.fb-banner-inner {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 56px;
    align-items: center;
    position: relative;
    z-index: 2;
}
.fb-eyebrow {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--main-color);
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}
.fb-eyebrow::before { content: ""; width: 28px; height: 1px; background: var(--main-color); }
.fb-banner h1 {
    margin: 0 0 20px;
    color: #0B1220;
    font-size: clamp(36px, 4vw, 56px);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.8px;
}
.fb-banner h1 em { font-style: normal; color: var(--fb-blue); }
.fb-banner-desc {
    color: #6B7280;
    font-size: 16px;
    line-height: 1.85;
    max-width: 560px;
    margin: 0 0 30px;
}
.fb-banner-tags { display: flex; flex-wrap: wrap; gap: 10px; }
.fb-tag {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #374151;
    background: #ffffff;
    border: 1px solid #D1D5DB;
    border-radius: 4px;
    padding: 6px 12px;
}
.fb-banner-img {
    background: url('images/about.png') center/cover no-repeat;
    background-color: #E8ECF0;
    border-radius: 12px;
    min-height: 380px;
    position: relative;
    overflow: hidden;
    border: 1px solid #D1D5DB;
}
.fb-banner-img::after {
    content: "Precision Fabrication Engineering — Delivered Globally";
    position: absolute;
    bottom: 0; left: 0; right: 0;
    background: linear-gradient(0deg, rgba(5,14,25,0.65), transparent);
    padding: 28px 24px 18px;
    color: rgba(255,255,255,0.85);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* ── Shared ── */
.fb-sec { padding: 84px 0; }
.fb-sec.alt { background: var(--fb-light); }
.fb-sec.dark { background: var(--fb-dark); }
.fb-sec.mid { background: var(--fb-mid); }

.fb-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--fb-blue);
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
}
.fb-label::before { content: ""; width: 28px; height: 1px; background: var(--fb-sky); }
.fb-label.light { color: var(--fb-sky); }
.fb-label.light::before { background: var(--fb-sky); }

.fb-h2 {
    font-size: clamp(28px, 3vw, 40px);
    font-weight: 800;
    color: var(--fb-ink);
    margin: 0 0 14px;
    letter-spacing: -0.5px;
    line-height: 1.18;
}
.fb-h2.light { color: #eef2f8; }
.fb-lead {
    font-size: 16px;
    color: var(--fb-copy);
    line-height: 1.85;
    max-width: 680px;
    margin: 0;
}
.fb-lead.light { color: var(--fb-text); }

/* ── Intro ── */
.fb-intro-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 72px;
    align-items: start;
}
.fb-intro-body p {
    font-size: 15.5px;
    color: var(--fb-copy);
    line-height: 1.9;
    margin: 0 0 18px;
}
.fb-intro-body p:last-child { margin: 0; }
.fb-blockquote {
    border-left: 3px solid var(--fb-blue);
    padding: 14px 0 14px 22px;
    margin: 28px 0 0;
    font-size: 15px;
    color: var(--fb-ink);
    font-weight: 600;
    line-height: 1.75;
}
.fb-scope-list {
    list-style: none;
    padding: 0;
    margin: 24px 0 0;
    display: flex;
    flex-direction: column;
    gap: 0;
}
.fb-scope-list li {
    font-size: 14.5px;
    color: var(--fb-copy);
    line-height: 1.7;
    padding: 12px 0;
    border-bottom: 1px solid var(--fb-line);
    display: flex;
    gap: 12px;
}
.fb-scope-list li:first-child { border-top: 1px solid var(--fb-line); }
.fb-scope-list li strong { color: var(--fb-ink); font-weight: 700; min-width: 200px; flex-shrink: 0; }

/* ── Deliverables ── */
.fb-deliver-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-top: 48px;
}
.fb-deliver-item {
    padding: 32px 28px;
    background: #f4f8fd;
    border: 1.5px solid rgba(26,111,204,0.28);
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(26,111,204,0.07);
    transition: all 0.25s ease;
}
.fb-deliver-item:hover {
    border-color: #1a6fcc;
    box-shadow: 0 8px 24px rgba(26,111,204,0.16);
    transform: translateY(-4px);
}
.fb-deliver-num {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    color: #1a6fcc;
    margin-bottom: 12px;
}
.fb-deliver-item h4 {
    font-size: 16px;
    color: #0d1e34;
    margin: 0 0 10px;
    font-weight: 700;
}
.fb-deliver-item p { font-size: 13.5px; color: #475a72; line-height: 1.72; margin: 0; }

/* ── Infra + Quality ── */
.fb-iq-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: start;
}
.fb-iq-head {
    padding-bottom: 18px;
    border-bottom: 1px solid var(--fb-line);
    margin-bottom: 28px;
}
.fb-iq-head h3 { font-size: 22px; color: var(--fb-ink); margin: 0; font-weight: 700; }
.fb-detail-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
}
.fb-detail-list li {
    font-size: 14px;
    color: var(--fb-copy);
    line-height: 1.7;
    padding: 11px 0;
    border-bottom: 1px solid var(--fb-line);
    display: flex;
    gap: 10px;
}
.fb-detail-list li:last-child { border-bottom: 0; }
.fb-detail-list li strong { color: var(--fb-ink); font-weight: 700; min-width: 180px; flex-shrink: 0; }


/* ── CTA ── */
.fb-cta {
    background: #ffffff;
    padding: 80px 0;
    border-top: 1px solid var(--fb-line);
}
.fb-cta-inner {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 48px;
    align-items: center;
}
.fb-cta-inner h2 { font-size: 32px; color: var(--fb-ink); margin: 0 0 10px; font-weight: 800; letter-spacing: -0.4px; }
.fb-cta-inner p { font-size: 15px; color: var(--fb-copy); margin: 0; line-height: 1.75; max-width: 560px; }
.fb-cta-btns { display: flex; gap: 14px; align-items: center; flex-shrink: 0; flex-wrap: wrap; }
.fb-btn-primary {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--fb-ink);
    color: #fff; font-size: 14px; font-weight: 700;
    padding: 14px 28px; border-radius: 6px; text-decoration: none;
    letter-spacing: 0.2px; transition: background 0.22s ease;
}
.fb-btn-primary:hover { background: var(--fb-blue); color: #fff; }
.fb-btn-outline {
    display: inline-flex; align-items: center; gap: 8px;
    background: transparent; border: 1.5px solid rgba(13,30,52,0.25);
    color: var(--fb-ink); font-size: 14px; font-weight: 700;
    padding: 13px 24px; border-radius: 6px; text-decoration: none;
    transition: border-color 0.22s ease, color 0.22s ease;
}
.fb-btn-outline:hover { border-color: var(--fb-blue); color: var(--fb-blue); }

/* ── Responsive ── */
@media (max-width: 991px) {
    .fb-banner-inner, .fb-intro-grid, .fb-iq-grid, .fb-cta-inner { grid-template-columns: 1fr; }
    .fb-deliver-grid { grid-template-columns: 1fr 1fr; }
    .fb-banner-img { min-height: 260px; }
    .fb-scope-list li strong { min-width: 140px; }
    .fb-std-grid { gap: 36px; }
    .fb-cta-btns { justify-content: flex-start; }
}
@media (max-width: 767px) {
    .fb-deliver-grid { grid-template-columns: 1fr; }
    .fb-scope-list li { flex-direction: column; gap: 4px; }
    .fb-scope-list li strong { min-width: unset; }
    .fb-detail-list li strong { min-width: 130px; }
    .fb-sec { padding: 60px 0; }
}
</style>

<!-- Banner -->
<section class="fb-banner">
    <div class="auto-container">
        <div class="fb-banner-inner">
            <div>
                <div class="fb-eyebrow">Fabrication Support</div>
                <h1>Structural Steel<br><em>Fabrication Support</em></h1>
                <p class="fb-banner-desc">VHS Engineering provides complete fabrication support services — precision shop drawings, coordinated BIM models, connection design, and pre-bid estimation — purpose-built to keep fabrication moving on schedule and to standard.</p>
                <div class="fb-banner-tags">
                    <span class="fb-tag">Shop Drawings</span>
                    <span class="fb-tag">BIM Models</span>
                    <span class="fb-tag">Connection Design</span>
                    <span class="fb-tag">ISO 9001-2015</span>
                </div>
            </div>
            <div class="fb-banner-img" aria-hidden="true"></div>
        </div>
    </div>
</section>

<!-- Intro -->
<section class="fb-sec">
    <div class="auto-container">
        <div class="fb-intro-grid">
            <div>
                <div class="fb-label">About Our Service</div>
                <h2 class="fb-h2">Engineering Support Designed for Fabricators</h2>
                <div class="fb-intro-body">
                    <p>VHS Engineering partners directly with structural steel fabricators to deliver the technical documentation they need — on time, to code, and ready for the shop floor. Our team understands fabrication workflows from the inside, which means our outputs minimise rework, reduce RFIs, and support faster production cycles.</p>
                    <p>We work to AISC, CISC, BS, and IS standards and use Tekla Structures, SDS/2, Revit, and AutoCAD to produce fully coordinated fabrication packages. Every deliverable passes through a structured ISO 9001-2015 quality review before submission.</p>
                    <div class="fb-blockquote">Our primary focus is on achieving total client satisfaction — delivering projects on time, within budget, and with the highest quality standards.</div>
                </div>
            </div>
            <div>
                <div class="fb-label">Fabrication Scope</div>
                <h2 class="fb-h2">What We Do</h2>
                <ul class="fb-scope-list">
                    <li><strong>Structural Steel Buildings</strong>Multi-storey, portal frames, mezzanines, canopies</li>
                    <li><strong>Industrial Structures</strong>Platforms, pipe racks, equipment supports, walkways</li>
                    <li><strong>Misc. Steel Fabrication</strong>Stairs, handrails, ladders, grating, secondary steelwork</li>
                    <li><strong>Special Steel Applications</strong>Large-span trusses, transfer beams, moment frames</li>
                    <li><strong>Hospitality &amp; Mixed-Use</strong>Complex architectural steel and feature structures</li>
                    <li><strong>New Product Development</strong>Structural detailing for prototype and custom fabrication</li>
                    <li><strong>Pre-engineered Buildings</strong>PEB primary and secondary framing details</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Deliverables -->
<section class="fb-sec" style="background:#f4f8fd; border-top:1px solid rgba(26,111,204,0.10); border-bottom:1px solid rgba(26,111,204,0.10);">
    <div class="auto-container">
        <div class="fb-label">Deliverables</div>
        <h2 class="fb-h2">Fabrication-Ready Deliverables</h2>
        <p class="fb-lead">Every output is coordinated, code-checked, and formatted to your fabrication shop's requirements.</p>
        <div class="fb-deliver-grid">
            <div class="fb-deliver-item">
                <div class="fb-deliver-num">01</div>
                <h4>Shop Drawings &amp; GA Plans</h4>
                <p>Anchor bolt plans, general arrangement drawings, member schedules, and connection details formatted for direct use on the shop floor.</p>
            </div>
            <div class="fb-deliver-item">
                <div class="fb-deliver-num">02</div>
                <h4>3D BIM Models</h4>
                <p>Fully coordinated Tekla Structures or Revit models at LOD 300–400, with clash detection and multi-discipline interface management.</p>
            </div>
            <div class="fb-deliver-item">
                <div class="fb-deliver-num">03</div>
                <h4>Connection Design Packages</h4>
                <p>Engineered bolted and welded connections to AISC 360, CISC, and BS 5950 with complete calculation packs and drawing markups.</p>
            </div>
            <div class="fb-deliver-item">
                <div class="fb-deliver-num">04</div>
                <h4>Bill of Materials &amp; MTO</h4>
                <p>Accurate material take-offs and BOMs extracted directly from 3D models, suitable for procurement, cutting lists, and bid submissions.</p>
            </div>
            <div class="fb-deliver-item">
                <div class="fb-deliver-num">05</div>
                <h4>Erection Drawings</h4>
                <p>Mark plans, erection sequences, and installation details that guide on-site steel erection safely and efficiently.</p>
            </div>
            <div class="fb-deliver-item">
                <div class="fb-deliver-num">06</div>
                <h4>Pre-Bid Estimation Models</h4>
                <p>EstiModelling and quantity takeoffs from IFC drawings to support accurate, competitive bid submissions before project award.</p>
            </div>
        </div>
    </div>
</section>

<!-- Infrastructure + Quality -->
<section class="fb-sec alt">
    <div class="auto-container">
        <div class="fb-iq-grid">
            <div>
                <div class="fb-label">Our Setup</div>
                <div class="fb-iq-head"><h3>Engineering Infrastructure</h3></div>
                <ul class="fb-detail-list">
                    <li><strong>Team Size</strong>50+ engineers and detailers across multiple disciplines</li>
                    <li><strong>Tekla Structures</strong>Full commercial licence — multi-user environment</li>
                    <li><strong>Autodesk Suite</strong>Revit, AutoCAD, Navisworks — current versions</li>
                    <li><strong>SDS/2</strong>Dedicated connection design and detailing platform</li>
                    <li><strong>StaadPro / ETABS</strong>Structural analysis and design software</li>
                    <li><strong>Project Management</strong>Structured scheduling, revision control, and RFI tracking</li>
                    <li><strong>Capacity</strong>150+ drawings per month delivery capability</li>
                </ul>
            </div>
            <div>
                <div class="fb-label">Quality Assurance</div>
                <div class="fb-iq-head"><h3>Quality Policy</h3></div>
                <ul class="fb-detail-list">
                    <li><strong>ISO 9001-2015 Certified</strong>Quality management system integrated into every project phase</li>
                    <li><strong>Senior Engineer Review</strong>On every drawing set before submission</li>
                    <li><strong>Code Compliance Check</strong>Against AISC, CISC, BS/EN, and IS requirements</li>
                    <li><strong>Clash Detection</strong>Using Navisworks for multi-discipline model coordination</li>
                    <li><strong>Revision Management</strong>Structured tracking of drawing revisions and client comments</li>
                    <li><strong>RFI Support</strong>Throughout the fabrication and erection lifecycle</li>
                    <li><strong>Zero-defect Target</strong>Iterative internal QC before first issue</li>
                </ul>
            </div>
        </div>
    </div>
</section>


<!-- CTA -->
<section class="fb-cta">
    <div class="auto-container">
        <div class="fb-cta-inner">
            <div>
                <h2>Ready to Start Your Next Fabrication Project?</h2>
                <p>Share your IFC drawings and project scope — we'll review the requirements and send a tailored proposal within 24 hours.</p>
            </div>
            <div class="fb-cta-btns">
                <a href="contact.php" class="fb-btn-primary">Get a Free Quote</a>
                <a href="Steel-Detailing-Services.php" class="fb-btn-outline">View Detailing Services</a>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php'); ?>
