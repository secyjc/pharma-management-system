# 💊 Pharma Management System

A web-based Pharmacy Management System built with PHP, MySQL, and Agile methodology.

## Features
- Secure login with hashed passwords (bcrypt)
- Medicine inventory management (Add, View, Edit, Delete)
- Sales recording with automatic stock reduction
- Dashboard with total medicines, sales, revenue
- Low stock alerts and expiry alerts

## Tech Stack
- Backend: PHP (MySQLi)
- Database: MySQL (XAMPP)
- Frontend: HTML, CSS
- Version Control: Git & GitHub

## How to Run
1. Install XAMPP and start Apache + MySQL
2. Place the project folder in `C:\xampp\htdocs\pharma-management-system`
3. Import `pharma_db.sql` in phpMyAdmin (create database `pharma_db` first)
4. Open `http://localhost/pharma-management-system/`
5. Login with username `admin` and password `admin123`

## Agile Sprints
- Sprint 1: Authentication
- Sprint 2: Inventory CRUD
- Sprint 3: Sales & stock logic
- Sprint 4: Dashboard stats & alerts