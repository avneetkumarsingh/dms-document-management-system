# 📄 DMS - Document Management System

## 🚀 Overview
DMS (Document Management System) is a web-based application built using Laravel that allows users to create, manage, and organize documentation efficiently.

---

## ✨ Features

- 📂 Create and manage documentation
- 📥 Import README files into the system
- 🔄 Auto-sync documentation using LaRecipe
- 📝 Convert HTML content to Markdown
- 👥 Role-based access (Admin / User)
- 💬 Documentation comments system
- 📊 Project-based documentation management

---

## 🛠️ Tech Stack

- Backend: Laravel (PHP)
- Frontend: Blade / React (if used)
- Database: MySQL
- Documentation: LaRecipe

---

## ⚙️ Installation

```bash
git clone https://github.com/avneetkumarsingh/dms-document-management-system.git
cd dms-document-management-system

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate

npm install
npm run dev

php artisan serve