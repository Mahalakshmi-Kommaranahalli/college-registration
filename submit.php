<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/receipt_template.php';

$isAjax = (
    (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && stripos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
);

function send_json_response(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($isAjax) {
        send_json_response(['ok' => false, 'message' => 'Invalid request method. Please submit the form via POST.'], 405);
    }
    header('Location: index.php');
    exit;
}

// Verify CSRF token
$csrfToken = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : null;
if (!verify_csrf_token($csrfToken)) {
    $msg = 'Your session token has expired or is invalid. Please refresh the page and submit again.';
    if ($isAjax) {
        send_json_response(['ok' => false, 'message' => $msg], 403);
    }
    render_error_page('Session Expired', $msg, []);
}

// Honeypot spam check
if (!empty($_POST['website_url'])) {
    $msg = 'Submission rejected by automated spam protection.';
    if ($isAjax) {
        send_json_response(['ok' => false, 'message' => $msg], 400);
    }
    render_error_page('Submission Rejected', $msg, []);
}

// Collect & sanitize fields
$firstName = clean_text($_POST['first_name'] ?? '', 60);
$middleName = clean_text($_POST['middle_name'] ?? '', 60);
$lastName = clean_text($_POST['last_name'] ?? '', 60);
$fullName = trim(preg_replace('/\s+/', ' ', "$firstName $middleName $lastName") ?? '');

$dob = clean_text($_POST['dob'] ?? '', 10);
$gender = clean_text($_POST['gender'] ?? '', 40);
$nationality = clean_text($_POST['nationality'] ?? '', 60);
$bloodGroup = clean_text($_POST['blood_group'] ?? '', 10);
$category = clean_text($_POST['category'] ?? '', 40);

$email = strtolower(clean_text($_POST['email'] ?? '', 120));
$phone = clean_text($_POST['phone'] ?? '', 20);
$altPhone = clean_text($_POST['alt_phone'] ?? '', 20);

$currentAddress = clean_multiline($_POST['current_address'] ?? '', 300);
$currentCity = clean_text($_POST['current_city'] ?? '', 80);
$currentState = clean_text($_POST['current_state'] ?? '', 80);
$currentPincode = clean_text($_POST['current_pincode'] ?? '', 12);

$sameAsCurrent = !empty($_POST['same_as_current']);
$permanentAddress = $sameAsCurrent ? $currentAddress : clean_multiline($_POST['permanent_address'] ?? '', 300);
$permanentCity = $sameAsCurrent ? $currentCity : clean_text($_POST['permanent_city'] ?? '', 80);
$permanentState = $sameAsCurrent ? $currentState : clean_text($_POST['permanent_state'] ?? '', 80);
$permanentPincode = $sameAsCurrent ? $currentPincode : clean_text($_POST['permanent_pincode'] ?? '', 12);

$guardianName = clean_text($_POST['guardian_name'] ?? '', 100);
$guardianRelation = clean_text($_POST['guardian_relation'] ?? '', 40);
$guardianPhone = clean_text($_POST['guardian_phone'] ?? '', 20);
$guardianOccupation = clean_text($_POST['guardian_occupation'] ?? '', 80);

$qualification = clean_text($_POST['qualification'] ?? '', 100);
$stream = clean_text($_POST['stream'] ?? '', 100);
$institution = clean_text($_POST['institution'] ?? '', 160);
$board = clean_text($_POST['board'] ?? '', 120);
$passingYear = clean_text($_POST['passing_year'] ?? '', 4);
$scoreType = clean_text($_POST['score_type'] ?? 'Percentage', 20);
$score = clean_text($_POST['score'] ?? '', 10);

$programLevel = clean_text($_POST['program_level'] ?? '', 60);
$program = clean_text($_POST['program'] ?? '', 140);
$studyMode = clean_text($_POST['study_mode'] ?? '', 40);
$admissionQuota = clean_text($_POST['admission_quota'] ?? '', 40);
$entranceRank = clean_text($_POST['entrance_rank'] ?? '', 40);
$hostel = clean_text($_POST['hostel'] ?? 'No', 10);
$transport = clean_text($_POST['transport'] ?? 'No', 10);
$notes = clean_multiline($_POST['notes'] ?? '', 500);

$signature = clean_text($_POST['signature'] ?? '', 100);
$declaration = !empty($_POST['declaration']);

// Server-side validation
$errors = [];

if ($firstName === '' || mb_strlen($firstName, 'UTF-8') < 2) {
    $errors['first_name'] = 'Please enter your first name (minimum 2 characters).';
}
if ($lastName === '') {
    $errors['last_name'] = 'Please enter your last name / surname.';
}

$age = null;
if ($dob === '' || preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob) !== 1) {
    $errors['dob'] = 'Please enter a valid date of birth.';
} else {
    $age = calculate_age($dob);
    if ($age === null) {
        $errors['dob'] = 'Date of birth cannot be in the future.';
    } elseif ($age < 14 || $age > 90) {
        $errors['dob'] = 'Applicant age must be between 14 and 90 years.';
    }
}

