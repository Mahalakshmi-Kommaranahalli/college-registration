<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('Asia/Kolkata');

const INSTITUTION = [
    'name'          => 'Jain Institute of Technology, Davanagere',
    'short_name'    => 'JITD',
    'college_code'  => '4JD',
    'kcet_code'     => 'E-211',
    'pgcet_code'    => 'B-192',
    'trust'         => 'A Unit of Jain Group of Institutions (JGI), Bengaluru',
    'office'        => 'Office of Admissions & Academic Registration',
    'accreditation' => 'NAAC Accredited A+ Grade (CGPA 3.31) • NBA Accredited Programs • Approved by AICTE, New Delhi',
    'affiliation'   => 'Affiliated to Visvesvaraya Technological University (VTU), Belagavi • Recognized by Govt. of Karnataka & UGC',
    'session'       => 'Academic Year 2026–2027',
    'deadline'      => '31 July 2026',
    'established'   => '2011',
    'address'       => 'No-323, Near Veereshwar Punyashrama, BADA Cross, Avaragere Village, Davanagere – 577003, Karnataka, India',
    'email'         => 'principal4jd@gmail.com',
    'info_email'    => 'info@jitd.in',
    'phone'         => '+91 8192-297002',
    'mobile'        => '+91 86184 17475',
    'website'       => 'https://jitd.ac.in/',
    'website_label' => 'jitd.ac.in',
    'vision'        => 'Technical manpower development to build professionally excellent, globally competitive, socially responsible engineers and entrepreneurs with human values.',
];

const GENDER_OPTIONS = [
    'Male'              => 'Male',
    'Female'            => 'Female',
    'Non-Binary'        => 'Non-Binary',
    'Prefer not to say' => 'Prefer not to say',
];

const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

const CATEGORY_OPTIONS = [
    'GM'  => 'General Merit (GM / Unreserved)',
    'OBC' => 'OBC (2A / 2B / 3A / 3B)',
    'SC'  => 'Scheduled Caste (SC)',
    'ST'  => 'Scheduled Tribe (ST)',
    'CAT1'=> 'Category-I',
    'EWS' => 'Economically Weaker Section (EWS)',
];

const RELATIONSHIP_OPTIONS = [
    'Father'   => 'Father',
    'Mother'   => 'Mother',
    'Guardian' => 'Legal Guardian',
    'Spouse'   => 'Spouse',
];

const QUALIFICATION_OPTIONS = [
    'PUC / 10+2 (Science – PCM)'          => 'II PUC / 10+2 (Science – PCM)',
    'Diploma in Engineering (Lateral)'    => 'Diploma in Engineering (Lateral Entry)',
    'Undergraduate Degree (Any Stream)'   => 'Undergraduate Degree (For MBA)',
    'Postgraduate Degree (M.Tech / M.Sc)' => 'Postgraduate Degree (For Ph.D. / Research)',
];

const ADMISSION_QUOTAS = [
    'KCET'       => 'KCET (Govt. Quota — Code: E-211)',
    'COMEDK'     => 'COMEDK UGET',
    'PGCET'      => 'Karnataka PGCET (MBA — Code: B-192)',
    'KMAT_CAT'   => 'KMAT / CAT / CMAT (MBA)',
    'MANAGEMENT' => 'Management / Direct Admission',
    'VTU_PHD'    => 'VTU Ph.D. Entrance (Research Centre)',
];

const STUDY_MODES = [
    'Full-Time' => 'Full-Time (On-Campus)',
    'Lateral'   => 'Lateral Entry (3rd Semester B.E.)',
    'Research'  => 'Full-Time / Part-Time Research (Ph.D.)',
];

const TRANSPORT_OPTIONS = [
    'No'  => 'No',
    'Yes' => 'Yes, College Bus Required',
];

const PROGRAMS_BY_LEVEL = [
    'Undergraduate (B.E.)' => [
        'B.E. — Computer Science & Engineering (CSE)',
        'B.E. — Artificial Intelligence & Machine Learning (AI & ML)',
        'B.E. — Information Science & Engineering (ISE)',
        'B.E. — Electronics & Communication Engineering (ECE)',
        'B.E. — Electrical & Electronics Engineering (EEE)',
        'B.E. — Civil Engineering (CV)',
        'B.E. — Mechanical Engineering (ME)',
    ],
    'Postgraduate (MBA)' => [
        'MBA — Marketing Management',
        'MBA — Financial Management',
        'MBA — Human Resource Management',
        'MBA — Business Analytics',
    ],
    'Doctoral (Ph.D. — VTU Research Centre)' => [
        'Ph.D. — Computer Science & Engineering',
        'Ph.D. — Electronics & Communication Engineering',
        'Ph.D. — Mechanical Engineering',
        'Ph.D. — Physics',
        'Ph.D. — Chemistry',
        'Ph.D. — Mathematics',
    ],
];

const INDIAN_STATES = [
    'Karnataka', 'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar',
    'Chhattisgarh', 'Delhi (NCT)', 'Goa', 'Gujarat', 'Haryana',
    'Himachal Pradesh', 'Jammu & Kashmir', 'Jharkhand', 'Kerala', 'Ladakh',
    'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram',
    'Nagaland', 'Odisha', 'Puducherry', 'Punjab', 'Rajasthan',
    'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh',
    'Uttarakhand', 'West Bengal', 'Other / International',
];

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function get_csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function generate_application_id(): string
{
    $year = date('Y');
    $rand = strtoupper(bin2hex(random_bytes(3)));
    return sprintf('%s-%s-%s', INSTITUTION['short_name'], $year, $rand);
}

function clean_text(?string $value, int $maxLength = 200): string
{
    $value = trim((string) $value);
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    $value = preg_replace('/\s+/u', ' ', $value) ?? '';
    return mb_substr($value, 0, $maxLength, 'UTF-8');
}

function clean_multiline(?string $value, int $maxLength = 500): string
{
    $value = trim((string) $value);
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    $value = preg_replace("/\r\n|\r/", "\n", $value) ?? '';
    return mb_substr($value, 0, $maxLength, 'UTF-8');
}

function format_display_date(string $isoDate): string
{
    $dt = DateTimeImmutable::createFromFormat('Y-m-d', $isoDate);
    return $dt ? $dt->format('d F Y') : $isoDate;
}

function calculate_age(string $isoDate): ?int
{
    $dob = DateTimeImmutable::createFromFormat('Y-m-d', $isoDate);
    if (!$dob) {
        return null;
    }
    $today = new DateTimeImmutable('today');
    if ($dob > $today) {
        return null;
    }
    return $dob->diff($today)->y;
}

function generate_verification_bars(string $refId): string
{
    $hash = hash('sha256', $refId);
    $x = 2;
    $rects = '';
    for ($i = 0; $i < 44; $i++) {
        $nibble = hexdec($hash[$i % strlen($hash)]);
        $width = ($nibble % 3 === 0) ? 3 : (($nibble % 2 === 0) ? 2 : 1);
        if ($i % 2 === 0 || $nibble > 7) {
            $height = ($i % 11 === 0) ? 34 : 28;
            $rects .= sprintf('<rect x="%d" y="2" width="%d" height="%d" fill="#0B2239"/>', $x, $width, $height);
        }
        $x += $width + (($nibble % 4 === 0) ? 2 : 1);
    }
    $totalWidth = $x + 4;
    return sprintf(
        '<svg class="receipt-barcode" viewBox="0 0 %d 38" width="%d" height="38" role="img" aria-label="Verification barcode for %s">%s</svg>',
        $totalWidth,
        min($totalWidth, 180),
        e($refId),
        $rects
    );
}
