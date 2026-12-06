# Cirebon-CyberGov

> Enterprise Cyber Security Audit, Vulnerability Management & Risk Governance Platform for **Diskominfo Kabupaten Cirebon**. Built with Laravel 12, Tailwind CSS, and Chart.js — featuring 4-tier RBAC, 11-point compliance scoring, OWASP ZAP web scan tracking, SLA remediation, and OPD risk heatmaps.

---

## Overview

**Cirebon-CyberGov** is a centralized cybersecurity governance and patrol operations platform designed to support regional government agencies (OPD) under **Diskominfo Kabupaten Cirebon**. It digitizes endpoint security compliance audits, tracks web vulnerability assessments, manages remediation SLAs, and provides executive-level risk visibility across departments.

---

## Key Features

- **4-Tier Role-Based Access Control (RBAC)**
  - `admin` (Administrator Persandian Diskominfo): Full system management, issue verification, schedules, teams, departments, and exports.
  - `auditor` (Petugas Patroli / Auditor Teknis): Conduct endpoint checklists, record web vulnerability scans, and report security issues.
  - `opd` (PIC IT OPD): Scoped access to department-specific audit results, web scans, and remediation evidence uploads.
  - `executive` (Pimpinan / Kabid / Kadis): Read-only access to executive dashboards, risk heatmaps, SLA alerts, and multi-sheet reports.
- **11-Point Endpoint Compliance Auditing**
  - Evaluates login password policy, OS originality & updates, time synchronization, antivirus status, clean-desk policies, and physical security controls (CCTV, APAR, door access).
  - Automatically calculates `compliance_score` (0–100%) and classifies `risk_level` (`Aman`, `Sedang`, `Rentan`, `Kritis`).
- **Web Vulnerability Assessment Tracker (OWASP ZAP & Nmap)**
  - Tracks HTTP security headers (`CSP`, `X-Frame-Options`, `HSTS`, `HttpOnly`, `SameSite`, `X-Content-Type-Options`), open ports (including RDP port 3389 exposure), and ZAP alert severity counts with automated remediation recommendations.
- **Security Issue & SLA Remediation Tracking**
  - Full ticket lifecycle (`Baru` → `Diproses` → `Selesai` → `Terverifikasi`) with audit trails, evidence file uploads, and overdue SLA detection.
- **Risk Heatmap, Early Warning Alerts & Multi-Format Reporting**
  - Visual department risk matrix across 4 security categories, SLA alert dashboard, printable checklists, CSV stream export, and multi-sheet `.xlsx` export.

---

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Frontend:** Laravel Blade, Tailwind CSS, Chart.js, Font Awesome 6
- **Database:** SQLite / MySQL compatible (Eloquent ORM & Migrations)
- **Reporting:** Python (`openpyxl`) for multi-sheet Excel export, Streamed UTF-8 CSV

---

## Local Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/ayuryntii/Cirebon-CyberGov.git
   cd Cirebon-CyberGov
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Configure environment & database**
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   ```

4. **Run the application**
   ```bash
   php artisan serve
   ```

---

## License

This project is licensed under the **MIT License** — see the [LICENSE](LICENSE) file for details. Developed for **Diskominfo Kabupaten Cirebon** cybersecurity governance operations.
