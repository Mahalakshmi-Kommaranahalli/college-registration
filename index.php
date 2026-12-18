<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$csrfToken = get_csrf_token();
$programsJson = json_encode(PROGRAMS_BY_LEVEL, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Official Online Admission &amp; Academic Registration Portal — Jain Institute of Technology, Davanagere (JITD). NAAC A+ (CGPA 3.31), VTU Affiliated, AICTE Approved.">
    <title>Online Admission Portal | <?= e(INSTITUTION['name']) ?></title>
    <link rel="icon" type="image/png" href="assets/images/jgi-logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Merriweather:wght@700;900&family=JetBrains+Mono:wght@500;700&family=Caveat:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <a class="skip-link" href="#application-form">Skip to application form</a>

    <!-- Top Institutional Utility Bar -->
    <div class="utility-bar no-print">
        <div class="container utility-inner">
            <div class="utility-notice">
                <span class="notice-pill">ADMISSIONS 2026–27</span>
                <span>KCET Code: <strong><?= e(INSTITUTION['kcet_code']) ?></strong> &bull; PGCET Code: <strong><?= e(INSTITUTION['pgcet_code']) ?></strong> &bull; VTU Code: <strong><?= e(INSTITUTION['college_code']) ?></strong></span>
            </div>
            <div class="utility-links">
                <a href="tel:<?= e(preg_replace('/[^+\d]/', '', INSTITUTION['phone']) ?? '') ?>"><?= e(INSTITUTION['phone']) ?></a>
                <span aria-hidden="true">|</span>
                <a href="mailto:<?= e(INSTITUTION['email']) ?>"><?= e(INSTITUTION['email']) ?></a>
                <span aria-hidden="true">|</span>
                <a href="<?= e(INSTITUTION['website']) ?>" target="_blank" rel="noopener noreferrer">jitd.ac.in &#8599;</a>
            </div>
        </div>
    </div>

    <!-- Main Official Header -->
    <header class="site-header no-print">
        <div class="container header-inner">
            <a href="index.php" class="brand-link">
                <img class="brand-logo" src="assets/images/jgi-logo.png" alt="JGI — Jain Group of Institutions Logo" width="58" height="58">
                <div class="brand-text">
                    <span class="brand-trust"><?= e(INSTITUTION['trust']) ?></span>
                    <span class="brand-name"><?= e(INSTITUTION['name']) ?></span>
                    <span class="brand-meta"><?= e(INSTITUTION['accreditation']) ?></span>
                </div>
            </a>

            <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="Toggle navigation menu">
                <span></span><span></span><span></span>
            </button>

            <nav class="site-nav" id="site-nav" aria-label="Primary Navigation">
                <a href="#portal-overview">Overview</a>
                <a href="#programs-section">Programs</a>
                <a href="#guidelines">Guidelines</a>
                <a href="#application-section">Apply Online</a>
                <button type="button" class="btn btn-outline-light btn-sm" id="btn-open-lookup">Retrieve Slip</button>
            </nav>
        </div>
    </header>

    <!-- Executive Hero Banner -->
    <section class="hero no-print" id="portal-overview">
        <div class="hero-accent-line" aria-hidden="true"></div>
        <div class="container hero-grid">
            <div class="hero-copy">
                <div class="hero-eyebrow">Official Online Admission Portal &bull; <?= e(INSTITUTION['session']) ?></div>
                <h1>Shaping Globally Competitive Engineers &amp; Leaders</h1>
                <p class="hero-vision">&ldquo;<?= e(INSTITUTION['vision']) ?>&rdquo;</p>
                <p>
                    Submit your online admission registration for B.E., MBA, or Ph.D. programs at JIT Davanagere. Upon submission, an official formatted acknowledgement slip with unique Reference ID is generated instantly for printing and verification.
                </p>
                <div class="hero-actions">
                    <a href="#application-section" class="btn btn-gold btn-lg">Start Online Application</a>
                    <button type="button" class="btn btn-ghost-light btn-lg" id="btn-hero-lookup">Check / Reprint Slip</button>
                </div>
            </div>
            <aside class="hero-card" aria-label="Official Admission Codes and Schedule">
                <div class="hero-card-header">
                    <h2>Counseling &amp; Portal Snapshot</h2>
                    <span class="live-badge">OPEN</span>
                </div>
                <div class="code-tiles">
                    <div class="code-tile">
                        <span>KCET Code</span>
                        <strong><?= e(INSTITUTION['kcet_code']) ?></strong>
                    </div>
                    <div class="code-tile">
                        <span>PGCET Code</span>
                        <strong><?= e(INSTITUTION['pgcet_code']) ?></strong>
                    </div>
                    <div class="code-tile">
                        <span>College Code</span>
                        <strong><?= e(INSTITUTION['college_code']) ?></strong>
                    </div>
                </div>
                <dl class="schedule-list">
                    <div>
                        <dt>Affiliation &amp; Approval</dt>
                        <dd>VTU Belagavi &bull; AICTE New Delhi</dd>
                    </div>
                    <div>
                        <dt>Admission Channels</dt>
                        <dd>KCET, COMEDK, PGCET, KMAT &amp; Management</dd>
                    </div>
                    <div>
                        <dt>Application Deadline</dt>
                        <dd><?= e(INSTITUTION['deadline']) ?></dd>
                    </div>
                    <div>
                        <dt>Acknowledgement Output</dt>
                        <dd>Instant Printable Official A4 Slip</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </section>

    <!-- Accreditation & Trust Bar -->
    <section class="trust-strip no-print" aria-label="Institutional Accreditations">
        <div class="container trust-grid">
            <div class="trust-item">
                <strong>NAAC A+</strong>
                <span>CGPA 3.31 Accredited</span>
            </div>
            <div class="trust-item">
                <strong>NBA</strong>
                <span>Accredited Programs</span>
            </div>
            <div class="trust-item">
                <strong>VTU</strong>
                <span>Belagavi Affiliated</span>
            </div>
            <div class="trust-item">
                <strong>AICTE</strong>
                <span>Approved, New Delhi</span>
            </div>
            <div class="trust-item">
                <strong>JGI Group</strong>
                <span>Bengaluru Heritage</span>
            </div>
            <div class="trust-item">
                <strong>Est. 2011</strong>
                <span>Davanagere Campus</span>
            </div>
        </div>
    </section>

    <!-- Academic Programs Overview Showcase -->
    <section class="programs-section no-print" id="programs-section">
        <div class="container">
            <div class="section-heading-row">
                <div>
                    <span class="eyebrow-muted">Academic Offerings</span>
                    <h2>Programs Open for Registration</h2>
                </div>
                <a href="https://jitd.ac.in/" target="_blank" rel="noopener noreferrer" class="ext-link">Explore full details on jitd.ac.in &#8599;</a>
            </div>
            <div class="programs-grid">
                <article class="program-card">
                    <div class="program-tag">Undergraduate &bull; 4 Years</div>
                    <h3>Bachelor of Engineering (B.E.)</h3>
                    <p>Full-time VTU-affiliated programs accepted via KCET (E-211), COMEDK UGET, Lateral Entry, and Management quota.</p>
                    <ul>
                        <li>Computer Science &amp; Engineering (CSE)</li>
                        <li>Artificial Intelligence &amp; Machine Learning</li>
                        <li>Information Science &amp; Engineering (ISE)</li>
                        <li>Electronics &amp; Communication (ECE)</li>
                        <li>Electrical &amp; Electronics (EEE) &bull; Civil &bull; Mechanical</li>
                    </ul>
                    <button type="button" class="btn btn-secondary btn-sm btn-select-level" data-level="Undergraduate (B.E.)">Apply for B.E. &rarr;</button>
                </article>
                <article class="program-card">
                    <div class="program-tag">Postgraduate &bull; 2 Years</div>
                    <h3>Master of Business Administration</h3>
                    <p>Industry-aligned MBA program processed through Karnataka PGCET (B-192), KMAT, CAT, CMAT, or Management entry.</p>
                    <ul>
                        <li>Marketing Management</li>
                        <li>Financial Management</li>
                        <li>Human Resource Management</li>
                        <li>Business Analytics</li>
                    </ul>
                    <button type="button" class="btn btn-secondary btn-sm btn-select-level" data-level="Postgraduate (MBA)">Apply for MBA &rarr;</button>
                </article>
                <article class="program-card">
                    <div class="program-tag">Doctoral &bull; Research Centres</div>
                    <h3>Ph.D. / Research Programs</h3>
                    <p>Recognized VTU Research Centres offering doctoral opportunities in engineering disciplines and applied sciences.</p>
                    <ul>
                        <li>Computer Science &amp; Engineering</li>
                        <li>Electronics &amp; Communication Engineering</li>
                        <li>Mechanical Engineering</li>
                        <li>Physics, Chemistry &amp; Mathematics</li>
                    </ul>
                    <button type="button" class="btn btn-secondary btn-sm btn-select-level" data-level="Doctoral (Ph.D. — VTU Research Centre)">Apply for Ph.D. &rarr;</button>
                </article>
            </div>
        </div>
    </section>

    <!-- 4-Step Official Application Workflow -->
    <section class="steps-strip no-print" aria-label="Application Process Steps">
        <div class="container steps-grid">
            <div class="step-item">
                <span class="step-num">01</span>
                <div>
                    <strong>Personal &amp; Contact</strong>
                    <span>Identity, DOB &amp; addresses</span>
                </div>
            </div>
            <div class="step-item">
                <span class="step-num">02</span>
                <div>
                    <strong>Guardian &amp; Academics</strong>
                    <span>Parents, PUC/Diploma scores</span>
                </div>
            </div>
            <div class="step-item">
                <span class="step-num">03</span>
                <div>
                    <strong>Program &amp; Quota</strong>
                    <span>Branch, KCET/PGCET &amp; review</span>
                </div>
            </div>
            <div class="step-item">
                <span class="step-num">04</span>
                <div>
                    <strong>Official Slip</strong>
                    <span>Instant formatted print / PDF</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Guidelines Banner -->
    <section class="container guidelines-section no-print" id="guidelines">
        <div class="guidelines-box">
            <div class="guidelines-title">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <h2>Instructions for Applicants</h2>
            </div>
            <ul class="guidelines-list">
                <li>Fields marked with <span class="req">*</span> are mandatory. Enter your name exactly as printed on SSLC / 10th &amp; PUC marks cards.</li>
                <li>For <strong>B.E.</strong> admission, ensure II PUC / 10+2 (PCM) or Diploma details are accurate. For <strong>MBA</strong>, enter your Bachelor&rsquo;s degree score.</li>
                <li>Use an active email address and mobile number — both are required to retrieve and reprint your acknowledgement slip later.</li>
                <li>Click <strong>Preview Application</strong> to review entries, then submit to generate your official <strong>JITD Acknowledgement Slip</strong> with Reference ID.</li>
            </ul>
        </div>
    </section>

    <!-- Main Workspace: Either Form View OR Formatted Receipt View -->
    <main class="container main-workspace" id="application-section">
        <div id="form-alert" class="alert-banner no-print" role="alert" hidden></div>
        <section id="receipt-view" hidden aria-live="polite"></section>

        <div id="form-view" class="portal-layout no-print">
            <!-- Sticky Sidebar Progress Tracker -->
            <aside class="portal-sidebar" aria-label="Form Completion Tracker">
                <div class="sidebar-card">
                    <div class="progress-head">
                        <span>Application Progress</span>
                        <strong id="progress-percent">0%</strong>
                    </div>
                    <div class="progress-track" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="progress-bar-wrap">
                        <div class="progress-fill" id="progress-fill"></div>
                    </div>

                    <ul class="section-nav-list" id="section-nav-list">
                        <li><a href="#sec-personal" data-section="sec-personal" class="active"><span class="sec-dot">1</span> Personal Details</a></li>
                        <li><a href="#sec-contact" data-section="sec-contact"><span class="sec-dot">2</span> Contact &amp; Address</a></li>
                        <li><a href="#sec-guardian" data-section="sec-guardian"><span class="sec-dot">3</span> Parent / Guardian</a></li>
                        <li><a href="#sec-academic" data-section="sec-academic"><span class="sec-dot">4</span> Academic Details</a></li>
                        <li><a href="#sec-program" data-section="sec-program"><span class="sec-dot">5</span> Program &amp; Quota</a></li>
                        <li><a href="#sec-declaration" data-section="sec-declaration"><span class="sec-dot">6</span> Declaration &amp; Submit</a></li>
                    </ul>

                    <div class="sidebar-divider"></div>
                    <div class="sidebar-help">
                        <h3>Admissions Helpdesk</h3>
                        <p>Mon–Sat, 9:00 AM to 5:00 PM IST<br>Davanagere Campus</p>
                        <p class="sidebar-contact">
                            <strong>Office:</strong> <?= e(INSTITUTION['phone']) ?><br>
                            <strong>Mobile:</strong> <?= e(INSTITUTION['mobile']) ?><br>
                            <strong>Email:</strong> <?= e(INSTITUTION['email']) ?>
                        </p>
                    </div>
                </div>
            </aside>

            <!-- Official Registration Form -->
            <form id="application-form" action="submit.php" method="POST" enctype="multipart/form-data" novalidate class="registration-form">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <div class="hp-field" aria-hidden="true">
                    <label for="website_url">Leave this field blank</label>
                    <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                </div>

                <!-- Section 1: Personal Information -->
                <section class="form-card" id="sec-personal" data-track-section="sec-personal">
                    <div class="form-card-header">
                        <span class="section-badge">Section 1</span>
                        <div>
                            <h2>Personal Information</h2>
                            <p>Enter applicant identity details exactly as recorded on SSLC / government ID documents.</p>
                        </div>
                    </div>

                    <div class="form-grid grid-3">
                        <div class="field-group">
                            <label for="first_name">First Name <span class="req">*</span></label>
                            <input type="text" id="first_name" name="first_name" required maxlength="60" placeholder="e.g., Ananya" autocomplete="given-name">
                            <span class="field-error" data-error-for="first_name"></span>
                        </div>
                        <div class="field-group">
                            <label for="middle_name">Middle Name</label>
                            <input type="text" id="middle_name" name="middle_name" maxlength="60" placeholder="Optional" autocomplete="additional-name">
                            <span class="field-error" data-error-for="middle_name"></span>
                        </div>
                        <div class="field-group">
                            <label for="last_name">Last Name / Surname <span class="req">*</span></label>
                            <input type="text" id="last_name" name="last_name" required maxlength="60" placeholder="e.g., Desai" autocomplete="family-name">
                            <span class="field-error" data-error-for="last_name"></span>
                        </div>
                    </div>

                    <div class="form-grid grid-3">
                        <div class="field-group">
                            <label for="dob">Date of Birth <span class="req">*</span></label>
                            <input type="date" id="dob" name="dob" required autocomplete="bday">
                            <small class="field-hint" id="age-display">Age will be calculated automatically.</small>
                            <span class="field-error" data-error-for="dob"></span>
                        </div>
                        <div class="field-group">
                            <label for="gender">Gender <span class="req">*</span></label>
                            <select id="gender" name="gender" required>
                                <option value="">— Select Gender —</option>
                                <?php foreach (GENDER_OPTIONS as $val => $label): ?>
                                    <option value="<?= e($val) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-error-for="gender"></span>
                        </div>
                        <div class="field-group">
                            <label for="nationality">Nationality <span class="req">*</span></label>
                            <input type="text" id="nationality" name="nationality" required maxlength="60" value="Indian" placeholder="e.g., Indian">
                            <span class="field-error" data-error-for="nationality"></span>
                        </div>
                    </div>

                    <div class="form-grid grid-3">
                        <div class="field-group">
                            <label for="category">Reservation Category <span class="req">*</span></label>
                            <select id="category" name="category" required>
                                <option value="">— Select Category —</option>
                                <?php foreach (CATEGORY_OPTIONS as $val => $label): ?>
                                    <option value="<?= e($val) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-error-for="category"></span>
                        </div>
                        <div class="field-group">
                            <label for="blood_group">Blood Group</label>
                            <select id="blood_group" name="blood_group">
                                <option value="">— Select (Optional) —</option>
                                <?php foreach (BLOOD_GROUPS as $bg): ?>
                                    <option value="<?= e($bg) ?>"><?= e($bg) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-error-for="blood_group"></span>
                        </div>
                        <div class="field-group photo-field">
                            <label for="photo">Passport-Size Photograph</label>
                            <div class="photo-upload-row">
                                <div class="photo-thumb" id="photo-thumb"><span>Photo</span></div>
                                <div class="photo-upload-controls">
                                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                                    <small class="field-hint">Optional &bull; JPG, PNG, WEBP (&le; 2 MB)</small>
                                    <button type="button" class="link-btn" id="btn-remove-photo" hidden>Remove photo</button>
                                </div>
                            </div>
                            <span class="field-error" data-error-for="photo"></span>
                        </div>
                    </div>
                </section>

                <!-- Section 2: Contact & Address Details -->
                <section class="form-card" id="sec-contact" data-track-section="sec-contact">
                    <div class="form-card-header">
                        <span class="section-badge">Section 2</span>
                        <div>
                            <h2>Contact &amp; Address Details</h2>
                            <p>All official admission correspondence and allotment communications will be sent here.</p>
                        </div>
                    </div>

                    <div class="form-grid grid-3">
                        <div class="field-group">
                            <label for="email">Email Address <span class="req">*</span></label>
                            <input type="email" id="email" name="email" required maxlength="120" placeholder="student@example.com" autocomplete="email">
                            <span class="field-error" data-error-for="email"></span>
                        </div>
                        <div class="field-group">
                            <label for="phone">Mobile Number <span class="req">*</span></label>
                            <input type="tel" id="phone" name="phone" required maxlength="20" placeholder="+91 98765 43210" autocomplete="tel">
                            <span class="field-error" data-error-for="phone"></span>
                        </div>
                        <div class="field-group">
                            <label for="alt_phone">Alternate Phone</label>
                            <input type="tel" id="alt_phone" name="alt_phone" maxlength="20" placeholder="Optional">
                            <span class="field-error" data-error-for="alt_phone"></span>
                        </div>
                    </div>

                    <div class="subsection-heading">Current Residential Address</div>
                    <div class="form-grid grid-1">
                        <div class="field-group">
                            <label for="current_address">Street Address / Door No. / Locality <span class="req">*</span></label>
                            <textarea id="current_address" name="current_address" rows="2" required maxlength="300" placeholder="Enter complete residential address"></textarea>
                            <span class="field-error" data-error-for="current_address"></span>
                        </div>
                    </div>
                    <div class="form-grid grid-3">
                        <div class="field-group">
                            <label for="current_city">City / Taluk <span class="req">*</span></label>
                            <input type="text" id="current_city" name="current_city" required maxlength="80" placeholder="e.g., Davanagere">
                            <span class="field-error" data-error-for="current_city"></span>
                        </div>
                        <div class="field-group">
                            <label for="current_state">State / Province <span class="req">*</span></label>
                            <select id="current_state" name="current_state" required>
                                <option value="">— Select State —</option>
                                <?php foreach (INDIAN_STATES as $st): ?>
                                    <option value="<?= e($st) ?>"><?= e($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-error-for="current_state"></span>
                        </div>
                        <div class="field-group">
                            <label for="current_pincode">PIN / Postal Code <span class="req">*</span></label>
                            <input type="text" id="current_pincode" name="current_pincode" required maxlength="12" placeholder="e.g., 577003">
                            <span class="field-error" data-error-for="current_pincode"></span>
                        </div>
                    </div>

                    <div class="subsection-row">
                        <div class="subsection-heading">Permanent Address</div>
                        <label class="checkbox-inline">
                            <input type="checkbox" id="same_as_current" name="same_as_current" value="1">
                            <span>Same as Current Residential Address</span>
                        </label>
                    </div>
                    <div id="permanent-address-fields">
                        <div class="form-grid grid-1">
                            <div class="field-group">
                                <label for="permanent_address">Permanent Street Address <span class="req">*</span></label>
                                <textarea id="permanent_address" name="permanent_address" rows="2" required maxlength="300" placeholder="Enter complete permanent address"></textarea>
                                <span class="field-error" data-error-for="permanent_address"></span>
                            </div>
                        </div>
                        <div class="form-grid grid-3">
                            <div class="field-group">
                                <label for="permanent_city">City / Taluk <span class="req">*</span></label>
                                <input type="text" id="permanent_city" name="permanent_city" required maxlength="80" placeholder="City / Taluk">
                                <span class="field-error" data-error-for="permanent_city"></span>
                            </div>
                            <div class="field-group">
                                <label for="permanent_state">State / Province <span class="req">*</span></label>
                                <select id="permanent_state" name="permanent_state" required>
                                    <option value="">— Select State —</option>
                                    <?php foreach (INDIAN_STATES as $st): ?>
                                        <option value="<?= e($st) ?>"><?= e($st) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="field-error" data-error-for="permanent_state"></span>
                            </div>
                            <div class="field-group">
                                <label for="permanent_pincode">PIN / Postal Code <span class="req">*</span></label>
                                <input type="text" id="permanent_pincode" name="permanent_pincode" required maxlength="12" placeholder="Postal Code">
                                <span class="field-error" data-error-for="permanent_pincode"></span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 3: Guardian Information -->
                <section class="form-card" id="sec-guardian" data-track-section="sec-guardian">
                    <div class="form-card-header">
                        <span class="section-badge">Section 3</span>
                        <div>
                            <h2>Parent / Guardian Information</h2>
                            <p>Emergency contact and parent details required for VTU &amp; institute student records.</p>
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="field-group">
                            <label for="guardian_name">Parent / Guardian Full Name <span class="req">*</span></label>
                            <input type="text" id="guardian_name" name="guardian_name" required maxlength="100" placeholder="Full legal name">
                            <span class="field-error" data-error-for="guardian_name"></span>
                        </div>
                        <div class="field-group">
                            <label for="guardian_relation">Relationship <span class="req">*</span></label>
                            <select id="guardian_relation" name="guardian_relation" required>
                                <option value="">— Select Relationship —</option>
                                <?php foreach (RELATIONSHIP_OPTIONS as $val => $label): ?>
                                    <option value="<?= e($val) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-error-for="guardian_relation"></span>
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="field-group">
                            <label for="guardian_phone">Guardian Mobile Number <span class="req">*</span></label>
                            <input type="tel" id="guardian_phone" name="guardian_phone" required maxlength="20" placeholder="+91 98765 00000">
                            <span class="field-error" data-error-for="guardian_phone"></span>
                        </div>
                        <div class="field-group">
                            <label for="guardian_occupation">Occupation</label>
                            <input type="text" id="guardian_occupation" name="guardian_occupation" maxlength="80" placeholder="Optional">
                            <span class="field-error" data-error-for="guardian_occupation"></span>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Academic Background -->
                <section class="form-card" id="sec-academic" data-track-section="sec-academic">
                    <div class="form-card-header">
                        <span class="section-badge">Section 4</span>
                        <div>
                            <h2>Academic Qualification</h2>
                            <p>Provide details of your highest qualifying examination (II PUC / Diploma / Degree).</p>
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="field-group">
                            <label for="qualification">Qualifying Examination <span class="req">*</span></label>
                            <select id="qualification" name="qualification" required>
                                <option value="">— Select Qualification —</option>
                                <?php foreach (QUALIFICATION_OPTIONS as $val => $label): ?>
                                    <option value="<?= e($val) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-error-for="qualification"></span>
                        </div>
                        <div class="field-group">
                            <label for="stream">Stream / Discipline <span class="req">*</span></label>
                            <input type="text" id="stream" name="stream" required maxlength="100" placeholder="e.g., PCMC / Diploma CS / B.Com">
                            <span class="field-error" data-error-for="stream"></span>
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="field-group">
                            <label for="institution">PU College / Polytechnic / University <span class="req">*</span></label>
                            <input type="text" id="institution" name="institution" required maxlength="160" placeholder="Full name of previous institution">
                            <span class="field-error" data-error-for="institution"></span>
                        </div>
                        <div class="field-group">
                            <label for="board">Board / University <span class="req">*</span></label>
                            <input type="text" id="board" name="board" required maxlength="120" placeholder="e.g., Karnataka PU Board / CBSE / VTU">
                            <span class="field-error" data-error-for="board"></span>
                        </div>
                    </div>

                    <div class="form-grid grid-3">
                        <div class="field-group">
                            <label for="passing_year">Year of Passing <span class="req">*</span></label>
                            <input type="number" id="passing_year" name="passing_year" required min="1980" max="<?= (int) date('Y') + 1 ?>" placeholder="<?= (int) date('Y') ?>">
                            <span class="field-error" data-error-for="passing_year"></span>
                        </div>
                        <div class="field-group">
                            <label for="score_type">Grading Scale <span class="req">*</span></label>
                            <select id="score_type" name="score_type" required>
                                <option value="Percentage">Percentage (%)</option>
                                <option value="CGPA">CGPA (out of 10.0)</option>
                            </select>
                        </div>
                        <div class="field-group">
                            <label for="score">Aggregate Score <span class="req">*</span></label>
                            <input type="number" id="score" name="score" required step="0.01" min="0" max="100" placeholder="e.g., 89.50">
                            <span class="field-error" data-error-for="score"></span>
                        </div>
                    </div>
                </section>

                <!-- Section 5: Program & Admission Quota -->
                <section class="form-card" id="sec-program" data-track-section="sec-program">
                    <div class="form-card-header">
                        <span class="section-badge">Section 5</span>
                        <div>
                            <h2>Program, Admission Quota &amp; Facilities</h2>
                            <p>Select your desired degree level, JITD branch/specialization, counseling quota, and campus facilities.</p>
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="field-group">
                            <label for="program_level">Level of Study <span class="req">*</span></label>
                            <select id="program_level" name="program_level" required>
                                <option value="">— Select Level —</option>
                                <?php foreach (array_keys(PROGRAMS_BY_LEVEL) as $lvl): ?>
                                    <option value="<?= e($lvl) ?>"><?= e($lvl) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-error-for="program_level"></span>
                        </div>
                        <div class="field-group">
                            <label for="program">Preferred Branch / Specialization <span class="req">*</span></label>
                            <select id="program" name="program" required disabled>
                                <option value="">— Select Level of Study First —</option>
                            </select>
                            <span class="field-error" data-error-for="program"></span>
                        </div>
                    </div>

                    <div class="form-grid grid-3">
                        <div class="field-group">
                            <label for="admission_quota">Admission Quota <span class="req">*</span></label>
                            <select id="admission_quota" name="admission_quota" required>
                                <option value="">— Select Quota —</option>
                                <?php foreach (ADMISSION_QUOTAS as $val => $label): ?>
                                    <option value="<?= e($val) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-error-for="admission_quota"></span>
                        </div>
                        <div class="field-group">
                            <label for="entrance_rank">Entrance Rank / CET No.</label>
                            <input type="text" id="entrance_rank" name="entrance_rank" maxlength="40" placeholder="Optional (e.g., KCET 14520)">
                            <span class="field-error" data-error-for="entrance_rank"></span>
                        </div>
                        <div class="field-group">
                            <label for="study_mode">Entry / Study Mode <span class="req">*</span></label>
                            <select id="study_mode" name="study_mode" required>
                                <option value="">— Select Mode —</option>
                                <?php foreach (STUDY_MODES as $val => $label): ?>
                                    <option value="<?= e($val) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-error-for="study_mode"></span>
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="field-group">
                            <span class="label-text">Hostel Accommodation Required?</span>
                            <div class="radio-group">
                                <label class="radio-option"><input type="radio" name="hostel" value="No" checked><span>No</span></label>
                                <label class="radio-option"><input type="radio" name="hostel" value="Yes"><span>Yes, Hostel Required</span></label>
                            </div>
                        </div>
                        <div class="field-group">
                            <span class="label-text">College Bus Transport Required?</span>
                            <div class="radio-group">
                                <label class="radio-option"><input type="radio" name="transport" value="No" checked><span>No</span></label>
                                <label class="radio-option"><input type="radio" name="transport" value="Yes"><span>Yes, Transport Required</span></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid grid-1">
                        <div class="field-group">
                            <label for="notes">Achievements / Extracurriculars / Additional Remarks</label>
                            <textarea id="notes" name="notes" rows="3" maxlength="500" placeholder="Optional: Share academic awards, sports/NCC achievements, or scholarship eligibility (max 500 characters)."></textarea>
                            <small class="field-hint"><span id="notes-count">0</span> / 500 characters</small>
                        </div>
                    </div>
                </section>

                <!-- Section 6: Declaration & Submission -->
                <section class="form-card" id="sec-declaration" data-track-section="sec-declaration">
                    <div class="form-card-header">
                        <span class="section-badge">Section 6</span>
                        <div>
                            <h2>Declaration &amp; Final Submission</h2>
                            <p>Verify all entered information carefully before submitting your official registration to JIT Davanagere.</p>
                        </div>
                    </div>

                    <div class="declaration-box">
                        <label class="checkbox-declaration">
                            <input type="checkbox" id="declaration" name="declaration" value="1" required>
                            <span>
                                I hereby declare that all details furnished in this online admission application to <strong><?= e(INSTITUTION['name']) ?></strong> are true, complete, and accurate to the best of my knowledge. I agree to abide by the rules of the Institute and VTU, Belagavi, and understand that any false information may result in cancellation of admission.
                            </span>
                        </label>
                        <span class="field-error" data-error-for="declaration"></span>
                    </div>

                    <div class="form-grid grid-2 signature-row">
                        <div class="field-group">
                            <label for="signature">Applicant Digital Signature (Type Full Name) <span class="req">*</span></label>
                            <input type="text" id="signature" name="signature" required maxlength="100" placeholder="Type your full name as signature">
                            <span class="field-error" data-error-for="signature"></span>
                        </div>
                        <div class="field-group">
                            <span class="label-text">Signature Preview</span>
                            <div class="signature-preview" id="signature-preview">Your signature will appear here</div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="form-actions-left">
                            <button type="reset" class="btn btn-ghost" id="btn-reset-form">Reset Form</button>
                            <button type="button" class="btn btn-secondary" id="btn-preview-form">Preview Application</button>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg" id="btn-submit-form">
                            <span class="btn-label">Submit Official Application</span>
                            <span class="btn-spinner" aria-hidden="true" hidden></span>
                        </button>
                    </div>
                </section>
            </form>
        </div>
    </main>

    <!-- Official Footer -->
    <footer class="site-footer no-print">
        <div class="container footer-grid">
            <div>
                <div class="footer-brand-row">
                    <img class="footer-logo" src="assets/images/jgi-logo.png" alt="JGI Logo" width="46" height="46">
                    <div>
                        <div class="footer-trust"><?= e(INSTITUTION['trust']) ?></div>
                        <div class="footer-brand"><?= e(INSTITUTION['name']) ?></div>
                    </div>
                </div>
                <p><?= e(INSTITUTION['address']) ?></p>
                <p class="footer-accred"><?= e(INSTITUTION['accreditation']) ?></p>
                <p class="footer-accred"><?= e(INSTITUTION['affiliation']) ?></p>
            </div>
            <div>
                <h3>Admissions Contact</h3>
                <ul>
                    <li>Office: <?= e(INSTITUTION['phone']) ?></li>
                    <li>Admissions: <?= e(INSTITUTION['mobile']) ?></li>
                    <li>Email: <a href="mailto:<?= e(INSTITUTION['email']) ?>"><?= e(INSTITUTION['email']) ?></a></li>
                    <li>Info: <a href="mailto:<?= e(INSTITUTION['info_email']) ?>"><?= e(INSTITUTION['info_email']) ?></a></li>
                    <li>Official Site: <a href="<?= e(INSTITUTION['website']) ?>" target="_blank" rel="noopener noreferrer">jitd.ac.in &#8599;</a></li>
                </ul>
            </div>
            <div>
                <h3>Counseling Codes &amp; Links</h3>
                <ul>
                    <li>VTU College Code: <strong><?= e(INSTITUTION['college_code']) ?></strong></li>
                    <li>KCET Code: <strong><?= e(INSTITUTION['kcet_code']) ?></strong></li>
                    <li>PGCET Code: <strong><?= e(INSTITUTION['pgcet_code']) ?></strong></li>
                    <li><a href="#programs-section">Academic Programs</a></li>
                    <li><button type="button" class="footer-link-btn" id="btn-footer-lookup">Retrieve Submitted Slip</button></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <span>&copy; <?= date('Y') ?> <?= e(INSTITUTION['name']) ?>. All Rights Reserved.</span>
                <span>Online Admission Registration Portal &bull; HTML5, CSS3, JavaScript, jQuery &amp; PHP</span>
            </div>
        </div>
    </footer>

    <!-- Pre-Submission Preview Modal -->
    <div class="modal-overlay no-print" id="preview-modal" role="dialog" aria-modal="true" aria-labelledby="preview-modal-title" hidden>
        <div class="modal-dialog modal-lg">
            <div class="modal-header">
                <h2 id="preview-modal-title">Review Application Before Submission</h2>
                <button type="button" class="modal-close" data-close-modal="preview-modal" aria-label="Close preview">&times;</button>
            </div>
            <div class="modal-body" id="preview-modal-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="preview-modal">Edit Details</button>
                <button type="button" class="btn btn-primary" id="btn-confirm-submit">Confirm &amp; Submit Application</button>
            </div>
        </div>
    </div>

    <!-- Retrieve / Lookup Application Modal -->
    <div class="modal-overlay no-print" id="lookup-modal" role="dialog" aria-modal="true" aria-labelledby="lookup-modal-title" hidden>
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 id="lookup-modal-title">Retrieve Submitted Acknowledgement Slip</h2>
                <button type="button" class="modal-close" data-close-modal="lookup-modal" aria-label="Close lookup modal">&times;</button>
            </div>
            <form id="lookup-form" novalidate>
                <div class="modal-body">
                    <p class="modal-intro">Enter the Application Reference ID and Email Address used during submission to view and reprint your official JITD slip.</p>
                    <div id="lookup-error" class="alert-banner alert-error" hidden></div>
                    <div class="field-group">
                        <label for="lookup_ref_id">Application Reference ID <span class="req">*</span></label>
                        <input type="text" id="lookup_ref_id" name="reference_id" required placeholder="e.g., JITD-2026-A1B2C3" style="text-transform: uppercase;">
                    </div>
                    <div class="field-group" style="margin-top: 1rem;">
                        <label for="lookup_email">Registered Email Address <span class="req">*</span></label>
                        <input type="email" id="lookup_email" name="email" required placeholder="student@example.com">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-close-modal="lookup-modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="btn-lookup-submit">Retrieve Slip</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast no-print" id="toast" role="status" aria-live="polite" hidden></div>

    <script>
        window.PORTAL_CONFIG = {
            programsByLevel: <?= $programsJson ?>
        };
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
