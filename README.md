# ⛓️ chain-erp

Welcome to chain-erp! This is an open-source Enterprise Resource Planning (ERP) project designed for SMEs, focusing on modularity, efficiency, and supply chain management.

## 📍 Table of Contents

- [⛓️ chain-erp](#️-chain-erp)
  - [📍 Table of Contents](#-table-of-contents)
  - [Project Structure](#project-structure)
  - [Tech Stack](#tech-stack)
    - [Backend](#backend)
    - [Frontend](#frontend)
  - [Prerequisites](#prerequisites)
  - [Installation \& Running](#installation--running)
    - [1. Running the Database (Infra)](#1-running-the-database-infra)
    - [2. Running the Backend (NestJS)](#2-running-the-backend-nestjs)
    - [3. Running the Frontend (React)](#3-running-the-frontend-react)
  - [Common Workflow](#common-workflow)
  - [📝 License](#-license)

---

## Project Structure

This project uses a simple *polyrepo-style* approach, where the frontend and backend are two separate projects living side-by-side in one repository.

This structure was intentionally chosen to simplify the build and deployment process using Docker, allowing each service to be handled independently.

```text
/chain-erp
│
├── 🚀 backend/ (Backend Application - NestJS)
│   ├── src/ (Main source code folder)
│   │   ├── app.module.ts (Root module)
│   │   └── main.ts (Application entry point)
│   ├── package.json
│   └── ...
│
├── 💻 frontend/ (Frontend Application - React + Vite)
│   ├── src/ (Main source code folder)
│   │   ├── App.tsx (Root component)
│   │   └── main.tsx (Application entry point)
│   ├── package.json
│   └── ...
│
├── 📄 .gitignore
├── 🐳 docker-compose.yml (Example for production/dev deployment)
└── 📖 README.md (You are reading this file)
```

----

## Tech Stack

🛠️ Tech Stack

Core technologies used in this project.

* **Package Manager:** **[pnpm](https://pnpm.io/installation)** (Mandatory for backend & frontend)
* **Language:** **TypeScript**

### Backend

* **Framework:** [NestJS](https://nestjs.com/)
* **Database :** PostgreSQL
* **Migrations :** [Prisma](https://www.prisma.io/)

### Frontend

* **Library:** [React](https://react.dev/)
* **Build Tool:** [Vite](https://vitejs.dev/)
* **Styling:** [Tailwind CSS](https://tailwindcss.com/)

----

## Prerequisites

📋 Prerequisites
Make sure you have the following software installed on your system:

1. **[Node.js](https://nodejs.org/)** (LTS version 18 or 20 recommended)
2. **[pnpm](https://pnpm.io/installation)** (Our main package manager)
    ```bash
    # Install pnpm globally
    npm install -g pnpm
    ```
3. **[NestJS CLI](https://docs.nestjs.com/)** (Required for backend)
    ```bash
    # Install NestJS CLI globally
    npm install -g @nestjs/cli
    ```

----

## Installation & Running

🚀 Installation & Running
Since the backend and frontend are separate projects, you must install their dependencies and run them in two separate terminals.

### 1. Running the Database (Infra)
Before running the backend, you must start the **local PostgreSQL database**.
1. Navigate to the infra directory.
2. Double-click the local_infra_run.bat file.
3. A new CMD window will open, showing the database logs. Keep this window open.
  For more details, see the README.md file inside the infra folder.

### 2. Running the Backend (NestJS)

Open your **first** terminal:

```bash
# 1. Navigate to the backend directory
cd backend

# 2. Install all dependencies
pnpm install

# 3. Run the development server (with hot-reload))
pnpm run start:dev
```

✨ Your backend is now running at http://localhost:3000.

### 3. Running the Frontend (React)
Open a second, separate terminal:

```bash
# 1. Navigate to the frontend directory
cd frontend

# 2. Install all dependencies
pnpm install

# 3. Run the development server
pnpm run dev
```

✨ Your frontend will now be running (Vite will show you the port, usually http://localhost:5173).



---

## Common Workflow

💡 Common Workflow
Important tips for developers.

Creating a New Backend Module
DO NOT create module, controller, and service files manually. Always use the NestJS CLI from within the backend folder to maintain consistency.

```bash
Make sure you are in the backend folder:
cd backend

Use nest g resource (replace 'products' with your module name). This will create the module, controller, service, DTOs, and entity:
nest g resource products
```

Follow the interactive prompts:

What transport layer do you want to use? -> Select REST API
Would you like to generate CRUD entry points? -> Select Yes

NestJS will automatically create the src/products folder and import it into app.module.ts.

---

## 📝 License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.