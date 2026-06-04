# ⛓️ Chain-ERP

### Enterprise Resource Planning System for Manufacturing & SMEs

![Status](https://img.shields.io/badge/status-production--ready-brightgreen)
![Laravel](https://img.shields.io/badge/laravel-10.x-red)
![PHP](https://img.shields.io/badge/php-8.2-blue)
![Vite](https://img.shields.io/badge/vite-4.x-purple)
![License](https://img.shields.io/badge/license-MIT-lightgrey)

---

## 🚀 Overview

**Chain-ERP** is a highly customized, production-ready Enterprise Resource Planning (ERP) system designed to streamline manufacturing operations, inventory control, and supply chain processes for Small and Medium Enterprises (SMEs).

Built with a focus on **modularity, strict accountability, and decision intelligence**, this system goes far beyond traditional CRUD applications. It implements real-world enterprise workflows, multi-stage validations, and automated logic to ensure absolute data integrity between the physical warehouse and the digital record.

> ⚡ This project demonstrates the integration of complex manufacturing business logic (MRP, BOM Backflushing), Quality Control gateways, and DevOps automation into a single, scalable platform.

---

## 🛠️ Tech Stack & Versions

### Backend & Core
* **PHP:** ^8.1 / 8.2
* **Framework:** Laravel ^10.0
* **ORM:** Eloquent ORM
* **QR Generation:** "simplesoftwareio/simple-qrcode" (^4.2) for product tracking

### Frontend
* **Bundler:** Vite ^4.0
* **Templating:** Laravel Blade
* **Styling/UI:** Bootstrap 5 (Assumed) / Custom CSS
* **Interactivity:** Vanilla JS (ES6), Axios (^1.1.2) for asynchronous API requests

### Database & DevOps
* **Database:** MySQL / MariaDB
* **Local Environment:** Docker & Laravel Sail
* **CI/CD Pipeline:** GitHub Actions
* **Deployment:** Secure Custom PHP Webhook ("deploy-fuboru-secure99.php") for Zero-Downtime Deployment

---

## 🧠 Custom & Unique Business Logic (Deep Dive)

Chain-ERP is engineered with several advanced, domain-specific logic flows:

### 1. Material Requirements Planning (MRP) & DSS
* **Logic:** Calculates exact raw material shortages dynamically. It evaluates the **Master Production Schedule (MPS)** against current live stock, factoring in minimum stock limits ("min_stock").
* **Decision Support System (DSS):** The system intelligently groups material deficits and recommends the most optimal supplier based on the "product_supplier" pivot data, subsequently auto-generating Draft Purchase Orders (PO).

### 2. Automated Backflushing (Production Consumption)
* **Logic:** When manufacturing a Finished Good (FG), production staff only report the **Work Order Progress** ("qty_completed"). 
* **Action:** The system reads the **Bill of Materials (BOM)** and automatically deducts (backflushes) the exact ratio of Raw Materials (RM) from the specific warehouse racks in the background. No manual raw material deduction is required, heavily reducing human error.

### 3. Strict Quality Control (QC) Gateways
* **Logic:** Items received via **Inbound Deliveries** do not instantly increase warehouse stock. They land in a "Pending QC" state.
* **Action:** QC Staff must perform an inspection ("qc_inspections"), splitting the items into "qty_pass" and "qty_reject". Only the "qty_pass" items are officially routed to available physical racks ("stok_rak").

### 4. Photographic Evidence for Delivery (Surat Jalan)
* **Logic:** Accountability is critical in logistics. When a **Surat Jalan** (Delivery Note) is created or updated, drivers/logistics staff can upload physical photographic evidence ("bukti_foto").
* **Action:** The system strictly validates the file (MIMES: jpeg, png, jpg, webp; Max: 5MB), stores it securely via Laravel Storage, and links it directly to the delivery status, providing transparent auditing.

### 5. Multi-Tier Approval & Revision Workflows
* **Logic:** Documents like Purchase Orders do not go straight to suppliers. They undergo a state-machine workflow: "Draft" ➔ "Submitted" ➔ "Need Revision" ➔ "Approved".
* **Action:** If a manager rejects a PO, they must provide a "revision_note". The PO loops back to the requesting staff for updates (e.g., adjusting "qty_approved"), simulating real corporate hierarchies.

### 6. Dynamic Document Templating
* **Logic:** Prevents hardcoding company details in Blade views.
* **Action:** Utilizes a "document_templates" table to dynamically load Kop Surat (Letterheads), Signatures ("ttd_image"), Signatory Roles, and Opening/Closing texts into PDFs/Printables (PO, SPK).

### 7. Real-time Stock Opname (Auditing)
* **Logic:** Facilitates warehouse audits by taking a snapshot of "system_qty" per rack.
* **Action:** Warehouse staff input the "physical_qty". The system automatically calculates the "variance" (System vs. Physical) and requires Manager approval before reconciling and syncing the discrepancies into the live stock.

### 8. Global QR Traceability
* **Logic:** Every product possesses a unique, secure "qr_token".
* **Action:** A dedicated "PublicScanController" allows scanning physical items to pull up real-time metadata, authenticity, and stock status without requiring backend authentication.

---

## 🏗️ System Architecture & Modularity

The application follows a highly modular Monolithic architecture.

`	ext
/chain-erp-webapp
├── app/
│   ├── Http/Controllers/    # Domain-specific controllers (Bom, Mps, PurchaseOrder, QC, SuratJalan)
│   ├── Models/              # Rich Eloquent Models with complex relationships
│   └── Observers/           # Event listeners (e.g., StokRakObserver for real-time aggregation)
├── database/
│   ├── migrations/          # Chronological schema design with strict foreign keys
│   └── seeders/             # Comprehensive dummy data for UAT/Testing
├── public/                  # Assets, Uploads (bukti_foto), and Deploy Webhook
├── resources/views/         # UI Layer grouped by domains (bom, mps, po, surat_jalan, etc.)
└── routes/                  # Web, API, and Public channels
`

---

## 📋 Comprehensive Feature List

### Master Data
* **Users & Roles:** Multi-role RBAC (Admin, Manager, Staff Gudang, Staff QC).
* **Products:** Segregated by type (Raw Material, Finished Good) with SKU, QR generation, and tiered pricing.
* **Warehouse (Rak):** Multi-rack management with capacities, locations, and statuses (Reguler, Karantina).
* **Suppliers & Contacts:** Multi-contact supplier directories linked to specific products.
* **Units of Measurement:** Dynamic measurement units (Kg, Pcs, Liters).

### Planning & Production
* **BOM (Bill of Materials):** Header and detail mapping of RM required for FG.
* **MPS (Master Production Schedule):** High-level target planning mapped to deadlines.
* **Work Orders (SPK):** Executable production tickets generated from MPS.
* **Work Order Progress:** Real-time logging of production output and automated backflushing.

### Procurement
* **Purchase Orders (PO):** Complete lifecycle with multi-item entries, pricing, and revision tracking.
* **Surat Jalan (In/Out):** Fleet tracking (Driver, License Plate, Date), linked to multiple POs, with integrated **Photo Evidence ("bukti_foto")**.

### Warehousing & Quality
* **Inbound & Outbound Deliveries:** Flow tracking for raw materials coming in and finished goods shipping out.
* **QC Inspections:** Gatekeeping for inbound goods.
* **Stock Opname:** Discrepancy management and physical inventory adjustments.

---

## 🚀 Quick Start Guide

### 1. Requirements
* PHP 8.1+
* Composer
* Node.js & NPM
* MySQL / MariaDB

### 2. Setup Project
`ash
git clone https://github.com/YOUR_USERNAME/chain-erp.git
cd chain-erp/chain-erp-webapp

# Install PHP and Node dependencies
composer install
npm install

# Setup Environment
cp .env.example .env
php artisan key:generate

# Configure your DB in .env then run:
php artisan migrate:fresh --seed

# Link Storage for Photo Uploads (Surat Jalan, Kop Surat, dll)
php artisan storage:link
`

### 3. Run Application
`ash
# Terminal 1: Run Backend
php artisan serve

# Terminal 2: Compile Frontend assets
npm run dev
`
🌐 Access: http://127.0.0.1:8000

---

## 🚢 CI/CD & Deployment

This project incorporates an automated, zero-downtime deployment pipeline:
1. Push to "main" triggers GitHub Actions.
2. The pipeline fires a payload to the secure custom webhook ("deploy-fuboru-secure99.php").
3. The server automatically pulls the latest changes, clears caches, and runs non-destructive migrations.

---

## 📝 License
Licensed under the [MIT License](LICENSE).

---
*Built with ❤️ for Modern Manufacturing.*
