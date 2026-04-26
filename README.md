# GPD Library Management System

A modern, web-based Library Management System built as a college prototype. This project demonstrates a full-stack implementation using **PHP** and **MongoDB** (NoSQL), focusing on a clean User Experience (UX) and secure backend logic.

## 🚀 Key Features
- **Role-Based Access Control:** Distinct interfaces for Admins and Students.
- **Secure Authentication:** Password hashing using `password_hash()` and session-based protection to prevent unauthorized access.
- **Real-time Catalog:** Students can search and borrow books, while the system prevents duplicate borrows.
- **Admin Dashboard:** Manage book inventory, track issued books, and handle returns.
- **Tactile UI:** A "Human-Made" professional design with a tactile 3D feel, built with modern CSS (Inter font, slate-white theme).

## 🛠️ Tech Stack
- **Frontend:** HTML5, CSS3 (Modern Flexbox/Grid Layouts)
- **Backend:** PHP 8.x
- **Database:** MongoDB (using the PHP MongoDB Driver)
- **Security:** Backend validation for borrowing logic and privilege escalation protection.

## 📦 Installation & Setup
1. **Database:** Ensure you have a MongoDB instance running (Local or Atlas).
2. **Drivers:** Install the PHP MongoDB extension.
3. **Configuration:** - Rename `db_example.php` to `db.php`.
   - Update your MongoDB connection string in `db.php`.
4. **Server:** Run via Apache (XAMPP/WAMP) or the built-in PHP server.

## 🎓 Project Context
Developed for the [Gov Poly Dahod] Computer Department.
Created by **[Ghanshyam]**.