if (!array_key_exists($gender, GENDER_OPTIONS)) {
    $errors['gender'] = 'Please select a valid gender option.';
}
if ($nationality === '' || mb_strlen($nationality, 'UTF-8') < 2) {
    $errors['nationality'] = 'Please enter your nationality.';
}
if ($bloodGroup !== '' && !in_array($bloodGroup, BLOOD_GROUPS, true)) {
    $errors['blood_group'] = 'Please select a valid blood group.';
}
if (!array_key_exists($category, CATEGORY_OPTIONS)) {
    $errors['category'] = 'Please select a valid reservation category.';
}

if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Please enter a valid email address.';
}

$phoneDigits = preg_replace('/\D+/', '', $phone) ?? '';
if (strlen($phoneDigits) < 10 || strlen($phoneDigits) > 15) {
    $errors['phone'] = 'Please enter a valid mobile number (10–15 digits).';
}

if ($altPhone !== '') {
    $altDigits = preg_replace('/\D+/', '', $altPhone) ?? '';
    if (strlen($altDigits) < 10 || strlen($altDigits) > 15) {
        $errors['alt_phone'] = 'Alternate phone number must contain 10–15 digits.';
    }
}

if ($currentAddress === '' || mb_strlen($currentAddress, 'UTF-8') < 8) {
    $errors['current_address'] = 'Please enter your complete current residential address.';
}
if ($currentCity === '') {
    $errors['current_city'] = 'Please enter your city or town.';
}
if (!in_array($currentState, INDIAN_STATES, true)) {
    $errors['current_state'] = 'Please select your state / province.';
}
if (!preg_match('/^[A-Za-z0-9\s-]{4,10}$/', $currentPincode)) {
    $errors['current_pincode'] = 'Please enter a valid postal / PIN code.';
}

if (!$sameAsCurrent) {
    if ($permanentAddress === '' || mb_strlen($permanentAddress, 'UTF-8') < 8) {
        $errors['permanent_address'] = 'Please enter your permanent address or check "Same as Current Address".';
    }
    if ($permanentCity === '') {
        $errors['permanent_city'] = 'Please enter your permanent city.';
    }
    if (!in_array($permanentState, INDIAN_STATES, true)) {
        $errors['permanent_state'] = 'Please select your permanent state / province.';
    }
    if (!preg_match('/^[A-Za-z0-9\s-]{4,10}$/', $permanentPincode)) {
        $errors['permanent_pincode'] = 'Please enter a valid permanent postal / PIN code.';
    }
}

if ($guardianName === '' || mb_strlen($guardianName, 'UTF-8') < 2) {
    $errors['guardian_name'] = 'Please enter parent or guardian full name.';
}
if (!array_key_exists($guardianRelation, RELATIONSHIP_OPTIONS)) {
    $errors['guardian_relation'] = 'Please select relationship with applicant.';
}
$guardianDigits = preg_replace('/\D+/', '', $guardianPhone) ?? '';
if (strlen($guardianDigits) < 10 || strlen($guardianDigits) > 15) {
    $errors['guardian_phone'] = 'Please enter a valid guardian contact number.';
}

if (!array_key_exists($qualification, QUALIFICATION_OPTIONS)) {
    $errors['qualification'] = 'Please select your highest qualifying examination.';
}
if ($stream === '') {
    $errors['stream'] = 'Please enter your academic stream or discipline.';
}
if ($institution === '' || mb_strlen($institution, 'UTF-8') < 3) {
    $errors['institution'] = 'Please enter the name of your school or college.';
}
if ($board === '' || mb_strlen($board, 'UTF-8') < 2) {
    $errors['board'] = 'Please enter the board or university name.';
}
$yearInt = (int) $passingYear;
$maxYear = (int) date('Y') + 1;
if (!preg_match('/^\d{4}$/', $passingYear) || $yearInt < 1980 || $yearInt > $maxYear) {
    $errors['passing_year'] = "Please enter a valid passing year between 1980 and {$maxYear}.";
}

