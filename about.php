<?php include('header.php'); ?>

<style>
/* Nav override — light hero */
.main-header .main-menu .navigation > li > a { color: #0d1e34 !important; }
.main-header .main-menu .navigation > li:hover > a,
.main-header .main-menu .navigation > li.current > a { color: #1a6fcc !important; }
.main-header .mobile-nav-toggler { color: #0d1e34 !important; }
.main-header.fixed-header .main-menu .navigation > li > a { color: #0d1e34 !important; }

.about-unique {
    --au-bg: #ffffff;
    --au-ink: #12263b;
    --au-copy: #4f647b;
    --au-line: rgba(18, 38, 59, 0.14);
    --au-blue: #1880da;
    --au-sky: #38bdf8;
    --au-panel: #ffffff;
    background: #ffffff;
}

.about-unique .auto-container {
    position: relative;
    z-index: 2;
}

.au-hero {
    padding: 104px 0 78px;
    min-height: calc(100vh - 96px);
    display: flex;
    align-items: center;
    background: #F7F6F3;
    border-bottom: 1px solid #E5E7EB;
}

.au-hero-grid {
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    gap: 28px;
    align-items: center;
}

.au-hero-copy {
    padding: 10px 8px 10px 0;
    max-width: 720px;
}

.au-kicker {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}

.au-kicker::before {
    content: "";
    width: 18px;
    height: 2px;
    background: currentColor;
}

.au-kicker.light {
    color: var(--main-color);
}

.au-kicker.dark {
    color: var(--au-blue);
}

.au-hero h1 {
    margin: 14px 0 16px;
    color: #0B1220;
    font-size: 62px;
    line-height: 1.08;
    letter-spacing: -0.9px;
}

.au-hero p {
    margin: 0;
    max-width: 700px;
    color: #6B7280;
    font-size: 17px;
    line-height: 1.82;
}

.au-hero-metrics {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 22px;
}

.au-pill {
    border: 1px solid #D1D5DB;
    color: #374151;
    background: #ffffff;
    border-radius: 999px;
    padding: 9px 14px;
    font-size: 12px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    font-weight: 700;
}

.au-hero-visual {
    position: relative;
    background: url('images/about.png') center/cover no-repeat;
    background-color: #E8ECF0;
    border: 1px solid #D1D5DB;
    border-radius: 22px;
    box-shadow: 0 8px 28px rgba(0,0,0,0.08);
    min-height: 420px;
    overflow: hidden;
}

.au-hero-visual::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(7, 20, 33, 0.12), rgba(7, 20, 33, 0.52));
}

.au-hero-photo-note {
    position: absolute;
    left: 18px;
    right: 18px;
    bottom: 16px;
    padding: 10px 12px;
    border: 1px solid rgba(255, 255, 255, 0.24);
    border-radius: 10px;
    background: rgba(8, 24, 41, 0.45);
    color: #e9f4ff;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.9px;
    text-transform: uppercase;
    z-index: 2;
}


.au-nav-wrap {
    margin-top: -24px;
}

.au-nav {
    list-style: none;
    margin: 0;
    padding: 14px;
    border: 1px solid rgba(18, 38, 59, 0.14);
    border-radius: 16px;
    background: linear-gradient(180deg, #ffffff 0%, #f6fbff 100%);
    box-shadow: 0 14px 30px rgba(18, 38, 59, 0.11);
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: stretch;
}

.au-nav li {
    flex: 0 0 auto;
}

.au-nav a {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    text-decoration: none;
    border: 1px solid rgba(18, 38, 59, 0.12);
    border-radius: 999px;
    padding: 9px 16px;
    background: #ffffff;
    color: #4f647b;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.55px;
    font-weight: 700;
    transition: all 0.22s ease;
}

.au-nav a:hover {
    background: #eef7ff;
    color: #123556;
    border-color: rgba(24, 128, 218, 0.35);
}

.au-section {
    padding: 80px 0;
    scroll-margin-top: 110px;
}

.au-section.alt {
    background: #ffffff;
}

.au-head {
    margin-bottom: 26px;
}

.au-head h2 {
    margin: 10px 0 0;
    font-size: 38px;
    line-height: 1.2;
    color: var(--au-ink);
    letter-spacing: -0.45px;
}

.au-head p {
    margin: 12px 0 0;
    color: var(--au-copy);
    max-width: 860px;
    line-height: 1.85;
    font-size: 16px;
}

.au-about-layout {
    display: grid;
    grid-template-columns: 1.08fr 0.92fr;
    gap: 20px;
}

.au-manifesto {
    border: 1px solid var(--au-line);
    border-left: 4px solid #1880da;
    border-radius: 14px;
    background: #ffffff;
    padding: 26px 24px;
}

.au-manifesto p {
    margin: 0;
    color: var(--au-copy);
    line-height: 1.9;
    font-size: 15px;
}

.au-ring {
    border: 1px solid var(--au-line);
    border-radius: 14px;
    background: linear-gradient(160deg, #ffffff, #f5faff);
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 16px;
}

.au-ring-mark {
    width: 108px;
    height: 108px;
    border-radius: 50%;
    border: 8px solid rgba(24, 128, 218, 0.18);
    position: relative;
    flex-shrink: 0;
}

.au-ring-mark::after {
    content: "2017";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--au-blue);
    font-size: 24px;
    font-weight: 800;
}

.au-ring h4 {
    margin: 0 0 6px;
    font-size: 21px;
    color: var(--au-ink);
}

.au-ring p {
    margin: 0;
    color: var(--au-copy);
    font-size: 14px;
    line-height: 1.75;
}

.au-editorial {
    columns: 2;
    column-gap: 24px;
}

.au-editorial p {
    margin: 0 0 14px;
    color: var(--au-copy);
    font-size: 15px;
    line-height: 1.85;
}


.au-timeline {
    position: relative;
    margin: 2px 0 0;
    padding-left: 34px;
}

.au-timeline::before {
    content: "";
    position: absolute;
    left: 12px;
    top: 8px;
    bottom: 8px;
    width: 2px;
    background: linear-gradient(180deg, #38bdf8, #1880da);
}

.au-step {
    position: relative;
    margin-bottom: 20px;
    padding: 0 0 0 6px;
}

.au-step:last-child {
    margin-bottom: 0;
}

.au-step::before {
    content: "";
    position: absolute;
    left: -28px;
    top: 6px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #ffffff;
    border: 3px solid #1880da;
}

.au-step h4 {
    margin: 0 0 6px;
    color: var(--au-ink);
    font-size: 20px;
}

.au-step p {
    margin: 0;
    color: var(--au-copy);
    line-height: 1.8;
    font-size: 15px;
}

.au-mv {
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--au-line);
    background: #ffffff;
    display: grid;
    grid-template-columns: 1fr 1fr;
}

.au-mv-item {
    padding: 28px 24px;
}

.au-mv-item:first-child {
    background: linear-gradient(150deg, #f8fbff, #eef5fc);
    border-right: 1px solid var(--au-line);
}

.au-mv-item h3 {
    margin: 0 0 10px;
    color: var(--au-ink);
    font-size: 27px;
}

.au-mv-item p {
    margin: 0;
    color: var(--au-copy);
    line-height: 1.85;
    font-size: 15px;
}

.au-team-lanes {
    border: 1px solid var(--au-line);
    border-radius: 16px;
    overflow: hidden;
    background: #ffffff;
}

.au-lane {
    display: grid;
    grid-template-columns: 220px 1fr;
    border-bottom: 1px solid var(--au-line);
}

.au-lane:last-child {
    border-bottom: 0;
}

.au-lane-head {
    background: #f3f9ff;
    color: var(--au-blue);
    font-size: 12px;
    letter-spacing: 1px;
    font-weight: 700;
    text-transform: uppercase;
    padding: 18px 16px;
    border-right: 1px solid var(--au-line);
}

.au-lane-body {
    padding: 18px 16px;
}

.au-lane-body h4 {
    margin: 0 0 6px;
    color: var(--au-ink);
    font-size: 20px;
}

.au-lane-body p {
    margin: 0;
    color: var(--au-copy);
    line-height: 1.8;
    font-size: 15px;
}

.au-cred-wrap {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 16px;
}

.au-standards {
    border: 1px solid var(--au-line);
    border-radius: 14px;
    background: #ffffff;
    padding: 22px 20px;
}

.au-standards ul {
    margin: 0;
    padding-left: 18px;
    color: var(--au-copy);
}

.au-standards li {
    margin-bottom: 9px;
    line-height: 1.75;
}

.au-logos {
    border: 1px solid var(--au-line);
    border-radius: 14px;
    background: #ffffff;
    padding: 14px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
}

.au-logo {
    min-height: 72px;
    border: 1px solid rgba(18, 38, 59, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fbff;
}

.au-logo img {
    max-width: 90%;
    max-height: 50px;
    object-fit: contain;
}

.au-achievements {
    padding: 64px 0;
    background: linear-gradient(135deg, #0f2237, #133a5d);
}

.au-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
}

.au-stat {
    text-align: center;
    padding: 10px;
    border-right: 1px solid rgba(255, 255, 255, 0.2);
}

.au-stat:last-child {
    border-right: 0;
}

.au-stat h3 {
    margin: 0;
    color: #ffffff;
    font-size: 40px;
    line-height: 1;
}

.au-stat p {
    margin: 8px 0 0;
    color: #c7dbef;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

.au-value-matrix {
    border: 1px solid var(--au-line);
    border-radius: 14px;
    overflow: hidden;
    background: #ffffff;
}

.au-matrix-row {
    display: grid;
    grid-template-columns: 1fr 2fr;
    border-bottom: 1px solid var(--au-line);
}

.au-matrix-row:last-child {
    border-bottom: 0;
}

.au-matrix-key {
    background: #f3f9ff;
    padding: 16px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--au-blue);
    border-right: 1px solid var(--au-line);
}

.au-matrix-val {
    padding: 16px;
    color: var(--au-copy);
    line-height: 1.75;
    font-size: 15px;
}

@media (max-width: 1199px) {
    .au-hero h1,
    .au-head h2 {
        font-size: 35px;
    }

    .au-hero h1 {
        font-size: 52px;
    }

}

@media (max-width: 991px) {
    .au-hero {
        padding: 88px 0 72px;
        min-height: calc(100vh - 82px);
        background: linear-gradient(180deg, #10283f 0%, #154468 100%);
    }

    .au-cred-wrap,
    .au-mv,
    .au-matrix-row {
        grid-template-columns: 1fr;
    }

    .au-lane {
        grid-template-columns: 1fr;
    }

    .au-lane-head,
    .au-matrix-key {
        border-right: 0;
        border-bottom: 1px solid var(--au-line);
    }

    .au-logos {
        grid-template-columns: repeat(4, 1fr);
    }

    .au-stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .au-stat {
        border-right: 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        padding-bottom: 16px;
    }

    .au-stat:nth-last-child(-n+2) {
        border-bottom: 0;
    }

    .au-editorial {
        columns: 1;
    }

}

@media (max-width: 767px) {
    .au-hero {
        min-height: calc(100vh - 74px);
    }

    .au-hero h1,
    .au-head h2 {
        font-size: 29px;
    }

    .au-nav {
        gap: 6px 12px;
        padding: 6px 0;
    }

    .au-nav-wrap {
        margin-top: -12px;
    }

    .au-nav a {
        font-size: 10px;
        padding: 6px 1px;
    }

    .au-section {
        padding: 64px 0;
    }

    .au-logos {
        grid-template-columns: repeat(2, 1fr);
    }

    .au-stats {
        grid-template-columns: 1fr;
    }

    .au-stat {
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .au-stat:last-child {
        border-bottom: 0;
    }

    .au-nothing-placeholder {
        display: none;
    }
}
</style>

<main class="about-unique">
    <section class="au-hero">
        <div class="auto-container">
            <div class="au-hero-grid">
                <div class="au-hero-copy">
                    <span class="au-kicker light">About</span>
                    <h1>VHS Engineering</h1>
                    <p>We are a structural steel engineering company delivering design, detailing, and BIM coordination services with global project exposure, disciplined quality systems, and practical execution support.</p>
                    <div class="au-hero-metrics">
                        <span class="au-pill">ISO 9001-2015</span>
                        <span class="au-pill">100+ Projects</span>
                        <span class="au-pill">10+ Countries</span>
                        <span class="au-pill">Since 2017</span>
                    </div>
                </div>
                <div class="au-hero-visual" aria-hidden="true"></div>
            </div>
        </div>
    </section>

    <section class="au-nav-wrap">
        <div class="auto-container">
            <ul class="au-nav">
                <li><a href="#about">About</a></li>
                <li><a href="#who-we-are">Who We Are</a></li>
                <li><a href="#approach">Our Approach</a></li>
                <li><a href="#mission-vision">Our Mission &amp; Vision</a></li>
                <li><a href="#team">Our Team</a></li>
                <li><a href="#credentials">Our Credentials</a></li>
                <li><a href="#achievements">Our Achievements</a></li>
                <li><a href="#why-choose-us">Why Choose Us</a></li>
            </ul>
        </div>
    </section>

    <section class="au-section" id="about">
        <div class="auto-container">
            <div class="au-head">
                <span class="au-kicker dark">About</span>
                <h2>Company Profile</h2>
                <p>VHS Engineering is an ISO 9001-2015 certified structural steel engineering company established in 2017. We support fabricators, contractors, and consultants through dependable technical delivery and a quality-led project culture.</p>
            </div>
            <div class="au-about-layout">
                <div class="au-manifesto">
                    <p>Our business is built around technical accuracy, delivery discipline, and practical project collaboration. We believe engineering value is created when design intent, fabrication constraints, and site realities are aligned early. This approach reduces uncertainty, supports better decisions, and helps teams execute with confidence.</p>
                </div>
                <aside class="au-ring">
                    <div class="au-ring-mark"></div>
                    <div>
                        <h4>Established In 2017</h4>
                        <p>A steadily growing engineering organization focused on structural steel design, BIM coordination, and detailing excellence.</p>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section class="au-section alt" id="who-we-are">
        <div class="auto-container">
            <div class="au-head">
                <span class="au-kicker dark">Who We Are</span>
                <h2>Engineering Specialists In Structural Steel</h2>
            </div>
            <div class="au-editorial">
                <p>VHS Engineering combines engineering judgment with modern digital workflows to deliver clear, coordinated, and fabrication-ready outputs. Our teams work with established standards and robust review systems to ensure consistency in every stage of project delivery.</p>
                <p>We collaborate with fabricators, EPC teams, contractors, and consultants across regions. By keeping communication structured and transparent, we support faster issue resolution and reliable progress through design, detailing, and execution phases.</p>
                <p>Our strength lies in balancing technical rigor with practical constructability. The result is work that is not only code-compliant, but also usable for production and site implementation.</p>
            </div>
        </div>
    </section>


    <section class="au-section alt" id="approach">
        <div class="auto-container">
            <div class="au-head">
                <span class="au-kicker dark">Our Approach</span>
                <h2>Structured Delivery Lifecycle</h2>
            </div>
            <div class="au-timeline">
                <article class="au-step">
                    <h4>Scope Alignment</h4>
                    <p>Define standards, deliverables, interfaces, and milestones with stakeholders at project start.</p>
                </article>
                <article class="au-step">
                    <h4>Engineering Development</h4>
                    <p>Build models and details with emphasis on constructability, code compliance, and coordination quality.</p>
                </article>
                <article class="au-step">
                    <h4>Quality Review</h4>
                    <p>Apply internal checkpoints before issue to reduce revisions and improve downstream certainty.</p>
                </article>
                <article class="au-step">
                    <h4>Execution Support</h4>
                    <p>Respond to RFIs, updates, and design clarifications through fabrication and erection stages.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="au-section" id="mission-vision">
        <div class="auto-container">
            <div class="au-head">
                <span class="au-kicker dark">Our Mission &amp; Vision</span>
                <h2>Long-Term Commitment To Engineering Value</h2>
            </div>
            <div class="au-mv">
                <article class="au-mv-item">
                    <h3>Our Mission</h3>
                    <p>To deliver dependable and technically sound structural steel engineering outputs that help project teams execute safely, efficiently, and with clarity.</p>
                </article>
                <article class="au-mv-item">
                    <h3>Our Vision</h3>
                    <p>To be a globally trusted engineering partner recognized for quality discipline, transparent collaboration, and consistent delivery standards.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="au-section alt" id="team">
        <div class="auto-container">
            <div class="au-head">
                <span class="au-kicker dark">Our Team</span>
                <h2>Multi-Disciplinary Project Organization</h2>
            </div>
            <div class="au-team-lanes">
                <div class="au-lane">
                    <div class="au-lane-head">Leadership</div>
                    <div class="au-lane-body">
                        <h4>Engineering Management</h4>
                        <p>Leads technical governance, project priorities, and stakeholder communication.</p>
                    </div>
                </div>
                <div class="au-lane">
                    <div class="au-lane-head">Core Delivery</div>
                    <div class="au-lane-body">
                        <h4>Detailing & BIM Team</h4>
                        <p>Produces coordinated models and drawings aligned with fabrication and construction workflows.</p>
                    </div>
                </div>
                <div class="au-lane">
                    <div class="au-lane-head">Support</div>
                    <div class="au-lane-body">
                        <h4>Quality & Coordination</h4>
                        <p>Maintains review controls, issue tracking, and revision integrity across project phases.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="au-section" id="credentials">
        <div class="auto-container">
            <div class="au-head">
                <span class="au-kicker dark">Our Credentials</span>
                <h2>Standards, Systems, And Engineering Platforms</h2>
            </div>
            <div class="au-cred-wrap">
                <div class="au-standards">
                    <ul>
                        <li>ISO 9001-2015 quality management framework integrated into engineering delivery.</li>
                        <li>Experience with AISC, CISC/CSA, BS/EN, and IS code environments.</li>
                        <li>Structured review process before issue of drawings and models.</li>
                        <li>Engineering workflows supported by Tekla Structures, Revit, SDS/2, and AutoCAD.</li>
                        <li>Coordination continuity through revisions, RFIs, and stakeholder feedback cycles.</li>
                    </ul>
                </div>
                <div class="au-logos">
                    <div class="au-logo"><img src="images/certifications/1.png" alt="Certification 1" /></div>
                    <div class="au-logo"><img src="images/certifications/2.png" alt="Certification 2" /></div>
                    <div class="au-logo"><img src="images/certifications/3.png" alt="Certification 3" /></div>
                    <div class="au-logo"><img src="images/certifications/4.png" alt="Certification 4" /></div>
                    <div class="au-logo"><img src="images/certifications/5.png" alt="Certification 5" /></div>
                    <div class="au-logo"><img src="images/certifications/6.png" alt="Certification 6" /></div>
                </div>
            </div>
        </div>
    </section>

    <section class="au-achievements" id="achievements">
        <div class="auto-container">
            <div class="au-head" style="margin-bottom:18px;">
                <span class="au-kicker light">Our Achievements</span>
                <h2 style="color:#ffffff;">Delivery Track Record</h2>
            </div>
            <div class="au-stats">
                <div class="au-stat"><h3>2017</h3><p>Established</p></div>
                <div class="au-stat"><h3>100+</h3><p>Projects Delivered</p></div>
                <div class="au-stat"><h3>10+</h3><p>Countries Served</p></div>
                <div class="au-stat"><h3>50+</h3><p>Engineering Experts</p></div>
            </div>
        </div>
    </section>

    <section class="au-section" id="why-choose-us">
        <div class="auto-container">
            <div class="au-head">
                <span class="au-kicker dark">Why Choose Us</span>
                <h2>Client Value Matrix</h2>
                <p>We focus on engineering outcomes that reduce uncertainty, improve coordination confidence, and support predictable execution on real projects.</p>
            </div>
            <div class="au-value-matrix">
                <div class="au-matrix-row">
                    <div class="au-matrix-key">Technical Reliability</div>
                    <div class="au-matrix-val">Disciplined quality checks and standards-driven detailing reduce ambiguity in fabrication and site interpretation.</div>
                </div>
                <div class="au-matrix-row">
                    <div class="au-matrix-key">Coordination Clarity</div>
                    <div class="au-matrix-val">Structured communication with consultants, contractors, and fabricators supports faster issue resolution.</div>
                </div>
                <div class="au-matrix-row">
                    <div class="au-matrix-key">Schedule Discipline</div>
                    <div class="au-matrix-val">Milestone-focused planning and review cycles help maintain committed delivery timelines.</div>
                </div>
                <div class="au-matrix-row">
                    <div class="au-matrix-key">Long-Term Partnership</div>
                    <div class="au-matrix-val">Our client relationships are built on consistency, accountability, and practical engineering support.</div>
                </div>
            </div>
        </div>
    </section>
</main>


<style>
/* ---- Process ---- */
.vhs-process { background: linear-gradient(160deg, #e8f4ff 0%, #dceeff 100%); padding: 90px 0; border-top: 1px solid rgba(56,189,248,0.18); border-bottom: 1px solid rgba(56,189,248,0.18); }
.vhs-process .vhs-section-head { text-align: center; margin-bottom: 50px; }
.vhs-process .vhs-section-head h2 { font-size: 40px; color: #0d1e34; margin: 10px 0 14px; letter-spacing: -0.4px; }
.vhs-process .vhs-section-head p { font-size: 16px; color: #475a72; max-width: 680px; margin: 0 auto; line-height: 1.8; }
.vhs-process .vhs-label { display: inline-flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #1a6fcc; margin-bottom: 14px; justify-content: center; }
.vhs-process .vhs-label::before { content: ""; width: 24px; height: 2px; background: #38bdf8; display: inline-block; }
.vhs-process-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; position: relative; margin-top: 50px; }
.vhs-process-steps::before { content: ""; position: absolute; top: 38px; left: 12.5%; right: 12.5%; height: 2px; background: linear-gradient(90deg, transparent, #38bdf8, #1a6fcc, #38bdf8, transparent); z-index: 0; }
.vhs-step { text-align: center; padding: 0 16px; position: relative; z-index: 1; }
.vhs-step-num { width: 76px; height: 76px; border-radius: 50%; background: linear-gradient(135deg, #38bdf8, #1a6fcc); border: none; box-shadow: 0 6px 24px rgba(56,189,248,0.35); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 22px; font-weight: 800; color: #fff; }
.vhs-step h4 { font-size: 17px; color: #0d1e34; margin: 0 0 8px; }
.vhs-step p { font-size: 13.5px; color: #475a72; line-height: 1.7; margin: 0; }
@media (max-width: 991px) { .vhs-process-steps { grid-template-columns: repeat(2, 1fr); gap: 30px; } .vhs-process-steps::before { display: none; } }
@media (max-width: 767px) { .vhs-process-steps { grid-template-columns: 1fr; } }

/* ---- Standards & Software ---- */
.vhs-standards { background: #ffffff; padding: 80px 0; border-top: 1px solid rgba(14,90,160,0.1); }
.vhs-standards .vhs-section-head { text-align: center; margin-bottom: 40px; }
.vhs-standards .vhs-section-head h2 { font-size: 40px; color: #0d1e34; margin: 10px 0 14px; letter-spacing: -0.4px; }
.vhs-standards .vhs-section-head p { font-size: 16px; color: #475a72; max-width: 680px; margin: 0 auto; line-height: 1.8; }
.vhs-standards .vhs-label { display: inline-flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #1a6fcc; margin-bottom: 14px; justify-content: center; }
.vhs-standards .vhs-label::before { content: ""; width: 24px; height: 2px; background: #38bdf8; display: inline-block; }
.vhs-std-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: start; }
.vhs-std-panel { background: #f0f6ff; border: 1px solid rgba(14,90,160,0.14); border-radius: 16px; padding: 30px 28px; }
.vhs-std-panel h3 { font-size: 20px; color: #0d1e34; margin: 0 0 18px; padding-bottom: 14px; border-bottom: 2px solid #38bdf8; display: inline-block; }
.vhs-std-tags { display: flex; flex-wrap: wrap; gap: 10px; }
.vhs-std-tag { padding: 8px 16px; border: 1px solid rgba(26,111,204,0.2); border-radius: 8px; font-size: 13px; font-weight: 600; color: #475a72; background: #ffffff; letter-spacing: 0.3px; }
.vhs-std-tag.primary { border-color: #38bdf8; background: rgba(56,189,248,0.08); color: #1a6fcc; }
@media (max-width: 991px) { .vhs-std-grid { grid-template-columns: 1fr; gap: 24px; } }

</style>

<!-- Delivery Process -->
<section class="vhs-process">
    <div class="auto-container">
        <div class="vhs-section-head">
            <div class="vhs-label">How We Work</div>
            <h2>Our 4-Step Delivery Process</h2>
            <p>A structured, quality-controlled workflow that ensures accurate deliverables, zero surprises, and on-time submission for every project.</p>
        </div>
        <div class="vhs-process-steps">
            <div class="vhs-step">
                <div class="vhs-step-num">01</div>
                <h4>Scope &amp; Review</h4>
                <p>We review IFC drawings, specifications, and client requirements to define scope, schedule, and deliverable format before work begins.</p>
            </div>
            <div class="vhs-step">
                <div class="vhs-step-num">02</div>
                <h4>3D Modelling &amp; Detailing</h4>
                <p>Our engineers build a fully coordinated 3D model in Tekla Structures or Revit, then extract fabrication-ready shop drawings and BOMs.</p>
            </div>
            <div class="vhs-step">
                <div class="vhs-step-num">03</div>
                <h4>Quality Check &amp; Review</h4>
                <p>Every drawing set is reviewed against client standards, code requirements, and our ISO 9001-2015 quality procedures before submission.</p>
            </div>
            <div class="vhs-step">
                <div class="vhs-step-num">04</div>
                <h4>Delivery &amp; Support</h4>
                <p>Final deliverables are submitted on time with RFI support, revision management, and ongoing coordination throughout the project lifecycle.</p>
            </div>
        </div>
    </div>
</section>
<!-- End Delivery Process -->

<!-- Standards & Software -->
<section class="vhs-standards">
    <div class="auto-container">
        <div class="vhs-section-head">
            <div class="vhs-label">Technical Expertise</div>
            <h2>International Standards &amp; Software</h2>
            <p>Our team works to globally recognised structural codes and uses industry-leading software to deliver accurate, audit-ready engineering outputs.</p>
        </div>
        <div class="vhs-std-grid">
            <div class="vhs-std-panel">
                <h3>Design &amp; Detailing Codes</h3>
                <div class="vhs-std-tags">
                    <span class="vhs-std-tag primary">AISC 360</span>
                    <span class="vhs-std-tag primary">AISC 341 (Seismic)</span>
                    <span class="vhs-std-tag primary">CISC / CSA S16</span>
                    <span class="vhs-std-tag primary">BS 5950 / EN 1993</span>
                    <span class="vhs-std-tag primary">IS 800</span>
                    <span class="vhs-std-tag primary">AS 4100</span>
                    <span class="vhs-std-tag">NISD / AISC CoP</span>
                    <span class="vhs-std-tag">AWS D1.1 Welding</span>
                    <span class="vhs-std-tag">OSHA / Safety Codes</span>
                    <span class="vhs-std-tag">ISO 9001-2015 QMS</span>
                </div>
            </div>
            <div class="vhs-std-panel">
                <h3>Software &amp; Tools</h3>
                <div class="vhs-std-tags">
                    <span class="vhs-std-tag primary">Tekla Structures</span>
                    <span class="vhs-std-tag primary">Autodesk Revit</span>
                    <span class="vhs-std-tag primary">SDS/2</span>
                    <span class="vhs-std-tag primary">AutoCAD</span>
                    <span class="vhs-std-tag primary">StaadPro</span>
                    <span class="vhs-std-tag">Advance Steel</span>
                    <span class="vhs-std-tag">Navisworks</span>
                    <span class="vhs-std-tag">ProSteel</span>
                    <span class="vhs-std-tag">RAM / ETABS</span>
                    <span class="vhs-std-tag">Bluebeam Revu</span>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Standards & Software -->

<?php include('footer.php'); ?>