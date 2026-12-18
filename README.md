# Jain Institute of Technology, Davanagere — Online Admission & Registration Portal

An official, responsive online admission and academic registration web application modeled for **Jain Institute of Technology, Davanagere (JITD)** ([jitd.ac.in](https://jitd.ac.in/)), built with **HTML5, CSS3, JavaScript, jQuery 3.7.1, and PHP 8.2**.

- **VTU College Code:** `4JD` | **KCET Code:** `E-211` | **PGCET Code:** `B-192`
- **Accreditation:** NAAC Accredited A+ Grade (CGPA 3.31) • NBA Accredited Programs • AICTE Approved • VTU Affiliated
- **Group:** A Unit of Jain Group of Institutions (JGI), Bengaluru

## Features

- **Official Institutional Website Layout**: Utility bar with counseling codes, institutional crest header, executive hero banner, accreditation trust strip, interactive academic program showcase cards (click to jump and pre-select degree level), guidelines banner, sticky completion tracker sidebar, and official footer.
- **6-Section Admission Application Form**:
  1. Personal Information (auto-calculates age from DOB, optional passport-size photo upload with instant preview)
  2. Contact & Address Details ("Same as Current Residential Address" automatic sync)
  3. Parent / Guardian Information
  4. Academic Qualification (Percentage / CGPA scale toggle with bounds validation)
  5. Program, Admission Quota & Campus Facilities (dynamic branch/specialization list for B.E., MBA & Ph.D. VTU Research Centres, KCET/COMEDK/PGCET/KMAT/Management quota, entrance rank, hostel & college bus options)
  6. Declaration & Digital Signature (live cursive signature preview)
- **jQuery Validation, Review & AJAX Submission**:
  - Live section completion tracker and progress bar
  - Pre-submission review modal (`Preview Application`)
  - AJAX `FormData` POST submission to `submit.php` with field-level error mapping
  - No-JS fallback: direct POST to `submit.php` renders the same formatted acknowledgement slip
- **Printable Official Acknowledgement Slip**:
  - Unique Reference ID (e.g., `JITD-2026-A1B2C3`), timestamp, status pill, and deterministic SVG verification barcode
  - Applicant photograph (or initials placeholder), structured tables, college codes (`4JD`, `E-211`, `B-192`), digital signature & registrar seal
  - Dedicated `@media print` A4 stylesheet for crisp printing or PDF export
  - Copy Reference ID button and toast notifications
- **Retrieve / Reprint Slip**: Search previously submitted applications using Reference ID + registered Email Address (`lookup.php`).
- **Security Controls**: CSRF token verification, honeypot anti-spam field, strict server-side sanitization & allowlists, `htmlspecialchars()` escaping, `finfo` MIME validation for uploads, `flock()` file locking, and `.htaccess` / router restrictions on `/includes` and `/data`.

## Tech Stack

- **Frontend**: HTML5, CSS3 (Grid/Flexbox + `@media print`), JavaScript (ES6), jQuery 3.7.1
- **Backend**: PHP 8.2 (standard extensions; zero external database required)
- **Storage**: Locked JSON store (`data/applications.json`, auto-created at runtime)
- **Deployment**: Docker-ready (`php:8.2-apache`) for Render, Railway, Fly.io, Cloud Run, or shared PHP hosting

## Run Locally

### Option 1: Docker
```powershell
docker build -t jitd-registration .
docker run --rm -p 8080:8080 jitd-registration
```
Open <http://localhost:8080>.

### Option 2: PHP Built-in Server
```powershell
php -S 127.0.0.1:8080 router.php
```
Open <http://localhost:8080>.

## Cloud Deployment

- **Render.com**: Connect this GitHub repository as a **Blueprint** (uses `render.yaml` + `Dockerfile` + `/health.php`).
- **Railway**: Create a new project from this GitHub repository (uses `railway.json` + `Dockerfile` + `/health.php`).
- **Shared PHP Hosting (InfinityFree / cPanel)**: Upload project files into `htdocs/` or `public_html/` (PHP 8.1+ with writable `data/`).

## Contact & Reference

- **Address**: No-323, Near Veereshwar Punyashrama, BADA Cross, Avaragere Village, Davanagere – 577003, Karnataka, India
- **Phone**: +91 8192-297002 / +91 86184 17475
- **Email**: principal4jd@gmail.com / info@jitd.in
- **Website**: https://jitd.ac.in/
