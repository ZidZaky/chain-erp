# ⛓️ Chain-ERP

### Enterprise Resource Planning System for Manufacturing & SMEs

![Status](https://img.shields.io/badge/status-production--ready-brightgreen)
![Laravel](https://img.shields.io/badge/laravel-10.x-red)
![PHP](https://img.shields.io/badge/php-8.2-blue)
![License](https://img.shields.io/badge/license-MIT-lightgrey)

---

## 🚀 Overview

**Chain-ERP** is a production-ready Enterprise Resource Planning (ERP) system designed to streamline manufacturing operations and supply chain processes for Small and Medium Enterprises (SMEs).

Built with a focus on **modularity, automation, and decision intelligence**, this system goes beyond traditional CRUD applications by implementing real-world enterprise workflows such as:

* Material planning (MRP)
* Smart procurement (DSS)
* Multi-level approval systems
* Automated production tracking

> ⚡ This project demonstrates how modern ERP systems integrate business logic, automation, and DevOps into a single scalable platform.

---

## 🎯 Key Highlights

* 🧠 **Decision Support System (DSS)** for procurement optimization
* 📦 **Material Requirements Planning (MRP)** automation
* 🔁 **Feedback-based approval workflow** (real enterprise scenario)
* ⚙️ **Backflushing system** for production efficiency
* 🚀 **CI/CD Automated Deployment (Zero Downtime)**
* 🐳 **Docker-ready environment for local development**

---

## 🏗️ System Architecture

This project uses a **Monolithic Architecture (Modular Laravel Structure)**, optimized for rapid development and maintainability.

```text
/CHAIN-ERP
│
├── .github/workflows/          # CI/CD Pipelines (GitHub Actions)
│
├── chain-erp-webapp/           # Core Laravel Application
│   ├── app/                    # Business Logic (Controllers, Models, Services)
│   ├── database/               # Schema & Seeders
│   ├── public/                 # Entry Point & Webhook Deployment
│   ├── resources/views/        # UI Layer (Blade Templates)
│   ├── routes/                 # Application Routing
│   └── config/                 # System Configuration
│
└── infra/                      # Infrastructure & Documentation
    ├── docker-compose.yml
    ├── architecture.mermaid
    └── database-design.md
```

---

## 🛠️ Tech Stack

### Backend

* **PHP 8.2**
* **Laravel (MVC Architecture)**
* **Eloquent ORM**

### Frontend

* **Laravel Blade**
* **Bootstrap 5**
* **JavaScript (ES6) + jQuery**
* **DataTables.js**

### Database

* **MySQL / MariaDB**

### DevOps

* **Docker (Local Development)**
* **GitHub Actions (CI/CD)**
* **cPanel Deployment + Secure Webhook**

---

## 🧩 Core Business Features

### 📦 Material Requirements Planning (MRP)

Automatically calculates material shortages based on:

* Master Production Schedule (MPS)
* Current warehouse stock

---

### 🧠 Smart Procurement System (DSS)

* Groups material shortages
* Recommends optimal suppliers
* Generates multiple Purchase Orders automatically

---

### 🔁 Multi-Tier Approval Workflow

* Manager-level validation
* Quantity revision system
* Feedback loop between departments

---

### ⚙️ Backflushing & Production Tracking

* Auto deduction of materials when production starts
* Real-time finished goods tracking based on daily progress

---

## 📋 Prerequisites

Ensure you have installed:

* PHP ≥ 8.2
* Composer
* MySQL / MariaDB
* Node.js & NPM

---

## ⚡ Quick Start

### 1. Clone Repository

```bash
git clone https://github.com/YOUR_USERNAME/chain-erp.git
cd chain-erp/chain-erp-webapp
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Setup Environment

```bash
cp .env.example .env
```

Configure database:

```env
DB_DATABASE=your_database
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

---

### 4. Initialize Application

```bash
php artisan key:generate
php artisan migrate:fresh --seed
```

---

### 5. Run Application

```bash
php artisan serve
```

🌐 Access: http://127.0.0.1:8000

---

## 🚢 Deployment Strategy (CI/CD)

This project implements **automated deployment pipeline**:

### 🔄 Workflow

1. Push to `main` branch
2. GitHub Actions triggered
3. Secure webhook (`deploy-magic.php`) executed
4. Server performs:

   * Git pull
   * Cache clearing
   * Migration execution

### ✅ Result

* Zero downtime deployment
* Fully automated release cycle
* Production-safe updates

---

## 📊 Why This Project Stands Out

This is not just a student project — it reflects **real-world enterprise system design**, including:

* ✔️ Business process automation
* ✔️ Scalable architecture
* ✔️ Clean code structure (Laravel standards)
* ✔️ DevOps integration (CI/CD)
* ✔️ Decision-support algorithms

> 💡 Suitable for showcasing skills in **Software Engineering, Backend Development, and System Design**

---

## 📝 License

This project is licensed under the MIT License.
See the `LICENSE` file for details.

---

## 👨‍💻 Author

Developed as part of a professional and academic initiative to build a **real-world ERP system prototype** with enterprise-grade standards.

---

⭐ If you find this project valuable, feel free to star the repository!
