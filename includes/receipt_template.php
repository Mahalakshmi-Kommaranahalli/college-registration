<?php
declare(strict_types=1);

/**
 * Renders the formatted, printable Official Application Acknowledgement Slip
 * for Jain Institute of Technology, Davanagere (JITD).
 */
function render_receipt_html(array $application): string
{
    $refId = (string) ($application['reference_id'] ?? '');
    $fullName = (string) ($application['full_name'] ?? '');
    $initials = '';
    foreach (preg_split('/\s+/', trim($fullName)) ?: [] as $part) {
        if ($part !== '' && mb_strlen($initials, 'UTF-8') < 2) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8');
        }
    }
    if ($initials === '') {
        $initials = 'AP';
    }

    $photoData = (string) ($application['photo_data_uri'] ?? '');
    $hasPhoto = $photoData !== '' && preg_match('#^data:image/(jpeg|png|webp);base64,[A-Za-z0-9+/=]+$#', $photoData) === 1;

    $submittedAt = (string) ($application['submitted_at_display'] ?? date('d F Y, h:i A T'));
    $status = (string) ($application['status'] ?? 'SUBMITTED — PENDING VERIFICATION');
    $dobFormatted = format_display_date((string) ($application['dob'] ?? ''));
    $age = (string) ($application['age'] ?? '');
    $barcodeSvg = generate_verification_bars($refId);

    $currentAddr = nl2br(e((string) ($application['current_address'] ?? '')), false);
    $currentCityLine = implode(', ', array_filter([
        (string) ($application['current_city'] ?? ''),
        (string) ($application['current_state'] ?? ''),
        (string) ($application['current_pincode'] ?? ''),
    ]));

    $sameAddr = !empty($application['same_as_current']);
    $permAddr = $sameAddr
        ? '<em>Same as Current Residential Address</em>'
        : nl2br(e((string) ($application['permanent_address'] ?? '')), false) .
          '<br>' . e(implode(', ', array_filter([
              (string) ($application['permanent_city'] ?? ''),
              (string) ($application['permanent_state'] ?? ''),
              (string) ($application['permanent_pincode'] ?? ''),
          ])));

    ob_start();
    ?>
    <article class="receipt-sheet" id="printable-receipt" aria-label="Official Application Acknowledgement Slip">
        <div class="receipt-watermark" aria-hidden="true"><?= e(INSTITUTION['short_name']) ?></div>

        <!-- Top Success Strip (screen only) -->
        <div class="receipt-success-banner no-print">
            <div class="receipt-success-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <div>
                <strong>Application Successfully Submitted &amp; Recorded</strong>
                <p>Print or save this official JIT Davanagere acknowledgement slip for document verification during admission counselling.</p>
            </div>
        </div>

        <!-- Institutional Letterhead -->
        <header class="receipt-header">
            <div class="receipt-brand">
                <div class="receipt-crest" aria-hidden="true">
                    <svg viewBox="0 0 72 72" width="58" height="58" xmlns="http://www.w3.org/2000/svg">
                        <path d="M36 4 L64 14 V35 C64 51 52 63 36 68 C20 63 8 51 8 35 V14 Z" fill="#0B2239" stroke="#C49A2B" stroke-width="2.6"/>
                        <path d="M36 10 L58 18 V35 C58 47.5 48.5 57.5 36 62 C23.5 57.5 14 47.5 14 35 V18 Z" fill="none" stroke="#C49A2B" stroke-width="1" opacity="0.65"/>
                        <path d="M18 35 C18 25 26 19 36 19 C46 19 54 25 54 35" fill="none" stroke="#C49A2B" stroke-width="1.4" opacity="0.7"/>
                        <text x="36" y="40" text-anchor="middle" fill="#FFFFFF" font-family="Merriweather, Georgia, serif" font-size="16" font-weight="900" letter-spacing="1.2">JIT</text>
                        <line x1="21" y1="45" x2="51" y2="45" stroke="#C49A2B" stroke-width="1.6"/>
                        <text x="36" y="54" text-anchor="middle" fill="#F0CF7D" font-family="Inter, Arial, sans-serif" font-size="7.2" font-weight="700" letter-spacing="1.4">EST. 2011</text>
                    </svg>
                </div>
                <div>
                    <div class="receipt-trust"><?= e(INSTITUTION['trust']) ?></div>
                    <div class="receipt-inst-name"><?= e(INSTITUTION['name']) ?></div>
                    <div class="receipt-inst-meta"><?= e(INSTITUTION['accreditation']) ?></div>
                    <div class="receipt-inst-meta"><?= e(INSTITUTION['affiliation']) ?></div>
                </div>
            </div>
            <div class="receipt-doc-meta">
                <span class="receipt-doc-badge">ADMISSION ACKNOWLEDGEMENT</span>
                <div class="receipt-session"><?= e(INSTITUTION['session']) ?></div>
                <div class="receipt-codes">Code: <?= e(INSTITUTION['college_code']) ?> &bull; KCET: <?= e(INSTITUTION['kcet_code']) ?> &bull; PGCET: <?= e(INSTITUTION['pgcet_code']) ?></div>
            </div>
        </header>

        <!-- Key Reference Strip -->
        <section class="receipt-ref-bar">
            <div class="receipt-ref-item">
                <span class="receipt-ref-label">Application Reference ID</span>
                <div class="receipt-ref-id-row">
                    <span class="receipt-ref-value" id="receipt-ref-id"><?= e($refId) ?></span>
                    <button type="button" class="btn-copy-id no-print" data-copy="<?= e($refId) ?>" title="Copy Reference ID">
                        Copy ID
                    </button>
                </div>
            </div>
            <div class="receipt-ref-item">
                <span class="receipt-ref-label">Date &amp; Time of Submission</span>
                <span class="receipt-ref-text"><?= e($submittedAt) ?></span>
            </div>
            <div class="receipt-ref-item">
                <span class="receipt-ref-label">Application Status</span>
                <span class="receipt-status-pill"><?= e($status) ?></span>
            </div>
            <div class="receipt-ref-barcode">
                <?= $barcodeSvg ?>
                <span class="receipt-barcode-caption">E-VERIFIED RECORD</span>
            </div>
        </section>

        <!-- Summary Hero with Photo -->
        <section class="receipt-summary-grid">
            <div class="receipt-summary-details">
                <div class="receipt-applicant-name"><?= e($fullName) ?></div>
                <div class="receipt-applicant-program"><?= e((string) ($application['program'] ?? '')) ?></div>
                <div class="receipt-summary-chips">
                    <span><strong>Level:</strong> <?= e((string) ($application['program_level'] ?? '')) ?></span>
                    <span><strong>Quota:</strong> <?= e((string) ($application['admission_quota'] ?? '')) ?></span>
                    <span><strong>Mode:</strong> <?= e((string) ($application['study_mode'] ?? '')) ?></span>
                </div>
            </div>
            <div class="receipt-photo-box">
                <?php if ($hasPhoto): ?>
                    <img src="<?= e($photoData) ?>" alt="Applicant photograph of <?= e($fullName) ?>">
                <?php else: ?>
                    <div class="receipt-photo-placeholder">
                        <span class="receipt-initials"><?= e($initials) ?></span>
                        <small>Affix Passport<br>Photo Here</small>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Section 1: Personal Details -->
        <section class="receipt-section">
            <h3 class="receipt-section-title">1. Personal Information</h3>
            <table class="receipt-table">
                <tbody>
                    <tr>
                        <th>Full Legal Name</th>
                        <td><?= e($fullName) ?></td>
                        <th>Date of Birth</th>
                        <td><?= e($dobFormatted) ?><?= $age !== '' ? ' (' . e($age) . ' yrs)' : '' ?></td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td><?= e((string) ($application['gender'] ?? '')) ?></td>
                        <th>Nationality</th>
                        <td><?= e((string) ($application['nationality'] ?? '')) ?></td>
                    </tr>
                    <tr>
                        <th>Category</th>
                        <td><?= e((string) ($application['category'] ?? '')) ?></td>
                        <th>Blood Group</th>
                        <td><?= e((string) ($application['blood_group'] ?? 'Not Specified')) ?></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- Section 2: Contact & Address -->
        <section class="receipt-section">
            <h3 class="receipt-section-title">2. Contact &amp; Address Details</h3>
            <table class="receipt-table">
                <tbody>
                    <tr>
                        <th>Email Address</th>
                        <td><?= e((string) ($application['email'] ?? '')) ?></td>
                        <th>Mobile Number</th>
                        <td><?= e((string) ($application['phone'] ?? '')) ?></td>
                    </tr>
                    <tr>
                        <th>Alternate Phone</th>
                        <td colspan="3"><?= e((string) ($application['alt_phone'] ?: '—')) ?></td>
                    </tr>
                    <tr>
                        <th>Current Address</th>
                        <td colspan="3"><?= $currentAddr ?><br><?= e($currentCityLine) ?></td>
                    </tr>
                    <tr>
                        <th>Permanent Address</th>
                        <td colspan="3"><?= $permAddr ?></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- Section 3: Guardian Information -->
        <section class="receipt-section">
            <h3 class="receipt-section-title">3. Parent / Guardian Information</h3>
            <table class="receipt-table">
                <tbody>
                    <tr>
                        <th>Name of Guardian</th>
                        <td><?= e((string) ($application['guardian_name'] ?? '')) ?></td>
                        <th>Relationship</th>
                        <td><?= e((string) ($application['guardian_relation'] ?? '')) ?></td>
                    </tr>
                    <tr>
                        <th>Guardian Mobile</th>
                        <td><?= e((string) ($application['guardian_phone'] ?? '')) ?></td>
                        <th>Occupation</th>
                        <td><?= e((string) ($application['guardian_occupation'] ?: '—')) ?></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- Section 4: Academic Background -->
        <section class="receipt-section">
            <h3 class="receipt-section-title">4. Academic Qualification</h3>
            <table class="receipt-table">
                <tbody>
                    <tr>
                        <th>Qualifying Examination</th>
                        <td><?= e((string) ($application['qualification'] ?? '')) ?></td>
                        <th>Stream / Discipline</th>
                        <td><?= e((string) ($application['stream'] ?? '')) ?></td>
                    </tr>
                    <tr>
                        <th>Institution / College</th>
                        <td><?= e((string) ($application['institution'] ?? '')) ?></td>
                        <th>Board / University</th>
                        <td><?= e((string) ($application['board'] ?? '')) ?></td>
                    </tr>
                    <tr>
                        <th>Year of Passing</th>
                        <td><?= e((string) ($application['passing_year'] ?? '')) ?></td>
                        <th>Aggregate Score</th>
                        <td><strong><?= e((string) ($application['score'] ?? '')) ?></strong> (<?= e((string) ($application['score_type'] ?? 'Percentage')) ?>)</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- Section 5: Program & Admission Quota -->
        <section class="receipt-section">
            <h3 class="receipt-section-title">5. Program, Quota &amp; Campus Facilities</h3>
            <table class="receipt-table">
                <tbody>
                    <tr>
                        <th>Level of Study</th>
                        <td><?= e((string) ($application['program_level'] ?? '')) ?></td>
                        <th>Study Mode</th>
                        <td><?= e((string) ($application['study_mode'] ?? '')) ?></td>
                    </tr>
                    <tr>
                        <th>Selected Program</th>
                        <td colspan="3"><strong><?= e((string) ($application['program'] ?? '')) ?></strong></td>
                    </tr>
                    <tr>
                        <th>Admission Quota</th>
                        <td><?= e((string) ($application['admission_quota'] ?? '')) ?></td>
                        <th>Entrance Rank / Score</th>
                        <td><?= e((string) ($application['entrance_rank'] ?: 'Not Applicable / Pending')) ?></td>
                    </tr>
                    <tr>
                        <th>Hostel Required</th>
                        <td><?= e((string) ($application['hostel'] ?? 'No')) ?></td>
                        <th>College Bus Transport</th>
                        <td><?= e((string) ($application['transport'] ?? 'No')) ?></td>
                    </tr>
                    <?php if (!empty($application['notes'])): ?>
                    <tr>
                        <th>Remarks / Achievements</th>
                        <td colspan="3"><?= nl2br(e((string) $application['notes']), false) ?></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <!-- Declaration & Signatures -->
        <section class="receipt-declaration">
            <p>
                <strong>Applicant Declaration:</strong> I hereby certify that the particulars furnished in this online admission application to <?= e(INSTITUTION['name']) ?> are true, complete, and accurate to the best of my knowledge. I agree to abide by the rules and regulations of the Institute and VTU, Belagavi, and understand that any false information may result in cancellation of my admission.
            </p>
            <div class="receipt-signatures">
                <div class="sig-block">
                    <div class="sig-script"><?= e((string) ($application['signature'] ?? $fullName)) ?></div>
                    <div class="sig-line">Applicant Digital Signature</div>
                    <small>Signed on <?= e($submittedAt) ?></small>
                </div>
                <div class="sig-block sig-right">
                    <div class="sig-seal">
                        <span>JIT<br>DAVANAGERE<br>ADMISSIONS</span>
                    </div>
                    <div class="sig-line">Authorized Registrar / Principal</div>
                    <small>College Code: <?= e(INSTITUTION['college_code']) ?> &bull; System Generated Slip</small>
                </div>
            </div>
        </section>

        <footer class="receipt-footer">
            <div><?= e(INSTITUTION['address']) ?></div>
            <div>Tel: <?= e(INSTITUTION['phone']) ?> / <?= e(INSTITUTION['mobile']) ?> &bull; Email: <?= e(INSTITUTION['email']) ?> &bull; <?= e(INSTITUTION['website_label']) ?></div>
        </footer>

        <!-- Action Buttons (screen only) -->
        <div class="receipt-actions no-print">
            <button type="button" class="btn btn-primary" id="btn-print-receipt">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                Print / Save as PDF
            </button>
            <button type="button" class="btn btn-secondary" id="btn-new-application">
                Submit Another Application
            </button>
        </div>
    </article>
    <?php
    return (string) ob_get_clean();
}