if (!in_array($scoreType, ['Percentage', 'CGPA'], true)) {
    $scoreType = 'Percentage';
}
if ($score === '' || !is_numeric($score)) {
    $errors['score'] = 'Please enter a numeric aggregate score.';
} else {
    $scoreVal = (float) $score;
    if ($scoreType === 'Percentage' && ($scoreVal < 0 || $scoreVal > 100)) {
        $errors['score'] = 'Percentage must be between 0 and 100.';
    } elseif ($scoreType === 'CGPA' && ($scoreVal < 0 || $scoreVal > 10)) {
        $errors['score'] = 'CGPA must be between 0.0 and 10.0.';
    }
}

if (!array_key_exists($programLevel, PROGRAMS_BY_LEVEL)) {
    $errors['program_level'] = 'Please select a valid level of study.';
} elseif (!in_array($program, PROGRAMS_BY_LEVEL[$programLevel], true)) {
    $errors['program'] = 'Please select a valid program for the chosen level of study.';
}

if (!array_key_exists($studyMode, STUDY_MODES)) {
    $errors['study_mode'] = 'Please select a valid study mode.';
}
if (!array_key_exists($admissionQuota, ADMISSION_QUOTAS)) {
    $errors['admission_quota'] = 'Please select your admission quota / entry channel.';
}
if (!in_array($hostel, ['Yes', 'No'], true)) {
    $hostel = 'No';
}
if (!in_array($transport, ['Yes', 'No'], true)) {
    $transport = 'No';
}

if ($signature === '' || mb_strlen($signature, 'UTF-8') < 2) {
    $errors['signature'] = 'Please type your full name as your digital signature.';
}
if (!$declaration) {
    $errors['declaration'] = 'You must accept the applicant declaration before submitting.';
}

// Optional photo upload handling (safe MIME validation + base64 embed)
$photoDataUri = '';
if (isset($_FILES['photo']) && is_array($_FILES['photo']) && ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    $uploadErr = (int) ($_FILES['photo']['error'] ?? UPLOAD_ERR_OK);
    if ($uploadErr !== UPLOAD_ERR_OK) {
        $errors['photo'] = 'Photograph upload failed. Please try a smaller image file.';
    } else {
        $tmpPath = (string) ($_FILES['photo']['tmp_name'] ?? '');
        $size = (int) ($_FILES['photo']['size'] ?? 0);
        if ($size <= 0 || $size > 2 * 1024 * 1024) {
            $errors['photo'] = 'Photograph must be 2 MB or smaller.';
        } elseif (!is_uploaded_file($tmpPath)) {
            $errors['photo'] = 'Invalid file upload detected.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = (string) $finfo->file($tmpPath);
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($mime, $allowedMimes, true)) {
                $errors['photo'] = 'Photograph must be a JPEG, PNG, or WEBP image.';
            } else {
                $bytes = file_get_contents($tmpPath);
                if ($bytes === false) {
                    $errors['photo'] = 'Could not read uploaded photograph.';
                } else {
                    $photoDataUri = 'data:' . $mime . ';base64,' . base64_encode($bytes);
                }
            }
        }
    }
}

if (!empty($errors)) {
    $message = 'Please review and correct the highlighted fields before submitting.';
    if ($isAjax) {
        send_json_response([
            'ok' => false,
            'message' => $message,
            'errors' => $errors,
        ], 422);
    }
    render_error_page('Incomplete or Invalid Application', $message, $errors);
}

// Build validated record
$referenceId = generate_application_id();
$submittedIso = date('c');
$submittedDisplay = date('d F Y, h:i A T');

$formattedScore = $scoreType === 'Percentage'
    ? number_format((float) $score, 2) . '%'
    : number_format((float) $score, 2) . ' / 10.0';

$application = [
    'reference_id'         => $referenceId,
    'submitted_at'         => $submittedIso,
    'submitted_at_display' => $submittedDisplay,
    'status'               => 'SUBMITTED — PENDING VERIFICATION',
    'first_name'           => $firstName,
    'middle_name'          => $middleName,
    'last_name'            => $lastName,
    'full_name'            => $fullName,
    'dob'                  => $dob,
    'age'                  => $age,
    'gender'               => $gender,
    'nationality'          => $nationality,
    'blood_group'          => $bloodGroup !== '' ? $bloodGroup : 'Not Specified',
    'category'             => CATEGORY_OPTIONS[$category],
    'email'                => $email,
    'phone'                => $phone,
    'alt_phone'            => $altPhone,
    'current_address'      => $currentAddress,
    'current_city'         => $currentCity,
    'current_state'        => $currentState,
    'current_pincode'      => $currentPincode,
    'same_as_current'      => $sameAsCurrent,
    'permanent_address'    => $permanentAddress,
    'permanent_city'       => $permanentCity,
    'permanent_state'      => $permanentState,
    'permanent_pincode'    => $permanentPincode,
    'guardian_name'        => $guardianName,
    'guardian_relation'    => $guardianRelation,
    'guardian_phone'       => $guardianPhone,
    'guardian_occupation'  => $guardianOccupation,
    'qualification'        => $qualification,
    'stream'               => $stream,
    'institution'          => $institution,
    'board'                => $board,
    'passing_year'         => $passingYear,
    'score_type'           => $scoreType,
    'score'                => $formattedScore,
    'program_level'        => $programLevel,
    'program'              => $program,
    'study_mode'           => STUDY_MODES[$studyMode],
    'admission_quota'      => ADMISSION_QUOTAS[$admissionQuota],
    'entrance_rank'        => $entranceRank,
    'hostel'               => $hostel,
    'transport'            => $transport,
    'notes'                => $notes,
    'signature'            => $signature,
    'photo_data_uri'       => $photoDataUri,
];

