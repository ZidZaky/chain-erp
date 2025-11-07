# 🚀 Project Infrastructure (`/infra`)

Welcome to the `chain-erp` infrastructure folder!

This folder is dedicated to managing all supporting (*third-party*) services required by the application, separate from the main application code (`/backend` and `/frontend`).

The goal is to practice **"Separation of Concerns"**, where infrastructure can be managed, run, and configured independently.

## 📦 Contents of This Folder

Currently, this folder manages our main database services:

* `🐳 docker-compose.yml`: The main definition file that tells Docker how to run the **PostgreSQL** container.
* `🦇 local_infra_run.bat`: The main script for running the database in **interactive mode**.

---

## ⚙️ How to Run a Database

You don't need to manually type the `docker compose` command. Simply **double-click** the `local_infra_run.bat` file.

This will run the database in **interactive mode** and display the logs in *real-time* in your terminal. This is very useful for *debugging*.

**IMPORTANT:**
**When you close the terminal window (CMD), the database will automatically stop (equivalent to `docker compose down`).**

> **How ​​to Run:**
> Simply **double-click** the `local_infra_run.bat` file.

---

## 🔌 Backend Configuration

The database service will run and expose port `5432` to your computer (host).

To ensure your `/backend` (NestJS) application can connect to this database, make sure your `backend/.env` file has the following connection line:

```env
# This variable is inside /backend/.env
# Make sure this matches the environment in docker-compose.yml
DATABASE_URL="postgresql://postgres:password123@localhost:5432/chain_erp_db"