// Persist for lookup & reprint (non-fatal if filesystem is read-only)
$saved = save_application($application);
$receiptHtml = render_receipt_html($application);

if ($isAjax) {
    send_json_response([
        'ok'           => true,
        'reference_id' => $referenceId,
        'persisted'    => $saved,
        'message'      => 'Your application has been submitted successfully.',
        'receipt_html' => $receiptHtml,
    ]);
}

// Standalone HTML fallback when JS is disabled or form posted directly
render_standalone_receipt_page($referenceId, $receiptHtml);

function render_error_page(string $title, string $message, array $errors): never
{
    http_response_code(422);
    header('Content-Type: text/html; charset=UTF-8');
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($title) ?> | <?= e(INSTITUTION['name']) ?></title>
        <link rel="stylesheet" href="assets/css/styles.css">
    </head>
    <body>
        <main class="container fallback-wrap">
            <div class="card fallback-card">
                <h1 class="fallback-title"><?= e($title) ?></h1>
                <p><?= e($message) ?></p>
                <?php if (!empty($errors)): ?>
                    <ul class="fallback-error-list">
                        <?php foreach ($errors as $field => $err): ?>
                            <li><strong><?= e(ucwords(str_replace('_', ' ', (string) $field))) ?>:</strong> <?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <div class="fallback-actions">
                    <a href="index.php" class="btn btn-primary">Return to Application Form</a>
                </div>
            </div>
        </main>
    </body>
    </html>
    <?php
    exit;
}

function render_standalone_receipt_page(string $refId, string $receiptHtml): never
{
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Acknowledgement Slip <?= e($refId) ?> | <?= e(INSTITUTION['name']) ?></title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700&family=JetBrains+Mono:wght@500;700&family=Caveat:wght@600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="assets/css/styles.css">
    </head>
    <body>
        <header class="site-header no-print">
            <div class="container header-inner">
                <a href="index.php" class="brand-link">
                    <svg viewBox="0 0 72 72" width="46" height="46" aria-hidden="true">
                        <path d="M36 4 L64 14 V35 C64 51 52 63 36 68 C20 63 8 51 8 35 V14 Z" fill="#0B2239" stroke="#C49A2B" stroke-width="2.6"/>
                        <text x="36" y="40" text-anchor="middle" fill="#FFFFFF" font-family="Merriweather, Georgia, serif" font-size="16" font-weight="900">JIT</text>
                        <line x1="21" y1="45" x2="51" y2="45" stroke="#C49A2B" stroke-width="1.6"/>
                        <text x="36" y="54" text-anchor="middle" fill="#F0CF7D" font-family="Inter, Arial, sans-serif" font-size="7" font-weight="700">EST. 2011</text>
                    </svg>
                    <div>
                        <span class="brand-name"><?= e(INSTITUTION['name']) ?></span>
                        <span class="brand-sub"><?= e(INSTITUTION['office']) ?></span>
                    </div>
                </a>
                <a href="index.php" class="btn btn-outline-light">Back to Portal</a>
            </div>
        </header>

        <main class="container receipt-page-main">
            <?= $receiptHtml ?>
        </main>

        <script>
            document.getElementById('btn-print-receipt')?.addEventListener('click', () => window.print());
            document.getElementById('btn-new-application')?.addEventListener('click', () => { window.location.href = 'index.php'; });
            document.querySelectorAll('.btn-copy-id').forEach(btn => {
                btn.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(btn.dataset.copy || '');
                        const old = btn.textContent;
                        btn.textContent = 'Copied!';
                        setTimeout(() => { btn.textContent = old; }, 1800);
                    } catch (_) {}
                });
            });
        </script>
    </body>
    </html>
    <?php
    exit;
}
